<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PackageResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the package.
     *
     * @var string
     */
    public string $id;
    /**
     * @var PackageStatusAnyOf0|PackageStatusAnyOf1|PackageStatusAnyOf2|PackageStatusAnyOf3|PackageStatusAnyOf4|PackageStatusAnyOf5|PackageStatusAnyOf6|PackageStatusAnyOf7|PackageStatusAnyOf8|PackageStatusAnyOf9|PackageStatusAnyOf10|PackageStatusAnyOf11|PackageStatusAnyOf12|PackageStatusAnyOf13
     */
    public $status;
    /**
     * The physical dimensions.
     *
     * @var PhysicalProperties
     */
    public PhysicalProperties $physicalProperties;
    /**
     * The order lines related to the package.
     *
     * @var list<PackageResponseLinesItem>
     */
    public array $lines;
    /**
     * The shipment properties of a package.
     *
     * @var Shipment
     */
    public Shipment $shipment;
    /**
     * The shipment intent of a package. A package has a shipment, a shipment intent or neither, but never both. Packages with the same shipment intent ID will be shipped together as one (multicollo) shipment, only their customs declaration and custom label text can differ.
     *
     * @var PackageShipmentIntentResponse
     */
    public PackageShipmentIntentResponse $shipmentIntent;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'status' => 'status', 'physicalProperties' => 'physicalProperties', 'lines' => 'lines', 'shipment' => 'shipment', 'shipmentIntent' => 'shipmentIntent'];
    }
}