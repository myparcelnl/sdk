<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class StatusGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The direct printing status of the account. INITIALIZATION_REQUIRED: the account has access to direct printing, but has not been initialized yet. ACTIVE: the account can use direct printing. SUSPENDED: the account can not use direct printing until it has been re-enabled.
     *
     * @var StatusGetResponse200Status|string
     */
    public StatusGetResponse200Status|string $status;
    public function definedProperties(): array
    {
        return ['status' => 'status'];
    }
}