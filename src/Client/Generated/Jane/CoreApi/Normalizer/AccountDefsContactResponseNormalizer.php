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
class AccountDefsContactResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('gender', $data) && $data['gender'] !== null) {
            $value = $data['gender'];
            if (is_string($data['gender'])) {
                $value = $data['gender'];
            } elseif (is_null($data['gender'])) {
                $value = $data['gender'];
            }
            $object->gender = $value;
            unset($data['gender']);
        }
        elseif (\array_key_exists('gender', $data)) {
            $object->gender = null;
            unset($data['gender']);
        }
        if (\array_key_exists('first_name', $data) && $data['first_name'] !== null) {
            $value_1 = $data['first_name'];
            if (is_string($data['first_name'])) {
                $value_1 = $data['first_name'];
            } elseif (is_null($data['first_name'])) {
                $value_1 = $data['first_name'];
            }
            $object->firstName = $value_1;
            unset($data['first_name']);
        }
        elseif (\array_key_exists('first_name', $data)) {
            $object->firstName = null;
            unset($data['first_name']);
        }
        if (\array_key_exists('last_name', $data) && $data['last_name'] !== null) {
            $value_2 = $data['last_name'];
            if (is_string($data['last_name'])) {
                $value_2 = $data['last_name'];
            } elseif (is_null($data['last_name'])) {
                $value_2 = $data['last_name'];
            }
            $object->lastName = $value_2;
            unset($data['last_name']);
        }
        elseif (\array_key_exists('last_name', $data)) {
            $object->lastName = null;
            unset($data['last_name']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $value_3 = $data['email'];
            if (is_string($data['email'])) {
                $value_3 = $data['email'];
            } elseif (is_null($data['email'])) {
                $value_3 = $data['email'];
            }
            $object->email = $value_3;
            unset($data['email']);
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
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
        if (\array_key_exists('company', $data) && $data['company'] !== null) {
            $value_5 = $data['company'];
            if (is_string($data['company'])) {
                $value_5 = $data['company'];
            } elseif (is_null($data['company'])) {
                $value_5 = $data['company'];
            }
            $object->company = $value_5;
            unset($data['company']);
        }
        elseif (\array_key_exists('company', $data)) {
            $object->company = null;
            unset($data['company']);
        }
        if (\array_key_exists('street', $data) && $data['street'] !== null) {
            $value_6 = $data['street'];
            if (is_string($data['street'])) {
                $value_6 = $data['street'];
            } elseif (is_null($data['street'])) {
                $value_6 = $data['street'];
            }
            $object->street = $value_6;
            unset($data['street']);
        }
        elseif (\array_key_exists('street', $data)) {
            $object->street = null;
            unset($data['street']);
        }
        if (\array_key_exists('street_additional_info', $data) && $data['street_additional_info'] !== null) {
            $value_7 = $data['street_additional_info'];
            if (is_string($data['street_additional_info'])) {
                $value_7 = $data['street_additional_info'];
            } elseif (is_null($data['street_additional_info'])) {
                $value_7 = $data['street_additional_info'];
            }
            $object->streetAdditionalInfo = $value_7;
            unset($data['street_additional_info']);
        }
        elseif (\array_key_exists('street_additional_info', $data)) {
            $object->streetAdditionalInfo = null;
            unset($data['street_additional_info']);
        }
        if (\array_key_exists('number', $data) && $data['number'] !== null) {
            $value_8 = $data['number'];
            if (is_string($data['number'])) {
                $value_8 = $data['number'];
            } elseif (is_null($data['number'])) {
                $value_8 = $data['number'];
            }
            $object->number = $value_8;
            unset($data['number']);
        }
        elseif (\array_key_exists('number', $data)) {
            $object->number = null;
            unset($data['number']);
        }
        if (\array_key_exists('number_suffix', $data) && $data['number_suffix'] !== null) {
            $value_9 = $data['number_suffix'];
            if (is_string($data['number_suffix'])) {
                $value_9 = $data['number_suffix'];
            } elseif (is_null($data['number_suffix'])) {
                $value_9 = $data['number_suffix'];
            }
            $object->numberSuffix = $value_9;
            unset($data['number_suffix']);
        }
        elseif (\array_key_exists('number_suffix', $data)) {
            $object->numberSuffix = null;
            unset($data['number_suffix']);
        }
        if (\array_key_exists('box_number', $data) && $data['box_number'] !== null) {
            $value_10 = $data['box_number'];
            if (is_string($data['box_number'])) {
                $value_10 = $data['box_number'];
            } elseif (is_null($data['box_number'])) {
                $value_10 = $data['box_number'];
            }
            $object->boxNumber = $value_10;
            unset($data['box_number']);
        }
        elseif (\array_key_exists('box_number', $data)) {
            $object->boxNumber = null;
            unset($data['box_number']);
        }
        if (\array_key_exists('postal_code', $data) && $data['postal_code'] !== null) {
            $value_11 = $data['postal_code'];
            if (is_string($data['postal_code'])) {
                $value_11 = $data['postal_code'];
            } elseif (is_null($data['postal_code'])) {
                $value_11 = $data['postal_code'];
            }
            $object->postalCode = $value_11;
            unset($data['postal_code']);
        }
        elseif (\array_key_exists('postal_code', $data)) {
            $object->postalCode = null;
            unset($data['postal_code']);
        }
        if (\array_key_exists('city', $data) && $data['city'] !== null) {
            $value_12 = $data['city'];
            if (is_string($data['city'])) {
                $value_12 = $data['city'];
            } elseif (is_null($data['city'])) {
                $value_12 = $data['city'];
            }
            $object->city = $value_12;
            unset($data['city']);
        }
        elseif (\array_key_exists('city', $data)) {
            $object->city = null;
            unset($data['city']);
        }
        if (\array_key_exists('cc', $data) && $data['cc'] !== null) {
            $value_13 = $data['cc'];
            if (is_string($data['cc'])) {
                $value_13 = $data['cc'];
            } elseif (is_null($data['cc'])) {
                $value_13 = $data['cc'];
            }
            $object->cc = $value_13;
            unset($data['cc']);
        }
        elseif (\array_key_exists('cc', $data)) {
            $object->cc = null;
            unset($data['cc']);
        }
        if (\array_key_exists('region', $data) && $data['region'] !== null) {
            $value_14 = $data['region'];
            if (is_string($data['region'])) {
                $value_14 = $data['region'];
            } elseif (is_null($data['region'])) {
                $value_14 = $data['region'];
            }
            $object->region = $value_14;
            unset($data['region']);
        }
        elseif (\array_key_exists('region', $data)) {
            $object->region = null;
            unset($data['region']);
        }
        foreach ($data as $key => $value_15) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_15;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('id', get_object_vars($data))) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('gender', get_object_vars($data))) {
            $value = $data->gender;
            if (is_string($data->gender)) {
                $value = $data->gender;
            } elseif (is_null($data->gender)) {
                $value = $data->gender;
            }
            $dataArray['gender'] = $value;
        }
        if (array_key_exists('firstName', get_object_vars($data))) {
            $value_1 = $data->firstName;
            if (is_string($data->firstName)) {
                $value_1 = $data->firstName;
            } elseif (is_null($data->firstName)) {
                $value_1 = $data->firstName;
            }
            $dataArray['first_name'] = $value_1;
        }
        if (array_key_exists('lastName', get_object_vars($data))) {
            $value_2 = $data->lastName;
            if (is_string($data->lastName)) {
                $value_2 = $data->lastName;
            } elseif (is_null($data->lastName)) {
                $value_2 = $data->lastName;
            }
            $dataArray['last_name'] = $value_2;
        }
        if (array_key_exists('email', get_object_vars($data))) {
            $value_3 = $data->email;
            if (is_string($data->email)) {
                $value_3 = $data->email;
            } elseif (is_null($data->email)) {
                $value_3 = $data->email;
            }
            $dataArray['email'] = $value_3;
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
        if (array_key_exists('company', get_object_vars($data))) {
            $value_5 = $data->company;
            if (is_string($data->company)) {
                $value_5 = $data->company;
            } elseif (is_null($data->company)) {
                $value_5 = $data->company;
            }
            $dataArray['company'] = $value_5;
        }
        if (array_key_exists('street', get_object_vars($data))) {
            $value_6 = $data->street;
            if (is_string($data->street)) {
                $value_6 = $data->street;
            } elseif (is_null($data->street)) {
                $value_6 = $data->street;
            }
            $dataArray['street'] = $value_6;
        }
        if (array_key_exists('streetAdditionalInfo', get_object_vars($data))) {
            $value_7 = $data->streetAdditionalInfo;
            if (is_string($data->streetAdditionalInfo)) {
                $value_7 = $data->streetAdditionalInfo;
            } elseif (is_null($data->streetAdditionalInfo)) {
                $value_7 = $data->streetAdditionalInfo;
            }
            $dataArray['street_additional_info'] = $value_7;
        }
        if (array_key_exists('number', get_object_vars($data))) {
            $value_8 = $data->number;
            if (is_string($data->number)) {
                $value_8 = $data->number;
            } elseif (is_null($data->number)) {
                $value_8 = $data->number;
            }
            $dataArray['number'] = $value_8;
        }
        if (array_key_exists('numberSuffix', get_object_vars($data))) {
            $value_9 = $data->numberSuffix;
            if (is_string($data->numberSuffix)) {
                $value_9 = $data->numberSuffix;
            } elseif (is_null($data->numberSuffix)) {
                $value_9 = $data->numberSuffix;
            }
            $dataArray['number_suffix'] = $value_9;
        }
        if (array_key_exists('boxNumber', get_object_vars($data))) {
            $value_10 = $data->boxNumber;
            if (is_string($data->boxNumber)) {
                $value_10 = $data->boxNumber;
            } elseif (is_null($data->boxNumber)) {
                $value_10 = $data->boxNumber;
            }
            $dataArray['box_number'] = $value_10;
        }
        if (array_key_exists('postalCode', get_object_vars($data))) {
            $value_11 = $data->postalCode;
            if (is_string($data->postalCode)) {
                $value_11 = $data->postalCode;
            } elseif (is_null($data->postalCode)) {
                $value_11 = $data->postalCode;
            }
            $dataArray['postal_code'] = $value_11;
        }
        if (array_key_exists('city', get_object_vars($data))) {
            $value_12 = $data->city;
            if (is_string($data->city)) {
                $value_12 = $data->city;
            } elseif (is_null($data->city)) {
                $value_12 = $data->city;
            }
            $dataArray['city'] = $value_12;
        }
        if (array_key_exists('cc', get_object_vars($data))) {
            $value_13 = $data->cc;
            if (is_string($data->cc)) {
                $value_13 = $data->cc;
            } elseif (is_null($data->cc)) {
                $value_13 = $data->cc;
            }
            $dataArray['cc'] = $value_13;
        }
        if (array_key_exists('region', get_object_vars($data))) {
            $value_14 = $data->region;
            if (is_string($data->region)) {
                $value_14 = $data->region;
            } elseif (is_null($data->region)) {
                $value_14 = $data->region;
            }
            $dataArray['region'] = $value_14;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_15) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_15;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsContactResponseConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsContactResponseConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse::class => false];
    }
}