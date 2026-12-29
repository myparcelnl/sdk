<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator;

class ShipmentResponsesBulkShipmentLabelsPaymentRequiredDataConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Count(max: 1, maxMessage: 'This object has too much properties. It should have {{ limit }} properties or less.'), new \Symfony\Component\Validator\Constraints\Count(min: 1, minMessage: 'This array has not enough properties. It should have {{ limit }} properties or more.'), new \Symfony\Component\Validator\Constraints\Collection(fields: ['payment_instructions' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\All(constraints: [new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\ReferenceConstraint(class: \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\BillingDefsPaymentDataConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')]), 'shipments' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')])], allowExtraFields: false)])];
    }
}