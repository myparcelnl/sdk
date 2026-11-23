<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\Connect;

use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient;
use MyParcelNL\Sdk\Exception\ConnectException;
use MyParcelNL\Sdk\Services\Connect\ConnectService;
use MyParcelNL\Sdk\Services\Connect\DpopAuthentication;
use MyParcelNL\Sdk\Services\Connect\TokenRefreshHttpClient;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * The client sends a request once more after a 401. Two clients are mocked here: the one that it
 * wraps, and the one that ConnectService uses to refresh the token.
 */
final class TokenRefreshHttpClientTest extends ConnectServiceTestCase
{
    private const URI = '/webhook/orders';

    private const RESOURCE = self::HOST . self::URI;

    private const ORDERS = '[{"sourceId":"order-42"}]';

    /**
     * The generated client marks a request of a secured operation in this way.
     */
    private const DPOP_SCOPE = ['extra' => [AuthenticationRegistry::SCOPES_OPTION => ['dpop']]];

    /**
     * What went to the e-commerce host, one entry per attempt.
     *
     * @var array<int, array{method: string, url: string, body: mixed, headers: array<string, string[]>}>
     */
    private $sent = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->sent = [];
        $this->seedConnectedShop();
    }

    public function testASuccessIsPassedStraightBack(): void
    {
        $response = $this->client([self::answer(202, '[{"status":202}]')])
            ->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]);

        self::assertSame('[{"status":202}]', $response->getContent());
        self::assertCount(1, $this->sent);
        self::assertSame(0, $this->callCount(), 'no refresh');
    }

    public function testA401RefreshesTheTokenAndSendsOnceMore(): void
    {
        $response = $this->client([self::answer(401), self::answer(202, '[{"status":202}]')], [$this->refreshResponse()])
            ->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]);

        self::assertSame(202, $response->getStatusCode());
        self::assertCount(2, $this->sent, 'exactly one more attempt');
        self::assertSame(1, $this->callCount(), 'one refresh');
    }

    public function testTheSecondAttemptIsTheSameRequest(): void
    {
        $this->client([self::answer(401), self::answer(202)], [$this->refreshResponse()])
            ->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS])
            ->getStatusCode();

        self::assertSame(self::ORDERS, $this->sent[0]['body']);
        self::assertSame($this->sent[0]['body'], $this->sent[1]['body'], 'the same body, not an empty one');
        self::assertSame('POST', $this->sent[1]['method']);
        self::assertSame(self::RESOURCE, $this->sent[1]['url']);
    }

    public function testASecond401IsNotSentAgain(): void
    {
        $response = $this->client([self::answer(401), self::answer(401)], [$this->refreshResponse()])
            ->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]);

        self::assertSame(401, $response->getStatusCode());
        self::assertCount(2, $this->sent, 'one more attempt, not a loop');
    }

    public function testAFailureThatIsNotA401IsNotSentAgain(): void
    {
        // Only a 401 means that the token was refused. Another failure would go out twice.
        $response = $this->client([self::answer(500)])->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]);

        self::assertSame(500, $response->getStatusCode());
        self::assertCount(1, $this->sent);
        self::assertSame(0, $this->callCount(), 'no refresh');
    }

    public function testA401OnARequestWithoutTheDpopScopeIsNotSentAgain(): void
    {
        // A connect call carries no token, so a fresh token cannot change its answer.
        $response = $this->client([self::answer(401)])
            ->request('POST', self::HOST . '/connect/token', ['body' => '{"code":"a-code"}']);

        self::assertSame(401, $response->getStatusCode());
        self::assertCount(1, $this->sent, 'no second attempt');
        self::assertSame(0, $this->callCount(), 'no refresh');
    }

    public function testA401OnARequestOfAnotherSchemeIsNotSentAgain(): void
    {
        // The spec has other schemes too, such as `myparcelSignature`. Such a request carries no
        // DPoP token, so a fresh token cannot change its answer.
        $response = $this->client([self::answer(401)])
            ->request('POST', self::HOST . '/commands', [
                'body'  => '{}',
                'extra' => [AuthenticationRegistry::SCOPES_OPTION => ['myparcelSignature']],
            ]);

        self::assertSame(401, $response->getStatusCode());
        self::assertCount(1, $this->sent, 'no second attempt');
        self::assertSame(0, $this->callCount(), 'no refresh');
    }

    public function testASeekableStreamIsRewoundAndSentAgain(): void
    {
        // The first attempt reads the stream to the end. Without the rewind the second attempt
        // sends no orders, and a push without orders looks like a success.
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, self::ORDERS);
        rewind($stream);

        $response = $this->client([self::answer(401), self::answer(202)], [$this->refreshResponse()])
            ->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => $stream]);

        self::assertSame(202, $response->getStatusCode());
        self::assertSame(self::ORDERS, $this->sent[0]['body']);
        self::assertSame(self::ORDERS, $this->sent[1]['body'], 'the same body, not an empty one');
    }

    public function testABodyThatCannotGoOutTwiceGivesThe401Back(): void
    {
        $body = (static function (): \Generator {
            yield self::ORDERS;
        })();

        $response = $this->client([self::answer(401)])->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => $body]);

        self::assertSame(401, $response->getStatusCode());
        self::assertCount(1, $this->sent, 'no second attempt');
        self::assertSame(0, $this->callCount(), 'no refresh');
    }

    public function testARequestWithoutABodyIsSentAgain(): void
    {
        $response = $this->client([self::answer(401), self::answer(200)], [$this->refreshResponse()])
            ->request('GET', self::RESOURCE, self::DPOP_SCOPE);

        self::assertSame(200, $response->getStatusCode());
        self::assertCount(2, $this->sent);
    }

    public function testARevokedConnectionThrowsAndDoesNotSendAgain(): void
    {
        // invalid_grant on a refresh means that MyParcel no longer has this connection.
        $response = $this->client([self::answer(401)], [self::errorResponse(400, 'invalid_grant')])
            ->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]);

        try {
            $response->getStatusCode();
            self::fail('The 401 came back although the connection is revoked.');
        } catch (TransportExceptionInterface $exception) {
            $previous = $exception->getPrevious();
            self::assertInstanceOf(ConnectException::class, $previous);
            self::assertSame('invalid_grant', $previous->getErrorCode());
        }

        self::assertCount(1, $this->sent);
    }

    public function testAClientWithOptionsStillSendsOnceMore(): void
    {
        $client = $this->client([self::answer(401), self::answer(200)], [$this->refreshResponse()])
            ->withOptions(['headers' => ['User-Agent' => 'a-plugin/1.0']]);

        $response = $client->request('GET', self::RESOURCE, self::DPOP_SCOPE);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(['User-Agent: a-plugin/1.0'], $this->sent[1]['headers']['user-agent']);
    }

    public function testTheSecondAttemptCarriesAFreshTokenAndANewProof(): void
    {
        $connect = new ConnectService($this->config(), $this->storage, $this->httpAnswering($this->refreshResponse()));
        $client  = $this->clientWithDpop($this->mock([self::answer(401), self::answer(202)]), $connect);

        $client->request('POST', self::URI, self::DPOP_SCOPE + ['body' => self::ORDERS])->getStatusCode();

        self::assertCount(2, $this->sent);
        self::assertNotSame(
            $this->sent[0]['headers']['authorization'],
            $this->sent[1]['headers']['authorization'],
            'the second attempt must carry the refreshed token'
        );
        self::assertNotSame(
            $this->sent[0]['headers']['dpop'],
            $this->sent[1]['headers']['dpop'],
            'the second attempt must carry a new proof: a proof is single use'
        );
    }

    public function testTheRetryWorksWhenTheCallerReadsTheResponsesWithStream(): void
    {
        // Jane reads concurrent calls with stream(). Both requests go out before an answer is read.
        $client    = $this->client([self::answer(401), self::answer(202, '[{"status":202}]'), self::answer(202, '[{"status":202}]')], [$this->refreshResponse()]);
        $responses = [
            $client->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]),
            $client->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]),
        ];

        $content = [];
        foreach ($client->stream($responses) as $response => $chunk) {
            $content[spl_object_id($response)] = ($content[spl_object_id($response)] ?? '') . $chunk->getContent();
        }

        self::assertSame(202, $responses[0]->getStatusCode());
        self::assertSame(202, $responses[1]->getStatusCode());
        self::assertSame(['[{"status":202}]', '[{"status":202}]'], array_values($content));
        self::assertCount(3, $this->sent, 'one more attempt for the 401');
        self::assertSame(1, $this->callCount(), 'one refresh');
    }

    public function testATimeoutChunkGoesToTheCallerAndTheRequestGoesOn(): void
    {
        // A caller that reads with stream() and a timeout gets a timeout chunk and can wait more.
        // The empty string makes the mock give a timeout before the answer.
        $client   = $this->client([new MockResponse(['', '[{"status":202}]'], ['http_code' => 202])]);
        $response = $client->request('POST', self::RESOURCE, self::DPOP_SCOPE + ['body' => self::ORDERS]);

        $timeouts = 0;
        foreach ($client->stream($response, 0.0) as $chunk) {
            $timeouts += (int) $chunk->isTimeout();
        }

        self::assertSame(1, $timeouts, 'the caller saw the timeout');
        self::assertSame('[{"status":202}]', $response->getContent(), 'the request was not cancelled');
        self::assertCount(1, $this->sent);
        self::assertSame(0, $this->callCount(), 'no refresh');
    }

    /**
     * The clients of the e-commerce client together, in the order of Jane. The client that sends a
     * request once more after a 401 is on the outside, so a second attempt goes through the
     * `AuthenticationRegistry` again and gets a fresh token and a new proof.
     */
    private function clientWithDpop(HttpClientInterface $base, ConnectService $connect): HttpClientInterface
    {
        $plugins = [
            new ServerUrlHttpClient(self::HOST),
            new AuthenticationRegistry([new DpopAuthentication($connect, self::HOST)]),
            static fn (HttpClientInterface $client): HttpClientInterface => new TokenRefreshHttpClient($client, $connect),
        ];

        foreach ($plugins as $plugin) {
            $base = $plugin($base);
        }

        return $base;
    }

    /**
     * The client under test, on a mock that answers in order and records what went out.
     *
     * @param \Symfony\Component\HttpClient\Response\MockResponse[] $answers        What the e-commerce host answers.
     * @param \MyParcelNL\Sdk\Test\Bootstrap\Http\Response[]                           $connectAnswers What /connect/refresh answers.
     */
    private function client(array $answers, array $connectAnswers = []): TokenRefreshHttpClient
    {
        return new TokenRefreshHttpClient(
            $this->mock($answers),
            new ConnectService($this->config(), $this->storage, $this->httpAnswering(...$connectAnswers))
        );
    }

    /**
     * A client that answers in order and records what went out.
     *
     * @param \Symfony\Component\HttpClient\Response\MockResponse[] $answers
     */
    private function mock(array $answers): MockHttpClient
    {
        return new MockHttpClient(function (string $method, string $url, array $options) use (&$answers) {
            $this->sent[] = [
                'method'  => $method,
                'url'     => $url,
                'body'    => self::read($options['body'] ?? null),
                'headers' => $options['normalized_headers'] ?? [],
            ];

            return array_shift($answers);
        });
    }

    /**
     * The body as text. Reading a stream moves it to the end, as sending it does.
     *
     * @param  mixed $body
     * @return mixed
     */
    private static function read($body)
    {
        if (is_resource($body)) {
            return stream_get_contents($body);
        }

        if (!$body instanceof \Closure) {
            return $body;
        }

        $text = '';
        while ('' !== $part = $body(16372)) {
            $text .= $part;
        }

        return $text;
    }

    private static function answer(int $status, string $body = '{"message":"Unauthorized"}'): MockResponse
    {
        return new MockResponse($body, ['http_code' => $status]);
    }
}
