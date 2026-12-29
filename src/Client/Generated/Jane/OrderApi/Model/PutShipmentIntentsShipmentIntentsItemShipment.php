<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PutShipmentIntentsShipmentIntentsItemShipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The carrier of the package.
     *
     * @var Carrier|string
     */
    public Carrier|string $carrier;
    /**
     * The direction of the shipment. OUTBOUND is from sender to recipient, INBOUND is from recipient to sender.
     *
     * @var ShipmentDirection|string
     */
    public ShipmentDirection|string $direction;
    /**
     * When set to true, this field disables the automatic detection and change of a recipient's address to a pickup location, particularly when the recipient's address is very close to or within the same building as a pickup point.
     *
     * @var bool
     */
    public bool $disableAutoDetectPickup;
    /**
     * The type of the package.
     *
     * @var PackageType|string
     */
    public PackageType|string $packageType;
    /**
     * @var PutShipmentIntentsShipmentIntentsItemShipmentRecipient
     */
    public PutShipmentIntentsShipmentIntentsItemShipmentRecipient $recipient;
    /**
     * The unique identifier of the contract.
     *
     * @var string
     */
    public string $customContractId;
    /**
     * The delivery details of the shipment.
     *
     * @var DeliveryInput
     */
    public DeliveryInput $delivery;
    /**
     * Options applicable to shipments.
     *
     * @var ShipmentOptionsCommonInput
     */
    public ShipmentOptionsCommonInput $options;
    /**
     * The pickup details.
     *
     * @var PickupAnyOf0|PickupAnyOf1|PickupAnyOf2
     */
    public $pickup;
    /**
     * @var PutShipmentIntentsShipmentIntentsItemShipmentSender
     */
    public PutShipmentIntentsShipmentIntentsItemShipmentSender $sender;
    public function definedProperties(): array
    {
        return ['carrier' => 'carrier', 'direction' => 'direction', 'disableAutoDetectPickup' => 'disableAutoDetectPickup', 'packageType' => 'packageType', 'recipient' => 'recipient', 'customContractId' => 'customContractId', 'delivery' => 'delivery', 'options' => 'options', 'pickup' => 'pickup', 'sender' => 'sender'];
    }
}