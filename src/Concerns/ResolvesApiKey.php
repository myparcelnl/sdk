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
     * legacy variables `API_KEY_NL` and `API_KEY_BE` come last, and trigger a deprecation warning.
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

        foreach (['API_KEY_NL', 'API_KEY_BE'] as $legacyName) {
            $legacyKey = getenv($legacyName);
            if ($legacyKey) {
                trigger_error(sprintf('The environment variable %s is deprecated. Use API_KEY.', $legacyName), E_USER_DEPRECATED);

                return $legacyKey;
            }
        }

        throw new InvalidArgumentException('API key cannot be empty');
    }
}
