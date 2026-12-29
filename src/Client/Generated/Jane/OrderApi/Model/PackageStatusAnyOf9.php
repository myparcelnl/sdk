<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PackageStatusAnyOf9 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PackageStatusAnyOf9Group|string
     */
    public PackageStatusAnyOf9Group|string $group;
    /**
     * @var PackageStatusAnyOf9Name|string
     */
    public PackageStatusAnyOf9Name|string $name;
    public function definedProperties(): array
    {
        return ['group' => 'group', 'name' => 'name'];
    }
}