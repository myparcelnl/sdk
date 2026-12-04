<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Concerns;

use Exception;
use MyParcelNL\Sdk\Concerns\HasApiKey;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

class HasApiKeyTest extends TestCase
{
    public function testEnsureHasApiKeyThrowsWithoutApiKey(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('API key is missing');

        $this->createApiKeyHolder()->ensureHasApiKey();
    }

    /**
     * @throws \Exception
     */
    public function testEnsureHasApiKeyReturnsApiKey(): void
    {
        $holder = $this->createApiKeyHolder();
        $holder->setApiKey('an_api_key');

        self::assertEquals('an_api_key', $holder->ensureHasApiKey());
    }

    /**
     * @throws \Exception
     */
    public function testGetEncodedApiKey(): void
    {
        $holder = $this->createApiKeyHolder();
        $holder->setApiKey('my_unencoded_api_key');

        self::assertEquals('bXlfdW5lbmNvZGVkX2FwaV9rZXk=', $holder->getEncodedApiKey());
    }

    public function testSetApiKey(): void
    {
        $holder = $this->createApiKeyHolder();
        $holder->setApiKey('my_unencoded_api_key');

        self::assertEquals('my_unencoded_api_key', $holder->getApiKey());
    }

    private function createApiKeyHolder(): object
    {
        return new class {
            use HasApiKey;
        };
    }
}
