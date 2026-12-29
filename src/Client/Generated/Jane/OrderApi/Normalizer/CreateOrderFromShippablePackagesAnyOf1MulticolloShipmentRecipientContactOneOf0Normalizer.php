<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('locale', $data)) {
            $value = $data['locale'];
            if (is_string($data['locale'])) {
                $value = $data['locale'];
            } elseif (is_string($data['locale'])) {
                $value = $data['locale'];
            }
            $object->locale = $value;
            unset($data['locale']);
        }
        if (\array_key_exists('phoneNumber', $data)) {
            $object->phoneNumber = $data['phoneNumber'];
            unset($data['phoneNumber']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = is_string($data['type']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Type::tryFrom($data['type']) ?? $data['type'] : $data['type'];
            unset($data['type']);
        }
        if (\array_key_exists('company', $data)) {
            $object->company = $data['company'];
            unset($data['company']);
        }
        if (\array_key_exists('attention', $data)) {
            $object->attention = $data['attention'];
            unset($data['attention']);
        }
        if (\array_key_exists('vatNumbersByCountry', $data)) {
            $values = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject();
            foreach ($data['vatNumbersByCountry'] as $key => $value_1) {
                $values[$key] = $value_1;
            }
            $object->vatNumbersByCountry = $values;
            unset($data['vatNumbersByCountry']);
        }
        if (\array_key_exists('voecNumber', $data)) {
            $object->voecNumber = $data['voecNumber'];
            unset($data['voecNumber']);
        }
        if (\array_key_exists('eoriNumber', $data)) {
            $object->eoriNumber = $data['eoriNumber'];
            unset($data['eoriNumber']);
        }
        if (\array_key_exists('emailAddresses', $data)) {
            $values_1 = [];
            foreach ($data['emailAddresses'] as $value_2) {
                $values_1[] = $value_2;
            }
            $object->emailAddresses = $values_1;
            unset($data['emailAddresses']);
        }
        foreach ($data as $key_1 => $value_3) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('locale', get_object_vars($data)) && null !== ($data->locale ?? null)) {
            $value = $data->locale;
            if (is_string($data->locale)) {
                $value = $data->locale;
            } elseif (is_string($data->locale)) {
                $value = $data->locale;
            }
            $dataArray['locale'] = $value;
        }
        if (array_key_exists('phoneNumber', get_object_vars($data))) {
            $dataArray['phoneNumber'] = $data->phoneNumber;
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Type ? $data->type->value : $data->type;
        }
        if (null !== ($data->company ?? null)) {
            $dataArray['company'] = $data->company;
        }
        if (null !== ($data->attention ?? null)) {
            $dataArray['attention'] = $data->attention;
        }
        if (array_key_exists('vatNumbersByCountry', get_object_vars($data))) {
            $values = null;
            if (null !== $data->vatNumbersByCountry) {
                $values = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject();
                foreach ($data->vatNumbersByCountry as $key => $value_1) {
                    $values[$key] = $value_1;
                }
            }
            $dataArray['vatNumbersByCountry'] = $values;
        }
        if (array_key_exists('voecNumber', get_object_vars($data))) {
            $dataArray['voecNumber'] = $data->voecNumber;
        }
        if (array_key_exists('eoriNumber', get_object_vars($data))) {
            $dataArray['eoriNumber'] = $data->eoriNumber;
        }
        if (array_key_exists('emailAddresses', get_object_vars($data))) {
            $values_1 = null;
            if (null !== $data->emailAddresses) {
                $values_1 = [];
                foreach ($data->emailAddresses as $value_2) {
                    $values_1[] = $value_2;
                }
            }
            $dataArray['emailAddresses'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_3) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_3;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Constraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0::class => false];
    }
}