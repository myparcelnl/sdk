<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator;

class ShipmentDefsShipmentPhysicalPropertiesConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['weight' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\LessThanOrEqual(value: 999999999.0), new \Symfony\Component\Validator\Constraints\GreaterThanOrEqual(value: 0.0), new \Symfony\Component\Validator\Constraints\Type(type: ['integer']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')]), 'height' => new \Symfony\Component\Validator\Constraints\Optional([]), 'width' => new \Symfony\Component\Validator\Constraints\Optional([]), 'length' => new \Symfony\Component\Validator\Constraints\Optional([]), 'volume' => new \Symfony\Component\Validator\Constraints\Optional([]), 'carrier_weight' => new \Symfony\Component\Validator\Constraints\Optional([]), 'carrier_height' => new \Symfony\Component\Validator\Constraints\Optional([]), 'carrier_width' => new \Symfony\Component\Validator\Constraints\Optional([]), 'carrier_length' => new \Symfony\Component\Validator\Constraints\Optional([]), 'carrier_volume' => new \Symfony\Component\Validator\Constraints\Optional([])], allowExtraFields: false)])];
    }
}