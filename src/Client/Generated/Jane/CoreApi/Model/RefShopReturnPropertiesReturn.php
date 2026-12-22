<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class RefShopReturnPropertiesReturn
{
    /**
     * @var RefAddressAddressReturnAddress
     */
    public RefAddressAddressReturnAddress $address;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $bcc;
    /**
     * @var RefTypesMoney|null
     */
    public ?RefTypesMoney $contribution;
    /**
     * @var string|null
     */
    public ?string $emailAddressForTracktraceReturnShipments;
    /**
     * @var string
     */
    public string $fromAddressEmail;
    /**
     * @var string
     */
    public string $fromAddressName;
    /**
     * @var int
     */
    public int $linkExpiresAfter;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $sendTracktraceEmailForReturnShipments;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $settlePrinterlessReturnCost;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $useCustomDescription;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $usePrinterlessReturn;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $useShopShipmentOptions;
}