<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\AdditionalPropertiesInterface;
class Validate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool
     */
    public bool $valid;
    public function definedProperties(): array
    {
        return ['valid' => 'valid'];
    }
}