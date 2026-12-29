<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CommandResponseCreationalBodyItemAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CommandResponseCreationalBodyItemAnyOf0Status|int
     */
    public CommandResponseCreationalBodyItemAnyOf0Status|int $status;
    /**
     * A Universally Unique Identifier (UUID).
     *
     * @var string
     */
    public string $id;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'id' => 'id'];
    }
}