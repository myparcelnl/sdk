<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator;

class PickupAnyOf1Constraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['address' => new \Symfony\Component\Validator\Constraints\Required([new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceConstraint(class: \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\AddressConstraint::class)]), 'location' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')]), 'retailNetworkId' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string']), new \Symfony\Component\Validator\Constraints\Choice(choices: ['PNPNL-01', 'PNPBE-01'], message: '"{{ value }}" is not part of the set of possible choices for this field: "{{ choices }}".'), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')])], allowExtraFields: true)])];
    }
}