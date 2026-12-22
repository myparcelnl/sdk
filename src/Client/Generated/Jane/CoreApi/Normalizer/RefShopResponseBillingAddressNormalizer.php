<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class RefShopResponseBillingAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('cc', $data)) {
            $object->cc = $data['cc'];
            unset($data['cc']);
        }
        if (\array_key_exists('postal_code', $data)) {
            $object->postalCode = $data['postal_code'];
            unset($data['postal_code']);
        }
        if (\array_key_exists('city', $data)) {
            $object->city = $data['city'];
            unset($data['city']);
        }
        if (\array_key_exists('street', $data)) {
            $object->street = $data['street'];
            unset($data['street']);
        }
        if (\array_key_exists('street_additional_info', $data) && $data['street_additional_info'] !== null) {
            $value = $data['street_additional_info'];
            if (is_string($data['street_additional_info'])) {
                $value = $data['street_additional_info'];
            } elseif (is_null($data['street_additional_info'])) {
                $value = $data['street_additional_info'];
            }
            $object->streetAdditionalInfo = $value;
            unset($data['street_additional_info']);
        }
        elseif (\array_key_exists('street_additional_info', $data)) {
            $object->streetAdditionalInfo = null;
            unset($data['street_additional_info']);
        }
        if (\array_key_exists('number', $data) && $data['number'] !== null) {
            $value_1 = $data['number'];
            if (is_string($data['number'])) {
                $value_1 = $data['number'];
            } elseif (is_null($data['number'])) {
                $value_1 = $data['number'];
            }
            $object->number = $value_1;
            unset($data['number']);
        }
        elseif (\array_key_exists('number', $data)) {
            $object->number = null;
            unset($data['number']);
        }
        if (\array_key_exists('number_suffix', $data) && $data['number_suffix'] !== null) {
            $value_2 = $data['number_suffix'];
            if (is_string($data['number_suffix'])) {
                $value_2 = $data['number_suffix'];
            } elseif (is_null($data['number_suffix'])) {
                $value_2 = $data['number_suffix'];
            }
            $object->numberSuffix = $value_2;
            unset($data['number_suffix']);
        }
        elseif (\array_key_exists('number_suffix', $data)) {
            $object->numberSuffix = null;
            unset($data['number_suffix']);
        }
        if (\array_key_exists('box_number', $data) && $data['box_number'] !== null) {
            $value_3 = $data['box_number'];
            if (is_string($data['box_number'])) {
                $value_3 = $data['box_number'];
            } elseif (is_null($data['box_number'])) {
                $value_3 = $data['box_number'];
            }
            $object->boxNumber = $value_3;
            unset($data['box_number']);
        }
        elseif (\array_key_exists('box_number', $data)) {
            $object->boxNumber = null;
            unset($data['box_number']);
        }
        if (\array_key_exists('company', $data)) {
            $object->company = $data['company'];
            unset($data['company']);
        }
        if (\array_key_exists('email', $data)) {
            $object->email = $data['email'];
            unset($data['email']);
        }
        if (\array_key_exists('phone', $data) && $data['phone'] !== null) {
            $value_4 = $data['phone'];
            if (is_string($data['phone'])) {
                $value_4 = $data['phone'];
            } elseif (is_null($data['phone'])) {
                $value_4 = $data['phone'];
            }
            $object->phone = $value_4;
            unset($data['phone']);
        }
        elseif (\array_key_exists('phone', $data)) {
            $object->phone = null;
            unset($data['phone']);
        }
        if (\array_key_exists('person', $data)) {
            $object->person = $data['person'];
            unset($data['person']);
        }
        if (\array_key_exists('billing_email', $data) && $data['billing_email'] !== null) {
            $value_5 = $data['billing_email'];
            if (is_string($data['billing_email'])) {
                $value_5 = $data['billing_email'];
            } elseif (is_null($data['billing_email'])) {
                $value_5 = $data['billing_email'];
            }
            $object->billingEmail = $value_5;
            unset($data['billing_email']);
        }
        elseif (\array_key_exists('billing_email', $data)) {
            $object->billingEmail = null;
            unset($data['billing_email']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('cc', get_object_vars($data))) {
            $dataArray['cc'] = $data->cc;
        }
        if (array_key_exists('postalCode', get_object_vars($data))) {
            $dataArray['postal_code'] = $data->postalCode;
        }
        if (array_key_exists('city', get_object_vars($data))) {
            $dataArray['city'] = $data->city;
        }
        if (array_key_exists('street', get_object_vars($data))) {
            $dataArray['street'] = $data->street;
        }
        if (array_key_exists('streetAdditionalInfo', get_object_vars($data))) {
            $value = $data->streetAdditionalInfo;
            if (is_string($data->streetAdditionalInfo)) {
                $value = $data->streetAdditionalInfo;
            } elseif (is_null($data->streetAdditionalInfo)) {
                $value = $data->streetAdditionalInfo;
            }
            $dataArray['street_additional_info'] = $value;
        }
        if (array_key_exists('number', get_object_vars($data))) {
            $value_1 = $data->number;
            if (is_string($data->number)) {
                $value_1 = $data->number;
            } elseif (is_null($data->number)) {
                $value_1 = $data->number;
            }
            $dataArray['number'] = $value_1;
        }
        if (array_key_exists('numberSuffix', get_object_vars($data))) {
            $value_2 = $data->numberSuffix;
            if (is_string($data->numberSuffix)) {
                $value_2 = $data->numberSuffix;
            } elseif (is_null($data->numberSuffix)) {
                $value_2 = $data->numberSuffix;
            }
            $dataArray['number_suffix'] = $value_2;
        }
        if (array_key_exists('boxNumber', get_object_vars($data))) {
            $value_3 = $data->boxNumber;
            if (is_string($data->boxNumber)) {
                $value_3 = $data->boxNumber;
            } elseif (is_null($data->boxNumber)) {
                $value_3 = $data->boxNumber;
            }
            $dataArray['box_number'] = $value_3;
        }
        if (array_key_exists('company', get_object_vars($data))) {
            $dataArray['company'] = $data->company;
        }
        if (array_key_exists('email', get_object_vars($data))) {
            $dataArray['email'] = $data->email;
        }
        if (array_key_exists('phone', get_object_vars($data))) {
            $value_4 = $data->phone;
            if (is_string($data->phone)) {
                $value_4 = $data->phone;
            } elseif (is_null($data->phone)) {
                $value_4 = $data->phone;
            }
            $dataArray['phone'] = $value_4;
        }
        if (array_key_exists('person', get_object_vars($data))) {
            $dataArray['person'] = $data->person;
        }
        if (array_key_exists('billingEmail', get_object_vars($data))) {
            $value_5 = $data->billingEmail;
            if (is_string($data->billingEmail)) {
                $value_5 = $data->billingEmail;
            } elseif (is_null($data->billingEmail)) {
                $value_5 = $data->billingEmail;
            }
            $dataArray['billing_email'] = $value_5;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseBillingAddressConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseBillingAddressConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingAddress::class => false];
    }
}