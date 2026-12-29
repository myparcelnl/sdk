<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class DeliveryOptionsOutput implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Notify sender upon package delivery.
     *
     * @var DeliveryOptionsOutputNotifyOnDelivery
     */
    public DeliveryOptionsOutputNotifyOnDelivery $notifyOnDelivery;
    /**
     * This option allows you to set a preferred date for delivery, so a drop off date can be calculated.
     *
     * @var DeliveryOptionsOutputPreferredDate
     */
    public DeliveryOptionsOutputPreferredDate $preferredDate;
    public function definedProperties(): array
    {
        return ['notifyOnDelivery' => 'notifyOnDelivery', 'preferredDate' => 'preferredDate'];
    }
}