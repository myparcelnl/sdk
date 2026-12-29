# Upgrade instructions

## Upgrading to v12

v12 requires PHP 8.3 or higher, up from 7.4 in v11. Please ensure your hosting environment meets this requirement.
PHP 8.2 and lower are already no longer officially supported by PHP itself.

The PHP upgrade brings along some additional breaking changes to the SDK itself. Those will be documented below.

### The Jane clients

v12 generates the clients of the Core API, the private Core API, the IAM API, the address API, the Direct Printing API, the Order API and the e-commerce API with [Jane](https://github.com/janephp/janephp) instead of OpenAPI Generator. The clients send their requests with the Symfony HTTP client. The SDK no longer requires `guzzlehttp/guzzle`, `psr/http-client` and `psr/http-message`: when your own code uses one of them, require it in your own `composer.json`. The rules in this table hold for every service, factory and model on a Jane client. The sections after it name only what differs from these rules.

These services run on the Jane Core API client:

- `ShipmentQueryService`
- `ShipmentDeleteService`
- `ShipmentTrackTraceService`
- `ShipmentCreateService`
- `ShipmentPrintService`
- `ShipmentLabelsService`
- `ReturnShipmentService`
- `CapabilitiesService`
- `CarrierContractDefinitionsService`
- `WebhookService`

`ApiKeyService` runs on the Jane IAM client, and `CapabilitiesService` sends its requests through `HttpCapabilitiesClient`. The rows about the constructor, the User-Agent and the API key do not hold for these two services: see their rows in the Services table.

`EcommerceApiFactory` and `ConnectService` work with MyParcel Connect, which gives a shop a token in place of an API key. The rows about the API key do not hold for these two classes: see their rows in the Services table and [Order push](#order-push).

In this file, a class name that starts with `Jane\CoreApi`, `Jane\IamApi`, `Jane\EcommerceApi` or `Jane\PrintingApi` is in `MyParcelNL\Sdk\Client\Generated\Jane`. A name that starts with `CoreApi`, `IamApi` or `EcommerceApi` is the v11 class in `MyParcelNL\Sdk\Client\Generated`, which v12 removes. `Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException` is a class of the Jane runtime, and `UnexpectedValueException` is the PHP class.

| Subject | v11 | v12 |
|---------|-----|-----|
| The client of a service or a factory | An OpenAPI Generator client: `CoreApi\Api\ShipmentApi`, `CoreApi\Api\WebhookApi`, `IamApi\Api\DefaultApi` or `EcommerceApi\Api\DefaultApi` | A `Jane\CoreApi\Client`, a `Jane\IamApi\Client` or a `Jane\EcommerceApi\Client`. `CoreApiFactory::make()` returns a `Jane\CoreApi\Client`, `IamApiFactory::make()` returns a `Jane\IamApi\Client`, and `EcommerceApiFactory::make()` returns a `Jane\EcommerceApi\Client`. A service takes the API key, the client and the host, in this order: the client argument keeps its position, and only its type changes. The Services table names the classes that took other arguments |
| A model that a service returns | A model with getters and setters, such as `$shipment->getBarcode()` and `$shipment->getRecipient()->getPostalCode()` | The Jane model of the same schema, with public camelCase properties: `$shipment->barcode` and `$shipment->recipient->postalCode`. A Jane model has no setters, array access such as `$shipment['barcode']`, `__toString()`, `valid()` or `listInvalidProperties()` |
| A field that the API did not send | The getter returns `null` | The property is not initialized, and reading it throws an `Error`: read it with `??` or `isset()`, such as `$shipment->recipient->street ?? null`. A few properties have a default, such as `delayed`, which is `false` |
| A `null` from the API for a field that the spec does not allow as `null`, such as `barcode` | The getter returns `null` | The service call throws a PHP `TypeError` and returns no results. A `TypeError` is an `Error`, not an `Exception`, so `catch (\Exception $e)` does not catch it: catch `\Throwable` |
| An enum | A class with constants, such as `RefTypesCarrier::POSTNL`. A getter returns the raw value, such as `1` | A PHP enum: use the case, such as `RefTypesCarrier::Postnl`. A property holds the case, or the raw value for a value that the SDK does not know: compare with the case, or read `->value` |
| A flag of the shipment options, such as `signature`, and `hidden` of a shipment that `ShipmentQueryService` returns | `0` or `1` | The enum case `RefTypesIntBoolean::True` or `RefTypesIntBoolean::False`. A property that you set also takes the int `1` or `0`. A case is an object, so `if ($shipment->hidden)` is always true: compare with the case, or read `->value`. `hidden` of a shipment that you create has its own enum: `ShipmentPostShipmentsRequestV11DataShipmentsItemHidden::Value1` or `Value0`, or the int |
| A model as JSON | `json_encode()` and `(string)` give the API field names | `json_encode()` gives the camelCase property names. `CoreApiModels::toArray($model)` gives an array with the API field names, such as `postal_code`: use `json_encode(CoreApiModels::toArray($model))`. It leaves out most fields that the API did not send or sent as `null`. A field with a default, such as `delayed`, is in the array. `CoreApiModels` takes a model of the Core API only. It does not support a model of another client, such as a `Jane\EcommerceApi\Model\Order`, and can throw a Symfony `NotNormalizableValueException` for it |
| A request that does not match the spec | The API rejects it | The generated client checks the request before it sends it. It throws the `Runtime\Normalizer\ValidationException` of its own namespace, such as `Jane\CoreApi\Runtime\Normalizer\ValidationException` or `Jane\EcommerceApi\Runtime\Normalizer\ValidationException`, and no request goes out. `getViolationList()` lists each field and the problem. The API still checks the request too |
| A request body that cannot be encoded as JSON, such as invalid UTF-8 in a name | A `JsonException` | A Symfony `NotEncodableValueException` or the `ValidationException` of the client, and no request goes out |
| An error response of the Core API | A `CoreApi\ApiException`, with the HTTP status as `getCode()` | An exception that implements `Jane\CoreApi\Exception\ApiException`, such as `PostShipmentsClientErrorException`. Read the HTTP status with `getResponse()->getStatusCode()`, not with `getCode()`: `getCode()` is `0` for the exception of a status range, such as `PostShipmentsClientErrorException`, and the status for the exception of one status, such as `PostShipmentsUnprocessableEntityException`. Read the body with `getResponse()->getContent(false)` where you called `getResponseBody()` |
| The body of an error response of the Core API | Most requests send only `application/json` in `Accept`, and an error comes as `{"message": …, "request_id": …, "errors": […]}` | The generated endpoints send `application/json` and `application/problem+json` in `Accept`. A generated exception holds the model of the content type that the API answers with. For `application/json`, `GetShipmentsClientErrorException::getCommonResponsesProblem()` returns a `Jane\CoreApi\Model\CommonResponsesUserError`, and `GetShipmentsServerErrorException::getCommonResponsesProblem()` returns a `Jane\CoreApi\Model\CommonResponsesSystemError`. Both models have `->message` and `->statusCode`. For `application/problem+json`, both methods return a `Jane\CoreApi\Model\CommonResponsesProblem` with `->detail` and `->status`. The models differ per exception: the PHP return type of the method names them. Check which one you got with `instanceof`. The label requests of `ShipmentLabelsService` send only their own `Accept` value |
| A response with a status that the spec does not list for the request, or with a content type that is not JSON | No exception for a 2xx response | The `Exception\BadResponseException` of the client, such as `Jane\CoreApi\Exception\BadResponseException` or `Jane\EcommerceApi\Exception\BadResponseException`, which is an `ApiException` of the same client. This includes a 2xx response, such as a 201 for `WebhookService::subscribe()` or a 200 for `unsubscribe()`, and an error page of a proxy, such as a 502 with HTML |
| A response with a JSON content type and a body that is not valid JSON | The `ApiException` of the client, such as `CoreApi\ApiException`, or a `JsonException` in `ReturnShipmentService` | A `Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException`, which is not an `ApiException`: catch it too. Valid JSON with a string or a number where the spec has an object throws a Symfony `NotNormalizableValueException` |
| A connection error or a timeout | A `CoreApi\ApiException`, or an `EcommerceApi\ApiException` for the e-commerce client. `ShipmentLabelsService`, `ShipmentPrintService` and `ReturnShipmentService` throw the PSR-18 `ClientExceptionInterface` of their HTTP client | A Symfony `TransportExceptionInterface` |
| The timeout | The client stops a request after 10 seconds in total | Every HTTP client that the SDK creates stops a request when no data arrives for 10 seconds, or after 60 seconds in total. A slow but steady download, such as a large label PDF, now completes when it takes less than 60 seconds. An HTTP client that you pass keeps its own timeouts |
| The User-Agent of a Core API service | A service sends its User-Agent with every request, also with a client that you pass | A service sends its own User-Agent only with the client that it creates itself, with the value at the first request: call `setUserAgentForProposition()` before the first request. A client that you pass keeps its own User-Agent, and `setUserAgent()` and `setUserAgentForProposition()` on the service have no effect on it: give that client its User-Agent in the factory that creates it, such as `CoreApiFactory::make()`. `ShipmentCreateService` and `ShipmentPrintService` also send the User-Agent of the service as `user_agent` in the request body, with every client |
| The API key of a Core API service | The API key is required. For an empty API key, the constructor of a service throws an `InvalidArgumentException` | The API key is optional, except in `ShipmentTrackTraceService`, where it is still required. A service creates its client on the first request. So when there is no API key, also not in the environment, the first request throws the `InvalidArgumentException`, not the constructor |
| The API key from the environment | Without an API key, a factory reads the environment variable `API_KEY`, `API_KEY_NL` or `API_KEY_BE` | If no API key is passed, every factory and service with an optional API key reads the environment variable `API_KEY`. `API_KEY_NL` and `API_KEY_BE` are deprecated. They are applied only if the argument and `API_KEY` are not set. |

### Services

This table names what differs from the rules above, per class.

| Class | v11 | v12 |
|-------|-----|-----|
| `ApiKeyService`        | `getPrincipal()` returns an `IamApi\Model\Principal` with getters, such as `getShopIds()` | `getPrincipal()` returns a `Jane\IamApi\Model\PrincipalShop` or `PrincipalUser` with public properties, such as `$principal->shopIds`. `type` is the enum case `PrincipalShopType::Shop` or `PrincipalUserType::User`. `role` and `platform` are enums, or the raw string for a value that the SDK does not know. `features` and `fulfilmentPlatforms` hold `Jane\IamApi\Model\Feature` and `FulfilmentPlatform` enum cases, or the raw string for a value that the SDK does not know: compare with `Feature::OrderManagement`, or read `->value`. They are optional: read them with `$principal->features ?? []`, because a Jane model does not initialize a field that IAM leaves out. `impersonator` is the string that IAM sends, or `null`, where `getImpersonator()` returned an empty `IamApi\Model\PrincipalType` |
| `ApiKeyService`        | `getPrincipal()` throws an `IamApi\ApiException` for every error, also for a network error. `isValid()` returns `false` for a 401 and throws the `ApiException` for every other error | `getPrincipal()` throws a `Jane\IamApi\Exception\ServerException` for a 500 with an `application/problem+json` body, a `Jane\IamApi\Exception\ClientException` for another error status or for a 200 without a JSON content type, a Symfony `TransportExceptionInterface` for a network error or a timeout, and a `Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException` for a 200 with a JSON content type and a body that is not valid JSON. `isValid()` returns `false` for a 401 and throws the others, also for a 200 without a JSON content type, where v11 returned `true` when the body was valid JSON. A 401 with `application/json`, or a 500 with `application/problem+json`, and a body that is not valid JSON also throws a `MalformedJsonException`, in both methods. Every `Jane\IamApi` exception for an error response has the HTTP status as `getCode()`: read the body with `getResponse()->getContent(false)` where you called `getResponseBody()`. For a principal type that the SDK does not know, `getPrincipal()` throws an `UnexpectedValueException`, and `isValid()` returns `true`, because the 200 proves the key |
| `IamApiFactory`        | `make()` returns an `IamApi\Api\DefaultApi` | `make()` returns a `Jane\IamApi\Client`. Its `getWhoami()` returns a `Jane\IamApi\Model\PrincipalShop` or `PrincipalUser`, or the decoded JSON for a principal type that the SDK does not know |
| `ShipmentApiFactory`   | `make()` returns a `CoreApi\Api\ShipmentApi` | `make()` returns a `Jane\CoreApi\Client`, which has the methods for all endpoints of the Core API and not the methods of `ShipmentApi`. The class is deprecated: use `CoreApiFactory` in the same namespace, with the same arguments |
| `EcommerceApiFactory`  | `make()` returns an `EcommerceApi\Api\DefaultApi` on a Guzzle client, with `webhookOrdersPost()`, `webhookProductsPost()` and an `...Async()`, `...WithHttpInfo()` and `...AsyncWithHttpInfo()` version of each | `make()` returns a `Jane\EcommerceApi\Client` on a Symfony HTTP client, and takes an `HttpClientInterface` as its fourth argument. Call `postWebhookOrder()` and `postWebhookProduct()`. The other versions have no replacement. When MyParcel does not accept the request, it throws a generated exception from `Jane\EcommerceApi\Exception`, such as `PostWebhookOrderBadRequestException`. An HTTP client that you pass keeps its timeouts and its other options, but `make()` sets its User-Agent and stops it from following a redirect. See [Order push](#order-push) |
| `ConnectService`       | The third argument of the constructor is a Guzzle `ClientInterface` | It is a Symfony `HttpClientInterface`. For a proxy, a CA bundle or a timeout, pass a client from `Symfony\Component\HttpClient\HttpClient::create()`. `handleCallback()` throws a `ConnectException`, and does not call MyParcel, for a code that does not have the form of the spec: 43 characters from `A-Z`, `a-z`, `0-9`, `_` and `-`. |
| `ConnectException`     | `getResponseHeaders()` gives the header names as MyParcel sent them, such as `DPoP-Nonce` | It gives the names in lower case, such as `dpop-nonce` |
| `ConnectTokenResponse` | `fromExchange()` and `fromRefresh()` take an `EcommerceApi\Model\ConnectTokenPost200Response` or `ConnectRefreshPost200Response` | They take the decoded body of the answer as an array. They throw a `ConnectException` for a body that does not match the spec |
| `ApiMapperService`     | `allRows()` and `allDomains()` key a row by the constant name of the openapi-generator enum, such as `DHL_FOR_YOU` | They key a row by the case name of the Jane enum, such as `DhlForYou`. The values of a row do not change |
| `ShipmentOptionMapper` | `v2PropertyFromName()` returns the property name of the openapi-generator model, such as `requires_signature` | It returns the property name of the Jane model, such as `requiresSignature`. A snake_case name, such as `requires_signature`, is still accepted as input |
| `ShipmentOptionMapper` | `v1NameFromV2Property()` takes the property of the openapi-generator model, such as `requires_signature`, or the v2 JSON name | It takes the property of the Jane model, such as `requiresSignature`. A snake_case name, such as `requires_signature`, is still accepted for an option that the capabilities request can send |
| `SupportedCapabilitiesFilter` | `filter()` takes the openapi-generator models. The checks take a string | `filter()` takes the Jane models, such as the items of `$response->results`. The checks also take an enum case |
| `ShipmentQueryService` | `query()` ignores a key it does not know, leaves out a filter with the value `false`, and sends an array as `status=1&status=2` | `query()` throws an `InvalidArgumentException` for a key it does not know, or for a type that the spec does not allow, such as `'page' => '2'`: pass `2`. It sends `false` as `0`. `carrier_id`, `package_type`, `shipment_type`, `shop_id` and `status` take a list of integers, which goes as the `;`-separated string that the spec documents, such as `status=1;2`. An empty list leaves the filter out. Another array throws an `InvalidArgumentException`, such as a list of barcodes. For a list of shipment ids, use `findMany()` |
| `ShipmentPrintService`, `ShipmentLabelsService` and `ReturnShipmentService` | The third constructor argument is a PSR-18 HTTP client, and the fourth is the host | The third argument is the host. PHP ignores a fourth argument, so a v11 call with the host as the fourth argument sends to the default host without an error: move the host to the third argument. To use your own HTTP client, pass a client that was built with it |
| `ShipmentCreateService` and `ShipmentPrintService` | More than 100 shipments throw an `InvalidArgumentException`. `ShipmentPrintService` throws an `InvalidArgumentException` for an error response | More than 100 shipments throw the `ValidationException` of the generated client, as does a shipment without a recipient, carrier or options, options without `package_type`, or a recipient without `street` or `postal_code`. An error response throws the `ApiException` of the generated client |
| `MultiColloShipmentService` | `splitShipment()` takes and returns a `Shipment`. The secondary shipments are `CoreApi\Model\SecondaryShipmentRequest` objects. A shipment with an int reference identifier, such as `42`, gets a new `multi_collo_` reference identifier | It takes and returns a `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem`. The secondary shipments are `ShipmentPostShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem` models. An int reference identifier is kept as the string `'42'` |
| `Order` (fulfilment) | `getDeliveryOptions()` returns a `ShipmentOptions`, and `setDeliveryOptions()` takes one | They return and take a `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItemOptions`. Build one with `new ...Options()`, and set `packageType` to `RefShipmentPackageType::Package` and `deliveryType` to `RefTypesDeliveryType::Standard->value`. For an order from the API with `"insurance": 500`, `getDeliveryOptions()->insurance` is a `RefTypesPriceEuro` with `amount` `50000`, where `getInsurance()` returned `500` in v11. A package type or delivery type that the order gives as a v2 name, such as `PACKAGE` or `STANDARD_DELIVERY`, becomes the enum case of its id. For a name that the SDK does not know, the property is not set: read it with `??` |
| `ShipmentLabelsService` | `setLinkOfLabels()` and `setPdfOfLabels()` throw the SDK `MyParcelNL\Sdk\Exception\ApiException` for an error response, with the message `Did not receive expected label link response`, `Received payment link instead of pdf`, or `Did not receive expected pdf response` for another error of `setPdfOfLabels()` | They throw a generated `Jane\CoreApi\Exception\ApiException` for an error response, picked by the status: a class for one status, such as `GetShipmentsLabelsPaymentRequiredException` for a 402 with `application/json`, and `GetShipmentsLabelsClientErrorException` or `GetShipmentsLabelsServerErrorException` for a status without its own class. For a 402, `$data = $exception->getShipmentResponsesBulkShipmentLabelsPaymentRequired()->data` holds what must be paid: `$data->paymentInstructions[0]->paymentUrl` after `setPdfOfLabels()`, and `$data->shipments->unpaidShipments` after `setLinkOfLabels()`. An error response with another content type, such as a 502 with an HTML page from a proxy, throws `BadResponseException`. A 2xx response without a link or a PDF still throws the SDK `ApiException`. In `setPdfOfLabels()`, a 2xx response with a content type outside `application/*` throws `BadResponseException` |
| `ReturnShipmentService` | It throws an `InvalidArgumentException` for an error response. A return without a field that the spec requires goes to the API | An error response throws the `ApiException` of the generated client, such as `PostShipmentsClientErrorException`. `createRelated()` throws the `ValidationException` of the generated client for a row without `parent`, `carrier`, `email` or `name`, and `createUnrelated()` for a row without `carrier` |
| `ReturnShipmentService` | A null value in a row leaves the field out of the request. A key that the API does not know is left out | Leave a field out instead of setting it to null: what a null does depends on the field, such as a `TypeError`, a `ValidationException` or an empty object in the request. A key that the API does not know goes to the API in the request body |
| `ReturnShipmentService` | A response with `data` but without `shipments` gives an empty array | It throws an `InvalidArgumentException`, because the spec requires `shipments` |
| `CapabilitiesService` and `CapabilitiesServiceInterface` | `fromShipment()` takes a `Shipment` | It takes a `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem` |
| `CapabilitiesService` and `CapabilitiesServiceInterface` | `get()` takes a `CapabilitiesRequest` and returns a `CapabilitiesResponse`. It throws a `CoreApi\ApiException` for an error response. `get()` throws an `InvalidArgumentException` before the request goes out, for a `carrier`, `packageType`, `deliveryType`, `direction`, physical `unit` or pickup location `type` that the SDK does not know, and for a country code that is not two upper case letters. It sends the User-Agent as the request body, and the request as the `User-Agent` header | `get()` and `fromShipment()` take and return the generated models: a `Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2`, built with the generated models and enums, see [Capabilities](README.md#capabilities), and a `Jane\CoreApi\Model\CapabilitiesResponsesCapabilitiesV2`. The fields have the camelCase names of the v2 capabilities API, such as `postalCode` and `requiresSignature`. It throws a `Jane\CoreApi\Exception\ApiException` for an error response. For a value that the spec does not know, such as a carrier, the generated client throws a `Jane\CoreApi\Runtime\Normalizer\ValidationException`, and no request goes out. The request goes out as the body, with the User-Agent of the SDK as the header |
| `CapabilitiesClientInterface` | `getCapabilities()` takes a `CapabilitiesRequest` and returns a `CapabilitiesResponse` | It takes a `Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2` and returns a `Jane\CoreApi\Model\CapabilitiesResponsesCapabilitiesV2`. A class that implements the interface must change its signature |
| `HttpCapabilitiesClient` | The constructor takes a `CapabilitiesMapper`. Each `getCapabilities()` call creates a client, and reads `API_KEY`, `API_KEY_NL` or `API_KEY_BE` from the environment again | The constructor takes `($apiKey, $api, $host)`, as the shipment, label and return services do: an optional API key, an optional `Jane\CoreApi\Client` with its own API key, host, headers or User-Agent, and an optional host. To give `CapabilitiesService` an API key, pass it this client: `new CapabilitiesService(new HttpCapabilitiesClient($apiKey))`. Without a client, the first call creates one and keeps it, so a later change to the environment has no effect. `getCapabilities()` returns a `Jane\CoreApi\Model\CapabilitiesResponsesCapabilitiesV2` |
| `CarrierContractDefinitionsService` | The constructor takes `($apiKey, $host, $api)` | It takes `($apiKey, $api, $host)`, as the other services do. A v11 call with the host as the second argument throws a `TypeError`: pass the host as the third argument |
| `CarrierContractDefinitionsService` | `getContractDefinitions()` takes a carrier name as a string, and throws an `InvalidArgumentException` for a carrier that the spec does not know | It takes a `CapabilitiesPostContractDefinitionsRequestV2Carrier` enum case, such as `CapabilitiesPostContractDefinitionsRequestV2Carrier::Postnl` for `'POSTNL'`. A string throws a PHP `TypeError`. The enum type allows only a carrier that the spec knows |

### Shipments and track & trace results that a service returns

`ShipmentQueryService` returns the generated `Jane\CoreApi\Model\ShipmentDefsShipment`, and `ShipmentTrackTraceService` returns the generated `Jane\CoreApi\Model\ShipmentDefsTrackTrace`. The rules of [The Jane clients](#the-jane-clients) hold for both. These fields hold another type than the v11 getter returned:

| Field | v11 | v12 |
|-------|-----|-----|
| `carrierId`, `platformId`, `status`, `shipmentType`, `transactionStatus`, `paymentStatus`, `currency` and `externalProvider` of a shipment, and `carrier` of a track & trace result | `getCarrierId()`, `getStatus()`, `getShipmentType()`, `getTransactionStatus()`, `getPaymentStatus()` and `getCarrier()` return the raw value, such as `1`. `getCurrency()` and `getExternalProvider()` return a wrapper model | The enum case, such as `RefTypesCarrier::Postnl`, or the raw value for a value that the SDK does not know. Compare with the case, or read `->value` |
| `deliveryType` of `options` | `getDeliveryType()` returns an `int`, such as `2` | An enum case without a name for the delivery type. Read the id with `$shipment->options->deliveryType->value` |
| `hidden`, and the flags of `options`, such as `signature` | `getHidden()` and `getOptions()->getSignature()` return `0` or `1` | The enum case `RefTypesIntBoolean::False` or `RefTypesIntBoolean::True`, or the raw value for a value that the SDK does not know. A case is an object, so `if ($shipment->hidden)` is always true: compare with the case, or read `->value` |
| `pickup`, `dropOffPoint`, `shippedItems` and `physicalProperties` | Decoded JSON with the API field names, such as `$pickup->postal_code` | `ShipmentDefsShipmentPickup`, `ShipmentDefsShipmentDropOffPoint`, `ShipmentDefsShipmentShippedItem[]` and `ShipmentDefsShipmentPhysicalProperties`: Jane models with camelCase properties, such as `$pickup->postalCode` |
| `customsDeclaration` and `collectionContact` | `ShipmentDefsShipmentCustomsDeclaration` and `ShipmentDefsShipmentCollectionContact` | `RefShipmentCustomsDeclaration` and `AccountDefsContact` |
| `origin`, `parentId`, `multiColloMainShipmentId` and `externalProviderId` | A wrapper model | `string`, `int`, `int` and `int` |
| `referenceIdentifier` | `getReferenceIdentifier()` returns a string, also for `"reference_identifier": 123` | The value as the API sends it: the int `123` |
| `createdBy` and `modifiedBy` | `int` | `int` or `null` |
| `signature` of a track & trace result | `ShipmentDefsTrackTraceProofOfDelivery` | A `ShipmentDefsTrackTraceProofOfDeliveryAnyOf2` with `content` and `contentType`, a string, or `null` |

### Creating shipments

`ShipmentCreateService::create()` and `ShipmentPrintService::print()` take an array of the generated `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem`. The `Shipment`, `ShipmentOptions` and `ShipmentCollection` classes of v11 are removed. Build a shipment with the generated models and their public properties, or fill one from an array with the API field names with `CoreApiModels::toModel()`:

```php
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentPackageType;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesCarrier;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem as Shipment;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItemOptions as ShipmentOptions;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItemRecipient as Recipient;
use MyParcelNL\Sdk\Client\Jane\CoreApiModels;

// v11
$shipment = (new Shipment())
    ->setRecipient(['cc' => 'NL', 'postal_code' => '2132JE', 'city' => 'Hoofddorp', 'street' => 'Antareslaan', 'number' => '31', 'person' => 'John Doe'])
    ->setCarrier(RefTypesCarrier::POSTNL)
    ->withPackageType('PACKAGE');
$mapping = $service->create((new ShipmentCollection())->push($shipment));

// v12, with the generated models: PHP checks each type
$recipient             = new Recipient();
$recipient->cc         = 'NL';
$recipient->postalCode = '2132JE';
$recipient->city       = 'Hoofddorp';
$recipient->street     = 'Antareslaan';
$recipient->number     = '31';
$recipient->person     = 'John Doe';

$options              = new ShipmentOptions();
$options->packageType = RefShipmentPackageType::Package;

$shipment            = new Shipment();
$shipment->carrier   = RefTypesCarrier::Postnl;
$shipment->recipient = $recipient;
$shipment->options   = $options;

// v12, from an array with the API field names: the generated client checks the values when the request goes out
$shipment = CoreApiModels::toModel([
    'carrier'   => RefTypesCarrier::Postnl->value,
    'options'   => ['package_type' => RefShipmentPackageType::Package->value],
    'recipient' => ['cc' => 'NL', 'postal_code' => '2132JE', 'city' => 'Hoofddorp', 'street' => 'Antareslaan', 'number' => '31', 'person' => 'John Doe'],
], Shipment::class);

$mapping = $service->create([$shipment]);
```

The rules of [The Jane clients](#the-jane-clients) hold for these models too: a property that you do not set is not initialized, and an enum is a PHP enum. A carrier or a package type is the id or the enum case. A delivery type is the id, such as `RefTypesDeliveryType::Standard->value`. The `number` of a recipient is a string, such as `'31'`. `setCarrier('POSTNL')` and `withPackageType('PACKAGE')` of v11 took a v2 name: use `ApiMapperService` to convert one, see [Value mapping](README.md#value-mapping).

`CoreApiModels::copy()` copies a model with its nested models, where `clone` copies only the top level. The v11 `Shipment` also had `__toString()` and `jsonSerialize()`: `(string) $shipment` and `json_encode($shipment)` gave the request JSON. Use `json_encode(CoreApiModels::toArray($shipment))`.

`MyParcelNL\Sdk\Model\Shipment\Carrier` and `PackageType` are removed. Use `ApiMapperService::forCarrier()` and `ApiMapperService::forPackageType()`, see [Value mapping](README.md#value-mapping):

| v11 `Carrier` and `PackageType` | v12 `ApiMapperService` |
|---------------------------------|------------------------|
| `toId()` | `idFromV2Name()`. It returns `null` for a name that it does not know, where `toId()` threw an `InvalidArgumentException`: check for `null` |
| `fromId()` | `v2NameFromId()`. It returns `null` for an id that it does not know, where `fromId()` threw an `InvalidArgumentException` |
| `isValid()` | `null !== ...->idFromV2Name()` |
| `all()` | `v2ToIdMap()` |

A shipment without a reference identifier gets one that starts with `sdk_`, as in v11. The services change nothing else on your models: they send copies.

### Removed classes

| Class | Replacement |
|-------|-------------|
| `MyParcelNL\Sdk\Model\Shipment\Shipment` and `ShipmentOptions` | The generated `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem` and `ShipmentPostShipmentsRequestV11DataShipmentsItemOptions`, see [Creating shipments](#creating-shipments) |
| `MyParcelNL\Sdk\Collection\ShipmentCollection` | An array of the generated shipment models |
| `MyParcelNL\Sdk\Services\Connect\DpopMiddleware` | None. `EcommerceApiFactory::make()` builds a client that signs every secured call and sends such a call once more after a 401 |
| `MyParcelNL\Sdk\Client\Generated\EcommerceApi\Model\FixedWebhookOrderResult` | `PushResult`, from `PushResultReader::read()`. See [Order push](#order-push) |
| `MyParcelNL\Sdk\Support\EnumFallback` | None. A Jane client keeps an enum value that the SDK does not know as the raw value, without a listener |
| `MyParcelNL\Sdk\Services\Shipment\Concerns\EnsuresShipmentReferenceIds` | None. The services give a shipment without a reference identifier one that starts with `sdk_` |
| `MyParcelNL\Sdk\Services\CoreApi\Concerns\ResolvesPostShipmentsContentType` | None. The generated client picks the content type of a shipment request from the request body |
| `MyParcelNL\Sdk\Model\Capabilities\CapabilitiesRequest` | The generated `Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2`: pass it to `CapabilitiesService::get()`, or pass a shipment to `CapabilitiesService::fromShipment()`. It replaces the builder with `forCountry()`, the `with*()` methods and `getUnsupportedOptions()`, which took the option names of the SDK, such as `signature`, and snake_case keys, such as `country_code`. For an option name of the SDK, `ShipmentOptionMapper::v2PropertyFromName()` gives the property of the options model, such as `requiresSignature`, or `null` for an option that the request cannot send, such as `tracked` |
| `MyParcelNL\Sdk\Model\Capabilities\CapabilitiesResponse` | The generated `Jane\CoreApi\Model\CapabilitiesResponsesCapabilitiesV2` that `CapabilitiesService::get()` returns. `CapabilitiesResponse` merged the results into one list per kind, such as `getPackageTypes()`, which could name a combination that no single carrier contract offers. Read `$response->results`: one result per carrier contract, with `carrier`, `contract`, `packageTypes`, `deliveryTypes`, `transactionTypes`, `collo->max`, the physical limits in `physicalProperties`, and per option in `options` whether it is required, selected by default, and which options it requires or excludes. `array_keys(CoreApiModels::toArray($result->options))` gives the API names of the options, such as `requiresSignature` |
| `MyParcelNL\Sdk\Model\Capabilities\CapabilitiesMapper` | None. The services take and return the generated models |
| `MyParcelNL\Sdk\Services\Web\AccountWebService`, and `Account`, `Shop` and `GeneralSettings` in `MyParcelNL\Sdk\Model\Account` | `CoreApiFactory::make()->getAccounts()`, see [Accounts and shops](#accounts-and-shops) |
| `MyParcelNL\Sdk\Services\Web\PrinterGroupWebService` and `MyParcelNL\Sdk\Model\Account\PrinterGroup` | `PrintingApiFactory::make()`, see [Printer groups](#printer-groups) |
| `MyParcelRequest::PRINTING_API_URL` and `MyParcelRequest::setBaseUrl()` | None. Pass a host to `PrintingApiFactory::make()` to use another host for the Direct Printing API |
| `MyParcelNL\Sdk\Client\CoreApiModels` | `MyParcelNL\Sdk\Client\Jane\CoreApiModels`. `toArray()` gives the API field names and keeps an enum value that the SDK does not know, as in v11. It leaves out most fields that the API sent as `null` |
| `MyParcelNL\Sdk\Services\CoreApi\WebhookApiFactory` | `CoreApiFactory::make()`, with the same arguments. It returns the `Jane\CoreApi\Client` that has the webhook methods, such as `getWebhookSubscriptions()`. For `WebhookApiFactory::DEFAULT_HTTP_TIMEOUT`, use `CoreApiFactory::DEFAULT_HTTP_TIMEOUT`. To set a timeout, pass your own Symfony `HttpClientInterface` to `make()` |

### Accounts and shops

The generated Core API client reads the account and the shop of an API key. It replaces `AccountWebService`:

```php
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean;
use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;
use MyParcelNL\Sdk\Services\Web\AccountWebService;

// v11
$account     = (new AccountWebService())->setApiKey('your-api-key')->getAccount();
$shopId      = $account->getShops()->first()->getId();
$isOrderMode = $account->getGeneralSettings()->isOrderMode();

// v12
$account     = CoreApiFactory::make('your-api-key')->getAccounts()->data->accounts[0];
$shopId      = $account->shops[0]->id;
$isOrderMode = RefTypesIntBoolean::True === ($account->generalSettings->orderMode ?? null);
```

An API key belongs to one shop, so `shops` holds only that shop. Do not use `getShops()` of the client for this: the API answers with a 401 when the account has more than one shop.

| v11 | v12 |
|-----|-----|
| `getShops()` returns a `Collection` | `$account->shops` is an array of `Jane\CoreApi\Model\AccountDefsShop` |
| `getPlatformId()` and `getPropositionId()` return an `int` | `$account->platformId` is the enum case `AccountDefsPlatformId`, or the int for a value that the SDK does not know |
| `getGeneralSettings()->isOrderMode()` and the other methods of `GeneralSettings` return a `bool` | `$account->generalSettings->orderMode` and the other flags are a `RefTypesIntBoolean`. A flag that the API did not send is not initialized, where v11 returned `false`. For `hasMyReturns()`, compare `myReturns` with `AccountDefsGeneralSettingsMyReturns::Active` |
| An inactive account throws an `AccountNotActiveException`, and another error an `ApiException` of the SDK | An error response throws a generated exception, such as `GetAccountsClientErrorException` |

### Printer groups

`PrintingApiFactory::make()` returns the generated client of the Direct Printing API. It replaces `PrinterGroupWebService`:

```php
use MyParcelNL\Sdk\Services\PrintingApi\PrintingApiFactory;
use MyParcelNL\Sdk\Services\Web\PrinterGroupWebService;

// v11
$groups = (new PrinterGroupWebService())->setApiKey('your-api-key')->getPrinterGroups();
$id     = $groups->first()->getId();

// v12
$groups = PrintingApiFactory::make('your-api-key')->getPrinterGroups()->results;
$id     = $groups[0]->id;
```

`results` is an array of `Jane\PrintingApi\Model\PrinterGroupResponse`, not a `Collection`. For an error response, such as a 401 or a 500, the client throws a `Jane\PrintingApi\Exception\ApiException`, where v11 returned an empty `Collection`.

### Order push

`EcommerceApiFactory::make()` returns the Jane e-commerce client. Build an order with the Jane model,
push it with `postWebhookOrder()`, and read the answer with `PushResultReader`:

```php
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderStatus;
use MyParcelNL\Sdk\Services\Ecommerce\EcommerceApiFactory;
use MyParcelNL\Sdk\Services\Ecommerce\PushResultReader;

$order            = new Order();
$order->orderedAt = new DateTimeImmutable('now');
$order->sourceId  = 'ORDER-2026-01042';
$order->status    = OrderStatus::Open;

$response = EcommerceApiFactory::make($connect)->postWebhookOrder(requestBody: [$order]);

foreach ((new PushResultReader())->read($response) as $result) {
    if (!$result->isAccepted()) {
        $problem = $result->getProblem(); // such as a ProblemDetailsClient, with ->detail
    }
}
```

| v11 | v12 |
|-----|-----|
| `new Order(['source_id' => 'ORDER-1', 'status' => Order::STATUS_OPEN])` and setters such as `setStatus()` | `new Order()` with public camelCase properties, such as `$order->sourceId`. The status is the enum case `OrderStatus::Open` or `OrderStatus::Canceled` |
| `$api->webhookOrdersPost([$order])` | `$api->postWebhookOrder(requestBody: [$order])` |
| A `FixedWebhookOrderResult` per order, with `getStatus()`, `getTitle()`, `getDetail()` and `getErrors()` | A `PushResult` per order from `PushResultReader::read()`, with `isAccepted()` and `getProblem()`. `getProblem()` returns the generated model of the problem, such as `Jane\EcommerceApi\Model\ProblemDetailsClient`, with `->title`, `->detail` and `->errors`. A problem with a `type` that the spec does not name comes as a `ProblemDetailsClient` for a 4xx status, and as a `ProblemDetailsInternalServerError`, which has no `->errors`, for a 5xx status |
| `$order->listInvalidProperties()` | None. The client checks an order when it sends it, and throws a `Jane\EcommerceApi\Runtime\Normalizer\ValidationException` for an order that does not match the spec |

The e-commerce service requires a status on every order. The client throws the `ValidationException`
for an order without a status, and no request goes out. Use `OrderStatus::Canceled` when the order is cancelled in the shop,
and push the order again with the same `sourceId`. MyParcel sees the second push as an update of the
order. See "Pushing orders" in `README.md`.

The client checks a product in the same way: `postWebhookProduct()` throws the `ValidationException`
for a product that does not match the spec, and no request goes out. The spec limits an order to
100 lines and a product to 50 children. The client throws the `ValidationException` above either limit.

When MyParcel does not accept the call, `postWebhookOrder()` and `postWebhookProduct()` throw a
generated exception from `Jane\EcommerceApi\Exception`, such as `PostWebhookOrderBadRequestException`,
in place of an `EcommerceApi\ApiException`: catch `Jane\EcommerceApi\Exception\ApiException`. An
answer that the spec does not describe throws a `Jane\EcommerceApi\Exception\BadResponseException`,
which is such an `ApiException`: a status that the spec does not list for the push, such as a 3xx, a
403, a 429 or a 502, or a content type that the spec does not list for the status. The client does
not follow a redirect, as in v11.

A connection error or a timeout throws a Symfony `TransportExceptionInterface`, in place of an
`EcommerceApi\ApiException`. Catch it too: `catch (ApiException $e)` no longer catches a network error.

### Generated OpenAPI models

> [!IMPORTANT]
> v12 removes the OpenAPI Generator clients and models of the Core API, the private Core API, the IAM API, the Order API and the e-commerce API: `CoreApi`, `CoreApiPrivate`, `IamApi`, `OrderApi` and `EcommerceApi` in `MyParcelNL\Sdk\Client\Generated`. Use the services, or the Jane clients and models in `MyParcelNL\Sdk\Client\Generated\Jane`: `CoreApi\*` becomes `Jane\CoreApi\*`, `CoreApiPrivate\*` becomes `Jane\CoreApiPrivate\*`, `IamApi\*` becomes `Jane\IamApi\*`, `OrderApi\Model\*` becomes `Jane\OrderApi\Model\*`, and `EcommerceApi\*` becomes `Jane\EcommerceApi\*`. No service of the SDK uses the `Jane\OrderApi` client. The Jane models use public properties instead of getters and setters, and PHP enums instead of class constants.
>
> `CoreApi\Api\NotificationApi` and the `Notification*` models are removed without a replacement: the Jane Core API client has no notification methods.
>
> A Jane client has one class per API, with other method names than the old `Api` classes: `getWhoami()` for `whoamiGet()`, and `getOrder()` for `ordersGet()`. It has no `*Async()` and no `*WithHttpInfo()` methods. `Configuration` is removed: pass the API key, the host, the User-Agent and the headers to `CoreApiFactory::make()` or `IamApiFactory::make()`. The SDK has no factory for `Jane\CoreApiPrivate\Client` and `Jane\OrderApi\Client`: build them with their `Client::create()`.

A Jane model has the same name as the old model when the old model came from a named schema, such as `ShipmentDefsShipmentSender`. These groups differ. Some models of the Order API have a separate class for a request and a response, such as `ShipmentOptionsInput` and `ShipmentOptionsOutput` for `ShipmentOptions`. An item of an array ends in `Inner` in the old client and in `Item` in Jane, such as `CapabilitiesPostCapabilitiesRequestV1DataCapabilitiesItem`. The `oneOf`, `anyOf` and `allOf` wrappers of the old client, such as `ShipmentDefsShipmentPropertiesRegion` and `CommonResponsesDownloadLinkDataOneOf`, have no Jane class: Jane types the property itself, or leaves the type open. The table lists the names that the services of the SDK used: the old client gave some inline schemas a shorter name where Jane uses the full name of the schema, the `Fixed*` classes were overrides of the SDK for bugs of the old generator, and `RefTypesCarrierV2` came from an older spec. Other names can differ too: compare the class lists.

| v11 | v12 |
|-----|-----|
| `CoreApi\Model\ShipmentRequest` | `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem`, which `ShipmentCreateService::create()` takes, see [Creating shipments](#creating-shipments) |
| `CoreApi\Model\CapabilitiesRecipientV2`, `CapabilitiesSenderV2`, `CapabilitiesOptionsV2` and `CapabilitiesPhysicalPropertiesV2` | `Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2Recipient`, `...Sender`, `...Options` and `...PhysicalProperties` |
| `CoreApi\Model\RefTypesCarrierV2` | `Jane\CoreApi\Model\RefCapabilitiesSharedCarrierV2`. The `BOL` constant has no replacement: no `Jane\CoreApi` enum has that value |
| `CoreApi\Model\SecondaryShipmentResource` | `Jane\CoreApi\Model\ShipmentDefsShipmentSecondaryShipmentsItem`, the items of `secondaryShipments` of a shipment that `ShipmentQueryService` returns |
| `CoreApi\Model\SecondaryShipmentRequest` | `Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem` |
| `CoreApi\Model\PhysicalPropertiesHeightV2`, `PhysicalPropertiesLengthV2`, `PhysicalPropertiesWidthV2` and `PhysicalPropertiesWeightV2` | `Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2PhysicalPropertiesHeight`, `...Length`, `...Width` and `...Weight` |
| `CoreApi\Model\FixedShipmentRecipient`, and `FixedShipment` of the v12 betas | `Jane\CoreApi\Model\ShipmentDefsShipment` and `ShipmentDefsShipmentRecipient`. Jane reads every region and street that the spec allows, so the overrides are not needed |
| `IamApi\Model\FixedPrincipal` | `Jane\IamApi\Model\PrincipalShop` or `PrincipalUser`, which `ApiKeyService::getPrincipal()` returns |
| `EcommerceApi\Model\PhysicalPropertiesHeight`, `PhysicalPropertiesLength` and `PhysicalPropertiesWidth`, with the constants `UNIT_MM`, `UNIT_CM` and `UNIT_M` | `Jane\EcommerceApi\Model\Dimension`, with the enum `DimensionUnit`, such as `DimensionUnit::Cm` |
| `EcommerceApi\Model\ShipmentOptionsInsuranceAmount` and `ShipmentOptionsReturnContributionFeeAmount` | `Jane\EcommerceApi\Model\Money` |
| `EcommerceApi\Model\OrderBillingDetails` | `Jane\EcommerceApi\Model\BillingDetails` |
| `EcommerceApi\Model\Contact`, `MultiEmailContact` and `OrderShippingPickup`, with their `OneOf` and `AnyOf` classes | A Jane model per branch of the spec: `ContactOneOf0` and `ContactOneOf1`, `MultiEmailContactOneOf0` and `MultiEmailContactOneOf1`, and `OrderShippingPickupAnyOf0`, `AnyOf1` and `AnyOf2`. `BillingDetails::$contact`, `OrderShippingRecipient::$contact` and `OrderShipping::$pickup` take one of these models, or an array with the field names of the API, such as `['firstName' => 'Jan']`. The client checks a model when it sends it, and does not check an array |
| `EcommerceApi\Model\ProblemDetails` | No Jane class with that name. Each problem has its own model, such as `Jane\EcommerceApi\Model\ProblemDetailsClient` |

### Changes between the v12 betas

This chapter is for users of an earlier v12 beta. A user who upgrades from v11 can skip it. The release notes of each beta list every change.

| Earlier v12 beta | This version |
|------------------|--------------|
| `AccountWebService`, `Account`, `Shop` and `GeneralSettings` | Removed. See [Accounts and shops](#accounts-and-shops) |
| `PrinterGroupWebService` and `PrinterGroup` | Removed. See [Printer groups](#printer-groups) |
| `Jane\EcommerceApi\Model\CommandEnvelope` | `Jane\EcommerceApi\Model\Command`, which `CommandReader::read()` returns. The fields are the same |
| `Jane\EcommerceApi\Model\OrderBillingDetails`, the type of `Order::$billingDetails` | `Jane\EcommerceApi\Model\BillingDetails` |
| `Jane\EcommerceApi\Model\PhysicalPropertiesHeight`, `PhysicalPropertiesLength` and `PhysicalPropertiesWidth`, the types of `PhysicalProperties::$height`, `$length` and `$width` | `Jane\EcommerceApi\Model\Dimension` |
| `Jane\EcommerceApi\Model\ShipmentOptionsInsuranceAmount` and `ShipmentOptionsReturnContributionFeeAmount`, the types of `$amount` of `ShipmentOptionsInsurance` and `ShipmentOptionsReturnContributionFee` | `Jane\EcommerceApi\Model\Money` |
| `Jane\EcommerceApi\Model\ProblemDetails`, `ProblemDetailsStatus` and `ProblemDetailsType` | Removed. No operation of the client returned them |
| `Jane\EcommerceApi\Model\ConnectTokenPostResponse500` and `ConnectRefreshPostResponse500`, with their `Error` models | `Jane\EcommerceApi\Model\ConnectTokenPostJsonResponse500` and `ConnectRefreshPostJsonResponse500`, with their `Error` models |
| A field of `Jane\EcommerceApi\Model\ShipmentOptions`, such as `$requiresSignature`, has no type, so you set it to a `stdClass`, an array or `true` | Each field has the type of its model. Set a shipment option to its model, such as `$options->requiresSignature = new ShipmentOptionsRequiresSignature()`. A `stdClass`, an array or `true` throws a `TypeError` |
| `OrderShippingDeliveryOptions::$notifyOnDelivery` of `Jane\EcommerceApi\Model` has no type | It is an `OrderShippingDeliveryOptionsNotifyOnDelivery`. Set it to that model. Another value, such as `true`, throws a `TypeError` |
| `ConnectStartConfig::$platform` and `$version` of `Jane\EcommerceApi\Model` are a `?string` | `$platform` is a `ConnectStartConfigPlatform` or a string. `$version` is a string with the default `'0.0.1'`. `null` throws a `TypeError` for both: do not set a field that has no value |
| `CommandReader::read()` throws an `InvalidCommandException` for every value of another type than the spec has | It converts a scalar when PHP can do that without loss, such as `"2"` to `2` for `quantity`. A value that PHP cannot convert, and a number that loses its fraction, such as `2.5` for `quantity`, still throw |
| The Jane e-commerce client sends a model without a check | It checks the model against the spec when the model goes out. A model that does not match the spec throws a `Jane\EcommerceApi\Runtime\Normalizer\ValidationException`, and nothing is sent |
| The third constructor argument of `CommandRequestVerifier` and `JwksProvider` is a Guzzle `ClientInterface` | It is a Symfony `HttpClientInterface`. For a proxy or a CA bundle, pass a client from `Symfony\Component\HttpClient\HttpClient::create()` |
| The client that `JwksProvider` creates stops a request for the JWKS after 10 seconds in total | It stops the request when no data arrives for 10 seconds, or after 60 seconds in total. Every HTTP client that the SDK creates has these timeouts |
| `BillingDetails::$contact`, `OrderShippingRecipient::$contact` and `OrderShipping::$pickup` of `Jane\EcommerceApi\Model` take an array, and hold the decoded JSON value after a read | They also take a model of the branch of the spec, and the client checks that model when it sends it: `ContactOneOf0` or `ContactOneOf1`, `MultiEmailContactOneOf0` or `MultiEmailContactOneOf1`, and `OrderShippingPickupAnyOf0`, `AnyOf1` or `AnyOf2`. After a read, the property holds the model of the branch that matches, in place of the decoded value. A read gives every pickup without a `retailNetworkId` as `OrderShippingPickupAnyOf0`, also a general pickup, which the spec describes with `AnyOf2`: read the fields of a pickup, and do not rely on its class |
| For a 400 with `application/json`, `postConnectToken()` of `Jane\EcommerceApi\Client` throws a `TypeError`, and `PostConnectRefreshBadRequestException` holds no model | `PostConnectTokenBadRequestException::getProblemDetailsInvalidRequestSyntax()` returns the model of the `anyOf` branch of the answer, such as `ConnectTokenPostJsonResponse400AnyOf1`, or a `ProblemDetailsInvalidRequestSyntax` for `application/problem+json`: check the class of the result. An `error` value that the spec does not name comes as `ConnectTokenPostJsonResponse400AnyOf0`. `PostConnectRefreshBadRequestException` takes the model as its first constructor argument, and `getConnectRefreshPostResponse400AnyOf()` returns it. `getResponse()` of both exceptions no longer returns `null` |
| `Jane\CoreApiPrivate\Model\RefShippingRulesShipmentOptions::$contribution` and `$insurance` hold the decoded JSON value, and `null` when the API leaves the key out | They hold a `RefShippingRulesCurrencyAmountOneOf1`, or `null`. They are not set when the API leaves the key out: check with `isset()` before you read them |
| `Jane\EcommerceApi\Client` has no method for a command | It has `postWebhooksCommand()`, with the model `WebhooksCommandPostBody` and the `PostWebhooksCommand*Exception` classes. Do not call it. The spec describes the command that MyParcel sends to your plugin as a webhook, and Jane generates a client method for each webhook. MyParcel has no `/webhooks/command` endpoint. Read a command with `CommandReader::read()` |
| `$deliveryType` of the shipment options, `$platformId` of a shipment, and some fields of secondary shipments and track & trace results in `Jane\CoreApi\Model` hold an int or a string | They hold an enum case. Read the raw value with `->value`, such as `$options->deliveryType->value` |
| A query parameter of `Jane\CoreApi\Client`, such as `shop_id` of `getDeliveryOptions()`, takes any type | It takes the type of the spec. Another type, such as `'123'` for an int, throws a Symfony `InvalidOptionsException` |
| `Jane\OrderApi` has one model for a request and a response, such as `ShipmentOptions` and `Delivery`, and a model per field for an amount or an address, such as `LinePrice` | A request and a response each have their own model, such as `ShipmentOptionsInput` and `ShipmentOptionsOutput`. Amounts and addresses share one model, `Money` and `Address`. A shipment option takes its model in place of `true`, and a date is a `DateTimeInterface` |
| Some methods of `Jane\OrderApi\Client` have a plural name, such as `postAddPackages()` | The name is singular, such as `postAddPackage()`, also in the exception classes. `getPackingSlip()` and `getPicklist()` no longer take `$headerParameters` |
| `ShipmentLabelsService` throws a `GetShipmentsLabelsClientErrorException` for a 400, 401, 402 and 406 | Each status has its own exception. Catch `Jane\CoreApi\Exception\ApiException` for all of them |
| A response that is not valid JSON throws a Symfony `NotEncodableValueException`. A string or a number where the spec has an object gives an empty model | The first throws a `Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException`, the second a Symfony `NotNormalizableValueException` |
| A client sends the default of the spec for an optional field that you did not set, and no body for an empty array | It leaves the field out, and sends `[]` |
| `Jane\CoreApi\Model\ShipmentDefsIncotermsRule::DDP_VAT_UNPAID` | Removed. The spec no longer has this value |
| `Jane\CoreApi\Model\CommonParametersIntBooleanAnyOf` and `ShipmentResponsesDeliveryOptionsV1ErrorsItemAnyOf` | `CommonParametersIntBooleanAnyOf1` and `ShipmentResponsesDeliveryOptionsV1ErrorsItemAnyOf1` |

## Upgrading to v11.2

v11.2 renames generated models in the Ecommerce client. Code that uses them must change.

| Before | After |
| --- | --- |
| `EcommerceApi\Model\Product` (order line) | `EcommerceApi\Model\OrderLineProduct` |
| `EcommerceApi\Model\ProductDescriptionsInner` | `EcommerceApi\Model\OrderLineProductDescriptionsInner` |
| `EcommerceApi\Model\LengthUnit::MM` / `CM` / `M` | `PhysicalPropertiesHeight::UNIT_MM` / `UNIT_CM` / `UNIT_M` (same on `PhysicalPropertiesLength` and `PhysicalPropertiesWidth`) |

`EcommerceApi\Model\Product` still exists, but is now the body of `/webhook/products`. Code that builds order lines with it breaks. `unit` on height, length and width is now a plain string with these constants. The new `Dimension` model is generated, but `PhysicalProperties` does not use it.

v12 removes this client. See "Order push" and "Generated OpenAPI models" under "Upgrading to v12".

## Upgrading to v11

v11 replaces the consignment stack with generated API clients and typed service wrappers. This guide covers every breaking change and shows before/after examples for each use case.

### Quick reference

| v10 (removed)                                  | v11 (replacement)                          |
|------------------------------------------------|--------------------------------------------|
| `MyParcelCollection` + `AbstractConsignment`   | `ShipmentCollection` + `Shipment`          |
| `ConsignmentFactory::createByCarrierId()`      | `new Shipment()` with fluent setters       |
| `MyParcelCollection::createConcepts()`         | `ShipmentCreateService::create()`          |
| `MyParcelCollection::setLatestData()`          | `ShipmentQueryService::find()` / `findMany()` / `findByReferenceId()` |
| `MyParcelCollection::deleteConcepts()`         | `ShipmentDeleteService::deleteMany()`      |
| `MyParcelCollection::setPdfOfLabels()`         | `ShipmentLabelsService::setPdfOfLabels()`  |
| `MyParcelCollection::downloadPdfOfLabels()`    | `ShipmentLabelsService::downloadPdfOfLabels()` |
| `MyParcelCollection::generateReturnConsignments()` | `ReturnShipmentService::createRelated()` |
| `MyParcelCollection::createUnrelatedReturns()` | `ReturnShipmentService::createUnrelated()` |
| `$consignment->getBarcode()` / `getBarcodeUrl()` | `ShipmentTrackTraceService::fetchTrackTraceData()` |
| Direct print via `MyParcelCollection`          | `ShipmentPrintService::print()`            |
| `AbstractWebhookWebService` + 5 subclasses     | `WebhookService`                           |
| `CheckApiKeyWebService::apiKeyIsCorrect()`     | `ApiKeyService::isValid()`                 |
| `AbstractDeliveryOptionsAdapter` + adapters     | `Shipment\ShipmentOptions` + `Order::setCarrierId()` (fulfilment orders) |

### Create shipments

#### Before (v10)

```php
use MyParcelNL\Sdk\Helper\MyParcelCollection;
use MyParcelNL\Sdk\Factory\ConsignmentFactory;
use MyParcelNL\Sdk\Model\Consignment\AbstractConsignment;

$consignment = (ConsignmentFactory::createByCarrierId(PostNLConsignment::CARRIER_ID))
    ->setApiKey('your-api-key')
    ->setCountry('NL')
    ->setFullStreet('Antareslaan 31')
    ->setPerson('John Doe')
    ->setCity('Hoofddorp')
    ->setPostalCode('2132 JE')
    ->setPackageType(AbstractConsignment::PACKAGE_TYPE_PACKAGE);

$collection = (new MyParcelCollection())
    ->addConsignment($consignment);

$collection->createConcepts();
$shipmentId = $collection->first()->getMyParcelConsignmentId();
```

#### After (v11)

```php
use MyParcelNL\Sdk\Collection\ShipmentCollection;
use MyParcelNL\Sdk\Model\Shipment\Shipment;
use MyParcelNL\Sdk\Services\Shipment\ShipmentCreateService;

$shipment = (new Shipment())
    ->setRecipient([
        'cc'          => 'NL',
        'street'      => 'Antareslaan',
        'number'      => 31,
        'person'      => 'John Doe',
        'city'        => 'Hoofddorp',
        'postal_code' => '2132 JE',
    ])
    ->setCarrier(1)
    ->withPackageType('PACKAGE');

$collection = (new ShipmentCollection())->push($shipment);

$service = new ShipmentCreateService('your-api-key');
$mapping = $service->create($collection);
// $mapping = [shipmentId => referenceIdentifier, ...]
```

### Query shipments

#### Before (v10)

```php
$collection = MyParcelCollection::find(12345, 'your-api-key');
$consignment = $collection->first();
$status = $consignment->getStatus();
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Shipment\ShipmentQueryService;

$service  = new ShipmentQueryService('your-api-key');
$shipment = $service->find(12345);

// Or find multiple:
$shipments = $service->findMany([12345, 12346]);

// Or by reference:
$shipments = $service->findByReferenceId('order-42');
```

### Delete shipments

#### Before (v10)

```php
$collection->deleteConcepts();
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Shipment\ShipmentDeleteService;

$service = new ShipmentDeleteService('your-api-key');
$service->deleteMany([12345, 12346]);
```

### Labels (PDF)

#### Before (v10)

```php
$collection->setPdfOfLabels();
$pdf = $collection->getLabelPdf();
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Labels\ShipmentLabelsService;

$service = new ShipmentLabelsService('your-api-key');
$service->setPdfOfLabels([12345, 12346]);
$pdf = $service->getLabelPdf();

// Or get a download link:
$service->setLinkOfLabels([12345], $positions = 1);
$url = $service->getLinkOfLabels();

// Or download directly:
$service->downloadPdfOfLabels(true);
```

### Direct print (printDirect)

#### Before (v10)

```php
$collection->createConcepts();
$collection->setLinkOfLabels();
// Direct print was handled through MyParcelCollection internals
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Shipment\ShipmentPrintService;
use MyParcelNL\Sdk\Collection\ShipmentCollection;

$service = new ShipmentPrintService('your-api-key');
$result  = $service->print($collection, 'your-printer-group-id');
```

### Track & trace

#### Before (v10)

```php
$consignment->getBarcode();
$consignment->getBarcodeUrl();
// Or via collection:
$collection->setLatestData();
$history = $consignment->getStatus();
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\TrackTrace\ShipmentTrackTraceService;

$service = new ShipmentTrackTraceService('your-api-key');
$traces  = $service->fetchTrackTraceData([12345]);
// Returns array of track-trace objects with status, barcode, history, etc.
```

Barcodes are available on the shipment object via `ShipmentQueryService::find()` → `getBarcode()`. The consumer portal link is on the shipment too: `getLinkConsumerPortal()`. Full track-trace history comes from `ShipmentTrackTraceService::fetchTrackTraceData()`, where each trace entry exposes `getLinkTracktrace()` for the carrier tracking URL.

### Webhooks

#### Before (v10)

```php
use MyParcelNL\Sdk\Services\Web\Webhook\ShipmentStatusChangeWebhookWebService;

$service = new ShipmentStatusChangeWebhookWebService();
$service->setApiKey('your-api-key');
$id = $service->subscribe('https://example.com/webhook');
$service->unsubscribe($id);
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Webhook\WebhookService;

$service = new WebhookService('your-api-key');

$id = $service->subscribe(
    WebhookService::HOOK_SHIPMENT_STATUS_CHANGE,
    'https://example.com/webhook'
);

$service->unsubscribe($id);
$all = $service->getAll();
```

Available hooks: `HOOK_SHIPMENT_STATUS_CHANGE`, `HOOK_SHIPMENT_LABEL_CREATED`, `HOOK_ORDER_STATUS_CHANGE`, `HOOK_SHOP_CARRIER_ACCESSIBILITY_UPDATED`, `HOOK_SHOP_UPDATED`.

### API key validation

#### Before (v10)

```php
use MyParcelNL\Sdk\Services\Web\CheckApiKeyWebService;

$service = new CheckApiKeyWebService();
$service->setApiKey('your-api-key');
$isValid = $service->apiKeyIsCorrect();
```

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Auth\ApiKeyService;

$service   = new ApiKeyService('your-api-key');
$isValid   = $service->isValid();
$principal = $service->getPrincipal();
```

### Capabilities

#### Before (v10)

No equivalent.

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Capabilities\CapabilitiesService;
use MyParcelNL\Sdk\Model\Shipment\Shipment;

$service  = new CapabilitiesService();
$shipment = (new Shipment())
    ->withRecipientCountryCode('NL')
    ->withWeight(2000);

$capabilities = $service->fromShipment($shipment);
```

### Carrier contract definitions

Use `CarrierContractDefinitionsService` when you need account-level carrier contract definitions, for example to build carrier settings or discover which carriers are available for an account. Use `CapabilitiesService` when you need shipment-specific capabilities based on shipment input such as country, weight, package type or delivery options.

This is the recommended replacement when you previously used `CarrierOptionsWebService` to build carrier settings or determine which carriers are available for a shop or account. It is not a 1:1 replacement for the legacy `CarrierOptions` model; consumers should read the generated contract definition models directly.

The service returns the generated Core API contract definition models directly. The generated client is the source of truth for request validation and response shape.

#### Before (v10)

```php
use MyParcelNL\Sdk\Services\Web\CarrierOptionsWebService;

$carrierOptions = (new CarrierOptionsWebService())
    ->setApiKey('your-api-key')
    ->getCarrierOptions($shopId);
```

#### After (v11)

```php
use MyParcelNL\Sdk\Client\Generated\CoreApi\Model\CapabilitiesPostContractDefinitionsRequestV2;
use MyParcelNL\Sdk\Services\Capabilities\CarrierContractDefinitionsService;

$service = new CarrierContractDefinitionsService('your-api-key');

$definitions = $service->getContractDefinitions();
$inPost      = $service->getContractDefinitions(CapabilitiesPostContractDefinitionsRequestV2::CARRIER_INPOST);
```

### Return shipments

#### After (v11)

```php
use MyParcelNL\Sdk\Services\Returns\ReturnShipmentService;

$service = new ReturnShipmentService('your-api-key');

// Related return (linked to existing shipment):
$returns = $service->createRelated([
    ['parent' => 12345, 'carrier' => 1],
], true);

// Unrelated return (standalone):
$returns = $service->createUnrelated([
    ['carrier' => 1, 'recipient' => [...]],
]);
```

### Multi-collo

#### After (v11)

```php
use MyParcelNL\Sdk\Services\MultiCollo\MultiColloShipmentService;
use MyParcelNL\Sdk\Model\Shipment\Shipment;

$service  = new MultiColloShipmentService();
$shipment = (new Shipment())->setCarrier(1)
    ->setRecipient([...]);

// Split into 3 colli:
$multiCollo = $service->splitShipment($shipment, 3);
```

### Delivery options on fulfilment orders

The old delivery options adapters (`DeliveryOptionsAdapterFactory`, `AbstractDeliveryOptionsAdapter`, etc.) parsed checkout delivery options and are fully removed. For fulfilment Order v1, shipment options now use the shared shipment options contract from `MyParcelNL\Sdk\Model\Shipment\ShipmentOptions`. Carrier remains shipment-level data and is exposed separately on the order.

#### Before (v10)

```php
use MyParcelNL\Sdk\Adapter\DeliveryOptions\DeliveryOptionsFromOrderAdapter;

$order = $collection->first();
$adapter = $order->getDeliveryOptions();
$deliveryType = $adapter->getDeliveryType();
$shipmentOptions = $adapter->getShipmentOptions();
```

#### After (v11)

```php
// ShipmentOptions is hydrated from the order API response automatically.
$order   = $collection->first();
$options = $order->getDeliveryOptions();

$deliveryType = $options->getDeliveryType();
$packageType  = $options->getPackageType();
$carrierId    = $order->getCarrierId();
$isSignature  = (bool) $options->getSignature();
```

You can also build `ShipmentOptions` manually when saving orders:

```php
use MyParcelNL\Sdk\Model\Shipment\ShipmentOptions;

use MyParcelNL\Sdk\Client\Generated\CoreApi\Model\RefTypesDeliveryTypeV2;
use MyParcelNL\Sdk\Client\Generated\CoreApi\Model\RefShipmentPackageTypeV2;

$options = (new ShipmentOptions())
    ->setDeliveryType(RefTypesDeliveryTypeV2::MORNING)
    ->setPackageType(RefShipmentPackageTypeV2::PACKAGE)
    ->setSignature(true);

$order->setCarrierId(1);
$order->setDeliveryOptions($options);
$collection->save();
```

### What still works

The following legacy classes are still available. Classes marked `@internal` should not be used in new integrations.

- **Order v1 (fulfilment):** `OrderCollection` (@internal), `OrderNotesCollection` (@internal), `Order`, `OrderLine`, `OrderNote`, `Product`
- **Web services (legacy):** `AccountWebService` (@internal, removed in v12), `CarrierOptionsWebService` (@internal), `PrinterGroupWebService` (@internal, removed in v12). Use `CarrierContractDefinitionsService` for new account-level carrier contract definition lookups.
- **Shared models (@internal):** `BaseModel`, `Recipient`, `CustomsDeclaration`, `MyParcelCustomsItem`, `PickupLocation`, `PhysicalProperties`, `MyParcelRequest`, `RequestBody`, `PrinterlessReturnRequest`, `FullStreet`
- **Carrier value objects (@internal):** `AbstractCarrier`, `CarrierFactory`, `CarrierPostNL`, `CarrierBpost`, `CarrierDHLForYou`, `CarrierDHLEuroplus`, `CarrierDHLParcelConnect`, `CarrierDPD`, `CarrierGLS`, `CarrierBRT`, `CarrierTrunkrs`, `CarrierInPost`, `CarrierPosteItaliane`, `CarrierUPSExpressSaver`, `CarrierUPSStandard`
- **Web service infra (@internal):** `AbstractWebService`, `HasCarrier` (trait)
- **Helpers (@internal):** `SplitStreet`, `ValidateStreet`, `MyParcelCurl`, `RequestError`
- **Validation (@internal):** `AbstractValidator`, `ValidatorFactory`

These will be replaced when their respective API endpoints are added to the generated client.

### Removed classes

The following classes and namespaces have been fully removed:

- `MyParcelNL\Sdk\Model\Consignment\*` (all consignment models)
- `MyParcelNL\Sdk\Adapter\DeliveryOptions\*` (11 delivery options adapters)
- `MyParcelNL\Sdk\Helper\MyParcelCollection`
- `MyParcelNL\Sdk\Factory\ConsignmentFactory`
- `MyParcelNL\Sdk\Services\ConsignmentEncode`, `CollectionEncode`
- `MyParcelNL\Sdk\Adapter\ConsignmentAdapter`
- `MyParcelNL\Sdk\Services\Web\Webhook\*` (6 webhook web services)
- `MyParcelNL\Sdk\Services\Web\CheckApiKeyWebService`
- `MyParcelNL\Sdk\Helper\ValidatePostalCode`, `TrackTraceUrl`, `Utils`, `LabelHelper`
- `MyParcelNL\Sdk\Factory\DeliveryOptionsAdapterFactory`
- `MyParcelNL\Sdk\Exception\InvalidConsignmentException`, `NoConsignmentFoundException`
- `MyParcelNL\Sdk\Concerns\HasDebugLabels`, `HasInstance`

### Enum mapping between API versions

Use `ApiMapperService` to convert carrier, delivery type and package type values between
delivery-options names, v1 IDs and v2 names.

```php
use MyParcelNL\Sdk\Services\Mapping\ApiMapperService;

$mapper = ApiMapperService::forCarrier();

$mapper->idFromLegacyName('dhlforyou'); // 9
$mapper->v2NameFromId(9);              // 'DHL_FOR_YOU'
```

Use `forDeliveryType()` or `forPackageType()` for the other types.
Conversion methods return `null` if no mapping exists. Use `allRows()` to get the full map.
See [Value mapping](README.md#value-mapping) for usage.

`CarrierApiMapping`, `DeliveryTypeApiMapping`, `PackageTypeApiMapping` and `ApiMappingInterface`
are deprecated. Existing calls still work and throw `InvalidArgumentException` for unknown values.

Replace `RefTypesCarrierV2` with `RefCapabilitiesSharedCarrierV2`. The old class remains available in v11.

`Carrier::toId()`, `Carrier::isValid()` and `Carrier::all()` now also support `SPRING`, `VIA_TIM`
and `DHL_FREIGHT`.

`CapabilitiesRequest::withOptions()` now sends `cash_on_delivery`, `drop_off_at_postal_point`
and `extra_assurance` to the API. These options were previously ignored. `tracked` remains unsupported
in capabilities v2 requests.
Use `getUnsupportedOptions()` on the request to check which option names will be omitted.
