<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator;

class ExternalReferencesSalesChannelConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['source' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\IdenticalTo(value: 'SALES_CHANNEL', message: 'This value should be equal to "{{ compared_value }}".')]), 'ecommercePlatform' => new \Symfony\Component\Validator\Constraints\Required([new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceConstraint(class: \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\ExternalReferenceEcommercePlatformConstraint::class)]), 'salesChannel' => new \Symfony\Component\Validator\Constraints\Required([new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceConstraint(class: \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\ExternalReferenceSalesChannelConstraint::class)])], allowExtraFields: true)])];
    }
}