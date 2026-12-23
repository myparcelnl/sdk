<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopBrandingPropertiesBranding implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $accentColor;
    /**
     * @var bool
     */
    public bool $allowCreatingRelatedReturns;
    /**
     * @var bool
     */
    public bool $enableReturns;
    /**
     * @var bool
     */
    public bool $enableTrackTrace;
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
     * @var string
     */
    public string $subdomain;
    /**
     * @var bool
     */
    public bool $useConsumerPortal;
    public function definedProperties(): array
    {
        return ['accentColor' => 'accent_color', 'allowCreatingRelatedReturns' => 'allow_creating_related_returns', 'enableReturns' => 'enable_returns', 'enableTrackTrace' => 'enable_track_trace', 'relatedReturnsAllowedPeriod' => 'related_returns_allowed_period', 'relatedReturnsUseReturnContributions' => 'related_returns_use_return_contributions', 'relatedReturnsUseShopShipmentOptions' => 'related_returns_use_shop_shipment_options', 'subdomain' => 'subdomain', 'useConsumerPortal' => 'use_consumer_portal'];
    }
}