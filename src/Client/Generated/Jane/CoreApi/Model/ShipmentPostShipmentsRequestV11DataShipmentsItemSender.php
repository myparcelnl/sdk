<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class ShipmentPostShipmentsRequestV11DataShipmentsItemSender implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $cc;
    /**
     * @var string
     */
    public string $postalCode;
    /**
     * @var string
     */
    public string $city;
    /**
     * @var string
     */
    public string $street;
    /**
     * @var null|string
     */
    public ?string $streetAdditionalInfo;
    /**
     * @var string
     */
    public string $number;
    /**
     * @var string
     */
    public string $numberSuffix;
    /**
     * @var string
     */
    public string $boxNumber;
    /**
     * @var string
     */
    public string $region;
    /**
     * @var string
     */
    public string $person;
    /**
     * @var string
     */
    public string $company;
    /**
     * @var string
     */
    public string $phone;
    /**
     * @var mixed|null
     */
    public $email;
    public function definedProperties(): array
    {
        return ['cc' => 'cc', 'postalCode' => 'postal_code', 'city' => 'city', 'street' => 'street', 'streetAdditionalInfo' => 'street_additional_info', 'number' => 'number', 'numberSuffix' => 'number_suffix', 'boxNumber' => 'box_number', 'region' => 'region', 'person' => 'person', 'company' => 'company', 'phone' => 'phone', 'email' => 'email'];
    }
}