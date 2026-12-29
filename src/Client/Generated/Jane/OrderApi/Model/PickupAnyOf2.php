<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PickupAnyOf2 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A physical address.
     *
     * @var Address
     */
    public Address $address;
    /**
     * The pickup location details.
     *
     * @var PickupAnyOf2Location
     */
    public PickupAnyOf2Location $location;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'location' => 'location'];
    }
}