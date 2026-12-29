<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi;

class Client extends \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\Client
{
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
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetAddressInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200
     */
    public function getAddress(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Endpoint\GetAddress($queryParameters, $accept));
    }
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
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\GetValidateInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\Validate
     */
    public function getValidate(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Endpoint\GetValidate($queryParameters, $accept));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        if ($applyServerPlugins) {
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://address.api.myparcel.nl');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}