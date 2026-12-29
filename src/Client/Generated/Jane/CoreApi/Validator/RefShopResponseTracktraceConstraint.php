<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator;

class RefShopResponseTracktraceConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['email_on_handed_to_courier' => new \Symfony\Component\Validator\Constraints\Optional([]), 'send_track_trace_emails' => new \Symfony\Component\Validator\Constraints\Optional([]), 'bcc' => new \Symfony\Component\Validator\Constraints\Optional([]), 'bcc_email' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])]), 'default_email_template' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['integer', 'null'])]), 'from_address_email' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])]), 'from_address_company' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])]), 'delivery_notification' => new \Symfony\Component\Validator\Constraints\Optional([]), 'carrier_email_basic_notification' => new \Symfony\Component\Validator\Constraints\Optional([]), 'company' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])])], allowExtraFields: true)])];
    }
}