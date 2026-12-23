<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class RefShopResponseGeneralSettings
{
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $autoSaveAddresses;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $autosplit;
    /**
     * @var RefShopResponseGeneralSettingsCarrier|int
     */
    public RefShopResponseGeneralSettingsCarrier|int $carrier;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $combiLabel;
    /**
     * @var int|null
     */
    public ?int $defaultCollectAddressId;
    /**
     * @var RefShopResponseGeneralSettingsFulfilmentMode|string
     */
    public RefShopResponseGeneralSettingsFulfilmentMode|string $fulfilmentMode;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $disableLabelHeadline;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $disableEmailSentWithLine;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasSeenDigitalStampPrintNotification;
    /**
     * @var string|null
     */
    public ?string $labelDescription;
    /**
     * @var string
     */
    public string $labelFormat;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $labelFormatLocked;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $postagePaid;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $picqer;
    /**
     * @var string|null
     */
    public ?string $preferredLocale;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $reminderEmail;
    /**
     * @var int
     */
    public int $totalShipmentsOnOverview;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $useLogoEmail;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $useLogoLabel;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $useLogoTracktrace;
    /**
     * @var int
     */
    public int $weight;
    /**
     * @var RefShopResponseGeneralSettingsUpsExpressSaverConsent|null
     */
    public ?RefShopResponseGeneralSettingsUpsExpressSaverConsent $upsExpressSaverConsent;
    /**
     * Zonos Organization ID, required for PostNL shipments to the United States and Puerto Rico.
     *
     * @var string|null
     */
    public ?string $zonosOrganizationId;
}