<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PutShipmentIntentsShipmentIntentsItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The shipment intent id. Omit to create a new shipment intent, include to update an existing shipment intent.
     *
     * @var string
     */
    public string $id;
    /**
     * All packages in this shipment intent.
     *
     * @var list<PutShipmentIntentsShipmentIntentsItemPackagesItem>
     */
    public array $packages;
    /**
     * The shipment information shared by all packages in a shipment intent. These fields can be freely updated until labels are created.
     *
     * @var PutShipmentIntentsShipmentIntentsItemShipment
     */
    public PutShipmentIntentsShipmentIntentsItemShipment $shipment;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'packages' => 'packages', 'shipment' => 'shipment'];
    }
}