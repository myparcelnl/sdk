<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountResponsesShops implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var AccountResponsesShopsData
     */
    public AccountResponsesShopsData $data;
    public function definedProperties(): array
    {
        return ['data' => 'data'];
    }
}