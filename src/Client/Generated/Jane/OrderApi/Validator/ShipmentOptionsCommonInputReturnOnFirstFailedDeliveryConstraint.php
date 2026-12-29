<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator;

class ShipmentOptionsCommonInputReturnOnFirstFailedDeliveryConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\PropertiesConstraint(declared: [], patterns: [], additional: false)])];
    }
}