# Changelog

All notable changes to this project will be documented in this file. See
[Conventional Commits](https://conventionalcommits.org) for commit guidelines.

## [12.0.0-beta.12](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.11...v12.0.0-beta.12) (2026-12-18)

### ⚠ BREAKING CHANGES

* **api:** For users of an earlier v12 beta: after a read,
`BillingDetails::$contact`, `OrderShippingRecipient::$contact` and
`OrderShipping::$pickup` of `Jane\EcommerceApi\Model` hold a generated
model in place of the decoded JSON value: read these fields as models.
`$contribution` and `$insurance` of
`Jane\CoreApiPrivate\Model\RefShippingRulesShipmentOptions` hold a
`RefShippingRulesCurrencyAmountOneOf1`, and are not set when the API
leaves the key out: check them with `isset()`.
`PostConnectTokenBadRequestException::getProblemDetailsInvalidRequestSyntax()`
returns the model of the `anyOf` branch of the answer, or a
`ProblemDetailsInvalidRequestSyntax`: check the class of the result.
`PostConnectRefreshBadRequestException` takes the model of the answer as
its first constructor argument, and
`getConnectRefreshPostResponse400AnyOf()` returns it.
`Jane\EcommerceApi\Client::postWebhooksCommand()` is new and not for
use: read a command with `CommandReader::read()`. See "Changes between
the v12 betas" in `UPGRADE.md`.
* **api:** The classes in
`MyParcelNL\Sdk\Client\Generated\EcommerceApi` are removed: use
`Jane\EcommerceApi` through `EcommerceApiFactory::make()`.
`DpopMiddleware` and `EnumFallback` are removed without a replacement.
The third constructor argument of `CommandRequestVerifier` and
`JwksProvider`, two classes of the v12 betas, is a Symfony
`HttpClientInterface` in place of a Guzzle `ClientInterface`. The SDK no
longer requires `guzzlehttp/guzzle`, `psr/http-client` and
`psr/http-message`: require them in your own `composer.json` when your
code uses them. See "Removed classes" and "Changes between the v12
betas" in `UPGRADE.md`.
* **connect:** The third constructor argument of `ConnectService` is a
Symfony `HttpClientInterface` in place of a Guzzle `ClientInterface`:
pass a client from `Symfony\Component\HttpClient\HttpClient::create()`.
`ConnectException::getResponseHeaders()` gives the header names in lower
case, such as `dpop-nonce`. `ConnectTokenResponse::fromExchange()` and
`fromRefresh()` take the decoded body as an array. See "Services" in
`UPGRADE.md`.
* **api:** `EcommerceApiFactory::make()` returns a
`Jane\EcommerceApi\Client` in place of an `EcommerceApi\Api\DefaultApi`.
Call `postWebhookOrder()` in place of `webhookOrdersPost()` and
`postWebhookProduct()` in place of `webhookProductsPost()`. The
`...Async()`, `...WithHttpInfo()` and `...AsyncWithHttpInfo()` methods
have no replacement. Build orders with `Jane\EcommerceApi\Model\Order`
and its public properties, and read the answer with
`PushResultReader::read()`. For an order or a product that does not
match the spec, `postWebhookOrder()` and `postWebhookProduct()` throw a
`Jane\EcommerceApi\Runtime\Normalizer\ValidationException` and send
nothing. `listInvalidProperties()` has no replacement. When MyParcel
does not accept the call, `postWebhookOrder()` and
`postWebhookProduct()` throw a generated exception from
`Jane\EcommerceApi\Exception`, such as
`PostWebhookOrderBadRequestException`, in place of an
`EcommerceApi\ApiException`: catch
`Jane\EcommerceApi\Exception\ApiException`. An answer with a status or a
content type that the spec does not list for the push, such as a 3xx, a
403, a 429 or a 502, throws a
`Jane\EcommerceApi\Exception\BadResponseException`, which is such an
`ApiException`. A connection error or a timeout throws a Symfony
`TransportExceptionInterface` in place of an
`EcommerceApi\ApiException`: catch it too. See "Order push" in
`UPGRADE.md`.
* **api:** The regenerated e-commerce client changes public models
of the v12 betas. `CommandReader::read()` returns `Command` in place of
`CommandEnvelope`. `Order::$billingDetails` is a `BillingDetails`, and
`OrderBillingDetails` is removed. `PhysicalProperties::$height`,
`$length` and `$width` are a `Dimension`, and
`PhysicalPropertiesHeight`, `PhysicalPropertiesLength` and
`PhysicalPropertiesWidth` are removed. The `$amount` of
`ShipmentOptionsInsurance` and `ShipmentOptionsReturnContributionFee` is
a `Money`, and `ShipmentOptionsInsuranceAmount` and
`ShipmentOptionsReturnContributionFeeAmount` are removed.
`ProblemDetails`, `ProblemDetailsStatus` and `ProblemDetailsType` are
removed. `ConnectTokenPostResponse500` and
`ConnectRefreshPostResponse500`, with their `Error` models, are now
`ConnectTokenPostJsonResponse500` and
`ConnectRefreshPostJsonResponse500`. Each field of `ShipmentOptions` has
the type of its model: set a shipment option to its model, such as
`$options->requiresSignature = new ShipmentOptionsRequiresSignature()`,
because a `stdClass`, an array or `true` throws a `TypeError`.
`OrderShippingDeliveryOptions::$notifyOnDelivery` is an
`OrderShippingDeliveryOptionsNotifyOnDelivery`, and another value throws
a `TypeError`. `ConnectStartConfig::$platform` is a
`ConnectStartConfigPlatform` or a string, and `$version` is a string
with the default `'0.0.1'`: `null` throws a `TypeError` for both. Use
the new names in your types. See "Changes between the v12 betas" in
`UPGRADE.md`.
* **api:** The generated e-commerce client checks a model against
the spec when the model goes out. A model that does not match the spec
throws a `Jane\EcommerceApi\Runtime\Normalizer\ValidationException`, and
nothing is sent: correct the model, or catch the exception.
`CommandReader::read()` converts a scalar of another type to the type of
the field when PHP can do that without loss, such as `"2"` to `2` for
`quantity`, in place of an `InvalidCommandException`: check the value
yourself when you need the exact type.

### build

* **api:** generate all Jane clients from one config ([#732](https://github.com/myparcelnl/sdk/issues/732)) ([f7efb8f](https://github.com/myparcelnl/sdk/commit/f7efb8f842b77872b6d41c86c0e64d9fe168e554))

### :sparkles: New Features

* **api:** build the contact and the pickup of an order with models ([#751](https://github.com/myparcelnl/sdk/issues/751)) ([a777006](https://github.com/myparcelnl/sdk/commit/a77700638f678b6f1de2f69fcd104aed223ef2b5)), closes [janephp#1180](https://github.com/myparcelnl/janephp/issues/1180) [#1182](https://github.com/myparcelnl/sdk/issues/1182) [#1186](https://github.com/myparcelnl/sdk/issues/1186) [janephp#1214](https://github.com/myparcelnl/janephp/issues/1214)
* **api:** read plugin commands into the renamed Command model ([#733](https://github.com/myparcelnl/sdk/issues/733)) ([15ad743](https://github.com/myparcelnl/sdk/commit/15ad74345a7c9521d2f5851eed308a995acb3506))
* **api:** remove the openapi-generator e-commerce client and Guzzle ([#742](https://github.com/myparcelnl/sdk/issues/742)) ([36cdf0e](https://github.com/myparcelnl/sdk/commit/36cdf0e879b8af8c861e9330db911cb308dffb1a))
* **api:** return the Jane client from EcommerceApiFactory::make() ([#740](https://github.com/myparcelnl/sdk/issues/740)) ([4633dc9](https://github.com/myparcelnl/sdk/commit/4633dc9693051371985f7b803a9302692e660e56))
* **connect:** take a Symfony HTTP client in ConnectService ([#741](https://github.com/myparcelnl/sdk/issues/741)) ([2d028a5](https://github.com/myparcelnl/sdk/commit/2d028a540cd101c93154260da37ee1ebc969adc2))

## [12.0.0-beta.11](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.10...v12.0.0-beta.11) (2026-12-02)

### :sparkles: New Features

* **capabilities:** add a class to filter unsupported capabilities ([#748](https://github.com/myparcelnl/sdk/issues/748)) ([835b8a6](https://github.com/myparcelnl/sdk/commit/835b8a64135c20f73d14309669401215d6be1300)), closes [myparcelnl/sdk#744](https://github.com/myparcelnl/sdk/issues/744) [myparcelnl/sdk#745](https://github.com/myparcelnl/sdk/issues/745)

## [12.0.0-beta.10](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.9...v12.0.0-beta.10) (2026-11-23)

### ⚠ BREAKING CHANGES

* **api:** The classes in
`MyParcelNL\Sdk\Client\Generated\CoreApi`, `CoreApiPrivate`, `IamApi`
and `OrderApi` are removed, such as `CoreApi\Api\ShipmentApi`,
`CoreApi\Configuration` and `CoreApi\Model\RefTypesCarrierV2`. Use the
services, or the Jane clients and models in
`MyParcelNL\Sdk\Client\Generated\Jane`: read the models through their
public properties, and use the enum cases, such as
`RefTypesCarrier::Postnl`, instead of the class constants.
`CoreApi\Api\NotificationApi` and the `Notification*` models have no
replacement. A Jane client has other method names, such as `getWhoami()`
for `whoamiGet()`, and no `*Async()` or `*WithHttpInfo()` methods. Pass
the API key, the host, the User-Agent and the headers to
`ShipmentApiFactory::make()` or `IamApiFactory::make()` instead of a
`Configuration`. `EnumFallback::setListener()` no longer gets values of
the Core API, the private Core API, the IAM API or the Order API.
`UPGRADE.md` lists the models with another name, under "Generated
OpenAPI models".
* **shipment:** `ShipmentApiFactory::make()` returns a
`Jane\CoreApi\Client` instead of a `CoreApi\Api\ShipmentApi`. Call the
methods of the Jane client, such as `getShipments()`, or use the
shipment services. The client stops a request when no data arrives for
10 seconds, where v11 stopped it after 10 seconds in total, and it
throws the exceptions of the Jane client: see "The Jane clients" in
`UPGRADE.md`.
* **webhook:** `WebhookService` takes a `Jane\CoreApi\Client` instead
of a `CoreApi\Api\WebhookApi`, and `WebhookApiFactory::make()` returns a
`Jane\CoreApi\Client`. `getAll()` and `getById()` return Jane models
with public properties: read `$subscription->hook`, `->id` and `->url`
instead of `getHook()`, `getId()` and `getUrl()`, and read
`$subscription->payload ?? null`, because a property that the API leaves
out is not set. `WebhookApiFactory::DEFAULT_HTTP_TIMEOUT` is removed: to
set a timeout, pass your own Symfony `HttpClientInterface` to `make()`.
The rules for every service and model on a Jane client are in
`UPGRADE.md`, under "The Jane clients". Catch
`Jane\CoreApi\Exception\ApiException`, the Symfony
`NotEncodableValueException` and the Symfony
`TransportExceptionInterface` instead of `CoreApi\ApiException`, and
read the HTTP status with `getResponse()->getStatusCode()`, not with
`getCode()`. A response with a status that the spec does not list, such
as a 201 for `subscribe()`, or with a content type that is not JSON
throws a `BadResponseException`, which is an `ApiException`: v11 did not
throw for such a 2xx response. A client that you pass to
`WebhookService` keeps its own User-Agent, where v11 sent the User-Agent
of the service with every request. An empty API key throws at the first
request, not in the constructor.
* **capabilities:** `CapabilitiesRequest`, `CapabilitiesResponse` and
`CapabilitiesMapper` are removed. `get()` of `CapabilitiesService` and
`CapabilitiesServiceInterface`, and
`CapabilitiesClientInterface::getCapabilities()`, take a
`Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2` and return a
`Jane\CoreApi\Model\CapabilitiesResponsesCapabilitiesV2`.
`fromShipment()` returns that model too. A class that implements one of
these interfaces must change its signatures. Build the request with the
generated models and enums, with the camelCase field names of the v2
capabilities API, such as `postalCode` and `requiresSignature`, and use
`ShipmentOptionMapper::v2PropertyFromName()` where you called
`getUnsupportedOptions()`. Read `$response->results` instead of
`getPackageTypes()` and the other getters. In
`CapabilitiesService::get()`, a value that the spec does not know throws
a `Jane\CoreApi\Runtime\Normalizer\ValidationException` instead of an
`InvalidArgumentException`. `HttpCapabilitiesClient` takes `($apiKey,
$api, $host)` instead of a `CapabilitiesMapper`, and reads `API_KEY`,
`API_KEY_NL` or `API_KEY_BE` only once, at the first request, so a later
change to the environment has no effect.
`CarrierContractDefinitionsService` takes a `Jane\CoreApi\Client`
instead of a `CoreApi\Api\ShipmentApi`, as the second constructor
argument: it takes `($apiKey, $api, $host)` instead of `($apiKey, $host,
$api)`, and a host as the second argument throws a `TypeError`.
`getContractDefinitions()` takes a
`CapabilitiesPostContractDefinitionsRequestV2Carrier` enum case and
throws a PHP `TypeError` for a string, and returns Jane models with
public properties. The rules for every service and model on a Jane
client are in `UPGRADE.md`, under "The Jane clients": an error response
throws a `Jane\CoreApi\Exception\ApiException` instead of a
`CoreApi\ApiException`, and a client that you pass keeps its own
User-Agent, where v11 sent the User-Agent of the service with every
request.
* **labels:** `ShipmentLabelsService` and `ReturnShipmentService`
take a `Jane\CoreApi\Client` instead of a `CoreApi\Api\ShipmentApi`, and
the host as the third constructor argument instead of a PSR-18 HTTP
client. PHP ignores a fourth argument, so a v11 call with the host as
the fourth argument sends to the default host without an error: pass the
host as the third argument. For an error response they throw a
`Jane\CoreApi\Exception\ApiException` instead of the SDK `ApiException`
or an `InvalidArgumentException`: catch it. `ShipmentLabelsService`
throws `GetShipmentsLabelsNotFoundException` for a 404,
`GetShipmentsLabelsPaymentRequiredException` for a 402 with the content
type `application/vnd.shipment_label_link+json`, and
`GetShipmentsLabelsClientErrorException` or
`GetShipmentsLabelsServerErrorException` for another error with the
content type `application/json` or `application/problem+json`.
`ReturnShipmentService` throws the exceptions of `postShipments()`, such
as `PostShipmentsClientErrorException`. `createRelated()` throws a
`ValidationException` for a row without `parent`, `carrier`, `email` or
`name`, and `createUnrelated()` for a row without `carrier`. What a null
value in a row does depends on the field, such as a `TypeError`, a
`ValidationException` or an empty object in the request: leave the field
out. A response without `shipments` throws an
`InvalidArgumentException`, and a key that the API does not know goes to
the API. The trait
`Services\CoreApi\Concerns\ResolvesPostShipmentsContentType` is removed.
The rules for every service and model on a Jane client are in
`UPGRADE.md`, under "The Jane clients": a response with another content
type throws a `BadResponseException`, a connection error throws a
Symfony `TransportExceptionInterface`, a row with invalid UTF-8 throws a
Symfony `NotEncodableValueException` before the request goes out, and a
client that you pass keeps its own User-Agent. The label requests send
only their own `Accept` value: for an `application/json` error, read
`->message` on the model of the exception.
* **shipment:** `Shipment`, `ShipmentOptions`, `ShipmentCollection`,
`Model\Shipment\Carrier`, `Model\Shipment\PackageType` and the trait
`Services\Shipment\Concerns\EnsuresShipmentReferenceIds` are removed.
`ShipmentCreateService::create()` and `ShipmentPrintService::print()`
take an array of
`Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem`.
`MultiColloShipmentService::splitShipment()`,
`CapabilitiesService::fromShipment()` and
`CapabilitiesServiceInterface::fromShipment()` take that model, so a
class that implements the interface must change its signature.
`Order::getDeliveryOptions()` returns the `...ItemOptions` model, and
`Order::setDeliveryOptions()` takes it. Build a shipment with the
generated models and enums. Use `CoreApiModels::toModel()` only for
input that is already an array. Pass the carrier and the package type as
an id or an enum case, and the delivery type as an id, instead of a v2
name: `ApiMapperService::forCarrier()->idFromV2Name()` and
`ApiMapperService::forPackageType()->idFromV2Name()` convert a name, and
return `null` for a name that they do not know, where `Carrier::toId()`
threw an `InvalidArgumentException`. The `number` of a recipient is a
string, and an int reference identifier of a multi-collo shipment is
kept as a string. The services take a `Jane\CoreApi\Client`.
`ShipmentPrintService` takes the host as the third constructor argument
and no PSR-18 client: PHP ignores a fourth argument, so a v11 call with
the host as the fourth argument sends to the default host without an
error. A shipment that does not match the spec throws a
`Jane\CoreApi\Runtime\Normalizer\ValidationException` before the request
goes out, also more than 100 shipments. The insurance of an order from
the API is a `RefTypesPriceEuro` in cents, and a package type or
delivery type name of an order that the SDK does not know is not set on
its delivery options: read it with `??`. The rules for every service and
model on a Jane client are in `UPGRADE.md`, under "The Jane clients": a
flag of the shipment options, such as `signature`, is the enum case
`RefTypesIntBoolean::True` or `RefTypesIntBoolean::False`, `hidden` of a
shipment that you create takes
`ShipmentPostShipmentsRequestV11DataShipmentsItemHidden::Value1` or the
int, an error response throws a `Jane\CoreApi\Exception\ApiException`,
and a client that you pass keeps its own User-Agent.
* **shipment:** `ShipmentQueryService`, `ShipmentDeleteService` and
`ShipmentTrackTraceService` take a `Jane\CoreApi\Client` instead of a
`CoreApi\Api\ShipmentApi`. `ShipmentQueryService` returns
`Jane\CoreApi\Model\ShipmentDefsShipment` and
`ShipmentTrackTraceService` returns
`Jane\CoreApi\Model\ShipmentDefsTrackTrace` models with public
properties instead of the openapi-generator models with getters: read
`$shipment->barcode` instead of `getBarcode()`, and
`$shipment->recipient->postalCode` instead of
`getRecipient()->getPostalCode()`. The rules for every service and model
on a Jane client are in `UPGRADE.md`, under "The Jane clients": a field
that the API did not send is not initialized, an enum field holds the
enum case or the raw value, a flag of a shipment that
`ShipmentQueryService` returns, such as `hidden`, holds
`RefTypesIntBoolean::True` or `RefTypesIntBoolean::False`, a model has
no setters or array access, a `null` that the spec does not allow makes
the service call throw a PHP `TypeError`, an error response throws a
`Jane\CoreApi\Exception\ApiException`, a client that you pass keeps its
own User-Agent, and an empty API key throws at the first request. Some
fields hold another type than the v11 getter returned, such as
`referenceIdentifier`, `parentId` and `customsDeclaration`: see
"Shipments and track & trace results that a service returns" in
`UPGRADE.md`. `query()` throws an `InvalidArgumentException` for a key
that it does not know or a type that the spec does not allow, sends
`false` as `0` where v11 left the filter out, sends a list of integers
for `carrier_id`, `package_type`, `shipment_type`, `shop_id` or `status`
as `status=1;2` instead of `status=1&status=2`, leaves out one of these
filters for an empty list, and throws for every other array, such as a
list of barcodes: for a list of shipment ids, use `findMany()`. Read an
error body from the model of the exception. For an `application/json`
error, `getCommonResponsesProblem()` returns a
`CommonResponsesUserError` in a `GetShipmentsClientErrorException` and a
`CommonResponsesSystemError` in a `GetShipmentsServerErrorException`,
both with `->message` and `->statusCode`. For an
`application/problem+json` error, it returns a `CommonResponsesProblem`
with `->detail` and `->status`. The PHP return type of the method names
the models of each exception. Check which one you got with `instanceof`.
Use `CoreApiModels::toArray()` where you called `json_encode()` on a
shipment.
* **mapping:** `ApiMapperService::allRows()` and `allDomains()` key a
row by the Jane case name, such as `DhlForYou`, instead of the v11
constant name `DHL_FOR_YOU`.
`ShipmentOptionMapper::v2PropertyFromName()` returns the Jane property
name, such as `requiresSignature`, instead of `requires_signature`. Read
the rows by the new keys, and use the camelCase name where you used the
snake_case name.
* **iam:** `ApiKeyService` takes a `Jane\IamApi\Client` instead of
an `IamApi\Api\DefaultApi`, and `IamApiFactory::make()` returns one.
`getPrincipal()` returns a `Jane\IamApi\Model\PrincipalShop` or
`PrincipalUser` with public properties instead of an
`IamApi\Model\Principal` with getters: read `$principal->shopIds`
instead of `getShopIds()`. `type`, `role`, `platform`, `features` and
`fulfilmentPlatforms` hold enum cases, such as `PrincipalShopType::Shop`
and `Feature::OrderManagement`, or the raw string for a value that the
SDK does not know: compare with the case, or read `->value`. `features`
and `fulfilmentPlatforms` are not set when IAM leaves them out: read
them with `?? []`. `impersonator` is a string or `null` instead of an
`IamApi\Model\PrincipalType`. `getWhoami()` of the client returns the
same models, or the decoded JSON for a principal type that the SDK does
not know. `getPrincipal()` and `isValid()` throw the exceptions of the
Jane IAM client instead of an `IamApi\ApiException`, and `isValid()`
throws a `ClientException` for a 200 without a JSON content type: the
`ApiKeyService` rows of `UPGRADE.md` list each exception, catch them
instead of `IamApi\ApiException`. The client of `IamApiFactory::make()`
stops a request when no data arrives for 10 seconds, instead of after 10
seconds in total: pass your own HTTP client to `make()` to keep a total
timeout.

### :sparkles: New Features

* **api:** remove the openapi-generator Core API, IAM and Order clients ([#714](https://github.com/myparcelnl/sdk/issues/714)) ([d6a13cc](https://github.com/myparcelnl/sdk/commit/d6a13cc612c7a5f252bff26c9587bc55dafd2576)), closes [#697](https://github.com/myparcelnl/sdk/issues/697) [myparcelnl/developer-portal#93](https://github.com/myparcelnl/developer-portal/issues/93)
* **capabilities:** return the capabilities per carrier contract ([#711](https://github.com/myparcelnl/sdk/issues/711)) ([56d6b85](https://github.com/myparcelnl/sdk/commit/56d6b85735d0c93e9f73930660a56e92e47c5282))
* **iam:** return Jane principal models from ApiKeyService ([#705](https://github.com/myparcelnl/sdk/issues/705)) ([9a01f21](https://github.com/myparcelnl/sdk/commit/9a01f2196cc6489b575138e934b7a25d11d8f50f)), closes [#707](https://github.com/myparcelnl/sdk/issues/707)
* **labels:** throw generated exceptions for label and return errors ([#710](https://github.com/myparcelnl/sdk/issues/710)) ([72f482e](https://github.com/myparcelnl/sdk/commit/72f482e27a0c01470e83d61d5ad5b2995533477b))
* **mapping:** use Jane names in ApiMapperService and option mapping ([#706](https://github.com/myparcelnl/sdk/issues/706)) ([48fb8e7](https://github.com/myparcelnl/sdk/commit/48fb8e76f1183285af055d7c35d087c42f66eb96))
* **shipment:** return Jane models from the shipment read services ([#708](https://github.com/myparcelnl/sdk/issues/708)) ([7047915](https://github.com/myparcelnl/sdk/commit/7047915407e38385341edf8dc79ed05491ec28bd))
* **shipment:** return the Jane client from ShipmentApiFactory::make() ([#713](https://github.com/myparcelnl/sdk/issues/713)) ([adb72e5](https://github.com/myparcelnl/sdk/commit/adb72e51bb02815333a035fd7f132340f5949f54))
* **shipment:** take Jane shipment models in create() and print() ([#709](https://github.com/myparcelnl/sdk/issues/709)) ([2a4c179](https://github.com/myparcelnl/sdk/commit/2a4c1796e0dc1d1c678011ef6605ef156ba04e9d))
* **webhook:** return Jane subscription models from WebhookService ([#712](https://github.com/myparcelnl/sdk/issues/712)) ([5c0be30](https://github.com/myparcelnl/sdk/commit/5c0be300072ca0e2c8ef168480aff7d154ea1197)), closes [#714](https://github.com/myparcelnl/sdk/issues/714)

## [12.0.0-beta.9](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.8...v12.0.0-beta.9) (2026-11-17)

## [12.0.0-beta.8](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.7...v12.0.0-beta.8) (2026-11-02)

### :sparkles: New Features

* **api:** add the required order status to the order push ([#717](https://github.com/myparcelnl/sdk/issues/717)) ([5073dfa](https://github.com/myparcelnl/sdk/commit/5073dfa40f34b9f92ed95678f2260e804764c414))

## [12.0.0-beta.7](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.6...v12.0.0-beta.7) (2026-10-26)

### :bug: Bug Fixes

* **api:** fix json_encode of shipments from ShipmentQueryService ([#697](https://github.com/myparcelnl/sdk/issues/697)) ([3bdfa50](https://github.com/myparcelnl/sdk/commit/3bdfa500a0ce2f37044c760dae9df1209a60cb5a))

## [12.0.0-beta.6](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.5...v12.0.0-beta.6) (2026-10-23)

### :sparkles: New Features

* support the external product reference on customs items ([#696](https://github.com/myparcelnl/sdk/issues/696)) ([e026a7b](https://github.com/myparcelnl/sdk/commit/e026a7bce42d631ab0bdbbe273f01d0d4f08b7e1)), closes [#657](https://github.com/myparcelnl/sdk/issues/657) [#659](https://github.com/myparcelnl/sdk/issues/659)

## [12.0.0-beta.5](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.4...v12.0.0-beta.5) (2026-10-22)

### :sparkles: New Features

* **api:** read the commands that MyParcel sends to a plugin ([#689](https://github.com/myparcelnl/sdk/issues/689)) ([b65577f](https://github.com/myparcelnl/sdk/commit/b65577f4fe4d2ec3385e235904f1abcd90be81c3))
* **api:** verify the signature on the commands that MyParcel sends ([#694](https://github.com/myparcelnl/sdk/issues/694)) ([56198e4](https://github.com/myparcelnl/sdk/commit/56198e48782916c8c6bf2fe6224e1fb89aa03586)), closes [#689](https://github.com/myparcelnl/sdk/issues/689)
* **connect:** send the command endpoint when a shop connects ([#688](https://github.com/myparcelnl/sdk/issues/688)) ([7d056ab](https://github.com/myparcelnl/sdk/commit/7d056abcc9a4aa38a2e1045083436c0677020415)), closes [#681](https://github.com/myparcelnl/sdk/issues/681)

## [12.0.0-beta.4](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.3...v12.0.0-beta.4) (2026-10-21)

### :sparkles: New Features

* **api:** support the products webhook in the ecommerce client ([#680](https://github.com/myparcelnl/sdk/issues/680)) ([d59754e](https://github.com/myparcelnl/sdk/commit/d59754ed369f04a1346938c7519cfb1381d24d4c)), closes [#677](https://github.com/myparcelnl/sdk/issues/677)
* **connect:** tell when a shop has to reconnect ([#681](https://github.com/myparcelnl/sdk/issues/681)) ([36282f3](https://github.com/myparcelnl/sdk/commit/36282f3afdef513274d83c3172a9bc3cfa9cf2cb)), closes [#678](https://github.com/myparcelnl/sdk/issues/678)

## [12.0.0-beta.3](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.2...v12.0.0-beta.3) (2026-10-16)

## [12.0.0-beta.2](https://github.com/myparcelnl/sdk/compare/v12.0.0-beta.1...v12.0.0-beta.2) (2026-10-16)

## [12.0.0-beta.1](https://github.com/myparcelnl/sdk/compare/v11.0.0...v12.0.0-beta.1) (2026-10-16)

### ⚠ BREAKING CHANGES

* **api:** These are changes in the generated OpenAPI models in
MyParcelNL\Sdk\Client\Generated, which are now generated with
openapi-generator 7.26.0 instead of 7.12.0.

For users of the services:

- The shipments that ShipmentQueryService returns (ShipmentDefsShipment) have
  different property types. getPickup(), getDropOffPoint() and
  getShippedItems() return generated models instead of plain decoded JSON.
  getCurrency(), getCustomsDeclaration(), getCollectionContact(),
  getExternalProvider() and getOptions() return the shared models
  BillingDefsCurrency, RefShipmentCustomsDeclaration, AccountDefsContact,
  ShipmentDefsExternalProviderPropertiesDisplayName and
  RefShipmentShipmentOptions. getOrigin(), getParentId() and
  getExternalProviderId() return a string or int instead of a wrapper model.
  getCreatedBy() and getModifiedBy() are typed mixed instead of int. They
  still return the same value.
- 111 fields that the API spec marks as nullable now accept null in their
  setter, where v11 threw an InvalidArgumentException, and a null value is
  sent in the request instead of left out. For example
  RefShipmentShipmentOptions::setDeliveryDate(null).
  RefShipmentOptionsInsuranceMax::setInsurance() no longer accepts null.
- When a request body cannot be encoded as JSON, for example because a
  shipment note has invalid UTF-8, the services throw an
  InvalidArgumentException that wraps the JsonException. Before, they threw
  the JsonException.
- MultiColloShipmentService::splitShipment() gives each secondary shipment
  (SecondaryShipmentRequest) a
  ShipmentPostShipmentsRequestV11DataShipmentsInnerPhysicalProperties instead
  of a ShipmentPostShipmentsRequestV11DataShipmentsInnerSecondaryShipmentsInnerPhysicalProperties.

For users of the generated API clients:

- The request methods of every generated Api class throw an
  InvalidArgumentException that wraps the JsonException when the body cannot
  be encoded as JSON.
- The *Async() methods no longer reject the promise with an ApiException when
  the response is not valid JSON. The promise resolves with null.
- Identical inline schemas now share one model, so 35 models are removed.
  For example, use ShipmentPostShipmentsRequestV11DataShipmentsInnerPhysicalProperties
  instead of ShipmentPostShipmentsRequestV11DataShipmentsInnerSecondaryShipmentsInnerPhysicalProperties,
  OrderApi\Model\Money instead of OrderApi\Model\LinePrice, and
  EcommerceApi\Model\BillingDetails instead of EcommerceApi\Model\OrderBillingDetails.
- An inline schema inside an allOf gets AllOf in its model name. For example,
  ShipmentPostReturnShipmentsRequestDataReturnShipmentsInnerSender is now
  ShipmentPostReturnShipmentsRequestDataReturnShipmentsInnerAllOfSender.
- ShippingRulesPatchShippingRulesDataShippingRulesInnerCriteria::getRegion()
  returns RefShippingRulesRegion instead of a string.
- ShipmentResponsesDeliveryOptionsDeliveryPossibility::getType() returns
  ShipmentDefsDeliveryOptionsDeliveryNameV2. The model
  ShipmentResponsesDeliveryOptionsDeliveryPossibilityType is removed.
- These fields are typed mixed instead of int or string, and keep the same
  value: created_by, modified_by, origin, parent_id and external_provider_id
  on SecondaryShipmentResource, and the 11 string fields of
  ShipmentDefsShipmentPropertiesRecipient.
* **shipment:** A parameter that cannot be sent to the `getShipments` API now throws an error, instead of being ignored.
* **auth:** `getKeyMaterial` in the DpopKeyInterface has a typed return value, and returns \OpenSSLAsymmetricKey. Update your implementations to match.
* The minimum supported PHP version is 8.3.

### Build System

* **api:** generate the API clients with openapi-generator 7.26.0 ([1401d84](https://github.com/myparcelnl/sdk/commit/1401d848c83d696f8cab195c901b9985b5987d1b))

### :sparkles: New Features

* bump minimum supported PHP version to 8.3 ([0271d75](https://github.com/myparcelnl/sdk/commit/0271d75f6fae26f845640dd6f92679bf81698466))
* **shipment:** throw an error when the ShipmentQueryService is passed an unknown parameter ([aa32055](https://github.com/myparcelnl/sdk/commit/aa320556077c8fd4ce92f14b58b3c9b70b3ca3d1))

### :bug: Bug Fixes

* **auth:** type OpenSSL asymmetric keys as \OpenSSLAsymmetricKey ([52a3ea1](https://github.com/myparcelnl/sdk/commit/52a3ea199231f141af7d732b1995060b19befa44))
* remove the deprecations that PHP 8.4 and 8.5 report ([7f75cd8](https://github.com/myparcelnl/sdk/commit/7f75cd8b4e977c43306b46c543df90526751c4dd)), closes [#634](https://github.com/myparcelnl/sdk/issues/634)

## [11.0.0](https://github.com/myparcelnl/sdk/compare/v10.7.15...v11.0.0) (2026-10-13)

### Summary

The SDK now uses API clients that are generated from the MyParcel OpenAPI specifications. This lets us release new API changes to the SDK more frequently and faster. v11 replaces the consignment stack (`MyParcelCollection`, the consignment models and the delivery options adapters) with these clients and with service classes on top of them.

- **Shipments**: create, query, delete, labels, print, track & trace, returns and multi-collo use `Shipment`, `ShipmentCollection` and the `Shipment*Service` classes.
- **Webhooks and API keys**: use `WebhookService` and `ApiKeyService`.
- **New**: capabilities, carrier contract definitions, generated clients for the Core API, IAM, Order v2 and the e-commerce API, and MyParcel Connect (OAuth with DPoP).
- **Value mapping**: `ApiMapperService` converts carrier, delivery type and package type values between v1 IDs, v2 names and delivery options names.
- **Removed**: drop-off points. Order v1 (fulfilment) and some legacy web services still work. See "What still works" in UPGRADE.md.
- **PHP**: the requirement does not change (`^7.4 || ^8.0`).

To upgrade, start with [UPGRADE.md](https://github.com/myparcelnl/sdk/blob/v11.0.0/UPGRADE.md). It shows each v10 call next to its v11 replacement. The [PHP SDK v11 guide](https://developer.myparcel.com/guides/php-sdk-v11.html) on the developer portal explains how to use the SDK.

The list below has every change since v10.7.15. The "update API clients" entries bring the latest API changes into the SDK.

### ⚠ BREAKING CHANGES

* **openapi:** loosen and apply consistent validation for enum values, fix required nullables (#623)
* remove legacy consignment stack and finalize v11 migration paths (#615)
* remove dropoff point from maintained code (#589)
* **api:** add clients for iam- and order (v2) services (#590)
* **capabilities:** add capabilities functionality to the SDK (#551)

* remove legacy consignment stack and finalize v11 migration paths ([#615](https://github.com/myparcelnl/sdk/issues/615)) ([8e7bf22](https://github.com/myparcelnl/sdk/commit/8e7bf226a9fa658dbe10a4d269a339a980bc4fec))

### :sparkles: New Features

* accept request headers on the shipment api factory and order save ([#654](https://github.com/myparcelnl/sdk/issues/654)) ([af37a94](https://github.com/myparcelnl/sdk/commit/af37a949348f38bb81d316514508bb1858afa274))
* add carrier contract definitions service ([#619](https://github.com/myparcelnl/sdk/issues/619)) ([4d10df2](https://github.com/myparcelnl/sdk/commit/4d10df2c3536408bdf85fb403ff08d9e871efcb8))
* add pickup support to capabilities request ([8968981](https://github.com/myparcelnl/sdk/commit/8968981edaf450b7ceeed2800263e17cb98c199a))
* **api:** add clients for iam- and order (v2) services ([#590](https://github.com/myparcelnl/sdk/issues/590)) ([5dcff2c](https://github.com/myparcelnl/sdk/commit/5dcff2cf794a35eddac2c6c9e38221e343460d17))
* **api:** add private coreapi client for shipping rules ([#617](https://github.com/myparcelnl/sdk/issues/617)) ([48dbee8](https://github.com/myparcelnl/sdk/commit/48dbee820ddb058f23360f9b1357838799a63d1d))
* **api:** add the ecommerce api factory ([#646](https://github.com/myparcelnl/sdk/issues/646)) ([809863c](https://github.com/myparcelnl/sdk/commit/809863c4fa80026e66e40031eaf8a62f0b96b176)), closes [#645](https://github.com/myparcelnl/sdk/issues/645)
* **api:** generate the ecommerce api client ([#643](https://github.com/myparcelnl/sdk/issues/643)) ([88a1977](https://github.com/myparcelnl/sdk/commit/88a1977d44b1afe1a81122c182f6054e5b595673))
* **api:** include API updates in releases ([a42b978](https://github.com/myparcelnl/sdk/commit/a42b97882c7cb260310ca1df4b527c1fbd38c8a3))
* **api:** update API clients ([658d49f](https://github.com/myparcelnl/sdk/commit/658d49f51b5ff52275960ccee2b8f37692c72b27))
* **api:** update API clients ([#594](https://github.com/myparcelnl/sdk/issues/594)) ([dc9addb](https://github.com/myparcelnl/sdk/commit/dc9addb9a795dc088d68d66b5618aeaaf3fb15a0))
* **api:** update API clients ([#597](https://github.com/myparcelnl/sdk/issues/597)) ([d771ebe](https://github.com/myparcelnl/sdk/commit/d771ebeddca38aedd0267be9800f7cceb31cc4c1))
* **api:** update API clients ([#601](https://github.com/myparcelnl/sdk/issues/601)) ([09a6c99](https://github.com/myparcelnl/sdk/commit/09a6c9992077cb898205a6ca1eda9109ba996ae4))
* **api:** update API clients ([#603](https://github.com/myparcelnl/sdk/issues/603)) ([e73d7a8](https://github.com/myparcelnl/sdk/commit/e73d7a898dd733df90632a025aa828920dbe51be))
* **api:** update API clients ([#604](https://github.com/myparcelnl/sdk/issues/604)) ([6e570d3](https://github.com/myparcelnl/sdk/commit/6e570d322e0ed48a7bdadc327243eb2e9de84443))
* **api:** update API clients ([#608](https://github.com/myparcelnl/sdk/issues/608)) ([11d17cc](https://github.com/myparcelnl/sdk/commit/11d17cc070eb0dc8df472ff1740465d38a9bea4c))
* **api:** update API clients ([#610](https://github.com/myparcelnl/sdk/issues/610)) ([82d9ad9](https://github.com/myparcelnl/sdk/commit/82d9ad9c7075ec6cadcaee51d857d98145ad62e9))
* **api:** update API clients ([#621](https://github.com/myparcelnl/sdk/issues/621)) ([e944f0f](https://github.com/myparcelnl/sdk/commit/e944f0f9823850a7593bfb939230a9378dd33978))
* **api:** update API clients ([#622](https://github.com/myparcelnl/sdk/issues/622)) ([ee94860](https://github.com/myparcelnl/sdk/commit/ee9486020804d92c291c6ee22dc2b7efa4c5a3fe))
* **api:** update API clients ([#633](https://github.com/myparcelnl/sdk/issues/633)) ([cccc3e3](https://github.com/myparcelnl/sdk/commit/cccc3e3c89dfa067c3c28e13404b266758ea245c))
* **api:** update API clients ([#637](https://github.com/myparcelnl/sdk/issues/637)) ([4e1e58b](https://github.com/myparcelnl/sdk/commit/4e1e58b7a810c985f24696a7cff43bffaff1f3a7))
* **api:** update API clients ([#655](https://github.com/myparcelnl/sdk/issues/655)) ([092e81f](https://github.com/myparcelnl/sdk/commit/092e81f07cdd058c3bda45da7ac3fdd2222c7628))
* capabilities from shipments ([#584](https://github.com/myparcelnl/sdk/issues/584)) ([3c5a6bc](https://github.com/myparcelnl/sdk/commit/3c5a6bcdcda646a47ebdbfec1b326ecb25a3ada2))
* **capabilities:** add capabilities functionality to the SDK ([#551](https://github.com/myparcelnl/sdk/issues/551)) ([41d76e0](https://github.com/myparcelnl/sdk/commit/41d76e04899ca02d67d85c73e06952308f0de34a))
* **connect:** add connect config, state and storage contract ([#639](https://github.com/myparcelnl/sdk/issues/639)) ([9f93d1a](https://github.com/myparcelnl/sdk/commit/9f93d1a4e522745b9241a5bd79ff8e17cc4ced1e))
* **connect:** add DPoP crypto primitives ([#638](https://github.com/myparcelnl/sdk/issues/638)) ([fd4a30f](https://github.com/myparcelnl/sdk/commit/fd4a30f2c9ffb9a8bd4b489739dc2bebfd441bb5))
* **connect:** add the connect proof of concept ([#649](https://github.com/myparcelnl/sdk/issues/649)) ([7b1843a](https://github.com/myparcelnl/sdk/commit/7b1843af0b20b053169309b36a688bef5a5d8c6d))
* **connect:** add the connect service and its transport ([#641](https://github.com/myparcelnl/sdk/issues/641)) ([85ccefc](https://github.com/myparcelnl/sdk/commit/85ccefcfe7ac4f4c36ff8e4bf8d1005a020a67ff))
* **connect:** sign ecommerce requests with DPoP ([#645](https://github.com/myparcelnl/sdk/issues/645)) ([8214bfe](https://github.com/myparcelnl/sdk/commit/8214bfecb5bc65f7b5a63d8a82d339a52ca9d854))
* derive API mappings from generated definitions ([#642](https://github.com/myparcelnl/sdk/issues/642)) ([7573721](https://github.com/myparcelnl/sdk/commit/7573721cdb683e07d81231cc779ad1148fec7ff5))
* introduce label- and track & trace services for shipment domain ([#588](https://github.com/myparcelnl/sdk/issues/588)) ([22b97fa](https://github.com/myparcelnl/sdk/commit/22b97fa9dd31109cbbeb6003b5a3f2c3d7ba5021))
* introduce shipment query, delete, return and multi-collo services ([#596](https://github.com/myparcelnl/sdk/issues/596)) ([a0773b3](https://github.com/myparcelnl/sdk/commit/a0773b3fb47aa5d62fbaee477823b7aada0f4d7c))
* **openapi:** loosen and apply consistent validation for enum values, fix required nullables ([#623](https://github.com/myparcelnl/sdk/issues/623)) ([9d20c57](https://github.com/myparcelnl/sdk/commit/9d20c57642f7548e1003fdee985f66d6f42a0340)), closes [OpenAPITools/openapi-generator#22292](https://github.com/OpenAPITools/openapi-generator/issues/22292) [OpenAPITools/openapi-generator#22292](https://github.com/OpenAPITools/openapi-generator/issues/22292)
* remove dropoff point from maintained code ([#589](https://github.com/myparcelnl/sdk/issues/589)) ([d7d9f0c](https://github.com/myparcelnl/sdk/commit/d7d9f0cf7332daf1b1996ecbe82c4ff4dc50a04f))
* Shipment-first create flow (generated Core API client) ([#587](https://github.com/myparcelnl/sdk/issues/587)) ([4bff98a](https://github.com/myparcelnl/sdk/commit/4bff98accfb37abe9587a1884b7e16bbff413575))

### :bug: Bug Fixes

* accept tracktrace sender email values ([83dcb2a](https://github.com/myparcelnl/sdk/commit/83dcb2a1aa29dcc0cbff3844389e4a5cfc397f6e))
* add Italian carriers to legacy factory ([9f2e75d](https://github.com/myparcelnl/sdk/commit/9f2e75d50c1baf481447a095c858d6ef36031dce))
* align service calls with regenerated user-agent parameter ([35be807](https://github.com/myparcelnl/sdk/commit/35be80739b74ca981aee4e27134b6aa9e8b5add2))
* **api:** fix `isBusiness` defaulting to `true` rathern than `null` in capabilities requests ([#631](https://github.com/myparcelnl/sdk/issues/631)) ([847d86f](https://github.com/myparcelnl/sdk/commit/847d86f1c6c9ceaf982dd68b76d005d299f0f9c3))
* **ci:** correct phpunit coverage exclude path to ./src/Client/Generated ([1335e9d](https://github.com/myparcelnl/sdk/commit/1335e9dc645993151530e691f23e2320de4753ca)), closes [#590](https://github.com/myparcelnl/sdk/issues/590)
* conform to json standard in composer ([e4faff5](https://github.com/myparcelnl/sdk/commit/e4faff51dc6058329b29ec0368e7c6b6bed43752))
* consumer portal link mapping ([#620](https://github.com/myparcelnl/sdk/issues/620)) ([a38d977](https://github.com/myparcelnl/sdk/commit/a38d9776b997fcfd81301c1f1b1da626b78235c0))
* harden v11 shipment service wrappers against spec/client drift ([#614](https://github.com/myparcelnl/sdk/issues/614)) ([1a43a87](https://github.com/myparcelnl/sdk/commit/1a43a877c7d632bb64ca3cd5dd597a4e7bb3ec6b))
* **openapi:** fix monetary amounts not being serialized ([#598](https://github.com/myparcelnl/sdk/issues/598)) ([8fe3148](https://github.com/myparcelnl/sdk/commit/8fe31486e9487daba7ad995f736475b0d7f485c4))
* override iam principal deserialization ([#611](https://github.com/myparcelnl/sdk/issues/611)) ([d190cbf](https://github.com/myparcelnl/sdk/commit/d190cbf3fe3dd2bff29131a88b0f72ebcd0283a6))
* pass tracktrace user agent correctly ([bcabf79](https://github.com/myparcelnl/sdk/commit/bcabf7945bb0e0f78a8c90b9b4ef06bdb2c72593))
* replace deprecated JSON encoding ([#635](https://github.com/myparcelnl/sdk/issues/635)) ([04d81e2](https://github.com/myparcelnl/sdk/commit/04d81e268289444880402bf819021948e2cee4ee))
* **v11:** security fix tar vulnerability and update @myparcel-dev/semantic-release-config ([#600](https://github.com/myparcelnl/sdk/issues/600)) ([a82c1bb](https://github.com/myparcelnl/sdk/commit/a82c1bb58d53a76867ab41145e9237311fcf6809))
* **v11:** Shipment extends correct generated class ([5510e6b](https://github.com/myparcelnl/sdk/commit/5510e6b8ebb20b110ffe66c63589e4e464907e90))

### :rewind: Reverts

* Revert "ci: block broken release action" ([36352e0](https://github.com/myparcelnl/sdk/commit/36352e022338772381dc8abb2df59bcfd011ba8e))

## [11.0.0-beta.37](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.36...v11.0.0-beta.37) (2026-10-06)


### :sparkles: New Features

* **api:** update API clients ([#655](https://github.com/myparcelnl/sdk/issues/655)) ([092e81f](https://github.com/myparcelnl/sdk/commit/092e81f07cdd058c3bda45da7ac3fdd2222c7628))

## [11.0.0-beta.36](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.35...v11.0.0-beta.36) (2026-10-01)


### :sparkles: New Features

* accept request headers on the shipment api factory and order save ([#654](https://github.com/myparcelnl/sdk/issues/654)) ([af37a94](https://github.com/myparcelnl/sdk/commit/af37a949348f38bb81d316514508bb1858afa274))

## [11.0.0-beta.35](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.34...v11.0.0-beta.35) (2026-09-18)


### :sparkles: New Features

* derive API mappings from generated definitions ([#642](https://github.com/myparcelnl/sdk/issues/642)) ([7573721](https://github.com/myparcelnl/sdk/commit/7573721cdb683e07d81231cc779ad1148fec7ff5))

## [11.0.0-beta.34](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.33...v11.0.0-beta.34) (2026-09-15)


### :sparkles: New Features

* **api:** add the ecommerce api factory ([#646](https://github.com/myparcelnl/sdk/issues/646)) ([809863c](https://github.com/myparcelnl/sdk/commit/809863c4fa80026e66e40031eaf8a62f0b96b176)), closes [#645](https://github.com/myparcelnl/sdk/issues/645) [#645](https://github.com/myparcelnl/sdk/issues/645) [#645](https://github.com/myparcelnl/sdk/issues/645)
* **api:** generate the ecommerce api client ([#643](https://github.com/myparcelnl/sdk/issues/643)) ([88a1977](https://github.com/myparcelnl/sdk/commit/88a1977d44b1afe1a81122c182f6054e5b595673)), closes [#638](https://github.com/myparcelnl/sdk/issues/638)
* **connect:** add connect config, state and storage contract ([#639](https://github.com/myparcelnl/sdk/issues/639)) ([9f93d1a](https://github.com/myparcelnl/sdk/commit/9f93d1a4e522745b9241a5bd79ff8e17cc4ced1e)), closes [#643](https://github.com/myparcelnl/sdk/issues/643)
* **connect:** add DPoP crypto primitives ([#638](https://github.com/myparcelnl/sdk/issues/638)) ([fd4a30f](https://github.com/myparcelnl/sdk/commit/fd4a30f2c9ffb9a8bd4b489739dc2bebfd441bb5))
* **connect:** add the connect proof of concept ([#649](https://github.com/myparcelnl/sdk/issues/649)) ([7b1843a](https://github.com/myparcelnl/sdk/commit/7b1843af0b20b053169309b36a688bef5a5d8c6d)), closes [#646](https://github.com/myparcelnl/sdk/issues/646)
* **connect:** add the connect service and its transport ([#641](https://github.com/myparcelnl/sdk/issues/641)) ([85ccefc](https://github.com/myparcelnl/sdk/commit/85ccefcfe7ac4f4c36ff8e4bf8d1005a020a67ff)), closes [#639](https://github.com/myparcelnl/sdk/issues/639)
* **connect:** sign ecommerce requests with DPoP ([#645](https://github.com/myparcelnl/sdk/issues/645)) ([8214bfe](https://github.com/myparcelnl/sdk/commit/8214bfecb5bc65f7b5a63d8a82d339a52ca9d854)), closes [#641](https://github.com/myparcelnl/sdk/issues/641)

## [11.0.0-beta.33](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.32...v11.0.0-beta.33) (2026-08-24)


### :sparkles: New Features

* **api:** update API clients ([#637](https://github.com/myparcelnl/sdk/issues/637)) ([9b48696](https://github.com/myparcelnl/sdk/commit/9b48696c1fdea83126d09e6f2b71c270b321e6e4))

## [11.0.0-beta.32](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.31...v11.0.0-beta.32) (2026-08-18)


### :bug: Bug Fixes

* replace deprecated JSON encoding ([#635](https://github.com/myparcelnl/sdk/issues/635)) ([583641a](https://github.com/myparcelnl/sdk/commit/583641a4ee270197dcbec7c99844364f37f7161d))

## [11.0.0-beta.31](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.30...v11.0.0-beta.31) (2026-07-30)


### :sparkles: New Features

* **api:** update API clients ([#633](https://github.com/myparcelnl/sdk/issues/633)) ([5e7e49e](https://github.com/myparcelnl/sdk/commit/5e7e49ec6df592c47dfe13a9158d0794388d21c9))

## [11.0.0-beta.30](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.29...v11.0.0-beta.30) (2026-07-14)


### :bug: Bug Fixes

* **api:** fix `isBusiness` defaulting to `true` rathern than `null` in capabilities requests ([#631](https://github.com/myparcelnl/sdk/issues/631)) ([44f2f63](https://github.com/myparcelnl/sdk/commit/44f2f631a51a104b089bdeabcaca3e81330f812a))

## [11.0.0-beta.29](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.28...v11.0.0-beta.29) (2026-07-09)


### ⚠ BREAKING CHANGES

* **openapi:** loosen and apply consistent validation for enum values, fix required nullables (#623)

### :sparkles: New Features

* **openapi:** loosen and apply consistent validation for enum values, fix required nullables ([#623](https://github.com/myparcelnl/sdk/issues/623)) ([2164721](https://github.com/myparcelnl/sdk/commit/2164721c572844cb1350f9aa407bbdd18e6a1660)), closes [OpenAPITools/openapi-generator#22292](https://github.com/OpenAPITools/openapi-generator/issues/22292) [OpenAPITools/openapi-generator#22292](https://github.com/OpenAPITools/openapi-generator/issues/22292)

## [11.0.0-beta.28](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.27...v11.0.0-beta.28) (2026-06-24)


### :sparkles: New Features

* **api:** update API clients ([#622](https://github.com/myparcelnl/sdk/issues/622)) ([aadda1a](https://github.com/myparcelnl/sdk/commit/aadda1a9ac391415da9cb9dacd0ca50ddbfe4903))

## [11.0.0-beta.27](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.26...v11.0.0-beta.27) (2026-06-24)


### :bug: Bug Fixes

* accept tracktrace sender email values ([34d60ae](https://github.com/myparcelnl/sdk/commit/34d60ae2ab83f878cfbf5045db87dbb0e81ca359))

## [11.0.0-beta.26](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.25...v11.0.0-beta.26) (2026-06-24)


### :bug: Bug Fixes

* align service calls with regenerated user-agent parameter ([cd5d37f](https://github.com/myparcelnl/sdk/commit/cd5d37f1152709b406f3c0eaab5ab9b74f429fec))

## [11.0.0-beta.25](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.24...v11.0.0-beta.25) (2026-06-24)


### :bug: Bug Fixes

* pass tracktrace user agent correctly ([1c87b32](https://github.com/myparcelnl/sdk/commit/1c87b32a3d1fab16f22407bae07fba225bf726be))

## [11.0.0-beta.24](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.23...v11.0.0-beta.24) (2026-06-24)


### :sparkles: New Features

* **api:** update API clients ([#621](https://github.com/myparcelnl/sdk/issues/621)) ([fb413c2](https://github.com/myparcelnl/sdk/commit/fb413c2320b96065080f9a323473de1efb5f2c67))

## [11.0.0-beta.23](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.22...v11.0.0-beta.23) (2026-06-24)


### :bug: Bug Fixes

* consumer portal link mapping ([#620](https://github.com/myparcelnl/sdk/issues/620)) ([c258878](https://github.com/myparcelnl/sdk/commit/c258878778e39f4a394939097f7d005bdb21e589))

## [11.0.0-beta.22](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.21...v11.0.0-beta.22) (2026-06-09)


### ⚠ BREAKING CHANGES

* remove legacy consignment stack and finalize v11 migration paths (#615)

* remove legacy consignment stack and finalize v11 migration paths ([#615](https://github.com/myparcelnl/sdk/issues/615)) ([ac6103c](https://github.com/myparcelnl/sdk/commit/ac6103cb0e2cd98e3a4e20a9b3662e2e8f3fbfce))

## [11.0.0-beta.21](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.20...v11.0.0-beta.21) (2026-06-08)


### :sparkles: New Features

* add carrier contract definitions service ([#619](https://github.com/myparcelnl/sdk/issues/619)) ([20d000a](https://github.com/myparcelnl/sdk/commit/20d000a31ea9c3ddbf9f5353bba37458ebc892b4))

## [11.0.0-beta.20](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.19...v11.0.0-beta.20) (2026-06-01)


### :bug: Bug Fixes

* add Italian carriers to legacy factory ([94669d6](https://github.com/myparcelnl/sdk/commit/94669d681e04dce9a786471993e870b5e51ea84d))

## [11.0.0-beta.19](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.18...v11.0.0-beta.19) (2026-05-21)


### :sparkles: New Features

* **api:** add private coreapi client for shipping rules ([#617](https://github.com/myparcelnl/sdk/issues/617)) ([1b0ac66](https://github.com/myparcelnl/sdk/commit/1b0ac66acbfe7ae37cba788269bc87f1a9ae44c3))

## [11.0.0-beta.18](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.17...v11.0.0-beta.18) (2026-05-15)


### :bug: Bug Fixes

* **ci:** correct phpunit coverage exclude path to ./src/Client/Generated ([e9af8da](https://github.com/myparcelnl/sdk/commit/e9af8dad28eb81e1c371bb757ef9c96ac015d38c)), closes [#590](https://github.com/myparcelnl/sdk/issues/590)

## [11.0.0-beta.17](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.16...v11.0.0-beta.17) (2026-04-16)


### :bug: Bug Fixes

* harden v11 shipment service wrappers against spec/client drift ([#614](https://github.com/myparcelnl/sdk/issues/614)) ([8da1df9](https://github.com/myparcelnl/sdk/commit/8da1df9c4f3868517d399c7962ed828409f1c8b9))

## [11.0.0-beta.16](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.15...v11.0.0-beta.16) (2026-04-13)

## [11.0.0-beta.15](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.14...v11.0.0-beta.15) (2026-04-09)


### :bug: Bug Fixes

* override iam principal deserialization ([#611](https://github.com/myparcelnl/sdk/issues/611)) ([459a957](https://github.com/myparcelnl/sdk/commit/459a9572587f68252151081367062aaff8de04a9))

## [11.0.0-beta.14](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.13...v11.0.0-beta.14) (2026-04-08)


### :sparkles: New Features

* **api:** update API clients ([#610](https://github.com/myparcelnl/sdk/issues/610)) ([1942dca](https://github.com/myparcelnl/sdk/commit/1942dcad2718b7ab5c1c36ebb00a3e0a39b59c20))

## [11.0.0-beta.13](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.12...v11.0.0-beta.13) (2026-04-08)

## [11.0.0-beta.12](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.11...v11.0.0-beta.12) (2026-04-07)


### :sparkles: New Features

* **api:** update API clients ([#608](https://github.com/myparcelnl/sdk/issues/608)) ([f92a508](https://github.com/myparcelnl/sdk/commit/f92a508b33737b9736d747fe90d260d90eeac9c6))

## [11.0.0-beta.11](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.10...v11.0.0-beta.11) (2026-03-24)


### :bug: Bug Fixes

* **v11:** security fix tar vulnerability and update @myparcel-dev/semantic-release-config ([#600](https://github.com/myparcelnl/sdk/issues/600)) ([60bda93](https://github.com/myparcelnl/sdk/commit/60bda93a68c776c4e8c5202a3c058192a9ed4f1e))


### :sparkles: New Features

* **api:** update API clients ([#603](https://github.com/myparcelnl/sdk/issues/603)) ([bd4342c](https://github.com/myparcelnl/sdk/commit/bd4342ce6c350cdd2f7941fc90ca102050abb4fa))
* **api:** update API clients ([#604](https://github.com/myparcelnl/sdk/issues/604)) ([625b153](https://github.com/myparcelnl/sdk/commit/625b15398ddc2f604c560b337b11d39dcf39f5bc))
* introduce shipment query, delete, return and multi-collo services ([#596](https://github.com/myparcelnl/sdk/issues/596)) ([1c8bbda](https://github.com/myparcelnl/sdk/commit/1c8bbdae5f6baf10eb47bf0aaebb728f388564cb))

## [11.0.0-beta.10](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.9...v11.0.0-beta.10) (2026-03-18)


### :sparkles: New Features

* **api:** update API clients ([cf62321](https://github.com/myparcelnl/sdk/commit/cf62321a8e988fdf1071a50ad4b0c46ee0a543f1))

## [11.0.0-beta.9](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.8...v11.0.0-beta.9) (2026-03-16)


### :sparkles: New Features

* **api:** update API clients ([#601](https://github.com/myparcelnl/sdk/issues/601)) ([c99f14f](https://github.com/myparcelnl/sdk/commit/c99f14f840fc100dc2339a76c1b5350667469e6e))

## [11.0.0-beta.8](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.7...v11.0.0-beta.8) (2026-03-16)


### :bug: Bug Fixes

* **openapi:** fix monetary amounts not being serialized ([#598](https://github.com/myparcelnl/sdk/issues/598)) ([c62efda](https://github.com/myparcelnl/sdk/commit/c62efdace82edd42babc8e00ace88d099f5e5496))

## [11.0.0-beta.7](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.6...v11.0.0-beta.7) (2026-03-10)


### :sparkles: New Features

* **api:** update API clients ([#597](https://github.com/myparcelnl/sdk/issues/597)) ([da449c6](https://github.com/myparcelnl/sdk/commit/da449c64f04e2b826750c542feb133581109ee45))

## [11.0.0-beta.6](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.5...v11.0.0-beta.6) (2026-03-05)


### :sparkles: New Features

* introduce label- and track & trace services for shipment domain ([#588](https://github.com/myparcelnl/sdk/issues/588)) ([0198cc2](https://github.com/myparcelnl/sdk/commit/0198cc2a7c0235521d218a12edb9ef5c42ef92ff))

## [11.0.0-beta.5](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.4...v11.0.0-beta.5) (2026-03-02)


### :sparkles: New Features

* Shipment-first create flow (generated Core API client) ([#587](https://github.com/myparcelnl/sdk/issues/587)) ([82a1555](https://github.com/myparcelnl/sdk/commit/82a155595f70ac4cde386fc3b61873a4d4aef6a7))

## [11.0.0-beta.4](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.3...v11.0.0-beta.4) (2026-03-02)


### ⚠ BREAKING CHANGES

* remove dropoff point from maintained code (#589)

### :sparkles: New Features

* remove dropoff point from maintained code ([#589](https://github.com/myparcelnl/sdk/issues/589)) ([98376de](https://github.com/myparcelnl/sdk/commit/98376ded89b875c0a5100d350850c47f326dc392))

## [11.0.0-beta.3](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.2...v11.0.0-beta.3) (2026-02-27)


### :sparkles: New Features

* **api:** update API clients ([#594](https://github.com/myparcelnl/sdk/issues/594)) ([4b94bd5](https://github.com/myparcelnl/sdk/commit/4b94bd59c21e332f3ed637523707713db4fd950d))

## [11.0.0-beta.2](https://github.com/myparcelnl/sdk/compare/v11.0.0-beta.1...v11.0.0-beta.2) (2026-02-26)


### :sparkles: New Features

* **api:** include API updates in releases ([32a1098](https://github.com/myparcelnl/sdk/commit/32a109840d301d9a3059e90d8ed708f8e84eb8a1))

## [11.0.0-beta.1](https://github.com/myparcelnl/sdk/compare/v10.7.5...v11.0.0-beta.1) (2026-02-24)


### ⚠ BREAKING CHANGES

* **api:** add clients for iam- and order (v2) services (#590)
* **capabilities:** add capabilities functionality to the SDK (#551)

### :bug: Bug Fixes

* conform to json standard in composer ([4bee915](https://github.com/myparcelnl/sdk/commit/4bee915c15e84b2fa952fbbe153ee0e75333a1cd))
* **v11:** Shipment extends correct generated class ([f00275f](https://github.com/myparcelnl/sdk/commit/f00275f8b0b8462cc48b3dda97f0d955ef225478))


### :sparkles: New Features

* add pickup support to capabilities request ([9b59497](https://github.com/myparcelnl/sdk/commit/9b5949704db837835c96bc814fdcad30e857d2e6))
* **api:** add clients for iam- and order (v2) services ([#590](https://github.com/myparcelnl/sdk/issues/590)) ([bc75b9d](https://github.com/myparcelnl/sdk/commit/bc75b9dabaa43adc3a3ca2315f0e0e63bd3b5875))
* capabilities from shipments ([#584](https://github.com/myparcelnl/sdk/issues/584)) ([7178156](https://github.com/myparcelnl/sdk/commit/71781561a1a2a2dd7ee574a78ac01181a7f5e307))
* **capabilities:** add capabilities functionality to the SDK ([#551](https://github.com/myparcelnl/sdk/issues/551)) ([c286a44](https://github.com/myparcelnl/sdk/commit/c286a44cc8675dd51cf97dbd82517161f45a66be))

## [10.7.15](https://github.com/myparcelnl/sdk/compare/v10.7.14...v10.7.15) (2026-10-08)

## [10.7.14](https://github.com/myparcelnl/sdk/compare/v10.7.13...v10.7.14) (2026-09-29)

## [10.7.13](https://github.com/myparcelnl/sdk/compare/v10.7.12...v10.7.13) (2026-09-10)

## [10.7.12](https://github.com/myparcelnl/sdk/compare/v10.7.11...v10.7.12) (2026-09-09)

## [10.7.11](https://github.com/myparcelnl/sdk/compare/v10.7.10...v10.7.11) (2026-07-09)

## [10.7.10](https://github.com/myparcelnl/sdk/compare/v10.7.9...v10.7.10) (2026-07-09)

## [10.7.9](https://github.com/myparcelnl/sdk/compare/v10.7.8...v10.7.9) (2026-07-09)

## [10.7.8](https://github.com/myparcelnl/sdk/compare/v10.7.7...v10.7.8) (2026-07-09)

## [10.7.7](https://github.com/myparcelnl/sdk/compare/v10.7.6...v10.7.7) (2026-07-07)


### :bug: Bug Fixes

* **security:** fix tar vulnerability ([#599](https://github.com/myparcelnl/sdk/issues/599)) ([75b31f9](https://github.com/myparcelnl/sdk/commit/75b31f9b2552ea6b69b4348da387e8e7672cf614))

## [10.7.6](https://github.com/myparcelnl/sdk/compare/v10.7.5...v10.7.6) (2026-05-08)


### :bug: Bug Fixes

* update small package weight ([#616](https://github.com/myparcelnl/sdk/issues/616)) ([8829679](https://github.com/myparcelnl/sdk/commit/88296790e2006ec429ea77e56c83316d35d36a0c))

## [10.7.5](https://github.com/myparcelnl/sdk/compare/v10.7.4...v10.7.5) (2026-01-30)


### :bug: Bug Fixes

* output standard compliant pdfs ([#583](https://github.com/myparcelnl/sdk/issues/583)) ([3b2252d](https://github.com/myparcelnl/sdk/commit/3b2252dba8b56cfe9a854ca69d5ad9e08a65cd20))

## [10.7.4](https://github.com/myparcelnl/sdk/compare/v10.7.3...v10.7.4) (2026-01-19)


### :bug: Bug Fixes

* make test for dpd location code ([#560](https://github.com/myparcelnl/sdk/issues/560)) ([59829df](https://github.com/myparcelnl/sdk/commit/59829df42086327c4071e0281fbbb27396ddd815))

## [10.7.3](https://github.com/myparcelnl/sdk/compare/v10.7.2...v10.7.3) (2026-01-19)


### :bug: Bug Fixes

* **support:** fix strings limit length being influenced by the trim marker ([#575](https://github.com/myparcelnl/sdk/issues/575)) ([43934f2](https://github.com/myparcelnl/sdk/commit/43934f2f73832ee0e279248d4741418b6ba5ebca))

## [10.7.2](https://github.com/myparcelnl/sdk/compare/v10.7.1...v10.7.2) (2026-01-15)


### :bug: Bug Fixes

* correctly to array account general settings ([#570](https://github.com/myparcelnl/sdk/issues/570)) ([33831a9](https://github.com/myparcelnl/sdk/commit/33831a9cfd180b2180e271ac0a3cef3bddc201c1))

## [10.7.1](https://github.com/myparcelnl/sdk/compare/v10.7.0...v10.7.1) (2026-01-15)


### :bug: Bug Fixes

* pass priority delivery to order api ([#572](https://github.com/myparcelnl/sdk/issues/572)) ([e473da4](https://github.com/myparcelnl/sdk/commit/e473da4cce5ef92381be3e1a8be48770e2a68224))

## [10.7.0](https://github.com/myparcelnl/sdk/compare/v10.6.0...v10.7.0) (2026-01-05)


### :sparkles: New Features

* add priority_delivery option for PostNL mailbox (BBP Prio 24h) ([#571](https://github.com/myparcelnl/sdk/issues/571)) ([d50f1e2](https://github.com/myparcelnl/sdk/commit/d50f1e2e2b8b98becb96640af36c2eea20473afa))

## [10.6.0](https://github.com/myparcelnl/sdk/compare/v10.5.0...v10.6.0) (2025-12-17)


### :sparkles: New Features

* add direct printing ([#563](https://github.com/myparcelnl/sdk/issues/563)) ([23ef818](https://github.com/myparcelnl/sdk/commit/23ef81892494a86720979ed790f8212121fce615))

## [10.5.0](https://github.com/myparcelnl/sdk/compare/v10.4.1...v10.5.0) (2025-12-11)


### :sparkles: New Features

* expose account general settings ([#568](https://github.com/myparcelnl/sdk/issues/568)) ([5475570](https://github.com/myparcelnl/sdk/commit/5475570815298c7deac34ad1c2a226b31938add2))

## [10.4.1](https://github.com/myparcelnl/sdk/compare/v10.4.0...v10.4.1) (2025-11-28)


### :bug: Bug Fixes

* return multicollo correctly ([#567](https://github.com/myparcelnl/sdk/issues/567)) ([07380db](https://github.com/myparcelnl/sdk/commit/07380db119a8e7851df1c56e28d0e8cfe0d90506))

## [10.4.0](https://github.com/myparcelnl/sdk/compare/v10.3.6...v10.4.0) (2025-11-24)


### :sparkles: New Features

* add trunkrs ([#559](https://github.com/myparcelnl/sdk/issues/559)) ([b4c3820](https://github.com/myparcelnl/sdk/commit/b4c3820ef14ace6f93732f1cf97d228586c7dcd1))

## [10.3.6](https://github.com/myparcelnl/sdk/compare/v10.3.5...v10.3.6) (2025-11-21)


### :bug: Bug Fixes

* fix some php 8.4 deprecated errors ([#566](https://github.com/myparcelnl/sdk/issues/566)) ([b73fb86](https://github.com/myparcelnl/sdk/commit/b73fb86194818fbda1692e489e0e48a437ce71ac))

## [10.3.5](https://github.com/myparcelnl/sdk/compare/v10.3.4...v10.3.5) (2025-11-21)


### :bug: Bug Fixes

* prevent unallowed combinations of shipment options ([#562](https://github.com/myparcelnl/sdk/issues/562)) ([8841e65](https://github.com/myparcelnl/sdk/commit/8841e65c8609a4ee467d60eec4ca260ccc1352ea))

## [10.3.4](https://github.com/myparcelnl/sdk/compare/v10.3.3...v10.3.4) (2025-11-21)


### :bug: Bug Fixes

* return correct shipment by api key ([#564](https://github.com/myparcelnl/sdk/issues/564)) ([7286dd0](https://github.com/myparcelnl/sdk/commit/7286dd0bc65c6cde6d2974e439732cb00de3afb4))

## [10.3.3](https://github.com/myparcelnl/sdk/compare/v10.3.2...v10.3.3) (2025-11-20)


### :bug: Bug Fixes

* Fix the rule to check for both NL and BE and correct the insurance value by converting to cents ([#555](https://github.com/myparcelnl/sdk/issues/555)) ([7508828](https://github.com/myparcelnl/sdk/commit/75088288f5daccddc5241d845d080f3d1d84a769))

## [10.3.2](https://github.com/myparcelnl/sdk/compare/v10.3.1...v10.3.2) (2025-11-11)


### :bug: Bug Fixes

* prevent api error retail network id null value found ([#561](https://github.com/myparcelnl/sdk/issues/561)) ([3dbf72c](https://github.com/myparcelnl/sdk/commit/3dbf72c454f27de102a1c667dfe055b5d14bb661))

## [10.3.1](https://github.com/myparcelnl/sdk/compare/v10.3.0...v10.3.1) (2025-11-06)


### :bug: Bug Fixes

* accept pdf’s of any version ([#557](https://github.com/myparcelnl/sdk/issues/557)) ([be4c0c6](https://github.com/myparcelnl/sdk/commit/be4c0c6fdb88ac08013423aa9d65f63f287b2a6d))

## [10.3.0](https://github.com/myparcelnl/sdk/compare/v10.2.0...v10.3.0) (2025-10-22)


### :sparkles: New Features

* refactor platform naming to proposition for future API transition ([#554](https://github.com/myparcelnl/sdk/issues/554)) ([a4c4640](https://github.com/myparcelnl/sdk/commit/a4c4640164bad79fd82419509b452a99de9e361e))

## [10.2.0](https://github.com/myparcelnl/sdk/compare/v10.1.0...v10.2.0) (2025-09-15)


### :sparkles: New Features

* add GLS support ([#549](https://github.com/myparcelnl/sdk/issues/549)) ([2440625](https://github.com/myparcelnl/sdk/commit/24406259a3e5b7f40dbaab0eb117e84ad9b66a05))

## [10.1.0](https://github.com/myparcelnl/sdk/compare/v10.0.1...v10.1.0) (2025-07-25)


### :sparkles: New Features

* support UPS pickup locations in API shipment requests ([#542](https://github.com/myparcelnl/sdk/issues/542)) ([5c7297a](https://github.com/myparcelnl/sdk/commit/5c7297abf761d075835e366768294b74c3f2be72))

## [10.0.1](https://github.com/myparcelnl/sdk/compare/v10.0.0...v10.0.1) (2025-07-18)


### :bug: Bug Fixes

* **api:** add TrackTraces endpoint support to Consignment ([#537](https://github.com/myparcelnl/sdk/issues/537)) ([2ed938b](https://github.com/myparcelnl/sdk/commit/2ed938bba2d7453c5131b44f73f94cdd93a3a6ba))

## [10.0.0](https://github.com/myparcelnl/sdk/compare/v9.0.2...v10.0.0) (2025-07-15)


### ⚠ BREAKING CHANGES

* use correct ups constants (#538)

### :bug: Bug Fixes

* use correct ups constants ([#538](https://github.com/myparcelnl/sdk/issues/538)) ([983f39f](https://github.com/myparcelnl/sdk/commit/983f39f8f52cfd37a62cfb23f5281cdc06b02b13))

## [9.0.2](https://github.com/myparcelnl/sdk/compare/v9.0.1...v9.0.2) (2025-07-09)


### :bug: Bug Fixes

* **php-sdk:** correctly pass attributes for each multi-collo shipment ([#533](https://github.com/myparcelnl/sdk/issues/533)) ([a589056](https://github.com/myparcelnl/sdk/commit/a589056b5981642837f76851a1f575e6d4cd59d1))

## [9.0.1](https://github.com/myparcelnl/sdk/compare/v9.0.0...v9.0.1) (2025-06-27)


### :bug: Bug Fixes

* update UPS tests ([#534](https://github.com/myparcelnl/sdk/issues/534)) ([dfed8be](https://github.com/myparcelnl/sdk/commit/dfed8be02358266aa5f33dbe82637ae94db81d5f))

## [9.0.0](https://github.com/myparcelnl/sdk/compare/v8.1.1...v9.0.0) (2025-05-06)


### ⚠ BREAKING CHANGES

* delete carrier 8 (UPS) (#529)

### :sparkles: New Features

* delete carrier 8 (UPS) ([#529](https://github.com/myparcelnl/sdk/issues/529)) ([b1b0d34](https://github.com/myparcelnl/sdk/commit/b1b0d34b896a0bfe83d9b82efe08609fed8b0d36))

## [8.1.1](https://github.com/myparcelnl/sdk/compare/v8.1.0...v8.1.1) (2025-04-15)


### :bug: Bug Fixes

* work with multiple api keys in collections ([#527](https://github.com/myparcelnl/sdk/issues/527)) ([b19fb7b](https://github.com/myparcelnl/sdk/commit/b19fb7b6e4a6e1d3d2f8586d88d49a18038fdfe7))

## [8.1.0](https://github.com/myparcelnl/sdk/compare/v8.0.0...v8.1.0) (2025-04-09)


### :sparkles: New Features

* add support for UPS carrier 12 and 13 ([#526](https://github.com/myparcelnl/sdk/issues/526)) ([8ddfcb6](https://github.com/myparcelnl/sdk/commit/8ddfcb658e51d17ae6ab0fed6b22038486675f8c))

## [8.0.0](https://github.com/myparcelnl/sdk/compare/v7.25.1...v8.0.0) (2025-03-25)


### ⚠ BREAKING CHANGES

* remove src from namespace and deprecated items (#520)

### :sparkles: New Features

* remove src from namespace and deprecated items ([#520](https://github.com/myparcelnl/sdk/issues/520)) ([22fe3f0](https://github.com/myparcelnl/sdk/commit/22fe3f02833e232a1ea5d2ae11c13c2847d0c8a3))

## [7.25.1](https://github.com/myparcelnl/sdk/compare/v7.25.0...v7.25.1) (2025-03-18)


### :bug: Bug Fixes

* use sender for unrelated return ([#525](https://github.com/myparcelnl/sdk/issues/525)) ([a1e8279](https://github.com/myparcelnl/sdk/commit/a1e82790315093a9f0c730199744d707d3e24a6e))

## [7.25.0](https://github.com/myparcelnl/sdk/compare/v7.24.0...v7.25.0) (2025-03-14)


### :sparkles: New Features

* allow delivery date to be used with DHLForYou ([#511](https://github.com/myparcelnl/sdk/issues/511)) ([2d4f6b8](https://github.com/myparcelnl/sdk/commit/2d4f6b83bbd8fa4709617dd7e992db3559fcc5ce))

## [7.24.0](https://github.com/myparcelnl/sdk/compare/v7.23.0...v7.24.0) (2025-03-05)


### :sparkles: New Features

* support printerless return ([#524](https://github.com/myparcelnl/sdk/issues/524)) ([352de54](https://github.com/myparcelnl/sdk/commit/352de5488f37c510a8f60148748449541a97fce7))

## [7.23.0](https://github.com/myparcelnl/sdk/compare/v7.22.1...v7.23.0) (2025-03-05)


### :sparkles: New Features

* support creating unrelated returns ([#523](https://github.com/myparcelnl/sdk/issues/523)) ([786d1a7](https://github.com/myparcelnl/sdk/commit/786d1a711f4d34bcbf29f8920d488251bfe7f835))

## [7.22.1](https://github.com/myparcelnl/sdk/compare/v7.22.0...v7.22.1) (2025-02-18)


### :bug: Bug Fixes

* allow leading zero for hs code classification ([#522](https://github.com/myparcelnl/sdk/issues/522)) ([604773f](https://github.com/myparcelnl/sdk/commit/604773f1fcbbc5b6d4803db1183bbf8eba964bb8))

## [7.22.0](https://github.com/myparcelnl/sdk/compare/v7.21.0...v7.22.0) (2025-01-15)


### :sparkles: New Features

* allow sender with feature header ([#517](https://github.com/myparcelnl/sdk/issues/517)) ([ce6d623](https://github.com/myparcelnl/sdk/commit/ce6d623e808fceac04941d8102bae2e768086fb6))

## [7.21.0](https://github.com/myparcelnl/sdk/compare/v7.20.1...v7.21.0) (2025-01-02)


### :sparkles: New Features

* throw relevant error when no pdfs are received ([#516](https://github.com/myparcelnl/sdk/issues/516)) ([35ac23a](https://github.com/myparcelnl/sdk/commit/35ac23a978a7ad9774eaa7d419087363eed889e7))

## [7.20.1](https://github.com/myparcelnl/sdk/compare/v7.20.0...v7.20.1) (2024-12-20)


### :bug: Bug Fixes

* allow ark3 as number suffix ([#515](https://github.com/myparcelnl/sdk/issues/515)) ([acf1b2e](https://github.com/myparcelnl/sdk/commit/acf1b2ef4ca3c3127189ddb908a06ab293d40bd2))

## [7.20.0](https://github.com/myparcelnl/sdk/compare/v7.19.0...v7.20.0) (2024-11-15)


### :sparkles: New Features

* Allow saturday delivery for DHLForYou ([#510](https://github.com/myparcelnl/sdk/issues/510)) ([f33483e](https://github.com/myparcelnl/sdk/commit/f33483e804a168801a8dcb4a47b8a82163d13bf3))

## [7.19.0](https://github.com/myparcelnl/sdk/compare/v7.18.1...v7.19.0) (2024-11-14)


### :sparkles: New Features

* **carriers:** add ups shipping options ([#509](https://github.com/myparcelnl/sdk/issues/509)) ([dbaf617](https://github.com/myparcelnl/sdk/commit/dbaf6176f7a1b34e405e63ad9b14a67facf3787f))

## [7.18.1](https://github.com/myparcelnl/sdk/compare/v7.18.0...v7.18.1) (2024-11-07)


### :bug: Bug Fixes

* support capital letters in box number detection ([#508](https://github.com/myparcelnl/sdk/issues/508)) ([98d4a0d](https://github.com/myparcelnl/sdk/commit/98d4a0de33808225ee7a6a1a96212a3334aeaa45))

## [7.18.0](https://github.com/myparcelnl/sdk/compare/v7.17.0...v7.18.0) (2024-10-23)


### :bug: Bug Fixes

* comment out default weight in BpostConsignment model ([#499](https://github.com/myparcelnl/sdk/issues/499)) ([1e01ce2](https://github.com/myparcelnl/sdk/commit/1e01ce272874af419a69e2ba20d6a3ed36b51ea2))


### :sparkles: New Features

* add receipt code ([#507](https://github.com/myparcelnl/sdk/issues/507)) ([e794021](https://github.com/myparcelnl/sdk/commit/e794021b4bdbcc553c29627bb95f3947386de4e3))

## [7.17.0](https://github.com/myparcelnl/sdk/compare/v7.16.2...v7.17.0) (2024-09-30)


### :sparkles: New Features

* allow small package with DHLForYou ([#506](https://github.com/myparcelnl/sdk/issues/506)) ([43b9694](https://github.com/myparcelnl/sdk/commit/43b96946831e59877d45d3004871bf7dfe51b352))

## [7.16.2](https://github.com/myparcelnl/sdk/compare/v7.16.1...v7.16.2) (2024-09-24)


### :bug: Bug Fixes

* **export:** export addresses consistently ([#502](https://github.com/myparcelnl/sdk/issues/502)) ([049a1ac](https://github.com/myparcelnl/sdk/commit/049a1ac5e948bcbb10bd09804eacfbd5e48a12df))

## [7.16.1](https://github.com/myparcelnl/sdk/compare/v7.16.0...v7.16.1) (2024-09-19)


### :bug: Bug Fixes

* fix error physical properties DHLForYou ([#504](https://github.com/myparcelnl/sdk/issues/504)) ([7159c79](https://github.com/myparcelnl/sdk/commit/7159c79af18d11d91f1e4e20a4921faac7dd944b))

## [7.16.0](https://github.com/myparcelnl/sdk/compare/v7.15.4...v7.16.0) (2024-09-10)


### :sparkles: New Features

* prevent api errors for long person and company names ([#486](https://github.com/myparcelnl/sdk/issues/486)) ([5bb9271](https://github.com/myparcelnl/sdk/commit/5bb927192dd5f8b69137e592447ee27146509075))

## [7.15.4](https://github.com/myparcelnl/sdk/compare/v7.15.3...v7.15.4) (2024-08-13)


### :bug: Bug Fixes

* resolve error for small package BE creation ([#497](https://github.com/myparcelnl/sdk/issues/497)) ([05131e4](https://github.com/myparcelnl/sdk/commit/05131e4214effd5ab5da76a4e754e7c23b48ffc6))

## [7.15.3](https://github.com/myparcelnl/sdk/compare/v7.15.2...v7.15.3) (2024-08-08)


### :bug: Bug Fixes

* **splitstreet:** ensure box separator for be address ([#496](https://github.com/myparcelnl/sdk/issues/496)) ([2997ac8](https://github.com/myparcelnl/sdk/commit/2997ac8a5aa58dbcd87201a74b2a5c01c5532daf))

## [7.15.2](https://github.com/myparcelnl/sdk/compare/v7.15.1...v7.15.2) (2024-08-02)


### :bug: Bug Fixes

* **split-street:** get actual matches from belgium split street regex ([#494](https://github.com/myparcelnl/sdk/issues/494)) ([0bc97fd](https://github.com/myparcelnl/sdk/commit/0bc97fd80b11e4238436c74269a18e6916f53967))

## [7.15.1](https://github.com/myparcelnl/sdk/compare/v7.15.0...v7.15.1) (2024-07-23)


### :bug: Bug Fixes

* prevent adding array to int calculating total value ([#492](https://github.com/myparcelnl/sdk/issues/492)) ([ebc2ff8](https://github.com/myparcelnl/sdk/commit/ebc2ff8459c9c77b617789e8a76992fff0ddf928))

## [7.15.0](https://github.com/myparcelnl/sdk/compare/v7.14.1...v7.15.0) (2024-07-18)


### :rewind: Reverts

* revert unnecessary change ([be0b704](https://github.com/myparcelnl/sdk/commit/be0b7040d96148bfb3b5ca913e06fb5f50db1265))


### :sparkles: New Features

* add row insurance possibilities ([#489](https://github.com/myparcelnl/sdk/issues/489)) ([0fda2f2](https://github.com/myparcelnl/sdk/commit/0fda2f23d2ae638c2bfdfaca3c85d61c91957a92))

## [7.14.1](https://github.com/myparcelnl/sdk/compare/v7.14.0...v7.14.1) (2024-06-24)


### :bug: Bug Fixes

* fix physical properties constructor ([#485](https://github.com/myparcelnl/sdk/issues/485)) ([89ee368](https://github.com/myparcelnl/sdk/commit/89ee368cbfdd855796c4f73c3b55883525bba3ca))

## [7.14.0](https://github.com/myparcelnl/sdk/compare/v7.13.2...v7.14.0) (2024-06-21)


### :sparkles: New Features

* add physical properties properly ([#483](https://github.com/myparcelnl/sdk/issues/483)) ([d7e508c](https://github.com/myparcelnl/sdk/commit/d7e508c331cbe73b6df122e679e5f5418051b56d))

## [7.13.2](https://github.com/myparcelnl/sdk/compare/v7.13.1...v7.13.2) (2024-05-29)


### :bug: Bug Fixes

* remove dpd default weight ([#482](https://github.com/myparcelnl/sdk/issues/482)) ([070456f](https://github.com/myparcelnl/sdk/commit/070456fc1cc1a8a22b7540dfda966e6f8f89a06d))

## [7.13.1](https://github.com/myparcelnl/sdk/compare/v7.13.0...v7.13.1) (2024-04-22)


### :bug: Bug Fixes

* make shipmentOptions and pickupLocation properties snake_case for backwards compatibility ([#481](https://github.com/myparcelnl/sdk/issues/481)) ([f4ec38d](https://github.com/myparcelnl/sdk/commit/f4ec38d78615c16d6b4485279bb796cfb68b9f0d))

## [7.13.0](https://github.com/myparcelnl/sdk/compare/v7.12.1...v7.13.0) (2024-04-11)


### :sparkles: New Features

* allow package type mailbox for dpd ([#475](https://github.com/myparcelnl/sdk/issues/475)) ([a1326a3](https://github.com/myparcelnl/sdk/commit/a1326a3cb6241226b45c9835ace7ef32ae325e12))

## [7.12.1](https://github.com/myparcelnl/sdk/compare/v7.12.0...v7.12.1) (2024-04-05)


### :bug: Bug Fixes

* remove instabox ([#478](https://github.com/myparcelnl/sdk/issues/478)) ([20b74e6](https://github.com/myparcelnl/sdk/commit/20b74e6e6062eda5215358b4d24300bec127693d))

## [7.12.0](https://github.com/myparcelnl/sdk/compare/v7.11.0...v7.12.0) (2024-03-25)


### :sparkles: New Features

* add international bbp ([#476](https://github.com/myparcelnl/sdk/issues/476)) ([453c590](https://github.com/myparcelnl/sdk/commit/453c59079c9befcd38db066a7fdcae1ef7743a86))

## [7.11.0](https://github.com/myparcelnl/sdk/compare/v7.10.1...v7.11.0) (2024-03-13)


### :sparkles: New Features

* add package type package_small ([#471](https://github.com/myparcelnl/sdk/issues/471)) ([dd72573](https://github.com/myparcelnl/sdk/commit/dd72573c968d9634e7f765e917bd26555f5db17d))

## [7.10.1](https://github.com/myparcelnl/sdk/compare/v7.10.0...v7.10.1) (2024-02-29)


### :bug: Bug Fixes

* retail_network_id null value found ([#473](https://github.com/myparcelnl/sdk/issues/473)) ([63113cc](https://github.com/myparcelnl/sdk/commit/63113cc01514a304788d4d9f48c0c5c4a0df3d1c))

## [7.10.0](https://github.com/myparcelnl/sdk/compare/v7.9.1...v7.10.0) (2024-02-01)


### :sparkles: New Features

* **consignment:** add state property ([#469](https://github.com/myparcelnl/sdk/issues/469)) ([3488251](https://github.com/myparcelnl/sdk/commit/3488251f211a77654039ce44ab0aaa12ffe1d979))

## [7.9.1](https://github.com/myparcelnl/sdk/compare/v7.9.0...v7.9.1) (2024-01-18)


### :bug: Bug Fixes

* **fulfilment:** export physical properties ([#465](https://github.com/myparcelnl/sdk/issues/465)) ([b7ea460](https://github.com/myparcelnl/sdk/commit/b7ea4609d61b2e39a7278d8bc6bcd30b6585d186))

## [7.9.0](https://github.com/myparcelnl/sdk/compare/v7.8.5...v7.9.0) (2023-12-08)


### :sparkles: New Features

* add carrier ups ([#463](https://github.com/myparcelnl/sdk/issues/463)) ([5ec154c](https://github.com/myparcelnl/sdk/commit/5ec154c3919d957ae69df47c2d62ead25edce1fa))

## [7.8.5](https://github.com/myparcelnl/sdk/compare/v7.8.4...v7.8.5) (2023-12-04)


### :bug: Bug Fixes

* correct dpd shipment options ([#464](https://github.com/myparcelnl/sdk/issues/464)) ([e454e13](https://github.com/myparcelnl/sdk/commit/e454e1361b0c9348fcd63fd8ddf6a961c9a1f459))

## [7.8.4](https://github.com/myparcelnl/sdk/compare/v7.8.3...v7.8.4) (2023-10-26)


### :bug: Bug Fixes

* **consignment:** replace part of box separator instead of fullstreet ([#441](https://github.com/myparcelnl/sdk/issues/441)) ([a2f1e29](https://github.com/myparcelnl/sdk/commit/a2f1e29b55d94be22b208869a88af6281fb2b544))

## [7.8.3](https://github.com/myparcelnl/sdk/compare/v7.8.2...v7.8.3) (2023-10-04)


### :bug: Bug Fixes

* ensure signature for europlus and parcel connect ([#460](https://github.com/myparcelnl/sdk/issues/460)) ([87a6931](https://github.com/myparcelnl/sdk/commit/87a6931bea4598cab9196319585f6cedde8df6f2))

## [7.8.2](https://github.com/myparcelnl/sdk/compare/v7.8.1...v7.8.2) (2023-09-13)


### :bug: Bug Fixes

* allow 10 digit classification numbers ([#459](https://github.com/myparcelnl/sdk/issues/459)) ([595943a](https://github.com/myparcelnl/sdk/commit/595943a901aad1314248b27f5485935a7d917002))

## [7.8.1](https://github.com/myparcelnl/sdk/compare/v7.8.0...v7.8.1) (2023-09-13)


### :bug: Bug Fixes

* correct label positions doc block ([#458](https://github.com/myparcelnl/sdk/issues/458)) ([318c6e3](https://github.com/myparcelnl/sdk/commit/318c6e34802ad7ccc181647174f90b631668cb70))

## [7.8.0](https://github.com/myparcelnl/sdk/compare/v7.7.7...v7.8.0) (2023-07-17)


### :sparkles: New Features

* **fulfilment:** add order notes ([#456](https://github.com/myparcelnl/sdk/issues/456)) ([c8e2b5b](https://github.com/myparcelnl/sdk/commit/c8e2b5b5202417e124a55311c65f113632ed541c))

## [7.7.7](https://github.com/myparcelnl/sdk/compare/v7.7.6...v7.7.7) (2023-07-17)


### :bug: Bug Fixes

* **shipment:** fix setItemValueArray method ([#454](https://github.com/myparcelnl/sdk/issues/454)) ([e206068](https://github.com/myparcelnl/sdk/commit/e2060689ea21ce654f403058279a1ec89f7dfeb8))

## [7.7.6](https://github.com/myparcelnl/sdk/compare/v7.7.5...v7.7.6) (2023-07-10)


### :bug: Bug Fixes

* **encode:** use carrier specific options logic ([#455](https://github.com/myparcelnl/sdk/issues/455)) ([51bffc3](https://github.com/myparcelnl/sdk/commit/51bffc3512fbc0feeff45e22220df36cd3eeda30))

## [7.7.5](https://github.com/myparcelnl/sdk/compare/v7.7.4...v7.7.5) (2023-04-11)


### :bug: Bug Fixes

* default to postnl when carrier id is invalid ([#452](https://github.com/myparcelnl/sdk/issues/452)) ([fb1304d](https://github.com/myparcelnl/sdk/commit/fb1304defa799fa5b7233e8943cf07881cb43863))

## [7.7.4](https://github.com/myparcelnl/sdk/compare/v7.7.3...v7.7.4) (2023-04-04)


### :bug: Bug Fixes

* remove instabox from carrierfactory ([#449](https://github.com/myparcelnl/sdk/issues/449)) ([5bb7bee](https://github.com/myparcelnl/sdk/commit/5bb7bee160b438cc175a5e407e2eba5fcfbe37cb))

## [7.7.3](https://github.com/myparcelnl/sdk/compare/v7.7.2...v7.7.3) (2023-03-14)


### :bug: Bug Fixes

* keep fixed length when truncating with str::limit ([#433](https://github.com/myparcelnl/sdk/issues/433)) ([0d9cd02](https://github.com/myparcelnl/sdk/commit/0d9cd026159b4c1a7d97015e1767830b160dea6d))

## [7.7.2](https://github.com/myparcelnl/sdk/compare/v7.7.1...v7.7.2) (2023-03-03)


### :bug: Bug Fixes

* add valid insurance amounts for nl to be for postnl ([#448](https://github.com/myparcelnl/sdk/issues/448)) ([94e69f0](https://github.com/myparcelnl/sdk/commit/94e69f07c21825d94752c4774ae9daa272608cd1))

## [7.7.1](https://github.com/myparcelnl/sdk/compare/v7.7.0...v7.7.1) (2023-03-01)


### :bug: Bug Fixes

* add exceptions for dhl carriers ([#447](https://github.com/myparcelnl/sdk/issues/447)) ([959b232](https://github.com/myparcelnl/sdk/commit/959b2327ad8975e64fd7e6d32706da586c5af9e0))

## [7.7.0](https://github.com/myparcelnl/sdk/compare/v7.6.2...v7.7.0) (2023-02-24)


### :sparkles: New Features

* add all dhl carriers ([#446](https://github.com/myparcelnl/sdk/issues/446)) ([0d1cb21](https://github.com/myparcelnl/sdk/commit/0d1cb2127b971d7190c81140229abeb0e95e6f25))

## [7.6.2](https://github.com/myparcelnl/sdk/compare/v7.6.1...v7.6.2) (2023-02-20)


### :bug: Bug Fixes

* **consignment:** add croatian country code ([#444](https://github.com/myparcelnl/sdk/issues/444)) ([526e007](https://github.com/myparcelnl/sdk/commit/526e007532aa99375d8bad1b5a76661ba9c9da07)), closes [#443](https://github.com/myparcelnl/sdk/issues/443)
* **consignment:** type error on getting shop id ([#436](https://github.com/myparcelnl/sdk/issues/436)) ([aae620a](https://github.com/myparcelnl/sdk/commit/aae620a9ecbdde2deaf51ec850c9c3b1aaa48925))
* use correct insurance format ([#445](https://github.com/myparcelnl/sdk/issues/445)) ([78318aa](https://github.com/myparcelnl/sdk/commit/78318aa1404574fc93c89a250c6079e295e90317))

## [7.6.1](https://github.com/myparcelnl/sdk/compare/v7.6.0...v7.6.1) (2023-01-02)


### :bug: Bug Fixes

* **consignment:** make insurance possibilities cc parameter optional ([2bf29b0](https://github.com/myparcelnl/sdk/commit/2bf29b0435d8dc9d98faf4cf7d9ffa6f03ce76e4))

## [7.6.0](https://github.com/myparcelnl/sdk/compare/v7.5.1...v7.6.0) (2022-12-30)


### :sparkles: New Features

* add insurance possibilities for eu shipments ([#429](https://github.com/myparcelnl/sdk/issues/429)) ([da725c8](https://github.com/myparcelnl/sdk/commit/da725c8e66875b14fe9daff472bdafabbef68373))

## [7.5.1](https://github.com/myparcelnl/sdk/compare/v7.5.0...v7.5.1) (2022-12-16)


### :bug: Bug Fixes

* **collection:** allow array in toArray ([#434](https://github.com/myparcelnl/sdk/issues/434)) ([73bfd46](https://github.com/myparcelnl/sdk/commit/73bfd463f537ab7d547021cb96e01a50c0851743))

## [7.5.0](https://github.com/myparcelnl/sdk/compare/v7.4.4...v7.5.0) (2022-12-05)


### :sparkles: New Features

* add carrier dhl ([#428](https://github.com/myparcelnl/sdk/issues/428)) ([d1d56cf](https://github.com/myparcelnl/sdk/commit/d1d56cf96b7bcedf94a1d335749409773a6a8471))

## [7.4.4](https://github.com/myparcelnl/sdk/compare/v7.4.3...v7.4.4) (2022-09-09)


### :bug: Bug Fixes

* remove lockfile ([563fd76](https://github.com/myparcelnl/sdk/commit/563fd76201f41a60c11a63f26a7b3985c1f4ddba))

## [7.4.3](https://github.com/myparcelnl/sdk/compare/v7.4.2...v7.4.3) (2022-07-20)


### :bug: Bug Fixes

* allow null as pickup location country ([#426](https://github.com/myparcelnl/sdk/issues/426)) ([7af1e83](https://github.com/myparcelnl/sdk/commit/7af1e83081f28620064b38da13abaea5a632351d))

## [7.4.2](https://github.com/myparcelnl/sdk/compare/v7.4.1...v7.4.2) (2022-07-14)


### :bug: Bug Fixes

* support a maximum of 6 characters for the classification ([#425](https://github.com/myparcelnl/sdk/issues/425)) ([4bea27b](https://github.com/myparcelnl/sdk/commit/4bea27b36eb7d491095d5f11c99bb7be973b5c2d))

## [7.4.1](https://github.com/myparcelnl/sdk/compare/v7.4.0...v7.4.1) (2022-07-12)


### :bug: Bug Fixes

* import closure in helpers ([6e540b2](https://github.com/myparcelnl/sdk/commit/6e540b26b7cca5adb6de19aede67191a7c708914))

## [7.4.0](https://github.com/myparcelnl/sdk/compare/v7.3.1...v7.4.0) (2022-07-11)


### :sparkles: New Features

* add helper function checking empty values in array ([#423](https://github.com/myparcelnl/sdk/issues/423)) ([f0e6549](https://github.com/myparcelnl/sdk/commit/f0e65494daa40576745c42cdf301662365d781fc))

## [7.3.1](https://github.com/myparcelnl/sdk/compare/v7.3.0...v7.3.1) (2022-07-11)


### :bug: Bug Fixes

* consignment status given default value ([#424](https://github.com/myparcelnl/sdk/issues/424)) ([0df494e](https://github.com/myparcelnl/sdk/commit/0df494e358d3cf80b196e5a7d2ef687a7f7c705d))

## [7.3.0](https://github.com/myparcelnl/sdk/compare/v7.2.2...v7.3.0) (2022-06-16)


### :sparkles: New Features

* add order status webhook and add shipments to order ([#414](https://github.com/myparcelnl/sdk/issues/414)) ([ae89f92](https://github.com/myparcelnl/sdk/commit/ae89f92b4063b4f08da40b199c121732a38fce60))
* add weight validation to consignment ([#411](https://github.com/myparcelnl/sdk/issues/411)) ([d2cf46e](https://github.com/myparcelnl/sdk/commit/d2cf46eeb12d9d4d658ad61fd73e23d2041754f5))


### :bug: Bug Fixes

* adjust instabox shipment for ConsignmentAdapter usage ([#406](https://github.com/myparcelnl/sdk/issues/406)) ([ab0e6c7](https://github.com/myparcelnl/sdk/commit/ab0e6c756b5dd46958e476edc3619e138df56ac5))
* restore deprecated constant ([#416](https://github.com/myparcelnl/sdk/issues/416)) ([ffffa0d](https://github.com/myparcelnl/sdk/commit/ffffa0d2360809bf91f4bd9d2fb1669b9c37d71a))

### [7.2.2](https://github.com/myparcelnl/sdk/compare/v7.2.1...v7.2.2) (2022-04-15)


### :bug: Bug Fixes

* add drop-off point validation for orders ([#407](https://github.com/myparcelnl/sdk/issues/407)) ([0b6aa79](https://github.com/myparcelnl/sdk/commit/0b6aa7966d3f66d8de929c0ddebdda4c8f68a62f))

### [7.2.1](https://github.com/myparcelnl/sdk/compare/v7.2.0...v7.2.1) (2022-04-11)


### :bug: Bug Fixes

* **consignment:** allow omitting insurance field ([#409](https://github.com/myparcelnl/sdk/issues/409)) ([810ac4e](https://github.com/myparcelnl/sdk/commit/810ac4e46f82b8d8726a08d360b1f26fb7fad243))

## [7.2.0](https://github.com/myparcelnl/sdk/compare/v7.1.0...v7.2.0) (2022-04-11)


### :bug: Bug Fixes

* allow 6 characters for number suffix ([#399](https://github.com/myparcelnl/sdk/issues/399)) ([05f9ff3](https://github.com/myparcelnl/sdk/commit/05f9ff37dc578b81d03dfa9c6eb7339b143560f2))
* **consignment:** fix insurance from api not being set ([#396](https://github.com/myparcelnl/sdk/issues/396)) ([ffe8a87](https://github.com/myparcelnl/sdk/commit/ffe8a878ba77c63224bafe8b883a1cf163424c49))
* cut off label description at 45 characters ([ff9aae5](https://github.com/myparcelnl/sdk/commit/ff9aae53d7772b42f62319cffa9e1a7732632521))


### :sparkles: New Features

* account for pickup with shipment options ([#395](https://github.com/myparcelnl/sdk/issues/395)) ([3ce7ad9](https://github.com/myparcelnl/sdk/commit/3ce7ad9192383fa39b3e45deb25151b733e0ef43))
* add HasInstance trait ([#402](https://github.com/myparcelnl/sdk/issues/402)) ([6ee0506](https://github.com/myparcelnl/sdk/commit/6ee0506669db5031e0c3ab797e5645dfb302e4ba))
* allow omitting delivery date with pickup ([#401](https://github.com/myparcelnl/sdk/issues/401)) ([f1603f0](https://github.com/myparcelnl/sdk/commit/f1603f0f9fc0288b9c9d3cd9752d67f07b079995))
* set reference identifier for return shipments ([#394](https://github.com/myparcelnl/sdk/issues/394)) ([957ccc2](https://github.com/myparcelnl/sdk/commit/957ccc24a1b9aae9abea4b1c6af9401f1c9efb76))

## [7.1.0](https://github.com/myparcelnl/sdk/compare/v7.0.0...v7.1.0) (2022-02-09)


### :sparkles: New Features

* **pps:** add drop-off point to order ([#387](https://github.com/myparcelnl/sdk/issues/387)) ([0722275](https://github.com/myparcelnl/sdk/commit/0722275ea724584b680c68786f435f809332d6b2))
* **pps:** add physical_properties to order ([a474cde](https://github.com/myparcelnl/sdk/commit/a474cdef040a5a5d57ea171f24ec8c82fdd6b5f6))


### :bug: Bug Fixes

* **pps:** accept null as dropoffpoint to avoid errors ([#391](https://github.com/myparcelnl/sdk/issues/391)) ([436af33](https://github.com/myparcelnl/sdk/commit/436af33093734d118e9bbb4c8c625c44f860155f))
* **pps:** datetime throwing error when null ([#385](https://github.com/myparcelnl/sdk/issues/385)) ([f3dd238](https://github.com/myparcelnl/sdk/commit/f3dd2383f3b89213a840853cdca2506f0e874514))
* **pps:** make number suffix in drop off point non-nullable ([#397](https://github.com/myparcelnl/sdk/issues/397)) ([395d5e5](https://github.com/myparcelnl/sdk/commit/395d5e5cd0c0bea89cc0431ca2c32ae76347eea3))
* use proprietary variable name in env ([#388](https://github.com/myparcelnl/sdk/issues/388)) ([98b6d7e](https://github.com/myparcelnl/sdk/commit/98b6d7eda2a6be3de296a67c9b298365fcbcf101))

## [7.0.0](https://github.com/myparcelnl/sdk/compare/v6.1.0...v7.0.0) (2022-02-09)


### ⚠ BREAKING CHANGES

* **instabox:** rename rjp to instabox (#348)

* **instabox:** rename rjp to instabox ([#348](https://github.com/myparcelnl/sdk/issues/348)) ([e1af3ce](https://github.com/myparcelnl/sdk/commit/e1af3ce859398eaa8db8b387199c9258160fae87))


### :sparkles: New Features

* **instabox:** add same day delivery ([#380](https://github.com/myparcelnl/sdk/issues/380)) ([e0725a9](https://github.com/myparcelnl/sdk/commit/e0725a9128ce452417c19b8af489faaf575a7e5a))
* **pps:** add delivery type to request body ([579925f](https://github.com/myparcelnl/sdk/commit/579925fe46b7d06ee9bad8eb4f7315fa5574dfc3))
* **pps:** add drop-off point to order ([#387](https://github.com/myparcelnl/sdk/issues/387)) ([5821c84](https://github.com/myparcelnl/sdk/commit/5821c8416c9ff3a3a5661a30f2eea33acbbdda19))
* **pps:** add physical_properties to order ([cd348f7](https://github.com/myparcelnl/sdk/commit/cd348f761b7180cfd0dcc664eb671cd685da2283))


### :bug: Bug Fixes

* **collection:** remove php8 deprecation warnings ([#376](https://github.com/myparcelnl/sdk/issues/376)) ([790c22b](https://github.com/myparcelnl/sdk/commit/790c22bbb524bce19da0a623d9f5e38f3b2d9bb6))
* **pps:** accept null as dropoffpoint to avoid errors ([#391](https://github.com/myparcelnl/sdk/issues/391)) ([8aff9a1](https://github.com/myparcelnl/sdk/commit/8aff9a1bb197167b58872184a3f944785b95e953))
* **pps:** datetime throwing error when null ([#385](https://github.com/myparcelnl/sdk/issues/385)) ([cafde44](https://github.com/myparcelnl/sdk/commit/cafde44c0bf39f35252f20a857d71f77715eb562))
* **pps:** fix export delivery options ([#369](https://github.com/myparcelnl/sdk/issues/369)) ([aabdb56](https://github.com/myparcelnl/sdk/commit/aabdb5681aa897b22cbc99a64a3a0075bf909d36))
* **pps:** make number suffix in drop off point non-nullable ([#397](https://github.com/myparcelnl/sdk/issues/397)) ([7fb25fe](https://github.com/myparcelnl/sdk/commit/7fb25fed5a862f8be7ad66a871cd03962c434646))
* use proprietary variable name in env ([#388](https://github.com/myparcelnl/sdk/issues/388)) ([2e6a84a](https://github.com/myparcelnl/sdk/commit/2e6a84a66d0912aa0b94fb7525328f5207061851))

## [6.1.0](https://github.com/myparcelnl/sdk/compare/v6.0.0...v6.1.0) (2021-12-31)


### :bug: Bug Fixes

* **consignment:** only validate delivery date if needed ([#364](https://github.com/myparcelnl/sdk/issues/364)) ([2f34c53](https://github.com/myparcelnl/sdk/commit/2f34c53cfa2d7528321f55aadbdde9f516094416))
* **pps:** export delivery options ([#360](https://github.com/myparcelnl/sdk/issues/360)) ([c333346](https://github.com/myparcelnl/sdk/commit/c333346f2c3e59b7f0e08782dcd1974d11d6ca13))
* **pps:** export order date with a timestamp ([09eca9c](https://github.com/myparcelnl/sdk/commit/09eca9c668d5ce64fba30f61fde393e85b7fe331))
* **pps:** export Rest of World orders ([#358](https://github.com/myparcelnl/sdk/issues/358)) ([97da682](https://github.com/myparcelnl/sdk/commit/97da682f2b7528ba49b9edd6bb64307c3b49df6f))


### :sparkles: New Features

* **consignment:** make email nullable ([#373](https://github.com/myparcelnl/sdk/issues/373)) ([867b54a](https://github.com/myparcelnl/sdk/commit/867b54a69b8a8ad1d37357565af20174b4915725))
* **pps:** allow setting of label description ([289d0d1](https://github.com/myparcelnl/sdk/commit/289d0d1e830adf8d476b2aa1465dd156f2eca1fa))
* **recipient:** add region property ([#367](https://github.com/myparcelnl/sdk/issues/367)) ([32a1d38](https://github.com/myparcelnl/sdk/commit/32a1d38bbd8bce4798cf6e9682bb52922c380258))
* **recipient:** add setFullStreet ([#349](https://github.com/myparcelnl/sdk/issues/349)) ([9f40418](https://github.com/myparcelnl/sdk/commit/9f40418d2a52b8d7d984f06858c0e78d55c5fc0d))
