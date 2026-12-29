<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\CoreApi;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Client;
use MyParcelNL\Sdk\Client\Jane\JaneClientFactory;
use MyParcelNL\Sdk\Concerns\ResolvesApiKey;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Creates the Jane Core API client that the services use, or that you call yourself.
 *
 * `make()` reads the API key from `API_KEY`, `API_KEY_NL` or `API_KEY_BE` when the caller passes
 * none. `JaneClientFactory` builds the client.
 */
final class CoreApiFactory
{
    use ResolvesApiKey;

    /**
     * The idle timeout of the client in seconds, the same value as `JaneClientFactory::DEFAULT_HTTP_TIMEOUT`.
     */
    public const DEFAULT_HTTP_TIMEOUT = JaneClientFactory::DEFAULT_HTTP_TIMEOUT;

    /**
     * Create a configured Core API client.
     *
     * @param string|null              $apiKey     Optional API key.
     * @param string|null              $host       Optional API host override.
     * @param string|null              $userAgent  Optional custom User-Agent.
     * @param array<string, string>    $headers    Sent on every request, such as `x-dmp-*` API feature flags.
     * @param HttpClientInterface|null $httpClient Sends the requests, with its own options such as a timeout or a proxy.
     */
    public static function make(
        ?string $apiKey = null,
        ?string $host = null,
        ?string $userAgent = null,
        array $headers = [],
        ?HttpClientInterface $httpClient = null
    ): Client {
        return JaneClientFactory::coreApi(self::resolveApiKey($apiKey), $host, $userAgent, $headers, $httpClient);
    }
}
