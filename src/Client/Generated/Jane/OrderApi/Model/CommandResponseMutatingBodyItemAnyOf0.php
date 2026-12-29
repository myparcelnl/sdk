<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CommandResponseMutatingBodyItemAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CommandResponseMutatingBodyItemAnyOf0Status|int
     */
    public CommandResponseMutatingBodyItemAnyOf0Status|int $status;
    public function definedProperties(): array
    {
        return ['status' => 'status'];
    }
}