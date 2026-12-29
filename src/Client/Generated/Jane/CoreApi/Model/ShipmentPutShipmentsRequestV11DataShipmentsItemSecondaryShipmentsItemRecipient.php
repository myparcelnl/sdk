<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemRecipient
{
    /**
     * @var string
     */
    public string $cc;
    /**
     * @var string
     */
    public string $region;
    /**
     * @var string
     */
    public string $state;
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
    public string $streetAdditionalInfo;
    /**
     * @var string|null
     */
    public ?string $number;
    /**
     * @var string|null
     */
    public ?string $numberSuffix;
    /**
     * @var string
     */
    public string $boxNumber;
    /**
     * @var string
     */
    public string $area;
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
    public $email;
    /**
     * @var list<string>
     */
    public array $secondaryEmails;
    /**
     * @var string
     */
    public string $phone;
    /**
     * @var string|null
     */
    public ?string $eoriNumber;
    /**
     * @var string|null
     */
    public ?string $vatNumber;
}