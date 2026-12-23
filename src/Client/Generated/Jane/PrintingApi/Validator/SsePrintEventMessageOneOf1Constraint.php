<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Validator;

class SsePrintEventMessageOneOf1Constraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Collection(fields: ['case' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\EqualTo(value: 'PrintErrored', message: 'This value should be equal to "{{ compared_value }}".')])], allowExtraFields: true)];
    }
}