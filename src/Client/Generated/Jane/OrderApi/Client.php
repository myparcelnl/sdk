<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi;

class Client extends \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Client\Client
{
    /**
     * Add a note to an order.
     *
     * Add an order note. Only possible if the order has `status=OPEN` and the maximum number of 100 notes is not reached.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\AddNotePostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddNoteBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddNoteUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddNoteUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddNoteInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postAddNote(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostAddNote($requestBody, $accept));
    }
    /**
     * Assign orders to an user. Only possible if the order has `status=OPEN`.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\AssignToUserPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAssignToUserBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAssignToUserUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAssignToUserUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAssignToUserInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postAssignToUser(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostAssignToUser($requestBody, $accept));
    }
    /**
     * Cancel orders.
     *
     * Cancel orders. Only possible if the order has `status=OPEN`.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CancelPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCancelBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCancelUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCancelUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCancelInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postCancel(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostCancel($requestBody, $accept));
    }
    /**
     * Create orders.
     *
     * Create orders for a shop. Accepted orders are processed asynchronously.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreate[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreatePostResponse202
     */
    public function postCreate(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostCreate($requestBody, $accept));
    }
    /**
     * Create an order from shippable packages.
     *
     * Create an order with packages that contain shipment properties.
     * @param array[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateFromShippablePackageBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateFromShippablePackageUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateFromShippablePackageUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostCreateFromShippablePackageInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postCreateFromShippablePackage(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostCreateFromShippablePackage($requestBody, $accept));
    }
    /**
     * Add packages to orders
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\AddPackages[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddPackageBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddPackageUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddPackageUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostAddPackageInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postAddPackage(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostAddPackage($requestBody, $accept));
    }
    /**
     * Put shipment intents to orders
     *
     * Put shipment intents on orders
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntents[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PutShipmentIntentsBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PutShipmentIntentsUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PutShipmentIntentsUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PutShipmentIntentsInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function putShipmentIntents(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PutShipmentIntents($requestBody, $accept));
    }
    /**
     * Prepares packages for shipment
     * @param array[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostPreparePackagesForShipmentBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostPreparePackagesForShipmentUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostPreparePackagesForShipmentUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostPreparePackagesForShipmentInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postPreparePackagesForShipment(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostPreparePackagesForShipment($requestBody, $accept));
    }
    /**
     * Unprepares packages for shipment
     *
     * Unprepares packages for shipment. Only possible if the order has `status=OPEN`.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnpreparePackagesForShipmentPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnpreparePackagesForShipmentBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnpreparePackagesForShipmentUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnpreparePackagesForShipmentUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnpreparePackagesForShipmentInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postUnpreparePackagesForShipment(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostUnpreparePackagesForShipment($requestBody, $accept));
    }
    /**
     * Edit a note of an order.
     *
     * Edit order note. Only possible if the order has `status=OPEN`.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\EditNotePostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEditNoteBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEditNoteUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEditNoteUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEditNoteInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postEditNote(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostEditNote($requestBody, $accept));
    }
    /**
     * Import an order after it is discovered from a sales channel.
     *
     * Import a discovered order. Only possible if the order has `status=DISCOVERED`.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ImportPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostImportBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostImportUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostImportUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostImportInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postImport(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostImport($requestBody, $accept));
    }
    /**
     * Query and/or filter orders.
     *
     * Get orders.
     * @param array{
     *    "aggregations"?: array, //The statuses to retrieve counts for.
     *    "filter"?: array, //Filters on the orders. Examples:
     *                      //- `filter[assignedUserId]=me`
     *                      //- `filter[carrier]=POST_NL`
     *                      //- `filter[hasAssignedUser]=true`
     *                      //- `filter[hasNotes]=true`
     *                      //- `filter[orderedAt]=gte 2024-02-04T00:00:00Z`
     *                      //- `filter[price]=lte 10`
     *                      //- `filter[shopId]=555`
     *                      //- `filter[status]=OPEN&filter[status]=CANCELED`
     *    "limit"?: int, //The maximum number of orders to retrieve.
     *    "pageToken"?: string, //The page token to retrieve the next page of orders.
     *    "query"?: string, //The following operators are supported:
     *                      //'+ signifies AND operation'
     *                      //'| signifies OR operation'
     *                      //'- negates a single token'
     *                      //'" wraps a number of tokens to signify a phrase for searching'
     *                      //'* at the end of a term signifies a prefix query'
     *                      //'( and ) signify precedence'
     *                      //'~N after a word signifies edit distance (fuzziness)'
     *                      //'~N after a phrase signifies slop amount'
     *                      //To use one of these characters literally, escape it with a preceding backslash (\\).
     *    "sort"?: array, //When no `query` is provided the default sort is by `orderedAt` descending. When a `query` is provided the default sort is by relevance. Examples:
     *                    //- `sort[orderedAt]=ASC`
     *                    //- `sort[customerReference]=ASC&sort[orderedAt]=DESC&sort[price]=ASC&sort[sourceId]=DESC`
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetOrderBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetOrderUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetOrderInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrdersGetResponse200
     */
    public function getOrder(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\GetOrder($queryParameters, $accept));
    }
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
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipNotFoundException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPackingSlipInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return string|null
     */
    public function getPackingSlip(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\GetPackingSlip($queryParameters, $accept));
    }
    /**
     * Generate a picklist for 1 or more orders.
     *
     * Get picklist. Accepts `application/pdf` to download the picklist as a PDF, or `application/pdf+print` with a `printer-group-id` parameter to send the picklist directly to a printer.
     * @param array{
     *    "orderId": array, //The orderId of the order to include in the picklist. A maximum of 50 orders can be included in the request.
     * } $queryParameters
     * @param array $accept Accept content header application/pdf|application/problem+json|application/json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPicklistBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPicklistUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPicklistNotFoundException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\GetPicklistInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return string|null
     */
    public function getPicklist(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\GetPicklist($queryParameters, $accept));
    }
    /**
     * Remove notes from an order.
     *
     * Remove order notes. Only possible if the order has `status=OPEN`.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\RemoveNotesPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostRemoveNoteBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostRemoveNoteUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostRemoveNoteUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostRemoveNoteInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postRemoveNote(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostRemoveNote($requestBody, $accept));
    }
    /**
     * Post ship packages
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipPackages[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostShipPackageBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostShipPackageUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostShipPackageUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostShipPackageInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postShipPackage(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostShipPackage($requestBody, $accept));
    }
    /**
     * Unassign orders from an user. Only possible if the order has `status=OPEN`
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnassignFromUserPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnassignFromUserBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnassignFromUserUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnassignFromUserUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostUnassignFromUserInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postUnassignFromUser(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostUnassignFromUser($requestBody, $accept));
    }
    /**
     * Evaluate order rules.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\EvaluateRulesPostBodyItem[] $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEvaluateRuleBadRequestException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEvaluateRuleUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEvaluateRuleUnsupportedMediaTypeException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\PostEvaluateRuleInternalServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception\BadResponseException
     *
     * @return array
     */
    public function postEvaluateRule(array $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Endpoint\PostEvaluateRule($requestBody, $accept));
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://order.api.myparcel.nl');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}