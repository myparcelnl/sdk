<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShipPackages implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the order.
     *
     * @var string
     */
    public string $id;
    /**
     * The ids of the shipmentIntents to ship. All packages in a shipmentIntent are shipped, a shipmentIntent with multiple packages is sent as multicollo.
     *
     * @var list<string>
     */
    public array $shipmentIntentIds;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'shipmentIntentIds' => 'shipmentIntentIds'];
    }
}