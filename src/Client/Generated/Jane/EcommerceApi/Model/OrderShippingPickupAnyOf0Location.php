<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class OrderShippingPickupAnyOf0Location implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The name of the pickup location.
     *
     * @var string
     */
    public string $name;
    /**
     * The location code of the pickup location.
     *
     * @var string
     */
    public string $code;
    /**
     * The bpost pickup location type.
     *
     * @var OrderShippingPickupAnyOf0LocationType|string
     */
    public OrderShippingPickupAnyOf0LocationType|string $type;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'code' => 'code', 'type' => 'type'];
    }
}