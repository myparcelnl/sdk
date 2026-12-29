<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator;

class OrderLineToCreateConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['price' => new \Symfony\Component\Validator\Constraints\Optional([new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceConstraint(class: \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\MoneyConstraint::class)]), 'product' => new \Symfony\Component\Validator\Constraints\Required([new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceConstraint(class: \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\ProductToCreateConstraint::class)]), 'quantity' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\LessThanOrEqual(value: 9007199254740991.0), new \Symfony\Component\Validator\Constraints\GreaterThan(value: 0.0), new \Symfony\Component\Validator\Constraints\Type(type: ['integer']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')])], allowExtraFields: true)])];
    }
}