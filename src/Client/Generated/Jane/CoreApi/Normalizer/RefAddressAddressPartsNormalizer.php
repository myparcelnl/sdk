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
class RefAddressAddressPartsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressParts::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressParts::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressParts();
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
        if (\array_key_exists('number', $data)) {
            $object->number = $data['number'];
            unset($data['number']);
        }
        if (\array_key_exists('number_suffix', $data) && $data['number_suffix'] !== null) {
            $value = $data['number_suffix'];
            if (is_null($data['number_suffix'])) {
                $value = $data['number_suffix'];
            } elseif (is_string($data['number_suffix'])) {
                $value = $data['number_suffix'];
            }
            $object->numberSuffix = $value;
            unset($data['number_suffix']);
        }
        elseif (\array_key_exists('number_suffix', $data)) {
            $object->numberSuffix = null;
            unset($data['number_suffix']);
        }
        if (\array_key_exists('box_number', $data) && $data['box_number'] !== null) {
            $value_1 = $data['box_number'];
            if (is_null($data['box_number'])) {
                $value_1 = $data['box_number'];
            } elseif (is_string($data['box_number'])) {
                $value_1 = $data['box_number'];
            }
            $object->boxNumber = $value_1;
            unset($data['box_number']);
        }
        elseif (\array_key_exists('box_number', $data)) {
            $object->boxNumber = null;
            unset($data['box_number']);
        }
        if (\array_key_exists('company', $data) && $data['company'] !== null) {
            $value_2 = $data['company'];
            if (is_null($data['company'])) {
                $value_2 = $data['company'];
            } elseif (is_string($data['company'])) {
                $value_2 = $data['company'];
            }
            $object->company = $value_2;
            unset($data['company']);
        }
        elseif (\array_key_exists('company', $data)) {
            $object->company = null;
            unset($data['company']);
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
            $value = $data->numberSuffix;
            if (is_null($data->numberSuffix)) {
                $value = $data->numberSuffix;
            } elseif (is_string($data->numberSuffix)) {
                $value = $data->numberSuffix;
            }
            $dataArray['number_suffix'] = $value;
        }
        if (array_key_exists('boxNumber', get_object_vars($data))) {
            $value_1 = $data->boxNumber;
            if (is_null($data->boxNumber)) {
                $value_1 = $data->boxNumber;
            } elseif (is_string($data->boxNumber)) {
                $value_1 = $data->boxNumber;
            }
            $dataArray['box_number'] = $value_1;
        }
        if (array_key_exists('company', get_object_vars($data))) {
            $value_2 = $data->company;
            if (is_null($data->company)) {
                $value_2 = $data->company;
            } elseif (is_string($data->company)) {
                $value_2 = $data->company;
            }
            $dataArray['company'] = $value_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefAddressAddressPartsConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefAddressAddressPartsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressParts::class => false];
    }
}