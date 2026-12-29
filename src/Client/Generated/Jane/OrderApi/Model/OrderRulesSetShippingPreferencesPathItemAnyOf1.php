<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class OrderRulesSetShippingPreferencesPathItemAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The unique identifier of the rule group.
     *
     * @var string
     */
    public string $id;
    /**
     * @var OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf0|OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1
     */
    public $condition;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'condition' => 'condition'];
    }
}