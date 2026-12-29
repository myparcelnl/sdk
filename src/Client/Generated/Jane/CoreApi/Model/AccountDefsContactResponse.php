<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountDefsContactResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var string|null
     */
    public ?string $gender;
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $phone;
    /**
     * @var string|null
     */
    public ?string $company;
    /**
     * @var string|null
     */
    public ?string $street;
    /**
     * @var string|null
     */
    public ?string $streetAdditionalInfo;
    /**
     * @var string|null
     */
    public ?string $number;
    /**
     * @var string|null
     */
    public ?string $numberSuffix;
    /**
     * @var string|null
     */
    public ?string $boxNumber;
    /**
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * @var string|null
     */
    public ?string $cc;
    /**
     * @var string|null
     */
    public ?string $region;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'gender' => 'gender', 'firstName' => 'first_name', 'lastName' => 'last_name', 'email' => 'email', 'phone' => 'phone', 'company' => 'company', 'street' => 'street', 'streetAdditionalInfo' => 'street_additional_info', 'number' => 'number', 'numberSuffix' => 'number_suffix', 'boxNumber' => 'box_number', 'postalCode' => 'postal_code', 'city' => 'city', 'cc' => 'cc', 'region' => 'region'];
    }
}