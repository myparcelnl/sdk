<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\AddressApi;

use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Client;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\BadRequestException;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\UnauthorizedException;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressBelgium;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressBelgiumCountryCode;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternationalCountryCode;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressNetherlands;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressNetherlandsCountryCode;
use MyParcelNL\Sdk\Services\AddressApi\AddressApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;

final class AddressApiFactoryTest extends TestCase
{
    use MocksHttpClient;

    private const HOST = 'https://address.example.test';

    public function testSearchSendsTheRequestAndReadsTheAddressesOfEachCountry(): void
    {
        $client = $this->makeClient($this->mockHttpClient((string) json_encode([
            'results' => [
                ['city' => 'Hoofddorp', 'postOfficeBox' => false, 'street' => 'Antareslaan', 'houseNumber' => '31', 'countryCode' => 'NL', 'postalCode' => '2132JE', 'houseNumberSuffix' => 'A'],
                ['city' => 'Antwerpen', 'postOfficeBox' => false, 'street' => 'Meir', 'houseNumber' => '1', 'countryCode' => 'BE', 'postalCode' => '2000', 'boxNumber' => '2'],
                ['city' => 'New York', 'postOfficeBox' => false, 'street' => 'Fifth Avenue', 'houseNumber' => '767', 'countryCode' => 'US', 'postalCode' => '10153'],
            ],
        ])));

        [$dutch, $belgian, $foreign] = $client->getAddress(queryParameters: [
            'countryCode' => 'NL',
            'postalCode'  => '2132JE',
            'houseNumber' => '31',
            'limit'       => 10,
        ])->results;

        $this->assertRequest('/addresses', ['countryCode' => 'NL', 'postalCode' => '2132JE', 'houseNumber' => '31', 'limit' => '10']);

        self::assertInstanceOf(AddressNetherlands::class, $dutch);
        self::assertSame(AddressNetherlandsCountryCode::Nl, $dutch->countryCode);
        self::assertSame('Antareslaan', $dutch->street);
        self::assertSame('A', $dutch->houseNumberSuffix);

        self::assertInstanceOf(AddressBelgium::class, $belgian);
        self::assertSame(AddressBelgiumCountryCode::Be, $belgian->countryCode);
        self::assertSame('2', $belgian->boxNumber);

        self::assertInstanceOf(AddressInternational::class, $foreign);
        self::assertSame(AddressInternationalCountryCode::Us, $foreign->countryCode);
        self::assertSame('10153', $foreign->postalCode);
    }

    /**
     * @dataProvider provideValidateResults
     */
    public function testValidateSendsTheRequestAndReadsTheResult(bool $valid): void
    {
        $client = $this->makeClient($this->mockHttpClient((string) json_encode(['valid' => $valid])));

        $result = $client->getValidate(queryParameters: ['countryCode' => 'NL', 'postalCode' => '2132JE', 'houseNumber' => '31']);

        $this->assertRequest('/validate', ['countryCode' => 'NL', 'postalCode' => '2132JE', 'houseNumber' => '31']);
        self::assertSame($valid, $result->valid);
    }

    /**
     * @return array<string, array{bool}>
     */
    public static function provideValidateResults(): array
    {
        return [
            'valid address'   => [true],
            'invalid address' => [false],
        ];
    }

    /**
     * @dataProvider provideCalls
     *
     * @param callable(Client): object $call
     */
    public function testReadsTheErrorsOfABadRequest(callable $call): void
    {
        $client = $this->makeClient($this->mockHttpClient((string) json_encode([
            'type'     => 'urn:problem:invalid-request-syntax',
            'status'   => 400,
            'title'    => 'Invalid request syntax',
            'detail'   => 'The request is not valid.',
            'instance' => 'https://address.example.test/requests/1',
            'errors'   => [['detail' => 'Invalid country code', 'pointer' => '/queryStringParameters/countryCode']],
        ]), 400, 'application/problem+json'));

        try {
            $call($client);
            self::fail('The client must throw for a 400.');
        } catch (BadRequestException $exception) {
            self::assertSame(400, $exception->getCode());
            self::assertSame('Invalid country code', $exception->getProblemDetailsInvalidRequestSyntax()->errors[0]->detail);
        }
    }

    /**
     * @dataProvider provideCalls
     *
     * @param callable(Client): object $call
     */
    public function testThrowsForAnApiKeyThatTheApiDoesNotAccept(callable $call): void
    {
        $client = $this->makeClient($this->mockHttpClient('{"message":"Unauthorized"}', 401));

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionCode(401);

        $call($client);
    }

    /**
     * @return array<string, array{callable(Client): object}>
     */
    public static function provideCalls(): array
    {
        return [
            'search'   => [static fn(Client $client): object => $client->getAddress(queryParameters: ['countryCode' => 'NL', 'query' => 'Antareslaan 31'])],
            'validate' => [static fn(Client $client): object => $client->getValidate(queryParameters: ['countryCode' => 'NL'])],
        ];
    }

    public function testMakeReadsTheApiKeyFromTheEnvironmentAndUsesTheDefaultHost(): void
    {
        $previous = getenv('API_KEY');
        putenv('API_KEY=env-key');

        try {
            AddressApiFactory::make(httpClient: $this->mockHttpClient('{"valid":true}'))->getValidate(queryParameters: ['countryCode' => 'NL']);
        } finally {
            putenv(false === $previous ? 'API_KEY' : 'API_KEY=' . $previous);
        }

        self::assertSame('https://address.api.myparcel.nl/validate?countryCode=NL', $this->requests[0]['url']);
        self::assertSame('Bearer ' . base64_encode('env-key'), $this->header('authorization'));
    }

    private function makeClient(MockHttpClient $httpClient): Client
    {
        return AddressApiFactory::make('plain_api_key', self::HOST, 'my-app/1.0', ['x-dmp-test-feature' => 'enabled'], $httpClient);
    }

    /**
     * @param array<string, string> $query
     */
    private function assertRequest(string $path, array $query): void
    {
        self::assertCount(1, $this->requests);
        self::assertSame('GET', $this->requests[0]['method']);

        [$url, $queryString] = explode('?', $this->requests[0]['url']);
        parse_str($queryString, $sentQuery);

        self::assertSame(self::HOST . $path, $url);
        self::assertEquals($query, $sentQuery);
        self::assertSame('Bearer ' . base64_encode('plain_api_key'), $this->header('authorization'));
        self::assertSame('my-app/1.0', $this->header('user-agent'));
        self::assertSame('enabled', $this->header('x-dmp-test-feature'));
    }
}
