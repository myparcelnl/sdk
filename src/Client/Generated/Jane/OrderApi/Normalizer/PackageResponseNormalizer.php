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
class PackageResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('status', $data)) {
            $value = $data['status'];
            if (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf0::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf1::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf2::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf3::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf4::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf5::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf6::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf7::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf8::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf9::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf10::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf11::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf12::class, 'json', $context);
            } elseif (is_array($data['status']) and \array_key_exists('group', $data['status']) and \array_key_exists('name', $data['status'])) {
                $value = $this->denormalizer->denormalize($data['status'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13::class, 'json', $context);
            }
            $object->status = $value;
            unset($data['status']);
        }
        if (\array_key_exists('physicalProperties', $data)) {
            $object->physicalProperties = $this->denormalizer->denormalize($data['physicalProperties'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalProperties::class, 'json', $context);
            unset($data['physicalProperties']);
        }
        if (\array_key_exists('lines', $data)) {
            $values = [];
            foreach ($data['lines'] as $value_1) {
                $values[] = $this->denormalizer->denormalize($value_1, \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponseLinesItem::class, 'json', $context);
            }
            $object->lines = $values;
            unset($data['lines']);
        }
        if (\array_key_exists('shipment', $data)) {
            $object->shipment = $this->denormalizer->denormalize($data['shipment'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Shipment::class, 'json', $context);
            unset($data['shipment']);
        }
        if (\array_key_exists('shipmentIntent', $data)) {
            $object->shipmentIntent = $this->denormalizer->denormalize($data['shipmentIntent'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponse::class, 'json', $context);
            unset($data['shipmentIntent']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->status ?? null)) {
            $value = $data->status;
            if (is_object($data->status)) {
                $normalized = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->status)) {
                $normalized_1 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_object($data->status)) {
                $normalized_2 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_object($data->status)) {
                $normalized_3 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_object($data->status)) {
                $normalized_4 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_object($data->status)) {
                $normalized_5 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_5) : $normalized_5;
            } elseif (is_object($data->status)) {
                $normalized_6 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_6) : $normalized_6;
            } elseif (is_object($data->status)) {
                $normalized_7 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_7) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_7) : $normalized_7;
            } elseif (is_object($data->status)) {
                $normalized_8 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_8) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_8) : $normalized_8;
            } elseif (is_object($data->status)) {
                $normalized_9 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_9) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_9) : $normalized_9;
            } elseif (is_object($data->status)) {
                $normalized_10 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_10) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_10) : $normalized_10;
            } elseif (is_object($data->status)) {
                $normalized_11 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_11) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_11) : $normalized_11;
            } elseif (is_object($data->status)) {
                $normalized_12 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_12) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_12) : $normalized_12;
            } elseif (is_object($data->status)) {
                $normalized_13 = $this->normalizer->normalize($data->status, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_13) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_13) : $normalized_13;
            }
            $dataArray['status'] = $value;
        }
        if (array_key_exists('physicalProperties', get_object_vars($data))) {
            $normalized_14 = $data->physicalProperties === null ? null : $this->normalizer->normalize($data->physicalProperties, 'json', $nestedContext);
            $dataArray['physicalProperties'] = \is_iterable($normalized_14) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_14) : $normalized_14;
        }
        if (array_key_exists('lines', get_object_vars($data))) {
            $values = null;
            if (null !== $data->lines) {
                $values = [];
                foreach ($data->lines as $value_1) {
                    $normalized_15 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $ownValidationContext);
                    $values[] = \is_iterable($normalized_15) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_15) : $normalized_15;
                }
            }
            $dataArray['lines'] = $values;
        }
        if (array_key_exists('shipment', get_object_vars($data))) {
            $normalized_16 = $data->shipment === null ? null : $this->normalizer->normalize($data->shipment, 'json', $nestedContext);
            $dataArray['shipment'] = \is_iterable($normalized_16) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_16) : $normalized_16;
        }
        if (array_key_exists('shipmentIntent', get_object_vars($data))) {
            $normalized_17 = $data->shipmentIntent === null ? null : $this->normalizer->normalize($data->shipmentIntent, 'json', $nestedContext);
            $dataArray['shipmentIntent'] = \is_iterable($normalized_17) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_17) : $normalized_17;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\PackageResponseConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\PackageResponseConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse::class => false];
    }
}