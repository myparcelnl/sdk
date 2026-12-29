<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class RefShipmentGeneralSettings
{
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $saveRecipientAddress;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $deliveryNotification;
    /**
     * @var list<string>
     */
    public array $deliveryNotificationEmail;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $disableAutoDetectPickup;
    /**
     * @var string
     */
    public string $printerIdentifier;
    /**
     * The deadline until which the carrier accepts a cancellation of the shipment, as an ISO 8601 date-time. A date-time in the past means the cancellation window has closed. An empty string means a carrier status update moved the shipment past the point where it can be cancelled. The field is absent when the carrier never set a cancellation window.
     *
     * @var \DateTimeInterface|string
     */
    public $cancellableUntil;
    /**
     * @var RefShipmentGeneralSettingsTracktrace
     */
    public RefShipmentGeneralSettingsTracktrace $tracktrace;
}