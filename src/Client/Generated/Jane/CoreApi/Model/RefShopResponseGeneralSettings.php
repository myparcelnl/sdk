<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseGeneralSettings implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $autoSaveAddresses;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $autosplit;
    /**
     * @var RefShopResponseGeneralSettingsCarrier|int|null
     */
    public RefShopResponseGeneralSettingsCarrier|int|null $carrier;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $combiLabel;
    /**
     * @var int|null
     */
    public ?int $defaultCollectAddressId;
    /**
     * @var RefShopResponseFulfilmentMode|string|null
     */
    public RefShopResponseFulfilmentMode|string|null $fulfilmentMode;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $disableLabelHeadline;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $disableEmailSentWithLine;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $hasSeenDigitalStampPrintNotification;
    /**
     * @var string|null
     */
    public ?string $labelDescription;
    /**
     * @var string|null
     */
    public ?string $labelFormat;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $labelFormatLocked;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $postagePaid;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $picqer;
    /**
     * @var string|null
     */
    public ?string $preferredLocale;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $reminderEmail;
    /**
     * @var int|null
     */
    public ?int $totalShipmentsOnOverview;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $useLogoEmail;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $useLogoLabel;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $useLogoTracktrace;
    /**
     * @var int|null
     */
    public ?int $weight;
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
    public function definedProperties(): array
    {
        return ['autoSaveAddresses' => 'auto_save_addresses', 'autosplit' => 'autosplit', 'carrier' => 'carrier', 'combiLabel' => 'combi_label', 'defaultCollectAddressId' => 'default_collect_address_id', 'fulfilmentMode' => 'fulfilment_mode', 'disableLabelHeadline' => 'disable_label_headline', 'disableEmailSentWithLine' => 'disable_email_sent_with_line', 'hasSeenDigitalStampPrintNotification' => 'has_seen_digital_stamp_print_notification', 'labelDescription' => 'label_description', 'labelFormat' => 'label_format', 'labelFormatLocked' => 'label_format_locked', 'postagePaid' => 'postage_paid', 'picqer' => 'picqer', 'preferredLocale' => 'preferred_locale', 'reminderEmail' => 'reminder_email', 'totalShipmentsOnOverview' => 'total_shipments_on_overview', 'useLogoEmail' => 'use_logo_email', 'useLogoLabel' => 'use_logo_label', 'useLogoTracktrace' => 'use_logo_tracktrace', 'weight' => 'weight', 'upsExpressSaverConsent' => 'ups_express_saver_consent', 'zonosOrganizationId' => 'zonos_organization_id'];
    }
}