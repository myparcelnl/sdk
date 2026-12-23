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
class RefAddressAddressReturnAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressReturnAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressReturnAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressReturnAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('company', $data) && $data['company'] !== null) {
            $value = $data['company'];
            if (is_null($data['company'])) {
                $value = $data['company'];
            } elseif (is_string($data['company'])) {
                $value = $data['company'];
            }
            $object->company = $value;
            unset($data['company']);
        }
        elseif (\array_key_exists('company', $data)) {
            $object->company = null;
            unset($data['company']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
            unset($data['email']);
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
            unset($data['email']);
        }
        if (\array_key_exists('person', $data)) {
            $object->person = $data['person'];
            unset($data['person']);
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
        if (\array_key_exists('number', $data)) {
            $object->number = $data['number'];
            unset($data['number']);
        }
        if (\array_key_exists('number_suffix', $data) && $data['number_suffix'] !== null) {
            $value_1 = $data['number_suffix'];
            if (is_null($data['number_suffix'])) {
                $value_1 = $data['number_suffix'];
            } elseif (is_string($data['number_suffix'])) {
                $value_1 = $data['number_suffix'];
            }
            $object->numberSuffix = $value_1;
            unset($data['number_suffix']);
        }
        elseif (\array_key_exists('number_suffix', $data)) {
            $object->numberSuffix = null;
            unset($data['number_suffix']);
        }
        if (\array_key_exists('box_number', $data) && $data['box_number'] !== null) {
            $value_2 = $data['box_number'];
            if (is_null($data['box_number'])) {
                $value_2 = $data['box_number'];
            } elseif (is_string($data['box_number'])) {
                $value_2 = $data['box_number'];
            }
            $object->boxNumber = $value_2;
            unset($data['box_number']);
        }
        elseif (\array_key_exists('box_number', $data)) {
            $object->boxNumber = null;
            unset($data['box_number']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('company', get_object_vars($data))) {
            $value = $data->company;
            if (is_null($data->company)) {
                $value = $data->company;
            } elseif (is_string($data->company)) {
                $value = $data->company;
            }
            $dataArray['company'] = $value;
        }
        if (array_key_exists('email', get_object_vars($data))) {
            $dataArray['email'] = $data->email;
        }
        if (null !== ($data->person ?? null)) {
            $dataArray['person'] = $data->person;
        }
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
        if (array_key_exists('number', get_object_vars($data))) {
            $dataArray['number'] = $data->number;
        }
        if (array_key_exists('numberSuffix', get_object_vars($data))) {
            $value_1 = $data->numberSuffix;
            if (is_null($data->numberSuffix)) {
                $value_1 = $data->numberSuffix;
            } elseif (is_string($data->numberSuffix)) {
                $value_1 = $data->numberSuffix;
            }
            $dataArray['number_suffix'] = $value_1;
        }
        if (array_key_exists('boxNumber', get_object_vars($data))) {
            $value_2 = $data->boxNumber;
            if (is_null($data->boxNumber)) {
                $value_2 = $data->boxNumber;
            } elseif (is_string($data->boxNumber)) {
                $value_2 = $data->boxNumber;
            }
            $dataArray['box_number'] = $value_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefAddressAddressReturnAddressConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefAddressAddressReturnAddressConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressReturnAddress::class => false];
    }
}