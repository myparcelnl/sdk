<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PreparePackagesForShipmentAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the order.
     *
     * @var string
     */
    public string $id;
    /**
     * @var ShipmentRequest
     */
    public ShipmentRequest $shipment;
    /**
     * @var list<PreparePackagesForShipmentPackage>
     */
    public array $multicollo;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'shipment' => 'shipment', 'multicollo' => 'multicollo'];
    }
}