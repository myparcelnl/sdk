<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\Connect;

use Jane\Component\OpenApiRuntime\Client\AuthenticationPlugin;

/**
 * Signs a request of the generated e-commerce client with the key of the connected shop.
 *
 * DPoP (Demonstrating Proof of Possession, RFC 9449) adds a signed proof in the `DPoP` header of a
 * request. The `htu` claim of the proof is the URL of the request, without the query and the
 * fragment.
 *
 * The generated `DpopAuthentication` has an empty `decorate()`: the spec names the `dpop` scheme,
 * but a spec cannot say how to make a proof. This class does that work. It stays for as long as
 * the e-commerce API uses DPoP.
 *
 * Jane calls `decorate()` only for an operation that the spec secures with `dpop`. Jane gives
 * `decorate()` the URI of the operation, such as `/webhook/orders`, without the host. The spec has no
 * `servers` entry, so the SDK factory puts the host before the URI later, with
 * `Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient`. A proof signs the full URL,
 * so this class gets the server URL in its constructor.
 *
 * @internal For the e-commerce client that the SDK builds.
 */
final class DpopAuthentication implements AuthenticationPlugin
{
    /**
     * The security scheme of the e-commerce spec that this class signs.
     */
    public const SCOPE = 'dpop';

    /**
     * @var \MyParcelNL\Sdk\Services\Connect\ConnectService
     */
    private $connect;

    /**
     * @var string
     */
    private $serverUrl;

    /**
     * Keep the service that gives the token and the proof, and the server URL of the client.
     *
     * @param string $serverUrl The URL that the `ServerUrlHttpClient` of the client puts before the
     *                          URI, such as `https://shopify.ecommerce.api.myparcel.nl`. Give both
     *                          the same URL, with a scheme, a host, and a port or a base path when
     *                          the server has one. `ServerUrlHttpClient` drops user info, a query
     *                          and a fragment of the server URL, and this class does not: with one
     *                          of these, the proof does not match the request.
     */
    public function __construct(ConnectService $connect, string $serverUrl)
    {
        $this->connect   = $connect;
        $this->serverUrl = rtrim($serverUrl, '/');
    }

    /**
     * Put the access token and its proof in the headers of one request.
     *
     * @param  string               $method  The HTTP method of the request.
     * @param  string               $url     The URI of the operation, with or without a query.
     * @param  array<string, mixed> $options The Symfony HttpClient options of the request.
     * @throws \MyParcelNL\Sdk\Exception\ConnectException When the shop is not connected.
     */
    public function decorate(string $method, string $url, array &$options): void
    {
        $token = $this->connect->getAccessToken();

        $options['headers']['Authorization'] = 'DPoP ' . $token;
        $options['headers']['DPoP'] = $this->connect->createResourceProof($method, $this->htu($url), $token);
    }

    /**
     * Name the security scheme of the spec that this plugin signs, so that Jane calls it for those
     * operations only.
     */
    public function getScope(): string
    {
        return self::SCOPE;
    }

    /**
     * Make the URL that a proof signs: the server URL and the path, without the query and the
     * fragment (RFC 9449).
     */
    private function htu(string $url): string
    {
        return $this->serverUrl . preg_split('/[?#]/', $url, 2)[0];
    }
}
