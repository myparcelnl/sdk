<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShipmentIntentsPutResponse200ItemAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ShipmentIntentsPutResponse200ItemAnyOf0Status|int
     */
    public ShipmentIntentsPutResponse200ItemAnyOf0Status|int $status;
    /**
     * Every shipment intent of the order after the request.
     *
     * @var list<ShipmentIntentResponse>
     */
    public array $shipmentIntents;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'shipmentIntents' => 'shipmentIntents'];
    }
}