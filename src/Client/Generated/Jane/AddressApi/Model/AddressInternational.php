<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\AdditionalPropertiesInterface;
class AddressInternational implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * City name.
     *
     * @var string
     */
    public string $city;
    /**
     * Whether the address is a post office box.
     *
     * @var bool
     */
    public bool $postOfficeBox;
    /**
     * Street name.
     *
     * @var string
     */
    public string $street;
    /**
     * House number.
     *
     * @var string
     */
    public string $houseNumber;
    /**
     * Geodetic latitude.
     *
     * @var float
     */
    public float $latitude;
    /**
     * Geodetic longitude.
     *
     * @var float
     */
    public float $longitude;
    /**
     * Municipality name.
     *
     * @var string
     */
    public string $municipality;
    /**
     * ISO 3166-1 alpha-2 code.
     *
     * @var AddressInternationalCountryCode|string
     */
    public AddressInternationalCountryCode|string $countryCode;
    /**
     * House number suffix.
     *
     * @var string
     */
    public string $houseNumberSuffix;
    /**
     * Postal code.
     *
     * @var string
     */
    public string $postalCode;
    public function definedProperties(): array
    {
        return ['city' => 'city', 'postOfficeBox' => 'postOfficeBox', 'street' => 'street', 'houseNumber' => 'houseNumber', 'latitude' => 'latitude', 'longitude' => 'longitude', 'municipality' => 'municipality', 'countryCode' => 'countryCode', 'houseNumberSuffix' => 'houseNumberSuffix', 'postalCode' => 'postalCode'];
    }
}