<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountDefsAccount implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var int|null
     */
    public ?int $contactId;
    /**
     * @var AccountDefsPlatformId|int
     */
    public AccountDefsPlatformId|int $platformId;
    /**
     * @var int|null
     */
    public ?int $originId;
    /**
     * @var int
     */
    public int $status;
    /**
     * @var bool|null
     */
    public ?bool $termsAgreed;
    /**
     * Username of the main user of the account.
     *
     * @var string|null
     */
    public ?string $username;
    /**
     * From the account contact.
     *
     * @var string|null
     */
    public ?string $firstName;
    /**
     * From the account contact.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * From the account contact.
     *
     * @var string|null
     */
    public ?string $gender;
    /**
     * From the account contact.
     *
     * @var string|null
     */
    public ?string $email;
    /**
     * From the account contact.
     *
     * @var string|null
     */
    public ?string $phone;
    /**
     * Account settings. Boolean settings are `0` or `1`.
     *
     * @var AccountDefsGeneralSettings
     */
    public AccountDefsGeneralSettings $generalSettings;
    /**
     * Free-form information about the account.
     *
     * @var AccountDefsAdditionalInfo|null
     */
    public ?AccountDefsAdditionalInfo $additionalInfo;
    /**
     * @var list<AccountDefsAccountShipmentEstimatesItem>|null
     */
    public ?array $shipmentEstimates;
    /**
     * Creation time, as `Y-m-d H:i:s`.
     *
     * @var string
     */
    public string $created;
    /**
     * Last modification time, as `Y-m-d H:i:s`.
     *
     * @var string
     */
    public string $modified;
    /**
     * @var list<AccountDefsAccountCarrierReferencesItem>
     */
    public array $carrierReferences;
    /**
     * @var AccountDefsContactResponse|null
     */
    public ?AccountDefsContactResponse $contact;
    /**
     * The shops of the account that the user may access.
     *
     * @var list<AccountDefsShop>
     */
    public array $shops;
    /**
     * All users of the account, or only the requesting user if they may not manage users.
     *
     * @var list<AccountDefsUser>
     */
    public array $users;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'contactId' => 'contact_id', 'platformId' => 'platform_id', 'originId' => 'origin_id', 'status' => 'status', 'termsAgreed' => 'terms_agreed', 'username' => 'username', 'firstName' => 'first_name', 'lastName' => 'last_name', 'gender' => 'gender', 'email' => 'email', 'phone' => 'phone', 'generalSettings' => 'general_settings', 'additionalInfo' => 'additional_info', 'shipmentEstimates' => 'shipment_estimates', 'created' => 'created', 'modified' => 'modified', 'carrierReferences' => 'carrier_references', 'contact' => 'contact', 'shops' => 'shops', 'users' => 'users'];
    }
}