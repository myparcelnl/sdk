<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi;

class Client extends \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\Client
{
    /**
     * Get the list accessible printer groups.
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\GetPrinterGroupsUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\GetPrinterGroupsInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrinterGroupsGetResponse200
     */
    public function getPrinterGroups(array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\GetPrinterGroups($accept));
    }
    /**
     * Get the list of available printers.
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\GetPrinterUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\GetPrinterInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrintersGetResponse200
     */
    public function getPrinter(array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\GetPrinter($accept));
    }
    /**
     * Get the direct printing account status.
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\GetStatusUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\GetStatusInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\StatusGetResponse200
     */
    public function getStatus(array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\GetStatus($accept));
    }
    /**
     * Allows shop IDs to access a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AllowShopsAccessToPrinterGroupPostBody $requestBody
     * @param array $accept Accept content header application/problem+json|application/json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAllowShopsAccessToPrinterGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return null
     */
    public function postAllowShopsAccessToPrinterGroup(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AllowShopsAccessToPrinterGroupPostBody $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostAllowShopsAccessToPrinterGroup($requestBody, $accept));
    }
    /**
     * Assigns a printer to a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody $requestBody
     * @param array $accept Accept content header application/problem+json|application/json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAssignPrinterToGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAssignPrinterToGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAssignPrinterToGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostAssignPrinterToGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return null
     */
    public function postAssignPrinterToGroup(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostAssignPrinterToGroup($requestBody, $accept));
    }
    /**
     * Creates a new printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\CreatePrinterGroupPostBody $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostCreatePrinterGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostCreatePrinterGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostCreatePrinterGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostCreatePrinterGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\CreatePrinterGroupPostResponse201
     */
    public function postCreatePrinterGroup(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\CreatePrinterGroupPostBody $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostCreatePrinterGroup($requestBody, $accept));
    }
    /**
     * Asynchronously enables the account for direct printing.
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostEnableDirectPrintingUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostEnableDirectPrintingInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\EnableDirectPrintingPostResponse200
     */
    public function postEnableDirectPrinting(array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostEnableDirectPrinting($accept));
    }
    /**
     * Removes a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RemovePrinterGroupPostBody $requestBody
     * @param array $accept Accept content header application/problem+json|application/json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRemovePrinterGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRemovePrinterGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRemovePrinterGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRemovePrinterGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return null
     */
    public function postRemovePrinterGroup(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RemovePrinterGroupPostBody $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostRemovePrinterGroup($requestBody, $accept));
    }
    /**
     * Renames a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostBody $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostRenamePrinterGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostResponse200
     */
    public function postRenamePrinterGroup(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostBody $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostRenamePrinterGroup($requestBody, $accept));
    }
    /**
     * Asynchronously synchronizes the available printer list.
     * @param array $accept Accept content header application/problem+json|application/json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostSyncPrinterBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostSyncPrinterUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostSyncPrinterInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return null
     */
    public function postSyncPrinter(array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostSyncPrinter($accept));
    }
    /**
     * Unassigns a printer from a printer group.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnassignPrinterFromGroupPostBody $requestBody
     * @param array $accept Accept content header application/problem+json|application/json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostUnassignPrinterFromGroupBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostUnassignPrinterFromGroupUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostUnassignPrinterFromGroupUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\PostUnassignPrinterFromGroupInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception\BadResponseException
     *
     * @return null
     */
    public function postUnassignPrinterFromGroup(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnassignPrinterFromGroupPostBody $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Endpoint\PostUnassignPrinterFromGroup($requestBody, $accept));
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://printing.api.myparcel.nl');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}