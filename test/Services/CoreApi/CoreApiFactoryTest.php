<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\CoreApi;

use InvalidArgumentException;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Client;
use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

class CoreApiFactoryTest extends TestCase
{
    use MocksHttpClient;

    public function testMakeReturnsTheJaneClient(): void
    {
        $this->assertInstanceOf(Client::class, CoreApiFactory::make('test-key'));
    }

    public function testMakeThrowsWhenApiKeyIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);

        CoreApiFactory::make('');
    }

    public function testMakeSendsTheKeyHostUserAgentAndHeaders(): void
    {
        CoreApiFactory::make(
            'test-key',
            'https://api.example.com',
            'MyApp/1.0',
            ['x-dmp-no-tracking' => 'true'],
            $this->mockHttpClient('', 204)
        )->deleteShipments(ids: '1');

        $this->assertSame('https://api.example.com/shipments/1', $this->requests[0]['url']);
        $this->assertSame('Bearer ' . base64_encode('test-key'), $this->header('authorization'));
        $this->assertSame('MyApp/1.0', $this->header('user-agent'));
        $this->assertSame('true', $this->header('x-dmp-no-tracking'));
    }

    public function testMakeWithoutHeadersSendsNoFeatureFlags(): void
    {
        CoreApiFactory::make('test-key', null, null, [], $this->mockHttpClient('', 204))->deleteShipments(ids: '1');

        $this->assertSame('https://api.myparcel.nl/shipments/1', $this->requests[0]['url']);
        $this->assertNull($this->header('x-dmp-no-tracking'));
    }

    public function testMakeReadsTheApiKeyFromTheEnvironment(): void
    {
        $previous = getenv('API_KEY');
        putenv('API_KEY=env-key');

        try {
            CoreApiFactory::make(null, null, null, [], $this->mockHttpClient('', 204))->deleteShipments(ids: '1');
        } finally {
            putenv(false === $previous ? 'API_KEY' : 'API_KEY=' . $previous);
        }

        $this->assertSame('Bearer ' . base64_encode('env-key'), $this->header('authorization'));
    }

    public function testDefaultHttpTimeoutConstant(): void
    {
        $this->assertSame(10, CoreApiFactory::DEFAULT_HTTP_TIMEOUT);
    }
}
