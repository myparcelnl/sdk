<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountDefsAccountShipmentEstimatesItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $region;
    /**
     * @var int
     */
    public int $estimate;
    /**
     * @var int
     */
    public int $packageType;
    public function definedProperties(): array
    {
        return ['region' => 'region', 'estimate' => 'estimate', 'packageType' => 'package_type'];
    }
}