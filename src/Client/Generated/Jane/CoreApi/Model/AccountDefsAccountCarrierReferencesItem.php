<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountDefsAccountCarrierReferencesItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var int
     */
    public int $accountId;
    /**
     * @var int
     */
    public int $carrierId;
    /**
     * @var string
     */
    public string $referenceIdentifier;
    /**
     * @var string
     */
    public string $created;
    /**
     * @var string
     */
    public string $modified;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'accountId' => 'account_id', 'carrierId' => 'carrier_id', 'referenceIdentifier' => 'reference_identifier', 'created' => 'created', 'modified' => 'modified'];
    }
}