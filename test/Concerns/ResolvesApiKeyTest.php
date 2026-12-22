<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Concerns;

use InvalidArgumentException;
use MyParcelNL\Sdk\Services\IamApi\IamApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

final class ResolvesApiKeyTest extends TestCase
{
    use MocksHttpClient;

    private const VARIABLES = ['API_KEY', 'API_KEY_NL', 'API_KEY_BE'];

    /**
     * @var array<string, string|false> The values from before the test.
     */
    private array $environment = [];

    protected function setUp(): void
    {
        parent::setUp();

        foreach (self::VARIABLES as $name) {
            $this->environment[$name] = getenv($name);
            putenv($name);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->environment as $name => $value) {
            putenv(false === $value ? $name : "$name=$value");
        }

        parent::tearDown();
    }

    /**
     * @dataProvider provideEnvironments
     *
     * @param array<string, string> $environment
     * @param string[]              $expectedDeprecations
     */
    public function testReadsTheApiKeyAndWarnsForALegacyVariable(array $environment, string $expectedKey, array $expectedDeprecations): void
    {
        foreach ($environment as $name => $value) {
            putenv("$name=$value");
        }

        $deprecations = [];
        set_error_handler(static function (int $level, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, E_USER_DEPRECATED);

        try {
            IamApiFactory::make(httpClient: $this->mockHttpClient())->getWhoami();
        } finally {
            restore_error_handler();
        }

        self::assertSame('Bearer ' . base64_encode($expectedKey), $this->header('authorization'));
        self::assertSame($expectedDeprecations, $deprecations);
    }

    /**
     * @return array<string, array{array<string, string>, string, string[]}>
     */
    public static function provideEnvironments(): array
    {
        return [
            'API_KEY'                => [['API_KEY' => 'key'], 'key', []],
            'API_KEY_NL'             => [['API_KEY_NL' => 'nl-key'], 'nl-key', ['The environment variable API_KEY_NL is deprecated. Use API_KEY.']],
            'API_KEY_BE'             => [['API_KEY_BE' => 'be-key'], 'be-key', ['The environment variable API_KEY_BE is deprecated. Use API_KEY.']],
            'API_KEY and API_KEY_NL' => [['API_KEY' => 'key', 'API_KEY_NL' => 'nl-key'], 'key', []],
            'both legacy variables'  => [['API_KEY_NL' => 'nl-key', 'API_KEY_BE' => 'be-key'], 'nl-key', ['The environment variable API_KEY_NL is deprecated. Use API_KEY.']],
        ];
    }

    public function testThrowsWhenThereIsNoApiKey(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('API key cannot be empty');

        IamApiFactory::make('');
    }
}
