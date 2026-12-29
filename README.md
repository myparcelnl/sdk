# MyParcel PHP SDK

<a href="https://github.com/myparcelnl/sdk/releases" target="_blank"><img src="https://img.shields.io/packagist/v/myparcelnl/sdk?label=Latest%20version" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/myparcelnl/sdk" target="_blank"><img src="https://img.shields.io/packagist/dm/myparcelnl/sdk" alt="Total Downloads"></a>
<a href="https://join.slack.com/t/myparcel-dev/shared_invite/enQtNDkyNTg3NzA1MjM4LTM0Y2IzNmZlY2NkOWFlNTIyODY5YjFmNGQyYzZjYmQzMzliNDBjYzBkOGMwYzA0ZDYzNmM1NzAzNDY1ZjEzOTM" target="_blank"><img src="https://img.shields.io/badge/Slack-Chat%20with%20us-white?logo=slack&labelColor=4a154b" alt="Slack support"></a>
[![Coverage Status](https://img.shields.io/codecov/c/github/myparcelnl/sdk?logo=codecov)](https://codecov.io/gh/myparcelnl/sdk)

## SDK Versions
We currently actively support three SDK versions, v10, v11 and v12.

The matrix below helps you choose: We recommend using the latest version supported by your environment.

| SDK Version | Supported PHP Versions | Active development | Bug Fixes | Security Fixes | Highlights                                                                                   |
|-------------|------------------------|--------------------|-----------|----------------|----------------------------------------------------------------------------------------------|
| v10         | 7.4 - 8.4              | ❌                 | ✅        | ✅             | Legacy consignment stack (`MyParcelCollection`).                                             |
| v11         | 7.4 - 8.4              | ❌                 | ✅        | ✅             | Generated OpenAPI clients, capabilities, MyParcel Connect. Partial order management support. |
| v12 (beta)  | 8.3 - 8.5              | ✅                 | ✅        | ✅             | New typed API clients, full order management support. Requires PHP 8.3 or higher.            |

## Requirements

- PHP >= 8.3 (8.4 and 8.5 are also supported and tested)
- Composer

```bash
composer require myparcelnl/sdk
```

## Quick start

Most services take an API key in the constructor and run on the Jane Core API client, see
[Generated API clients](#generated-api-clients). MyParcel Connect is the exception, see
[MyParcel Connect](#myparcel-connect).

```php
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentPackageType;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesCarrier;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentParametersPaperSize;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItem as Shipment;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItemOptions as ShipmentOptions;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPostShipmentsRequestV11DataShipmentsItemRecipient as Recipient;
use MyParcelNL\Sdk\Client\Jane\CoreApiModels;
use MyParcelNL\Sdk\Services\Shipment\ShipmentCreateService;

// Build a shipment with the generated models. PHP checks each type.
$recipient             = new Recipient();
$recipient->cc         = 'NL';
$recipient->street     = 'Antareslaan';
$recipient->number     = '31';
$recipient->person     = 'John Doe';
$recipient->city       = 'Hoofddorp';
$recipient->postalCode = '2132 JE';

$options              = new ShipmentOptions();
$options->packageType = RefShipmentPackageType::Package;

$shipment            = new Shipment();
$shipment->carrier   = RefTypesCarrier::Postnl;
$shipment->recipient = $recipient;
$shipment->options   = $options;

// Or fill a model from an array with the API field names. The client checks the values when the
// request goes out.
$shipment = CoreApiModels::toModel([
    'carrier'   => RefTypesCarrier::Postnl->value,
    'options'   => ['package_type' => RefShipmentPackageType::Package->value],
    'recipient' => [
        'cc'          => 'NL',
        'street'      => 'Antareslaan',
        'number'      => '31',
        'person'      => 'John Doe',
        'city'        => 'Hoofddorp',
        'postal_code' => '2132 JE',
    ],
], Shipment::class);

// Create it
$service = new ShipmentCreateService('your-api-key');
$mapping = $service->create([$shipment]);
// $mapping = [shipmentId => referenceIdentifier, ...]

// With a label format and another query parameter of `POST /shipments`
$mapping = $service->create([$shipment], ShipmentParametersPaperSize::A6, null, ['send_return_mail' => 1]);
```

## Models from an array

`CoreApiModels::toModel()` fills a generated Core API model from an array with the API field names,
as `fill()` does in Laravel. The second argument is the class of the model. A nested array becomes
the nested model.

```php
$shipment = CoreApiModels::toModel(['carrier' => RefTypesCarrier::Postnl->value, 'recipient' => ['cc' => 'NL']], Shipment::class);
```

Use it for input that is already an array, such as a database record or a form. `toModel()` does not
check the values. A model without additional properties drops a key that is not an API field name,
and a model with additional properties, such as the shipment options, sends it. A value of the wrong
PHP type throws a `TypeError`. The generated client checks the other values when the request goes
out. When you write a request by hand, build it with the generated models and enums, as the examples
in this file do. PHP then checks each type, and the enums list the values.

## Services

| Service | Description |
|---|---|
| `ShipmentCreateService` | Create shipments (concepts or with labels) |
| `ShipmentQueryService` | Query, find by ID, find by reference |
| `ShipmentDeleteService` | Delete concept shipments |
| `ShipmentPrintService` | Print shipments to a printer group |
| `ShipmentLabelsService` | Get label PDFs, links or direct downloads |
| `ShipmentTrackTraceService` | Fetch track & trace data |
| `ReturnShipmentService` | Create related or unrelated return shipments |
| `MultiColloShipmentService` | Split a shipment into multiple colli |
| `CapabilitiesService` | Check carrier capabilities for a shipment |
| `CarrierContractDefinitionsService` | Fetch account-level carrier contract definitions |
| `WebhookService` | Subscribe, unsubscribe, list webhooks |
| `ApiKeyService` | Validate API key, get principal info |
| `ConnectService` | Connect a shop with MyParcel Connect and keep its access token usable |

For the labels of many shipments, the API can prepare the PDF in the background. Download it with `getPdfByHash()` of the
client that `CoreApiFactory::make()` builds: see [Labels of many shipments].

See [UPGRADE.md](UPGRADE.md) for detailed before/after examples per service.

## MyParcel Connect

`ConnectService` authorises a shop in the merchant's browser instead of taking an API key. It is for
integrations you publish and other people install, rather than a single shop you run yourself.
`EcommerceApiFactory` then builds the generated e-commerce client that signs every secured call, which is how
orders are pushed.

Connect covers the order push, `POST /webhook/orders`, and the product push,
`POST /webhook/products`. Every other service in this SDK still takes an API key.

See [MyParcel Connect in the PHP SDK v12 guide] on the developer portal for how to use it.
`dev/connect-poc` in this repository is a page that runs the whole flow.

### Pushing orders

Every order needs a status: `OrderStatus::Open` or `OrderStatus::Canceled`. For an order without a
status, the client throws a `ValidationException` and sends nothing.

```php
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderStatus;
use MyParcelNL\Sdk\Services\Ecommerce\EcommerceApiFactory;
use MyParcelNL\Sdk\Services\Ecommerce\PushResultReader;

$order            = new Order();
$order->orderedAt = new DateTimeImmutable('now');
$order->sourceId  = 'ORDER-2026-01042';
$order->status    = OrderStatus::Open;

$api      = EcommerceApiFactory::make($connect);
$response = $api->postWebhookOrder(requestBody: [$order]);
```

MyParcel answers with one item per order. `PushResultReader` reads the answer into one `PushResult`
per item:

```php
foreach ((new PushResultReader())->read($response) as $result) {
    if (!$result->isAccepted()) {
        // getProblem() returns the generated model of the problem, such as a
        // ProblemDetailsClient with ->title, ->detail and ->errors.
        $problem = $result->getProblem();
    }
}
```

An accepted order is not processed yet: MyParcel handles it later.

Push products in the same way: call `postWebhookProduct()`, and read its answer with `PushResultReader`.

The client checks an order or a product against the spec before it sends it. For one that does not
match, it throws a `ValidationException` from `MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer`.
When MyParcel does not accept the whole request, the client throws a generated exception, such as
`PostWebhookOrderBadRequestException`.

The client sends the orders as a JSON list, whatever the keys of the array. The client
does not check how many orders the array holds. The spec allows 1 to 50.

To update an order, push it again with the same `sourceId`. For example, when the merchant cancels
the order in the shop:

```php
$order->status = OrderStatus::Canceled;

$response = $api->postWebhookOrder(requestBody: [$order]);
```

MyParcel accepts the update, but does not act on it yet.

### When the connection expires

Show the merchant a notice from about one month before the connection expires, so they reconnect in
time. When the refresh token expires, the next refresh fails and the shop has to connect again.

A refresh token lasts about a year. MyParcel sends its lifetime as `refreshExpiresIn` in the answers
of `/connect/token` and `/connect/refresh`, and the SDK stores the expiry with the installation.
`ConnectService::getRefreshTokenExpiresAt()` returns it as a UTC `DateTimeImmutable`, read from
storage without a request. It returns `null` when the shop is not connected, or connected with an
SDK version that did not store the expiry yet. The first refresh after an update stores it.

```php
$expiresAt = $connect->getRefreshTokenExpiresAt();

if (null !== $expiresAt && $expiresAt < new DateTimeImmutable('+1 month')) {
    // Show the reconnect notice.
}
```

`ConnectService::getAccessTokenExpiresAt()` does the same for the access token, which lasts about an
hour. The SDK refreshes the access token itself, so you only need this date for display.

### Receiving commands

MyParcel sends commands, such as `ORDER_SHIPMENTS`, to a URL in your plugin: the `commandEndpoint`.
Pass it as the `commandEndpoint` argument of `start()`. Without it, the shop gets no commands.

```php
$url = $connect->start(
    shopName: 'My Shop',
    shopUrl: 'https://shop.example.com',
    version: '1.2.3',
    commandEndpoint: 'https://shop.example.com/myparcel/commands',
);
```

The URL must be https, at most 250 characters and without a fragment. It must also be canonical: a
lowercase host, no default port, a path, and no user name or password. `start()` throws a
`ConnectException` for a URL that breaks one of these rules.

MyParcel takes the URL when the connect flow completes. Then the SDK stores it with the
installation. `ConnectService::getCommandEndpoint()` returns it, read from storage without a request,
or `null` when MyParcel sends no commands. A reconnect replaces it, also with `null` when you leave it
out. A disconnect removes it.

Once a shop uses this endpoint, stop listening to the shipment webhooks and events of the Core API
for that shop. The commands carry the same information, and handling both ships every order twice.

#### Verifying and reading a command

Every command is a `POST` with a JSON body, signed by MyParcel with an [RFC 9421] HTTP message
signature and an [RFC 9530] `Content-Digest`. `CommandRequestVerifier::verify()` runs the checks that
[Receiving commands] lists, in that order: the signature headers, the time window, the digest of the raw body, the
key from MyParcel's JWKS, the signature itself, and the `connectionId` in the body. Run it before
anything else reads the request.

The verifier keeps MyParcel's public keys for an hour in a `JwksStorageInterface` that you write, the
same way you write `ConnectStorageInterface`. It fetches them again when they are older, or when a
command names a key it does not have, at most once a minute.

```php
use MyParcelNL\Sdk\Services\Ecommerce\CommandReader;
use MyParcelNL\Sdk\Services\Ecommerce\CommandRequestVerifier;

$rawBody  = file_get_contents('php://input');
$verifier = new CommandRequestVerifier($connect, $jwksStorage);

try {
    $verifier->verify($_SERVER['REQUEST_METHOD'], getallheaders(), $rawBody);
    $command = (new CommandReader())->read($rawBody);
} catch (\MyParcelNL\Sdk\Exception\CommandResponseInterface $exception) {
    // 401 when a check failed, 503 when the keys could not be fetched, 404 for a type this
    // plugin does not support, 400 for an invalid command. Log the message, never send it.
    http_response_code($exception->getStatusCode());
    exit;
}
```

`verify()` also throws a `ConnectException` when it cannot read the stored connection, for example
after the encryption key changed. Let that one reach your 5xx handler, so MyParcel tries again.

`$connect` is your `ConnectService`, `$jwksStorage` your `JwksStorageInterface`. Pass the body bytes
exactly as received: the digest is over those bytes, so a decoded and re-encoded body fails the check.

`CommandReader::read()` turns the body into the model for its type, such as `OrderShipmentsCommand`.
The generated e-commerce client also has a method `postWebhooksCommand()`. Do not call it: the spec
describes the command that MyParcel sends to your plugin as a webhook, and Jane generates a client
method for each webhook. MyParcel has no endpoint for it.
The `type`, `commandId` and `connectionId` are on every model. A status value the SDK does not know
yet stays a plain string.

#### What your plugin does after the checks

MyParcel sends each command at least once, waits 10 seconds for a reply, and retries only after a
timeout, a network error, 408, 429 or 5xx. Every other status drops the command for good.

1. Drop duplicates. Store the pair (`connectionId`, `commandId`) for at least 14 days, as an
   insert-if-absent. If the pair exists, reply 202 and do nothing else. A retry has a new signature
   but the same `commandId`.
2. Store the command and the pair in one transaction, then reply 202. If the store fails, roll back
   and reply 503.
3. Do the work after the reply, for example in a queue or a cron job. An order status change that
   sends an email takes longer than the 10 seconds MyParcel waits.
4. Never log the `Signature` header, and check that the request logging of your framework does not
   write request headers.

An `ORDER_SHIPMENTS` command holds one shipment of an order, with the shipped order lines and their
quantities. Create the shipment in your platform, or update it when you already have one for its
`shipmentId`: MyParcel can send a command for a shipment it sent before, with a new `commandId`. If
your platform cannot ship separate order lines, mark the order as shipped.

[Receiving commands] on the developer portal describes the request, the checks, and the replies in
full.

## Value mapping

Use `ApiMapperService` to convert between delivery-options names, v1 IDs and v2 names.

```php
use MyParcelNL\Sdk\Services\Mapping\ApiMapperService;

$mapper = ApiMapperService::forCarrier();

$mapper->idFromLegacyName('dhlforyou'); // 9
$mapper->v2NameFromId(9);              // 'DHL_FOR_YOU'
$mapper->legacyNameFromV2Name('DPD');  // 'dpd'
```

Use `forDeliveryType()` or `forPackageType()` for the other categories. Conversion methods return
`null` if no mapping exists. Use `allRows()` for one category or `allDomains()` for all three. The
rows are keyed by the case name of the generated enums, such as `DhlForYou`.

Shipment option names are handled by `Services\Mapping\ShipmentOptionMapper`. Its
`v2PropertyFromName()` method returns the property of the generated capabilities v2 options model,
or `null`. For example, `signature`, `requires_signature` and `requiresSignature` all map to
`requiresSignature`.
`v1NameFromV2Property()` maps the other way, to the v1 option name of the shipments endpoint:
`requiresSignature` gives `signature`. It returns `null` when the shipments endpoint has no such option.

## Capabilities

`CapabilitiesService::get()` takes the generated request model. Build it with the generated models
and enums. The properties have the camelCase field names of the v2 capabilities API:

```php
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2Options;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CapabilitiesPostCapabilitiesRequestV2Recipient;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefCapabilitiesSharedCarrierV2;
use MyParcelNL\Sdk\Services\Capabilities\CapabilitiesService;

$recipient              = new CapabilitiesPostCapabilitiesRequestV2Recipient();
$recipient->countryCode = 'NL';

$options                    = new CapabilitiesPostCapabilitiesRequestV2Options();
$options->requiresSignature = new stdClass();

$request            = new CapabilitiesPostCapabilitiesRequestV2();
$request->recipient = $recipient;
$request->carrier   = RefCapabilitiesSharedCarrierV2::Postnl;
$request->options   = $options;

$response = (new CapabilitiesService())->get($request);

foreach ($response->results as $result) {
    $result->carrier;          // RefCapabilitiesSharedCarrierV2::Postnl, or the raw string
    $result->packageTypes;     // [RefShipmentPackageTypeV2::Package, ...]
    $result->deliveryTypes;
    $result->options;          // per option: isRequired, isSelectedByDefault, requires, excludes
    $result->physicalProperties;
}
```

The response has one result per carrier contract, so a package type and a delivery type in one
result belong together. `fromShipment()` builds the request from the recipient country and the physical properties of a
shipment. To translate an option name of the SDK, such as `signature`, use
`ShipmentOptionMapper::v2PropertyFromName()`. It returns `null` for an option that a capabilities
request cannot send, such as `tracked`.

### Capabilities that the shipments endpoint does not have

The capabilities API can return a value that this SDK version cannot send to the shipments endpoint,
such as a new carrier. A shipment with that value fails when the request goes out.
`SupportedCapabilitiesFilter::filter()` removes these carriers, delivery types, package types and
options from a capabilities or contract definitions response, and returns copies. The services do not
call it, so their responses stay complete.

```php
use MyParcelNL\Sdk\Services\Capabilities\SupportedCapabilitiesFilter;

$results = SupportedCapabilitiesFilter::filter($response->results);
```

To check one value, use `isCarrierSupported()`, `isDeliveryTypeSupported()`,
`isPackageTypeSupported()` or `isOptionSupported()`. They take the generated enum or the string that
the API sent.

## Generated API clients

[Jane](https://github.com/janephp/janephp) generates the clients of the Core API, the private Core API, the IAM API,
the address API, the Direct Printing API, the Order API and the e-commerce API from their OpenAPI specs into
`src/Client/Generated/Jane/`. The configuration is in `.jane-openapi`. `composer generate:api` generates all of them again.

The services wrap these clients. To call the API yourself, build a client with a factory and call the generated
method. A Jane model has public properties, and an enum of the spec is a PHP enum:

```php
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesCarrier;
use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;

$client   = CoreApiFactory::make('your-api-key');
$response = $client->getShipments(queryParameters: ['reference_identifier' => 'order-1001']);

foreach ($response->data->shipments as $shipment) {
    $isPostNl = RefTypesCarrier::Postnl === $shipment->carrierId;
}
```

The same client reads the account and the shop of the API key:

```php
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod;
use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;

$account   = CoreApiFactory::make('your-api-key')->getAccounts()->data->accounts[0];
$shop      = $account->shops[0];
$isPrepaid = in_array($shop->billing->billingMethod, [
    BillingDefsBillingMethod::Prepayment,
    BillingDefsBillingMethod::PrepaymentDirectDebitRequest,
], true);
```

An API key belongs to one shop, so `shops` holds only that shop. `getShops()` gives a 401 when the account has more than one shop. `getAccountsByIds()` and `getShopsByIds()` take one ID or several, as a string such as `'1;2'`.

`IamApiFactory::make()` builds the IAM client. The client of `CoreApiFactory::make()` also has the methods for the
webhook endpoints, such as `getWebhookSubscriptions()`. `EcommerceApiFactory::make()` builds the e-commerce client for a connected shop.
`AddressApiFactory::make()` builds the address API client: see [Search and validate addresses].
`PrintingApiFactory::make()` builds the Direct Printing API client: see [Printer groups](#printer-groups). The SDK has no factory for the private Core API client and the Order API client. [UPGRADE.md](UPGRADE.md) lists the
differences with the openapi-generator clients of v11.

### Printer groups

`PrintingApiFactory::make()` takes the API key, the host, the user agent, extra headers and an HTTP client, as
`IamApiFactory::make()` does. `getPrinterGroups()` returns all printer groups that the API key has access to. The account
needs a subscription with direct printing. Pass the ID of a group to `ShipmentPrintService` to print labels on it:

```php
use MyParcelNL\Sdk\Services\PrintingApi\PrintingApiFactory;
use MyParcelNL\Sdk\Services\Shipment\ShipmentPrintService;

$printerGroups = PrintingApiFactory::make('your-api-key')->getPrinterGroups()->results;

foreach ($printerGroups as $printerGroup) {
    echo $printerGroup->id . ' ' . $printerGroup->name;
}

// $shipment is a generated shipment model, as for ShipmentCreateService.
(new ShipmentPrintService('your-api-key'))->print([$shipment], $printerGroups[0]->id);
```

## Legacy services

The following are still available but will be replaced in a future release:

- **Web services (@internal):** `CarrierOptionsWebService`, `PrinterGroupWebService`
- **Order v1 fulfilment:** `OrderCollection` (@internal), `OrderNotesCollection` (@internal), `Order`, `OrderLine`, `OrderNote`, `Product`
- **Carrier models, shared models, helpers (@internal)** — see [UPGRADE.md](UPGRADE.md) for the full list

Use `CarrierContractDefinitionsService` for new account-level carrier contract definition lookups instead of
`CarrierOptionsWebService`.

## Testing

```bash
# Run the tests. The live smoke tests are not part of this run.
./vendor/bin/phpunit
```

The live smoke tests run only on request, on a test host: see [CONTRIBUTING.md](CONTRIBUTING.md#live-smoke-tests).

Tests use two mocking strategies:
- **Legacy web services:** Mockery via `$this->mockCurl()` in `TestCase`
- **Services on the Jane clients:** pass a client from a factory with a Symfony `MockHttpClient` as its last
  argument, and check the request that goes out

Existing tests serve as examples for both patterns.

## Support

For questions and support please contact us via [support@myparcel.nl](mailto:support@myparcel.nl) or chat with our
developers directly on [Slack].

## Contribute

Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on contributing to this repository.

[Slack]: https://join.slack.com/t/myparcel-dev/shared_invite/enQtNDkyNTg3NzA1MjM4LTM0Y2IzNmZlY2NkOWFlNTIyODY5YjFmNGQyYzZjYmQzMzliNDBjYzBkOGMwYzA0ZDYzNmM1NzAzNDY1ZjEzOTM
[Labels of many shipments]: https://developer.myparcel.com/guides/php-sdk-v12.html#labels-of-many-shipments
[MyParcel Connect in the PHP SDK v12 guide]: https://developer.myparcel.com/guides/php-sdk-v12.html#myparcel-connect
[Receiving commands]: https://developer.myparcel.com/guides/php-sdk-v12.html#receiving-commands
[Search and validate addresses]: https://developer.myparcel.com/guides/php-sdk-v12.html#search-and-validate-addresses
[RFC 9421]: https://www.rfc-editor.org/rfc/rfc9421
[RFC 9530]: https://www.rfc-editor.org/rfc/rfc9530
[PHP SDK documentation]: https://developer.myparcel.nl/documentation/50.php-sdk.html
[MyParcel Developer Portal]: https://developer.myparcel.nl
