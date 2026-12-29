<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PackageStatusAnyOf13 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PackageStatusAnyOf13Group|string
     */
    public PackageStatusAnyOf13Group|string $group;
    /**
     * @var PackageStatusAnyOf13Name|string
     */
    public PackageStatusAnyOf13Name|string $name;
    public function definedProperties(): array
    {
        return ['group' => 'group', 'name' => 'name'];
    }
}