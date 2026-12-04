<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class OrderShippingPickupAnyOf1 implements AdditionalPropertiesInterface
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
     * @var OrderShippingPickupAnyOf1Location
     */
    public OrderShippingPickupAnyOf1Location $location;
    /**
     * PostNL Retail network ID.
     *
     * @var OrderShippingPickupAnyOf1RetailNetworkId|string
     */
    public OrderShippingPickupAnyOf1RetailNetworkId|string $retailNetworkId;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'location' => 'location', 'retailNetworkId' => 'retailNetworkId'];
    }
}