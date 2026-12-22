<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopReturnReasonSettingsPropertiesReturnReasonSettingsReturnReasonsItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $human;
    /**
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['human' => 'human', 'name' => 'name'];
    }
}