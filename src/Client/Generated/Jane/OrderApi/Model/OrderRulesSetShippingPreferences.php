<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class OrderRulesSetShippingPreferences implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The path of the rule.
     *
     * @var list<OrderRulesSetShippingPreferencesPathItemAnyOf0|OrderRulesSetShippingPreferencesPathItemAnyOf1>
     */
    public array $path;
    /**
     * The date and time the rule was applied.
     *
     * @var \DateTimeInterface
     */
    public \DateTimeInterface $appliedAt;
    /**
     * How the rule was applied.
     *
     * @var OrderRulesSetShippingPreferencesResult|string
     */
    public OrderRulesSetShippingPreferencesResult|string $result;
    public function definedProperties(): array
    {
        return ['path' => 'path', 'appliedAt' => 'appliedAt', 'result' => 'result'];
    }
}