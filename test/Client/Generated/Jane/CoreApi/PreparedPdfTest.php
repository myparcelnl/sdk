<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Client\Generated\Jane\CoreApi;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashInternalServerErrorException;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotFoundException;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashPaymentRequiredException;
use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

/**
 * Covers the endpoint of the generated Core API client that downloads a prepared PDF.
 */
final class PreparedPdfTest extends TestCase
{
    use MocksHttpClient;

    private const HASH = '461efc8b5c7e71dbd0c39a25067bda9455b0ca5a';

    public function testGetPdfByHashReturnsThePdf(): void
    {
        $client = CoreApiFactory::make('test-key', httpClient: $this->mockHttpClient('%PDF-1.4 label', 200, 'application/pdf'));

        self::assertSame('%PDF-1.4 label', $client->getPdfByHash(self::HASH));
        self::assertSame('GET', $this->requests[0]['method']);
        self::assertSame('https://api.myparcel.nl/pdfs/' . self::HASH, $this->requests[0]['url']);
    }

    /**
     * The client accepts `application/problem+json` by default, and that format has no error code.
     */
    public function testGetPdfByHashThrowsWhenThePdfIsNotReady(): void
    {
        $body = '{"type":"urn:problem:entry-not-found","title":"Entry not found","status":404,'
            . '"detail":"File not ready yet and/or non-existent","instance":"/pdfs/' . self::HASH . '","request_id":"1"}';

        $exception = $this->notFound($body, 'application/problem+json');

        self::assertSame('application/pdf, application/json, application/problem+json', $this->header('accept'));
        self::assertSame('urn:problem:entry-not-found', $exception->getCommonResponsesProblem()->type);
    }

    public function testGetPdfByHashGivesTheErrorCodeInAJsonResponse(): void
    {
        $body = '{"message":"File not ready yet and/or non-existent","request_id":"1","status_code":404,'
            . '"errors":[{"code":5100,"status":404}]}';

        $exception = $this->notFound($body, 'application/json;charset=utf-8', ['Accept' => 'application/pdf, application/json']);

        self::assertSame('application/pdf, application/json', $this->header('accept'));
        self::assertSame(5100, $exception->getCommonResponsesProblem()->errors[0]->code);
    }

    public function testGetPdfByHashThrowsWhenThePreparationFailed(): void
    {
        $body   = '{"message":"Failed","request_id":"1","status_code":500,"error":[{"code":3505,"status":422,"message":"Bad label"}]}';
        $client = CoreApiFactory::make('test-key', httpClient: $this->mockHttpClient($body, 500));

        try {
            $client->getPdfByHash(self::HASH);
            self::fail('A 500 response must throw.');
        } catch (GetPdfByHashInternalServerErrorException $exception) {
            self::assertSame(3505, $exception->getCommonResponsesProblem()->error[0]->code);
        }
    }

    public function testGetPdfByHashThrowsWhenTheShipmentsAreNotPaid(): void
    {
        $body   = '{"data":{"payment_instructions":{"payment_url":"https://example.com/pay"}},"status":402}';
        $client = CoreApiFactory::make('test-key', httpClient: $this->mockHttpClient($body, 402));

        try {
            $client->getPdfByHash(self::HASH);
            self::fail('A 402 response must throw.');
        } catch (GetPdfByHashPaymentRequiredException $exception) {
            self::assertSame(402, $exception->getResponse()->getStatusCode());
            self::assertSame('https://example.com/pay', $exception->getShipmentResponsesPdfPaymentRequired()->data->paymentInstructions->paymentUrl);
        }
    }

    /**
     * Request a PDF that gives this 404 response, and return the exception.
     *
     * @param array<string, string> $accept
     */
    private function notFound(string $body, string $contentType, array $accept = []): GetPdfByHashNotFoundException
    {
        $client = CoreApiFactory::make('test-key', httpClient: $this->mockHttpClient($body, 404, $contentType));

        try {
            $client->getPdfByHash(self::HASH, accept: $accept);
        } catch (GetPdfByHashNotFoundException $exception) {
            return $exception;
        }

        self::fail('A 404 response must throw.');
    }
}
