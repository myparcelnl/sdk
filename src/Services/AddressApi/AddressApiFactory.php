<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\AddressApi;

use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Client;
use MyParcelNL\Sdk\Client\Jane\JaneClientFactory;
use MyParcelNL\Sdk\Concerns\ResolvesApiKey;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Creates the generated address API client. Use its `getAddress()` to search addresses, and its
 * `getValidate()` to validate an address.
 */
final class AddressApiFactory
{
    use ResolvesApiKey;

    /**
     * Create a configured address API client.
     *
     * @param string|null              $apiKey     Optional API key. Without one, the factory reads the `API_KEY` environment variable.
     * @param string|null              $host       Optional address API host override.
     * @param string|null              $userAgent  Optional custom User-Agent.
     * @param array<string, string>    $headers    Sent on every request.
     * @param HttpClientInterface|null $httpClient Sends the requests, with its own options such as the timeout.
     *
     * @throws \InvalidArgumentException When there is no API key.
     */
    public static function make(
        ?string $apiKey = null,
        ?string $host = null,
        ?string $userAgent = null,
        array $headers = [],
        ?HttpClientInterface $httpClient = null
    ): Client {
        return JaneClientFactory::addressApi(self::resolveApiKey($apiKey), $host, $userAgent, $headers, $httpClient);
    }
}
