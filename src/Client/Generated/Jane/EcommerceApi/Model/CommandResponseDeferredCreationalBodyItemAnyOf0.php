<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class CommandResponseDeferredCreationalBodyItemAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CommandResponseDeferredCreationalBodyItemAnyOf0Status|int
     */
    public CommandResponseDeferredCreationalBodyItemAnyOf0Status|int $status;
    public function definedProperties(): array
    {
        return ['status' => 'status'];
    }
}