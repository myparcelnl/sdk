<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint;

class GetPackingSlip extends \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Generate packing slips for 1 or more orders.
     *
     * Get packing slips for one or more orders. When packageId is provided, exactly one orderId must be supplied and the packageIds must belong to that order.
     * @param array{
     *    "shipmentLabelsLayout"?: string, //How shipment labels are included alongside the packing slips in the resulting PDF. `INTERLEAVED` outputs each packing slip immediately followed by its shipment label. When the parameter is omitted, no shipment labels are included and only packing slips are rendered.
     *    "orderId": array, //The orderId of the order to include in the packing slips. A maximum of 50 orders can be included in the request. When packageId is provided, exactly one orderId is allowed.
     *    "packageId"?: array, //The packageId of the package to include in the packing slips. The packageIds must belong to the single orderId in the request and a maximum of 20 packageIds can be included.
     * } $queryParameters
     * @param array $accept Accept content header application/pdf|application/problem+json|application/json
     */
    public function __construct(array $queryParameters, array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/packing-slips';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/pdf, application/problem+json, application/json'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['shipmentLabelsLayout', 'orderId', 'packageId']);
        $optionsResolver->setRequired(['orderId']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('shipmentLabelsLayout', ['string']);
        $optionsResolver->addAllowedTypes('orderId', ['array']);
        $optionsResolver->addAllowedTypes('packageId', ['array']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['orderId' => ['style' => 'form', 'explode' => true], 'packageId' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipNotFoundException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return string|null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/pdf') !== false)) {
            return $body;
        }
        if (204 === $status) {
            return null;
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                if (is_object($decodedBody)) {
                    switch ($decodedBody->type ?? null) {
                        case 'urn:problem:client':
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipBadRequestException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClient', 'json'), $response);
                        case 'urn:problem:invalid-request-syntax':
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipBadRequestException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInvalidRequestSyntax', 'json'), $response);
                    }
                }
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipBadRequestException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClient', 'json'), $response);
            } catch (\JsonException $jsonException) {
                throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
            }
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipUnauthorizedException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnauthorizedResponse', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipNotFoundException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsNotFound', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipInternalServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInternalServerError', 'json'), $response);
        }
        throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['apiKey'], ['jwt']];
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