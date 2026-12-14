<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\Connect;

use MyParcelNL\Sdk\Exception\CommandCheckUnavailableException;
use MyParcelNL\Sdk\Model\Connect\ConnectConfig;
use MyParcelNL\Sdk\Model\Connect\ConnectPlatform;
use MyParcelNL\Sdk\Services\Connect\JwksProvider;
use MyParcelNL\Sdk\Test\Bootstrap\InMemoryJwksStorage;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;

final class JwksProviderTest extends TestCase
{
    use MocksHttpClient;

    /**
     * The test key of MyParcel's test vector for signed commands.
     */
    private const JWK = [
        'kty' => 'EC',
        'crv' => 'P-256',
        'x'   => 'asFsz9G-vPTdSU8vaN4Kx4fPKLQgaddM0inPXprUFvs',
        'y'   => 'u0fQb-7jTfCYBjsjvRzyVXoI0TVJCnsLHZJqaHKns0c',
        'kid' => '-Yh7UvHZxy_W_29MrByY0Wd2XDRbcWFRLkiZKMkTRc0',
        'alg' => 'ES256',
        'use' => 'sig',
    ];

    private const KID = self::JWK['kid'];

    /**
     * @var \MyParcelNL\Sdk\Test\Bootstrap\InMemoryJwksStorage
     */
    private $storage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storage = new InMemoryJwksStorage();
        $this->requests = [];
    }

    public function testFetchesFromTheWellKnownUrlOfTheConnectHostAndStoresTheSet(): void
    {
        $key = $this->provider(self::jwks([self::JWK]))->findKey(self::KID);

        self::assertNotNull($key);
        self::assertSame('ES256', $key->getAlgorithm());
        self::assertCount(1, $this->requests);
        self::assertSame(
            'https://shopify.ecommerce.api.acceptance.myparcel.nl/.well-known/jwks.json',
            $this->requests[0]['url']
        );
        self::assertSame(['keys' => [self::JWK]], $this->storage->row()['jwks']);
        self::assertEqualsWithDelta(time(), $this->storage->row()['fetchedAt'], 2);
    }

    public function testTheKeyVerifiesTheVectorSignature(): void
    {
        $key = $this->provider(self::jwks([self::JWK]))->findKey(self::KID);

        // The test vector's signature over its signature base, as DER for openssl.
        $base = "\"@method\": POST\n"
            . "\"@target-uri\": https://shop.example.com/?route=myparcel/commands\n"
            . "\"content-type\": application/json\n"
            . "\"content-digest\": sha-256=:DZMGsdBhwD5nmPui/dt5dfIYL0V2Z8VHQf2SBuljZM8=:\n"
            . '"@signature-params": ("@method" "@target-uri" "content-type" "content-digest");created=1791806400;expires=1791806460;keyid="-Yh7UvHZxy_W_29MrByY0Wd2XDRbcWFRLkiZKMkTRc0";alg="ecdsa-p256-sha256"';
        $raw = base64_decode('3cKROZe5Wx8l+mjuId67cKMypYxNvkq3oaFs1NRfYrgb2xYa81lEr2xLK/XTcQe0OTdIZqH6bSpIHw4pj0u/FQ==', true);

        self::assertSame(1, openssl_verify(
            $base,
            \MyParcelNL\Sdk\Crypto\EcdsaSignature::signatureToDER($raw),
            $key->getKeyMaterial(),
            OPENSSL_ALGO_SHA256
        ));
    }

    public function testUsesAStoredSetYoungerThanAnHourWithoutARequest(): void
    {
        $this->seed([self::JWK], time() - 3599);

        $key = $this->provider()->findKey(self::KID);

        self::assertNotNull($key);
        self::assertCount(0, $this->requests);
        self::assertSame(0, $this->storage->saveCount());
    }

    public function testFetchesAgainWhenTheStoredSetIsAnHourOld(): void
    {
        $this->seed([], time() - 3600);

        $key = $this->provider(self::jwks([self::JWK]))->findKey(self::KID);

        self::assertNotNull($key);
        self::assertCount(1, $this->requests);
    }

    public function testAFetchTimeInTheFutureCountsAsStale(): void
    {
        // A clock that stepped back, or a tampered row, must not freeze the set forever.
        $this->seed([], time() + 600);

        $key = $this->provider(self::jwks([self::JWK]))->findKey(self::KID);

        self::assertNotNull($key);
        self::assertCount(1, $this->requests);
    }

    public function testDoesNotFollowARedirect(): void
    {
        try {
            $this->provider(new MockResponse('', ['http_code' => 302, 'response_headers' => ['Location' => 'http://elsewhere.test/jwks.json']]), self::jwks([self::JWK]))
                ->findKey(self::KID);
            self::fail('A redirect must make the fetch fail.');
        } catch (CommandCheckUnavailableException) {
            self::assertCount(1, $this->requests);
            self::assertSame(0, $this->requests[0]['options']['max_redirects'] ?? null, 'The fetch must not follow a redirect.');
        }
    }

    public function testWithoutAClientOfYourOwnTheFetchUsesTheTimeoutsOfTheSdk(): void
    {
        // The default client stops a fetch when no data arrives for 10 seconds, or after 60
        // seconds in total, as every client that the SDK creates.
        $provider = new JwksProvider(new ConnectConfig(ConnectPlatform::SHOPIFY, 'an encryption key'), $this->storage);
        $client   = (new \ReflectionProperty($provider, 'http'))->getValue($provider);
        $options  = (new \ReflectionProperty($client, 'defaultOptions'))->getValue($client);

        self::assertSame(10.0, $options['timeout']);
        self::assertSame(60.0, $options['max_duration']);
    }

    public function testAnUnknownKidWithinAMinuteOfTheLastFetchIsNullWithoutARequest(): void
    {
        $this->seed([], time() - 59);

        self::assertNull($this->provider()->findKey(self::KID));
        self::assertCount(0, $this->requests);
    }

    public function testAnUnknownKidAMinuteAfterTheLastFetchFetchesOnceMore(): void
    {
        $this->seed([], time() - 60);

        $key = $this->provider(self::jwks([self::JWK]))->findKey(self::KID);

        self::assertNotNull($key);
        self::assertCount(1, $this->requests);
        self::assertEqualsWithDelta(time(), $this->storage->row()['fetchedAt'], 2);
    }

    public function testAKidThatIsStillUnknownAfterTheRefetchIsNull(): void
    {
        $this->seed([], time() - 60);

        self::assertNull($this->provider(self::jwks([self::JWK]))->findKey('nobody'));
        self::assertCount(1, $this->requests);
    }

    public function testAnUnknownKidRightAfterAStaleFetchDoesNotFetchTwice(): void
    {
        // Stale set, fetched now, kid still unknown: the refetch window of a minute starts at this
        // fetch, so there is no second request in the same call.
        $this->seed([], time() - 7200);

        self::assertNull($this->provider(self::jwks([self::JWK]))->findKey('nobody'));
        self::assertCount(1, $this->requests);
    }

    /**
     * @dataProvider provideKeysThatAreNotEs256OnP256
     */
    public function testAKeyThatIsNotAnEs256KeyOnP256IsNull(array $changes): void
    {
        $this->seed([array_merge(self::JWK, $changes)], time());

        self::assertNull($this->provider()->findKey(self::KID));
    }

    public function provideKeysThatAreNotEs256OnP256(): array
    {
        return [
            'RSA'          => [['kty' => 'RSA']],
            'P-384'        => [['crv' => 'P-384']],
            'ES384'        => [['alg' => 'ES384']],
            'no alg'       => [['alg' => null]],
            'no x'         => [['x' => null]],
        ];
    }

    /**
     * @dataProvider provideFailedFetches
     */
    public function testAFailedFetchIsUnavailableAndStoresNothing(MockResponse $answer): void
    {
        $this->expectException(CommandCheckUnavailableException::class);

        try {
            $this->provider($answer)->findKey(self::KID);
        } finally {
            self::assertNull($this->storage->row());
        }
    }

    public function provideFailedFetches(): array
    {
        return [
            'network'       => [new MockResponse('', ['error' => 'timed out'])],
            '500'           => [new MockResponse('{"error":"server_error"}', ['http_code' => 500])],
            'not JSON'      => [new MockResponse('<html>')],
            'no keys'       => [new MockResponse('{"foo":[]}')],
            'keys not list' => [new MockResponse('{"keys":"x"}')],
            'empty set'     => [new MockResponse('{"keys":[]}')],
            'no EC key'     => [new MockResponse('{"keys":[{"kty":"RSA","kid":"r","alg":"RS256"}]}')],
        ];
    }

    private function provider(MockResponse ...$answers): JwksProvider
    {
        return new JwksProvider(
            (new ConnectConfig(ConnectPlatform::SHOPIFY, 'an encryption key'))->withAcceptance(true),
            $this->storage,
            $this->answering(...$answers)
        );
    }

    private static function jwks(array $keys): MockResponse
    {
        return new JsonMockResponse(['keys' => $keys]);
    }

    private function seed(array $keys, int $fetchedAt): void
    {
        $this->storage->seed(['version' => 1, 'jwks' => ['keys' => $keys], 'fetchedAt' => $fetchedAt]);
    }
}
