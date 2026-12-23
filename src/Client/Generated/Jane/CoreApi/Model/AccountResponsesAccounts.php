<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountResponsesAccounts implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var AccountResponsesAccountsData
     */
    public AccountResponsesAccountsData $data;
    public function definedProperties(): array
    {
        return ['data' => 'data'];
    }
}