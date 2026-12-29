<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PutShipmentIntentsShipmentIntentsItemPackagesItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The package id. Omit to create a new package. A package that already has a label cannot be sent.
     *
     * @var string
     */
    public string $id;
    /**
     * @var PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclaration
     */
    public PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclaration $customsDeclaration;
    /**
     * @var list<PutShipmentIntentsShipmentIntentsItemPackagesItemLinesItem>
     */
    public array $lines;
    /**
     * Options applicable to individual packages of a shipment.
     *
     * @var ShipmentOptionsPackage
     */
    public ShipmentOptionsPackage $options;
    /**
     * @var PhysicalPropertiesWeightRequired
     */
    public PhysicalPropertiesWeightRequired $physicalProperties;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'customsDeclaration' => 'customsDeclaration', 'lines' => 'lines', 'options' => 'options', 'physicalProperties' => 'physicalProperties'];
    }
}