<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Endpoint;

class GetValidate extends \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Validate an address by query parameters.
     *
     * Validate an address.
     * @param array{
     *    "boxNumber"?: string, //Bus number to validate an address with, this is only for Belgian addresses (instead of a houseNumberSuffix)
     *    "city"?: string, //City to validate an address with. For dutch addresses this is not validated.
     *    "countryCode": string, //ISO 3166-1 alpha-2 code to validate an address with.
     *    "houseNumber"?: string, //House number to validate an address with. For dutch addresses this is mandatory.
     *    "houseNumberSuffix"?: string, //House number suffix to validate an address with. For dutch addresses this could be mandatory to identify an apartment.
     *    "postalCode"?: string, //Postal code to validate an address with. The postalCode is only used for validation when the country uses a postal code system, otherwise it is ignored.
     *    "region"?: string, //Region to validate an address with. For dutch addresses this is not validated.
     *    "street"?: string, //Street to validate an address with. For dutch addresses this is not validated.
     *    "validationType"?: string, //When used it only validates the format of the address. Otherwise its existence is also validated.
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/problem+json
     */
    public function __construct(array $queryParameters, array $accept = [])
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
        return '/validate';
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
        $optionsResolver->setDefined(['boxNumber', 'city', 'countryCode', 'houseNumber', 'houseNumberSuffix', 'postalCode', 'region', 'street', 'validationType']);
        $optionsResolver->setRequired(['countryCode']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('boxNumber', ['string']);
        $optionsResolver->addAllowedTypes('city', ['string']);
        $optionsResolver->addAllowedTypes('countryCode', ['string']);
        $optionsResolver->addAllowedTypes('houseNumber', ['string']);
        $optionsResolver->addAllowedTypes('houseNumberSuffix', ['string']);
        $optionsResolver->addAllowedTypes('postalCode', ['string']);
        $optionsResolver->addAllowedTypes('region', ['string']);
        $optionsResolver->addAllowedTypes('street', ['string']);
        $optionsResolver->addAllowedTypes('validationType', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\Validate
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\Validate', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateBadRequestException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInvalidRequestSyntax', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateUnauthorizedException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\UnauthorizedResponse', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/problem+json') !== false)) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateInternalServerErrorException($this->deserializeResponse($serializer, $body, 'MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInternalServerError', 'json'), $response);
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
        return \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\Validate::class;
    }
}