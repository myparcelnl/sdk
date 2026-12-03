<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Bootstrap;

use OutOfBoundsException;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Records the requests that a Jane client sends to a mock HTTP client, and reads their headers.
 */
trait MocksHttpClient
{
    /**
     * @var array<int, array{method: string, url: string, options: array<string, mixed>}> The requests, in the order they were sent.
     */
    protected array $requests = [];

    /**
     * Create a client that records each request and answers every one with the same response.
     */
    protected function mockHttpClient(string $body = '{}', int $status = 200, string $contentType = 'application/json'): MockHttpClient
    {
        return new MockHttpClient(function (string $method, string $url, array $options) use ($body, $status, $contentType): MockResponse {
            $this->requests[] = ['method' => $method, 'url' => $url, 'options' => $options];

            return new MockResponse($body, ['http_code' => $status, 'response_headers' => ['content-type' => $contentType]]);
        });
    }

    /**
     * Create a client that answers with these responses, in order, and records each request.
     *
     * A callable gives its response while the request is under way. For a failure before a
     * response arrives, queue `new MockResponse('', ['error' => '...'])`: the code gets the
     * failure when it reads the response, as from a real client.
     *
     * @param MockResponse|callable(): MockResponse ...$responses
     */
    protected function answering(MockResponse|callable ...$responses): MockHttpClient
    {
        return new MockHttpClient(function (string $method, string $url, array $options) use (&$responses): MockResponse {
            $this->requests[] = ['method' => $method, 'url' => $url, 'options' => $options];

            $response = array_shift($responses) ?? throw new OutOfBoundsException(sprintf('No response left for %s %s', $method, $url));

            return $response instanceof MockResponse ? $response : $response();
        });
    }

    /**
     * Read a header of a recorded request, by its lowercase name. The value comes without the name,
     * or null when the request did not send the header.
     *
     * @param int $index The request, counted from 0 in the order they were sent.
     */
    protected function header(string $name, int $index = 0): ?string
    {
        $line = $this->requests[$index]['options']['normalized_headers'][$name][0] ?? null;

        return null === $line ? null : substr($line, strlen($name) + 2);
    }
}
