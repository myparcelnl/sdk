<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PackageStatusAnyOf2 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PackageStatusAnyOf2Group|string
     */
    public PackageStatusAnyOf2Group|string $group;
    /**
     * @var PackageStatusAnyOf2Name|string
     */
    public PackageStatusAnyOf2Name|string $name;
    public function definedProperties(): array
    {
        return ['group' => 'group', 'name' => 'name'];
    }
}