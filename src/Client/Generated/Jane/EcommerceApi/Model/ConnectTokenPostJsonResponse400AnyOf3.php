<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class ConnectTokenPostJsonResponse400AnyOf3 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ConnectTokenPostJsonResponse400AnyOf3Error|string
     */
    public ConnectTokenPostJsonResponse400AnyOf3Error|string $error;
    public function definedProperties(): array
    {
        return ['error' => 'error'];
    }
}