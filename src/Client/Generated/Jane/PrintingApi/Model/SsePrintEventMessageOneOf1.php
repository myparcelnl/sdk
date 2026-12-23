<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class SsePrintEventMessageOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SsePrintEventMessageOneOf1Case|string
     */
    public SsePrintEventMessageOneOf1Case|string $case;
    public function definedProperties(): array
    {
        return ['case' => 'case'];
    }
}