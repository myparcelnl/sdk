<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PickupAnyOf1 implements AdditionalPropertiesInterface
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
     * @var PickupAnyOf1Location
     */
    public PickupAnyOf1Location $location;
    /**
     * PostNL Retail network ID.
     *
     * @var PickupAnyOf1RetailNetworkId|string
     */
    public PickupAnyOf1RetailNetworkId|string $retailNetworkId;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'location' => 'location', 'retailNetworkId' => 'retailNetworkId'];
    }
}