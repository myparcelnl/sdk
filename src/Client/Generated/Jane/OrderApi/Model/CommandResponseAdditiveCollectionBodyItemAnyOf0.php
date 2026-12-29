<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CommandResponseAdditiveCollectionBodyItemAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CommandResponseAdditiveCollectionBodyItemAnyOf0Status|int
     */
    public CommandResponseAdditiveCollectionBodyItemAnyOf0Status|int $status;
    /**
     * @var list<string>
     */
    public array $ids;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'ids' => 'ids'];
    }
}