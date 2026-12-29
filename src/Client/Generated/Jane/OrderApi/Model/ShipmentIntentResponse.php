<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShipmentIntentResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the shipment intent.
     *
     * @var string
     */
    public string $id;
    /**
     * All packages in this shipment intent.
     *
     * @var list<ShipmentIntentResponsePackagesItem>
     */
    public array $packages;
    /**
     * The shipment information shared by all packages in a shipment intent.
     *
     * @var ShipmentIntentResponseShipment
     */
    public ShipmentIntentResponseShipment $shipment;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'packages' => 'packages', 'shipment' => 'shipment'];
    }
}