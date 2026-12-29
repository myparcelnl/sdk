<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\CoreApi;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Client;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Creates the Jane Core API client under the name that the factory has in v11.
 *
 * @deprecated Use {@see CoreApiFactory}, which takes the same arguments.
 */
final class ShipmentApiFactory
{
    public const DEFAULT_HTTP_TIMEOUT = CoreApiFactory::DEFAULT_HTTP_TIMEOUT;

    /**
     * Create a configured Core API client.
     *
     * @param array<string, string> $headers
     */
    public static function make(
        ?string $apiKey = null,
        ?string $host = null,
        ?string $userAgent = null,
        array $headers = [],
        ?HttpClientInterface $httpClient = null
    ): Client {
        return CoreApiFactory::make($apiKey, $host, $userAgent, $headers, $httpClient);
    }
}
