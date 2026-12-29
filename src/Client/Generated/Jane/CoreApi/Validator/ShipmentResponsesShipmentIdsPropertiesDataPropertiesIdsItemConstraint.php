<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator;

class ShipmentResponsesShipmentIdsPropertiesDataPropertiesIdsItemConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['id' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['integer']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')]), 'reference_identifier' => new \Symfony\Component\Validator\Constraints\Required([new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['string'], constraints: [new \Symfony\Component\Validator\Constraints\Length(max: 255, maxMessage: 'This value is too long. It should have {{ limit }} characters or less.')]), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['string'], constraints: [new \Symfony\Component\Validator\Constraints\Regex(pattern: '#^[^=\?]*$#u', message: 'This value is not valid.')]), new \Symfony\Component\Validator\Constraints\Type(type: ['null', 'integer', 'string'])])], allowExtraFields: false)])];
    }
}