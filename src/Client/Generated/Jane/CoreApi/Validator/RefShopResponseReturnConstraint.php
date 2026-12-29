<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator;

class RefShopResponseReturnConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['address' => new \Symfony\Component\Validator\Constraints\Optional([]), 'contribution' => new \Symfony\Component\Validator\Constraints\Optional([]), 'bcc' => new \Symfony\Component\Validator\Constraints\Optional([]), 'email_address_for_tracktrace_return_shipments' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])]), 'from_address_email' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])]), 'from_address_name' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string', 'null'])]), 'link_expires_after' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['integer', 'null'])]), 'send_tracktrace_email_for_return_shipments' => new \Symfony\Component\Validator\Constraints\Optional([]), 'settle_printerless_return_cost' => new \Symfony\Component\Validator\Constraints\Optional([]), 'use_custom_description' => new \Symfony\Component\Validator\Constraints\Optional([]), 'use_printerless_return' => new \Symfony\Component\Validator\Constraints\Optional([]), 'use_shop_shipment_options' => new \Symfony\Component\Validator\Constraints\Optional([])], allowExtraFields: true)])];
    }
}