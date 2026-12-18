<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class ShipmentOptionsIncoterms implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Incoterms rule of the shipment. It determines who pays the import duties, VAT and customs clearance costs in the destination country.
     *
     * @var ShipmentOptionsIncotermsRule|string
     */
    public ShipmentOptionsIncotermsRule|string $rule;
    public function definedProperties(): array
    {
        return ['rule' => 'rule'];
    }
}