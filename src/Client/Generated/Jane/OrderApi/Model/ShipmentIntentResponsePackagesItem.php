<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShipmentIntentResponsePackagesItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the package.
     *
     * @var string
     */
    public string $id;
    /**
     * @var ShipmentIntentResponsePackagesItemCustomsDeclaration
     */
    public ShipmentIntentResponsePackagesItemCustomsDeclaration $customsDeclaration;
    /**
     * @var list<ShipmentIntentResponsePackagesItemLinesItem>
     */
    public array $lines;
    /**
     * Options applicable to individual packages of a shipment.
     *
     * @var ShipmentOptionsPackage
     */
    public ShipmentOptionsPackage $options;
    /**
     * The physical dimensions.
     *
     * @var PhysicalProperties
     */
    public PhysicalProperties $physicalProperties;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'customsDeclaration' => 'customsDeclaration', 'lines' => 'lines', 'options' => 'options', 'physicalProperties' => 'physicalProperties'];
    }
}