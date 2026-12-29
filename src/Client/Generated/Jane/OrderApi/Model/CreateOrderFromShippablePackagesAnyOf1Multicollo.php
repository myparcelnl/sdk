<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CreateOrderFromShippablePackagesAnyOf1Multicollo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<PackageCommon>
     */
    public array $packages;
    /**
     * @var CreateOrderFromShippablePackagesAnyOf1MulticolloShipment
     */
    public CreateOrderFromShippablePackagesAnyOf1MulticolloShipment $shipment;
    public function definedProperties(): array
    {
        return ['packages' => 'packages', 'shipment' => 'shipment'];
    }
}