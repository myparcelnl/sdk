<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class OrderShippingPickupAnyOf2Location implements AdditionalPropertiesInterface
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
    public function definedProperties(): array
    {
        return ['name' => 'name', 'code' => 'code'];
    }
}