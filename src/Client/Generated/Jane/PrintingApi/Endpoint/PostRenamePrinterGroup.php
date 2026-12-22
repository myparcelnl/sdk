<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint;

class PostRenamePrinterGroup extends \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Renames a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostBody $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     */
    public function __construct(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostBody $requestBody, array $accept = [])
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
        return '/rename-printer-group';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostBody) {
            return [['Content-Type' => ['application/json']], \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => ['application/json', 'application/problem+json']];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostResponse200', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                if (is_object($decodedBody)) {
                    switch ($decodedBody->type ?? null) {
                        case 'urn:problem:client':
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupBadRequestException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient', 'json'), $response);
                        case 'urn:problem:invalid-request-syntax':
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupBadRequestException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntax', 'json'), $response);
                    }
                }
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupBadRequestException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient', 'json'), $response);
            } catch (\JsonException $jsonException) {
                throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
            }
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupUnauthorizedException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnauthorizedResponse', 'json'), $response);
        }
        if ($contentType !== null && (415 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupUnsupportedMediaTypeException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsUnsupportedMediaType', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupInternalServerErrorException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInternalServerError', 'json'), $response);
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