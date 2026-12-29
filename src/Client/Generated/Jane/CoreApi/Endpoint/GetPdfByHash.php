<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Endpoint;

class GetPdfByHash extends \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Client\Endpoint
{
    protected $hash;
    protected $accept;
    /**
     * Get a prepared PDF
     *
     * Download a PDF that the API prepares in the background, such as a PDF with shipment labels.
     *
     * To prepare shipment labels, call `GET /shipment_labels/{ids}` with the `Accept` header
     * `application/vnd.shipment_label_link+json`. The `data.pdf.url` field in that response contains the path of this
     * endpoint with the `hash` filled in, such as `/pdfs/461efc8b5c7e71dbd0c39a25067bda9455b0ca5a`.
     *
     * The response body of this endpoint is the binary content of the PDF file.
     *
     * This endpoint returns `HTTP 404 Not Found` until the PDF is ready. After that, you can download the PDF for one
     * hour. If the preparation fails, this endpoint returns `HTTP 500 Internal Server Error` with the reason in the
     * `error` field. Some failures are not reported and keep returning `HTTP 404 Not Found`, so limit how long you wait.
     *
     * @param string $hash The hash that identifies the PDF. It is the last part of the `url` that you get when you request the PDF.
     * @param array{
     *    "User-Agent"?: string, //To give us insight into where requests come from and API documentation usage, you should send a `User-Agent` header with all your requests. This header should include information about your integration, the CMS/platform and the backend you are using.
     * } $headerParameters
     * @param array $accept Accept content header application/pdf|application/json|application/problem+json
     */
    public function __construct(string $hash, array $headerParameters = [], array $accept = [])
    {
        $this->hash = $hash;
        $this->headerParameters = $headerParameters;
        $this->accept = $accept;
    }
    use \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{hash}'], [rawurlencode($this->hash)], '/pdfs/{hash}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/pdf, application/json, application/problem+json'];
        }
        return $this->accept;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['User-Agent']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('User-Agent', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashPaymentRequiredException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotFoundException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotAcceptableException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashClientErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\BadResponseException
     *
     * @return string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/pdf') !== false)) {
            return $body;
        }
        if ($contentType !== null && (402 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashPaymentRequiredException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfPaymentRequired', 'json'), $response);
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotFoundException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesUserErrorNotFound', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotFoundException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesProblem', 'json'), $response);
            }
        }
        if (406 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotAcceptableException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesUserErrorInvalidAcceptHeader', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashNotAcceptableException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesProblem', 'json'), $response);
            }
        }
        if (500 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashInternalServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfServerError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashInternalServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesProblem', 'json'), $response);
            }
        }
        if ($status >= 400 && $status <= 499) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashClientErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesUserError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashClientErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesProblem', 'json'), $response);
            }
        }
        if ($status >= 500 && $status <= 599) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesSystemError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetPdfByHashServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonResponsesProblem', 'json'), $response);
            }
        }
        throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearer'], ['apiKey'], []];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}