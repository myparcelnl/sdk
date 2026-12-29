<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShipmentOptionsInputIncoterms implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Incoterms rule of the shipment. It determines who pays the import duties, VAT and customs clearance costs in the destination country.
     *
     * @var ShipmentOptionsInputIncotermsRule|string
     */
    public ShipmentOptionsInputIncotermsRule|string $rule;
    public function definedProperties(): array
    {
        return ['rule' => 'rule'];
    }
}