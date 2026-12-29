<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class PhysicalPropertiesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\PhysicalProperties::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\PhysicalProperties::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\PhysicalProperties();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\PhysicalProperties::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('height', $data)) {
            $object->height = $this->denormalizer->denormalize($data['height'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Dimension::class, 'json', $context);
            unset($data['height']);
        }
        if (\array_key_exists('length', $data)) {
            $object->length = $this->denormalizer->denormalize($data['length'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Dimension::class, 'json', $context);
            unset($data['length']);
        }
        if (\array_key_exists('weight', $data)) {
            $object->weight = $this->denormalizer->denormalize($data['weight'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\PhysicalPropertiesWeight::class, 'json', $context);
            unset($data['weight']);
        }
        if (\array_key_exists('width', $data)) {
            $object->width = $this->denormalizer->denormalize($data['width'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Dimension::class, 'json', $context);
            unset($data['width']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('height', get_object_vars($data))) {
            $normalized = $data->height === null ? null : $this->normalizer->normalize($data->height, 'json', $nestedContext);
            $dataArray['height'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('length', get_object_vars($data))) {
            $normalized_1 = $data->length === null ? null : $this->normalizer->normalize($data->length, 'json', $nestedContext);
            $dataArray['length'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('weight', get_object_vars($data))) {
            $normalized_2 = $data->weight === null ? null : $this->normalizer->normalize($data->weight, 'json', $ownValidationContext);
            $dataArray['weight'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('width', get_object_vars($data))) {
            $normalized_3 = $data->width === null ? null : $this->normalizer->normalize($data->width, 'json', $nestedContext);
            $dataArray['width'] = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\PhysicalPropertiesConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\PhysicalPropertiesConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\PhysicalProperties::class => false];
    }
}