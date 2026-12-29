<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PackageStatusAnyOf3 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PackageStatusAnyOf3Group|string
     */
    public PackageStatusAnyOf3Group|string $group;
    /**
     * @var PackageStatusAnyOf3Name|string
     */
    public PackageStatusAnyOf3Name|string $name;
    public function definedProperties(): array
    {
        return ['group' => 'group', 'name' => 'name'];
    }
}