<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\CoreApi;

use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;
use MyParcelNL\Sdk\Services\CoreApi\ShipmentApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

final class ShipmentApiFactoryTest extends TestCase
{
    use MocksHttpClient;

    public function testMakePassesEveryArgumentToTheCoreApiFactory(): void
    {
        ShipmentApiFactory::make(
            'test-key',
            'https://api.example.com',
            'MyApp/1.0',
            ['x-dmp-no-tracking' => 'true'],
            $this->mockHttpClient('', 204)
        )->deleteShipments(ids: '1');

        self::assertSame('https://api.example.com/shipments/1', $this->requests[0]['url']);
        self::assertSame('Bearer ' . base64_encode('test-key'), $this->header('authorization'));
        self::assertSame('MyApp/1.0', $this->header('user-agent'));
        self::assertSame('true', $this->header('x-dmp-no-tracking'));
    }

    public function testKeepsTheTimeoutConstant(): void
    {
        self::assertSame(CoreApiFactory::DEFAULT_HTTP_TIMEOUT, ShipmentApiFactory::DEFAULT_HTTP_TIMEOUT);
    }
}
