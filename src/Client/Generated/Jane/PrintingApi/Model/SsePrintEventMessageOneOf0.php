<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class SsePrintEventMessageOneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SsePrintEventMessageOneOf0Case|string
     */
    public SsePrintEventMessageOneOf0Case|string $case;
    public function definedProperties(): array
    {
        return ['case' => 'case'];
    }
}