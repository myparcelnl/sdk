<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class EnableDirectPrintingPostResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var EnableDirectPrintingPostResponse200Credentials
     */
    public EnableDirectPrintingPostResponse200Credentials $credentials;
    public function definedProperties(): array
    {
        return ['credentials' => 'credentials'];
    }
}