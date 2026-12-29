<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CreateOrderFromShippablePackagesAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the shop.
     *
     * @var string
     */
    public string $shopId;
    /**
     * The customer reference of the order.
     *
     * @var string
     */
    public string $customerReference;
    /**
     * @var ShippablePackage
     */
    public ShippablePackage $package;
    public function definedProperties(): array
    {
        return ['shopId' => 'shopId', 'customerReference' => 'customerReference', 'package' => 'package'];
    }
}