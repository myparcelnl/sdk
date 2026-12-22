<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint;

class PostEnableDirectPrinting extends \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Asynchronously enables the account for direct printing.
     * @param array $accept Accept content header application/json|application/problem+json
     */
    public function __construct(array $accept = [])
    {
        $this->accept = $accept;
    }
    use \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/enable-direct-printing';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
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
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostEnableDirectPrintingUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostEnableDirectPrintingInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\EnableDirectPrintingPostResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\EnableDirectPrintingPostResponse200', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostEnableDirectPrintingUnauthorizedException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnauthorizedResponse', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostEnableDirectPrintingInternalServerErrorException($serializer->deserialize($body, 'MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInternalServerError', 'json'), $response);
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