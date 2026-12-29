<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class SseOrderEventMessageOneOf2 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SseOrderEventMessageOneOf2Case|string
     */
    public SseOrderEventMessageOneOf2Case|string $case;
    /**
     * @var Order
     */
    public Order $value;
    public function definedProperties(): array
    {
        return ['case' => 'case', 'value' => 'value'];
    }
}