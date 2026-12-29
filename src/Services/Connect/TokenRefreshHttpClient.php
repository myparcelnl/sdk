<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\Connect;

use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use Symfony\Component\HttpClient\AsyncDecoratorTrait;
use Symfony\Component\HttpClient\Response\AsyncContext;
use Symfony\Component\HttpClient\Response\AsyncResponse;
use Symfony\Contracts\HttpClient\ChunkInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * Sends a request that the spec secures with `dpop` once more with a fresh token when MyParcel
 * answers 401.
 *
 * DPoP (Demonstrating Proof of Possession, RFC 9449) adds a signed proof in the `DPoP` header of a
 * request. Such a request also carries the token of the shop.
 *
 * `ConnectService::getAccessToken()` refreshes a token that has expired. A 401 here means that
 * MyParcel refused a token that had not expired yet: a clock that runs behind, or a connection
 * that was revoked during the call. One refresh and one more attempt solve the first case.
 *
 * The generated client cannot do this. A Jane `AuthenticationPlugin`, such as
 * `DpopAuthentication`, changes the options of one request, and it cannot send a request again.
 * This class stays for as long as the e-commerce API uses DPoP.
 *
 * Put this client outside the `AuthenticationRegistry` that holds `DpopAuthentication`. The
 * second attempt then goes through the registry again and gets the fresh token and a new proof.
 *
 * When the refresh fails, for example because the connection was revoked, reading the response
 * throws a Symfony `TransportException`. Its previous exception is the `ConnectException`.
 *
 * @internal For the e-commerce client that the SDK builds.
 */
final class TokenRefreshHttpClient implements HttpClientInterface
{
    use AsyncDecoratorTrait;

    /**
     * @var \MyParcelNL\Sdk\Services\Connect\ConnectService
     */
    private $connect;

    /**
     * Wrap the client that sends the request, with the `AuthenticationRegistry` in it.
     */
    public function __construct(HttpClientInterface $client, ConnectService $connect)
    {
        $this->client  = $client;
        $this->connect = $connect;
    }

    /**
     * Send the request. After a 401 on a request that the spec secures with `dpop`, refresh the
     * token and send the request one more time.
     */
    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        if (!$this->hasDpopScope($options) || !$this->canSendAgain($options)) {
            return new AsyncResponse($this->client, $method, $url, $options);
        }

        $passthru = function (ChunkInterface $chunk, AsyncContext $context) use ($method, $url, $options): \Generator {
            if (null !== $chunk->getError() || !$chunk->isFirst() || 401 !== $context->getStatusCode()) {
                yield $chunk;

                return;
            }

            $context->getResponse()->cancel();
            $this->connect->refresh();

            // The first attempt moved the stream position. Send the second attempt from the start.
            if (is_resource($options['body'] ?? null)) {
                rewind($options['body']);
            }

            $context->replaceRequest($method, $url, $options);
            // Stop here: a 401 on the second attempt comes back as it is.
            $context->passthru();
        };

        return new AsyncResponse($this->client, $method, $url, $options, $passthru);
    }

    /**
     * The generated client marks a request with the security schemes of its operation. Only a
     * request with the `dpop` scheme carries the token of the shop, so only for such a request can
     * a fresh token help. The spec has other schemes too, such as `myparcelSignature`.
     *
     * @param array<string, mixed> $options
     */
    private function hasDpopScope(array $options): bool
    {
        // A list of alternatives, each with the scopes that it needs.
        $alternatives = $options['extra'][AuthenticationRegistry::SCOPES_OPTION] ?? [];

        return in_array(DpopAuthentication::SCOPE, array_merge(...$alternatives), true);
    }

    /**
     * A string body, no body or a seekable stream can go out twice. Another body gives
     * the 401 back: a second attempt would send an empty body, and a push without orders looks
     * like a success.
     *
     * @param array<string, mixed> $options
     */
    private function canSendAgain(array $options): bool
    {
        $body = $options['body'] ?? null;

        if (is_resource($body)) {
            return stream_get_meta_data($body)['seekable'];
        }

        return null === $body || is_string($body);
    }
}
