<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\PrintingApi;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Client;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\InternalServerErrorException;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\UnauthorizedException;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrinterGroupResponse;
use MyParcelNL\Sdk\Services\PrintingApi\PrintingApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;

final class PrintingApiFactoryTest extends TestCase
{
    use MocksHttpClient;

    private const HOST = 'https://printing.example.test';

    public function testSendsTheRequestAndReadsThePrinterGroups(): void
    {
        $client = $this->makeClient($this->mockHttpClient((string) json_encode([
            'results' => [
                [
                    'id'          => '55b53b20-91aa-4a53-8bb2-c4c120df9921',
                    'name'        => 'Warehouse',
                    'shopIds'     => ['1', '2'],
                    'a4PrinterId' => '0b7a7e0c-3f0e-4a55-9d53-0d3f8d1f7c11',
                    'a6PrinterId' => '7c0f4a8e-6c0b-4b0e-8a43-5f4f3f0c2d22',
                ],
                ['id' => 'd72fd4bf-7d5a-4c25-bffc-140c4c817260', 'name' => 'Office', 'shopIds' => ['1']],
            ],
        ])));

        [$warehouse, $office] = $client->getPrinterGroups()->results;

        self::assertCount(1, $this->requests);
        self::assertSame('GET', $this->requests[0]['method']);
        self::assertSame(self::HOST . '/printer-groups', $this->requests[0]['url']);
        self::assertSame('Bearer ' . base64_encode('plain_api_key'), $this->header('authorization'));
        self::assertSame('my-app/1.0', $this->header('user-agent'));
        self::assertSame('enabled', $this->header('x-dmp-test-feature'));

        self::assertInstanceOf(PrinterGroupResponse::class, $warehouse);
        self::assertSame('55b53b20-91aa-4a53-8bb2-c4c120df9921', $warehouse->id);
        self::assertSame('Warehouse', $warehouse->name);
        self::assertSame(['1', '2'], $warehouse->shopIds);
        self::assertSame('0b7a7e0c-3f0e-4a55-9d53-0d3f8d1f7c11', $warehouse->a4PrinterId);
        self::assertSame('7c0f4a8e-6c0b-4b0e-8a43-5f4f3f0c2d22', $warehouse->a6PrinterId);

        self::assertSame('d72fd4bf-7d5a-4c25-bffc-140c4c817260', $office->id);
        self::assertFalse(isset($office->a4PrinterId));
    }

    public function testReadsAnEmptyList(): void
    {
        $client = $this->makeClient($this->mockHttpClient('{"results":[]}'));

        self::assertSame([], $client->getPrinterGroups()->results);
    }

    public function testThrowsForAnApiKeyThatTheApiDoesNotAccept(): void
    {
        $client = $this->makeClient($this->mockHttpClient('{"message":"Unauthorized"}', 401));

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionCode(401);

        $client->getPrinterGroups();
    }

    public function testReadsTheProblemOfAServerError(): void
    {
        $client = $this->makeClient($this->mockHttpClient((string) json_encode([
            'type'     => 'urn:problem:server',
            'status'   => 500,
            'title'    => 'Internal server error',
            'detail'   => 'The request failed.',
            'instance' => 'https://printing.example.test/requests/1',
        ]), 500, 'application/problem+json'));

        try {
            $client->getPrinterGroups();
            self::fail('The client must throw for a 500.');
        } catch (InternalServerErrorException $exception) {
            self::assertSame(500, $exception->getCode());
            self::assertSame('The request failed.', $exception->getProblemDetailsInternalServerError()->detail);
        }
    }

    public function testMakeReadsTheApiKeyFromTheEnvironmentAndUsesTheDefaultHost(): void
    {
        $previous = getenv('API_KEY');
        putenv('API_KEY=env-key');

        try {
            PrintingApiFactory::make(httpClient: $this->mockHttpClient('{"results":[]}'))->getPrinterGroups();
        } finally {
            putenv(false === $previous ? 'API_KEY' : 'API_KEY=' . $previous);
        }

        self::assertSame('https://printing.api.myparcel.nl/printer-groups', $this->requests[0]['url']);
        self::assertSame('Bearer ' . base64_encode('env-key'), $this->header('authorization'));
    }

    private function makeClient(MockHttpClient $httpClient): Client
    {
        return PrintingApiFactory::make('plain_api_key', self::HOST, 'my-app/1.0', ['x-dmp-test-feature' => 'enabled'], $httpClient);
    }
}
