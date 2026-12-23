<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint;

class PostAllowShopsAccessToPrinterGroup extends \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Allows shop IDs to access a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AllowShopsAccessToPrinterGroupPostBody $requestBody
     * @param array $accept Accept content header application/problem+json|application/json
     */
    public function __construct(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AllowShopsAccessToPrinterGroupPostBody $requestBody, array $accept = [])
    {
        $this->body = $requestBody;
        $this->accept = $accept;
    }
    use \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/allow-shops-access-to-printer-group';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AllowShopsAccessToPrinterGroupPostBody) {
            return [['Content-Type' => ['application/json']], \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => ['application/problem+json', 'application/json']];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (204 === $status) {
            return null;
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                if (is_object($decodedBody)) {
                    switch ($decodedBody->type ?? null) {
                        case 'urn:problem:client':
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupBadRequestException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient', 'json'), $response);
                        case 'urn:problem:invalid-request-syntax':
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupBadRequestException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntax', 'json'), $response);
                    }
                }
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupBadRequestException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient', 'json'), $response);
            } catch (\JsonException $jsonException) {
                throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
            }
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupUnauthorizedException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnauthorizedResponse', 'json'), $response);
        }
        if ($contentType !== null && (415 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupUnsupportedMediaTypeException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsUnsupportedMediaType', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupInternalServerErrorException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInternalServerError', 'json'), $response);
        }
        throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return ['jwt'];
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