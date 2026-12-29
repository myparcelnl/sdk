<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\IamApi;

use MyParcelNL\Sdk\Client\Generated\Jane\IamApi\Client;
use MyParcelNL\Sdk\Client\Jane\JaneClientFactory;
use MyParcelNL\Sdk\Concerns\ResolvesApiKey;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Factory for creating the generated IAM API client.
 */
final class IamApiFactory
{
    use ResolvesApiKey;

    /**
     * Idle timeout in seconds of the HTTP client that this factory creates, the same value as
     * JaneClientFactory::DEFAULT_HTTP_TIMEOUT.
     */
    public const DEFAULT_HTTP_TIMEOUT = JaneClientFactory::DEFAULT_HTTP_TIMEOUT;

    /**
     * Create a configured IAM API client.
     *
     * @param string|null              $apiKey     Optional API key. Without one, the factory reads `API_KEY`, `API_KEY_NL` or `API_KEY_BE` from the environment.
     * @param string|null              $host       Optional IAM API host override.
     * @param string|null              $userAgent  Optional custom User-Agent.
     * @param array<string, string>    $headers    Sent on every request.
     * @param HttpClientInterface|null $httpClient Sends the requests, with its own options such as the timeout.
     */
    public static function make(
        ?string $apiKey = null,
        ?string $host = null,
        ?string $userAgent = null,
        array $headers = [],
        ?HttpClientInterface $httpClient = null
    ): Client {
        return JaneClientFactory::iamApi(self::resolveApiKey($apiKey), $host, $userAgent, $headers, $httpClient);
    }
}
