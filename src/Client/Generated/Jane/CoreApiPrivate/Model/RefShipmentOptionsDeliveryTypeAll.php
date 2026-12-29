<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Runtime\AdditionalPropertiesInterface;
class RefShipmentOptionsDeliveryTypeAll implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var RefShipmentOptionsDeliveryTypeAllDeliveryType|int|null
     */
    public RefShipmentOptionsDeliveryTypeAllDeliveryType|int|null $deliveryType;
    public function definedProperties(): array
    {
        return ['deliveryType' => 'delivery_type'];
    }
}