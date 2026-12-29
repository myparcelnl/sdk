<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseBranding implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var int
     */
    public int $shopId;
    /**
     * @var string|null
     */
    public ?string $accentColor;
    /**
     * @var string|null
     */
    public ?string $subdomain;
    /**
     * @var bool
     */
    public bool $useConsumerPortal;
    /**
     * @var bool
     */
    public bool $enableTrackTrace;
    /**
     * @var bool
     */
    public bool $enableReturns;
    /**
     * @var bool
     */
    public bool $allowCreatingRelatedReturns;
    /**
     * @var int
     */
    public int $relatedReturnsAllowedPeriod;
    /**
     * @var bool
     */
    public bool $relatedReturnsUseReturnContributions;
    /**
     * @var bool
     */
    public bool $relatedReturnsUseShopShipmentOptions;
    /**
     * @var string|null
     */
    public ?string $banner;
    /**
     * @var string|null
     */
    public ?string $logo;
    /**
     * @var string|null
     */
    public ?string $labelLogo;
    /**
     * @var string
     */
    public string $created;
    /**
     * @var string
     */
    public string $modified;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'shopId' => 'shop_id', 'accentColor' => 'accent_color', 'subdomain' => 'subdomain', 'useConsumerPortal' => 'use_consumer_portal', 'enableTrackTrace' => 'enable_track_trace', 'enableReturns' => 'enable_returns', 'allowCreatingRelatedReturns' => 'allow_creating_related_returns', 'relatedReturnsAllowedPeriod' => 'related_returns_allowed_period', 'relatedReturnsUseReturnContributions' => 'related_returns_use_return_contributions', 'relatedReturnsUseShopShipmentOptions' => 'related_returns_use_shop_shipment_options', 'banner' => 'banner', 'logo' => 'logo', 'labelLogo' => 'label_logo', 'created' => 'created', 'modified' => 'modified'];
    }
}