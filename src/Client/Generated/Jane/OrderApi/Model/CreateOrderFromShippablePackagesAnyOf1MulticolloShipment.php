<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CreateOrderFromShippablePackagesAnyOf1MulticolloShipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The carrier to select to ship a package with.
     *
     * @var CarrierToCreate|string
     */
    public CarrierToCreate|string $carrier;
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
     * @var CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipient
     */
    public CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipient $recipient;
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
     * The sender of the shipment.
     *
     * @var CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentSender
     */
    public CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentSender $sender;
    /**
     * When set to true, the recipient address is saved to the user's address book.
     *
     * @var bool
     */
    public bool $saveRecipientAddress;
    public function definedProperties(): array
    {
        return ['carrier' => 'carrier', 'direction' => 'direction', 'disableAutoDetectPickup' => 'disableAutoDetectPickup', 'packageType' => 'packageType', 'recipient' => 'recipient', 'customContractId' => 'customContractId', 'delivery' => 'delivery', 'options' => 'options', 'pickup' => 'pickup', 'sender' => 'sender', 'saveRecipientAddress' => 'saveRecipientAddress'];
    }
}