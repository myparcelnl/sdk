<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseBillingAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $cc;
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
    public ?string $company;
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
    public ?string $person;
    /**
     * @var string|null
     */
    public ?string $billingEmail;
    public function definedProperties(): array
    {
        return ['cc' => 'cc', 'postalCode' => 'postal_code', 'city' => 'city', 'street' => 'street', 'streetAdditionalInfo' => 'street_additional_info', 'number' => 'number', 'numberSuffix' => 'number_suffix', 'boxNumber' => 'box_number', 'company' => 'company', 'email' => 'email', 'phone' => 'phone', 'person' => 'person', 'billingEmail' => 'billing_email'];
    }
}