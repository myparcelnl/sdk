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
class OrderRulesSetShippingPreferencesPathItemAnyOf1Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('condition', $data)) {
            $value = $data['condition'];
            if ((is_array($data['condition']) and \array_key_exists('countryCode', $data['condition'])) && ([] !== \array_intersect_key($data['condition'], ['countryCode' => true]) && [] === \array_intersect_key($data['condition'], ['geoAreaCode' => true]))) {
                $value = $this->denormalizer->denormalize($data['condition'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf0::class, 'json', $context);
            } elseif ((is_array($data['condition']) and (\array_key_exists('geoAreaCode', $data['condition']) and ($data['condition']['geoAreaCode'] == 'EU' or $data['condition']['geoAreaCode'] == 'NON_EU'))) && ([] !== \array_intersect_key($data['condition'], ['geoAreaCode' => true]) && [] === \array_intersect_key($data['condition'], ['countryCode' => true]))) {
                $value = $this->denormalizer->denormalize($data['condition'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1::class, 'json', $context);
            }
            $object->condition = $value;
            unset($data['condition']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->condition ?? null)) {
            $value = $data->condition;
            if (is_object($data->condition)) {
                $normalized = $this->normalizer->normalize($data->condition, 'json', $ownValidationContext);
                $value = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->condition)) {
                $normalized_1 = $this->normalizer->normalize($data->condition, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['condition'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\OrderRulesSetShippingPreferencesPathItemAnyOf1Constraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\OrderRulesSetShippingPreferencesPathItemAnyOf1Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1::class => false];
    }
}