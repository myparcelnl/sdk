<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PutShipmentIntents implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the order.
     *
     * @var string
     */
    public string $id;
    /**
     * Every shipment intent the order must have after this request. An existing shipment intent that is left out is removed, and an existing package that is in none of the shipment intents is removed from the order. An empty array removes every shipment intent and its packages.
     *
     * @var list<PutShipmentIntentsShipmentIntentsItem>
     */
    public array $shipmentIntents;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'shipmentIntents' => 'shipmentIntents'];
    }
}