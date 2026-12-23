<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefAddressAddressParts implements AdditionalPropertiesInterface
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
     * @var string
     */
    public string $number;
    /**
     * @var null|string
     */
    public ?string $numberSuffix;
    /**
     * @var null|string
     */
    public ?string $boxNumber;
    /**
     * @var null|string
     */
    public ?string $company;
    public function definedProperties(): array
    {
        return ['cc' => 'cc', 'postalCode' => 'postal_code', 'city' => 'city', 'street' => 'street', 'number' => 'number', 'numberSuffix' => 'number_suffix', 'boxNumber' => 'box_number', 'company' => 'company'];
    }
}