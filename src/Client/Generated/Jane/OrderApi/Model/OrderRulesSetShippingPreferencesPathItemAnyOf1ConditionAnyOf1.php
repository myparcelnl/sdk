<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A geographic area code that represents a specific list of countries.
     *
     * @var GeoAreaCode|string
     */
    public GeoAreaCode|string $geoAreaCode;
    public function definedProperties(): array
    {
        return ['geoAreaCode' => 'geoAreaCode'];
    }
}