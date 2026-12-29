<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShipmentOptionsCommonOutputIncoterms implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Incoterms rule of the shipment. It determines who pays the import duties, VAT and customs clearance costs in the destination country.
     *
     * @var ShipmentOptionsCommonOutputIncotermsRule|string
     */
    public ShipmentOptionsCommonOutputIncotermsRule|string $rule;
    public function definedProperties(): array
    {
        return ['rule' => 'rule'];
    }
}