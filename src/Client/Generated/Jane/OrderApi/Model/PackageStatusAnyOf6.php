<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PackageStatusAnyOf6 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PackageStatusAnyOf6Group|string
     */
    public PackageStatusAnyOf6Group|string $group;
    /**
     * @var PackageStatusAnyOf6Name|string
     */
    public PackageStatusAnyOf6Name|string $name;
    public function definedProperties(): array
    {
        return ['group' => 'group', 'name' => 'name'];
    }
}