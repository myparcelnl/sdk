<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class SseOrderEventMessageOneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SseOrderEventMessageOneOf0Case|string
     */
    public SseOrderEventMessageOneOf0Case|string $case;
    /**
     * @var Order
     */
    public Order $value;
    public function definedProperties(): array
    {
        return ['case' => 'case', 'value' => 'value'];
    }
}