<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class ConnectTokenPostJsonResponse400AnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ConnectTokenPostJsonResponse400AnyOf0Error|string
     */
    public ConnectTokenPostJsonResponse400AnyOf0Error|string $error;
    public function definedProperties(): array
    {
        return ['error' => 'error'];
    }
}