<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator;

class ShipmentOptionsCommonOutputReturnOnFirstFailedDeliveryConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.')];
    }
}