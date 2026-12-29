<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseReturn implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var RefShopResponseReturnAddress|null
     */
    public ?RefShopResponseReturnAddress $address;
    /**
     * @var RefShopResponseReturnContribution|null
     */
    public ?RefShopResponseReturnContribution $contribution;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $bcc;
    /**
     * @var string|null
     */
    public ?string $emailAddressForTracktraceReturnShipments;
    /**
     * @var string|null
     */
    public ?string $fromAddressEmail;
    /**
     * @var string|null
     */
    public ?string $fromAddressName;
    /**
     * @var int|null
     */
    public ?int $linkExpiresAfter;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $sendTracktraceEmailForReturnShipments;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $settlePrinterlessReturnCost;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $useCustomDescription;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $usePrinterlessReturn;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $useShopShipmentOptions;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'contribution' => 'contribution', 'bcc' => 'bcc', 'emailAddressForTracktraceReturnShipments' => 'email_address_for_tracktrace_return_shipments', 'fromAddressEmail' => 'from_address_email', 'fromAddressName' => 'from_address_name', 'linkExpiresAfter' => 'link_expires_after', 'sendTracktraceEmailForReturnShipments' => 'send_tracktrace_email_for_return_shipments', 'settlePrinterlessReturnCost' => 'settle_printerless_return_cost', 'useCustomDescription' => 'use_custom_description', 'usePrinterlessReturn' => 'use_printerless_return', 'useShopShipmentOptions' => 'use_shop_shipment_options'];
    }
}