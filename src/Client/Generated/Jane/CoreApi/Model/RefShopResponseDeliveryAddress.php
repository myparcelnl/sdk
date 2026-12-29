<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseDeliveryAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $boxNumber;
    /**
     * @var string|null
     */
    public ?string $cc;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * @var string|null
     */
    public ?string $company;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $gender;
    /**
     * @var string|null
     */
    public ?string $lastName;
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
    public ?string $phone;
    /**
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * @var string|null
     */
    public ?string $street;
    /**
     * @var string|null
     */
    public ?string $streetAdditionalInfo;
    public function definedProperties(): array
    {
        return ['boxNumber' => 'box_number', 'cc' => 'cc', 'city' => 'city', 'company' => 'company', 'email' => 'email', 'firstName' => 'first_name', 'gender' => 'gender', 'lastName' => 'last_name', 'number' => 'number', 'numberSuffix' => 'number_suffix', 'phone' => 'phone', 'postalCode' => 'postal_code', 'street' => 'street', 'streetAdditionalInfo' => 'street_additional_info'];
    }
}