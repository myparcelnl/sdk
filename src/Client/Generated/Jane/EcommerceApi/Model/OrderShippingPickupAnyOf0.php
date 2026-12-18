<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class OrderShippingPickupAnyOf0 implements AdditionalPropertiesInterface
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
     * @var OrderShippingPickupAnyOf0Location
     */
    public OrderShippingPickupAnyOf0Location $location;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'location' => 'location'];
    }
}