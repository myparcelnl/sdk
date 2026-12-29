<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Concerns;

use InvalidArgumentException;

/**
 * Finds the API key for an API factory.
 *
 * @internal
 */
trait ResolvesApiKey
{
    /**
     * Resolve the API key from the argument, or else from the `API_KEY` environment variable. The
     * legacy variables `API_KEY_NL` and `API_KEY_BE` come last.
     *
     * @throws \InvalidArgumentException When there is no API key.
     */
    private static function resolveApiKey(?string $apiKey): string
    {
        if (null !== $apiKey && '' !== $apiKey) {
            return $apiKey;
        }

        $apiKey = getenv('API_KEY');
        if ($apiKey && '' !== $apiKey) {
            return $apiKey;
        }

        $legacyKey = getenv('API_KEY_NL') ?: getenv('API_KEY_BE');
        if ($legacyKey && '' !== $legacyKey) {
            return $legacyKey;
        }

        throw new InvalidArgumentException('API key cannot be empty');
    }
}
