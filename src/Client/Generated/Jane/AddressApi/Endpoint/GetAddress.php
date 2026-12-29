<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Endpoint;

class GetAddress extends \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * List addresses by query parameters.
     *
     * List addresses.
     * @param array{
     *    "countryCode"?: string, //ISO 3166-1 alpha-2 code to search for an address.
     *    "houseNumber"?: string, //House number to search for an address. Can only be used when `countryCode`=`NL`. Otherwise ignored.
     *    "houseNumberSuffix"?: string, //House number suffix to search for an address. Can only be used when `countryCode`=`NL`. Otherwise ignored.
     *    "postalCode"?: string, //Postal code to search for an address. Can only be used when `countryCode`=`NL`. Otherwise ignored.
     *    "query"?: string, //Query string to search for an address. Must be used when `houseNumber` and `postalCode` are not used.
     *    "limit"?: int, //Limit the number of addresses to respond. Can only be used when `countryCode`=`NL`. Otherwise ignored.
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/problem+json
     */
    public function __construct(array $queryParameters = [], array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/addresses';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/problem+json'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['countryCode', 'houseNumber', 'houseNumberSuffix', 'postalCode', 'query', 'limit']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['limit' => 5]);
        $optionsResolver->addAllowedTypes('countryCode', ['string']);
        $optionsResolver->addAllowedTypes('houseNumber', ['string']);
        $optionsResolver->addAllowedTypes('houseNumberSuffix', ['string']);
        $optionsResolver->addAllowedTypes('postalCode', ['string']);
        $optionsResolver->addAllowedTypes('query', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressBadRequestException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInvalidRequestSyntax', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressUnauthorizedException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\UnauthorizedResponse', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressInternalServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInternalServerError', 'json'), $response);
        }
        throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\BadResponseException($status, $body, $response);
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
        return \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200::class;
    }
}