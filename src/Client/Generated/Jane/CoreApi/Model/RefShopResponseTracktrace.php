<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseTracktrace implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $emailOnHandedToCourier;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $sendTrackTraceEmails;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $bcc;
    /**
     * @var string|null
     */
    public ?string $bccEmail;
    /**
     * @var int|null
     */
    public ?int $defaultEmailTemplate;
    /**
     * @var string|null
     */
    public ?string $fromAddressEmail;
    /**
     * @var string|null
     */
    public ?string $fromAddressCompany;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $deliveryNotification;
    /**
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $carrierEmailBasicNotification;
    /**
     * Only in the shops of an anonymized account.
     *
     * @var string|null
     */
    public ?string $company;
    public function definedProperties(): array
    {
        return ['emailOnHandedToCourier' => 'email_on_handed_to_courier', 'sendTrackTraceEmails' => 'send_track_trace_emails', 'bcc' => 'bcc', 'bccEmail' => 'bcc_email', 'defaultEmailTemplate' => 'default_email_template', 'fromAddressEmail' => 'from_address_email', 'fromAddressCompany' => 'from_address_company', 'deliveryNotification' => 'delivery_notification', 'carrierEmailBasicNotification' => 'carrier_email_basic_notification', 'company' => 'company'];
    }
}