<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\Connect;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\ValidationException;
use MyParcelNL\Sdk\Exception\ConnectException;
use MyParcelNL\Sdk\Services\Connect\ConnectService;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

/**
 * What the two connect calls put on the wire, and what the service makes of what comes back.
 */
class ConnectServiceTransportTest extends ConnectServiceTestCase
{
    public function testTheExchangePostsTheCodeAsJsonWithTheProofInItsOwnHeader(): void
    {
        $this->connect();

        $request = $this->request(0);

        self::assertSame('POST', $request['method']);
        self::assertSame(self::HOST . '/connect/token', $request['url']);
        self::assertSame('application/json', $this->header('content-type'));
        self::assertSame(['code' => self::CODE], json_decode($request['options']['body'], true));
        self::assertNotNull($this->header('dpop'));
    }

    public function testNeitherCallSendsAnAuthorizationHeader(): void
    {
        // Holding the key is the credential at both connect endpoints.
        $this->connect();

        self::assertNull($this->header('authorization', 0));

        $this->seedConnectedShop();
        $this->service($this->refreshResponse())->refresh();

        self::assertNull($this->header('authorization', 1));
    }

    public function testTheRefreshPostsNoBody(): void
    {
        $this->seedConnectedShop();

        $this->service($this->refreshResponse())->refresh();

        $request = $this->request(0);

        self::assertSame(self::HOST . '/connect/refresh', $request['url']);
        self::assertNull($this->header('content-type'));
        self::assertSame('', $request['options']['body'] ?? '');
    }

    public function testARepeatedNonceHeaderTakesTheFirstValue(): void
    {
        // getHeaderLine() joins repeated values with ", ", and that string as a nonce would put the
        // flow into a permanent retry loop.
        $this->seedConnectedShop();

        $this->service(self::jsonBody(200, [
            'accessToken'      => $this->jwt(['cnf' => ['jkt' => self::THUMBPRINT]]),
            'tokenType'        => 'DPoP',
            'expiresIn'        => 3600,
            'refreshExpiresIn' => 31536000,
            'scope'            => 'integration',
        ], ['DPoP-Nonce' => ['first', 'second']]))->refresh();

        self::assertSame('first', $this->storage->row('nonces')['dpopNonce']);
    }

    public function testASuccessBodyThatIsNotJsonIsAnHttpFailure(): void
    {
        $this->seedConnectedShop();

        try {
            $this->service(new MockResponse('not json', ['response_headers' => ['Content-Type' => 'application/json']]))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertSame(200, $exception->getStatusCode(), 'it did reach MyParcel');
        }
    }

    public function testAFailureBodyThatIsNotJsonKeepsItsStatus(): void
    {
        // A 415 answers with problem+json, and an HTML error page is not JSON at all.
        $this->seedConnectedShop();

        try {
            $this->service(new MockResponse('<html>no</html>', ['http_code' => 415]))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertSame(415, $exception->getStatusCode());
            self::assertNull($exception->getErrorCode(), 'there was no error member to read');
        }
    }

    public function testAFailureCarriesTheStatusTheBodyAndTheHeaders(): void
    {
        $this->seedConnectedShop();

        try {
            $this->service(self::errorResponse(400, 'use_dpop_nonce'))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertSame(400, $exception->getStatusCode());
            self::assertSame('use_dpop_nonce', $exception->getErrorCode());
            self::assertSame(['error' => 'use_dpop_nonce'], $exception->getResponseBody());
        }
    }

    public function testANetworkFailureKeepsItsCause(): void
    {
        // DNS failure, connection refused, a TLS error and a timeout are the commonest production
        // failures. The HTTP client raises them as a transport exception, without an answer.
        $this->seedConnectedShop();

        try {
            $this->service(new MockResponse('', ['error' => 'Could not resolve host']))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertStringContainsString('Could not resolve host', $exception->getMessage());
            self::assertSame(0, $exception->getStatusCode(), 'nothing came back to report a status for');
            self::assertInstanceOf(TransportExceptionInterface::class, $exception->getPrevious());
        }
    }

    public function testACallbackCodeThatIsNotInTheFormOfTheSpecIsRefusedAndNotSent(): void
    {
        // The generated client checks the code against the pattern of the spec before it sends it.
        $this->seedInstallation();

        $service = $this->service();
        $service->start('My Shop', 'https://shop.example.test');

        try {
            $service->handleCallback([
                'nonce' => $this->storage->row('nonces')['startNonce'],
                'code'  => 'not a code',
                'htm'   => 'POST',
                'htu'   => self::HTU,
            ]);
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertStringContainsString('code', $exception->getMessage());
            self::assertInstanceOf(ValidationException::class, $exception->getPrevious(), 'the violation stays on the chain');
        }

        self::assertSame(0, $this->callCount(), 'nothing went out');
    }

    public function testAFailureCarriesItsHeadersWithLowerCaseNames(): void
    {
        // The HTTP client reports the names of response headers in lower case.
        $this->seedConnectedShop();

        try {
            $this->service(self::errorResponse(401, 'invalid_dpop_proof', ['X-Request-Id' => 'abc']))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertSame(['abc'], $exception->getResponseHeaders()['x-request-id']);
        }
    }

    public function testASuccessBodyThatIsNotAnObjectIsAnHttpFailure(): void
    {
        $this->seedConnectedShop();

        try {
            $this->service(new MockResponse('"a token"', ['response_headers' => ['Content-Type' => 'application/json']]))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertSame(200, $exception->getStatusCode());
        }
    }

    public function testSendsTheSameUserAgentAsTheRestOfTheSdk(): void
    {
        $this->connect();

        $sent = (string) $this->header('user-agent');

        self::assertStringContainsString('MyParcelNL-SDK/', $sent);
        self::assertStringNotContainsString('OpenAPI-Generator', $sent, 'that names the generator, not us');
    }

    public function testARevokedConnectionIsReadWithBufferingOff(): void
    {
        // With `buffer => false` the HTTP client gives the body of an answer only once. The service
        // must read it once, or the failure becomes a transport error and the token stays stored.
        $this->seedConnectedShop();

        try {
            $this->unbufferedService(self::errorResponse(400, 'invalid_grant'))->refresh();
            self::fail('expected a ConnectException');
        } catch (ConnectException $exception) {
            self::assertSame('invalid_grant', $exception->getErrorCode());
        }

        self::assertNull($this->storage->row('token'), 'the token is gone');
    }

    public function testANonceDemandIsReadWithBufferingOff(): void
    {
        $this->seedConnectedShop();

        $this->unbufferedService(self::nonceDemand('use-this'), $this->refreshResponse())->refresh();

        self::assertSame(2, $this->callCount(), 'the call went out once more with the nonce');
    }

    public function testWithoutAClientOfYourOwnTheServiceUsesTheTimeoutsOfTheSdk(): void
    {
        // The default client stops a call when no data arrives for 10 seconds, or after 60
        // seconds in total, as every client that the SDK creates.
        $service = new ConnectService($this->config(), $this->storage);
        $client  = (new \ReflectionProperty($service, 'http'))->getValue($service);
        $options = (new \ReflectionProperty($client, 'defaultOptions'))->getValue($client);

        self::assertSame(10.0, $options['timeout']);
        self::assertSame(60.0, $options['max_duration']);
    }

    public function testAPluginNameGoesInFrontOfTheSdkUserAgent(): void
    {
        // The same setUserAgentForProposition() the other services take, so a MyParcel log line
        // reads the same whichever endpoint it came from.
        $this->seedConnectedShop();

        $service = $this->service($this->refreshResponse());
        $service->setUserAgentForProposition('MyParcelNL-WooCommerce', '5.1.0');
        $service->refresh();

        self::assertStringStartsWith(
            'MyParcelNL-WooCommerce/5.1.0 MyParcelNL-SDK/',
            (string) $this->header('user-agent')
        );
    }

    /**
     * A service whose HTTP client gives the body of an answer only once.
     *
     * @param MockResponse ...$answers The answers, as `answering()` takes them.
     */
    private function unbufferedService(MockResponse ...$answers): ConnectService
    {
        return new ConnectService(
            $this->config(),
            $this->storage,
            $this->answering(...$answers)->withOptions(['buffer' => false])
        );
    }
}
