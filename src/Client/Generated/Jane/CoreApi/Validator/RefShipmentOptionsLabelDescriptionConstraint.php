<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator;

class RefShipmentOptionsLabelDescriptionConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['label_description' => new \Symfony\Component\Validator\Constraints\Optional([new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['string'], constraints: [new \Symfony\Component\Validator\Constraints\Length(max: 45, maxMessage: 'This value is too long. It should have {{ limit }} characters or less.')]), new \Symfony\Component\Validator\Constraints\Type(type: ['null', 'string'])])], allowExtraFields: true)])];
    }
}