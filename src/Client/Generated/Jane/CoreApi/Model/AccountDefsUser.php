<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountDefsUser implements AdditionalPropertiesInterface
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
     * @var string
     */
    public string $username;
    /**
     * @var bool|int
     */
    public $allShopAccess;
    /**
     * Creation time, as `Y-m-d H:i:s`.
     *
     * @var string
     */
    public string $created;
    /**
     * @var AccountDefsContactResponse|null
     */
    public ?AccountDefsContactResponse $contact;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'accountId' => 'account_id', 'username' => 'username', 'allShopAccess' => 'all_shop_access', 'created' => 'created', 'contact' => 'contact'];
    }
}