<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PickupAnyOf0Location implements AdditionalPropertiesInterface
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
     * @var PickupAnyOf0LocationType|string
     */
    public PickupAnyOf0LocationType|string $type;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'code' => 'code', 'type' => 'type'];
    }
}