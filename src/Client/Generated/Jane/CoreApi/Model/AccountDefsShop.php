<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountDefsShop implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var int
     */
    public int $accountId;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var AccountDefsPlatformId|int
     */
    public AccountDefsPlatformId|int $platformId;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hidden;
    /**
     * Billing settings of a shop.
     *
     * @var RefShopResponseBilling
     */
    public RefShopResponseBilling $billing;
    /**
     * @var RefShopReturnPropertiesReturn
     */
    public RefShopReturnPropertiesReturn $return;
    /**
     * @var RefShopTracktracePropertiesTracktrace
     */
    public RefShopTracktracePropertiesTracktrace $tracktrace;
    /**
     * General settings of a shop.
     *
     * @var RefShopResponseGeneralSettings
     */
    public RefShopResponseGeneralSettings $generalSettings;
    /**
     * Deprecated. Always an empty object.
     *
     * @var mixed
     */
    public $shipmentOptions;
    /**
     * @var RefShopDeliveryAddressPropertiesDeliveryAddress|null
     */
    public ?RefShopDeliveryAddressPropertiesDeliveryAddress $deliveryAddress;
    /**
     * @var AccountDefsShopBranding
     */
    public AccountDefsShopBranding $branding;
    /**
     * @var RefShopReturnReasonSettingsPropertiesReturnReasonSettings|null
     */
    public ?RefShopReturnReasonSettingsPropertiesReturnReasonSettings $returnReasonSettings;
    /**
     * Only in the `GET /shops` response, not in the shops of the `GET /accounts` response.
     *
     * @var AccountDefsShopFeatures|null
     */
    public ?AccountDefsShopFeatures $features;
    /**
     * Creation time, as `Y-m-d H:i:s`.
     *
     * @var string
     */
    public string $created;
    /**
     * Last modification time, as `Y-m-d H:i:s`.
     *
     * @var string
     */
    public string $modified;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'accountId' => 'account_id', 'name' => 'name', 'platformId' => 'platform_id', 'hidden' => 'hidden', 'billing' => 'billing', 'return' => 'return', 'tracktrace' => 'tracktrace', 'generalSettings' => 'general_settings', 'shipmentOptions' => 'shipment_options', 'deliveryAddress' => 'delivery_address', 'branding' => 'branding', 'returnReasonSettings' => 'return_reason_settings', 'features' => 'features', 'created' => 'created', 'modified' => 'modified'];
    }
}