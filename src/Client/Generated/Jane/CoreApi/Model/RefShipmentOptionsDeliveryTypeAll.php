<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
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