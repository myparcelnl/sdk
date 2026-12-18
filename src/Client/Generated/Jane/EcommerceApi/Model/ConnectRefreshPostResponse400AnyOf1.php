<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class ConnectRefreshPostResponse400AnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ConnectRefreshPostResponse400AnyOf1Error|string
     */
    public ConnectRefreshPostResponse400AnyOf1Error|string $error;
    public function definedProperties(): array
    {
        return ['error' => 'error'];
    }
}