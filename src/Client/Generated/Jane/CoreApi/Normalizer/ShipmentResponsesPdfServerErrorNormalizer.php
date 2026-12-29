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
class ShipmentResponsesPdfServerErrorNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfServerError::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfServerError::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfServerError();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfServerError::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('message', $data)) {
            $object->message = $data['message'];
            unset($data['message']);
        }
        if (\array_key_exists('request_id', $data)) {
            $object->requestId = $data['request_id'];
            unset($data['request_id']);
        }
        if (\array_key_exists('status_code', $data)) {
            $object->statusCode = $data['status_code'];
            unset($data['status_code']);
        }
        if (\array_key_exists('errors', $data)) {
            $values = [];
            foreach ($data['errors'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonErrorSystem::class, 'json', $context);
            }
            $object->errors = $values;
            unset($data['errors']);
        }
        if (\array_key_exists('error', $data)) {
            $values_1 = [];
            foreach ($data['error'] as $value_1) {
                $value_2 = $value_1;
                if (is_array($value_1)) {
                    $value_2 = $this->denormalizer->denormalize($value_1, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonErrorUser::class, 'json', $context);
                } elseif (is_array($value_1)) {
                    $value_2 = $this->denormalizer->denormalize($value_1, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\CommonErrorSystem::class, 'json', $context);
                }
                $values_1[] = $value_2;
            }
            $object->error = $values_1;
            unset($data['error']);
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
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('message', get_object_vars($data))) {
            $dataArray['message'] = $data->message;
        }
        if (array_key_exists('requestId', get_object_vars($data))) {
            $dataArray['request_id'] = $data->requestId;
        }
        if (array_key_exists('statusCode', get_object_vars($data))) {
            $dataArray['status_code'] = $data->statusCode;
        }
        if (array_key_exists('errors', get_object_vars($data))) {
            $values = null;
            if (null !== $data->errors) {
                $values = [];
                foreach ($data->errors as $value) {
                    $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $nestedContext);
                    $values[] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
                }
            }
            $dataArray['errors'] = $values;
        }
        if (array_key_exists('error', get_object_vars($data))) {
            $values_1 = null;
            if (null !== $data->error) {
                $values_1 = [];
                foreach ($data->error as $value_1) {
                    $value_2 = $value_1;
                    if (is_object($value_1)) {
                        $normalized_1 = $this->normalizer->normalize($value_1, 'json', $ownValidationContext);
                        $value_2 = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
                    } elseif (is_object($value_1)) {
                        $normalized_2 = $this->normalizer->normalize($value_1, 'json', $ownValidationContext);
                        $value_2 = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_2) : $normalized_2;
                    }
                    $values_1[] = $value_2;
                }
            }
            $dataArray['error'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\ShipmentResponsesPdfServerErrorConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\ShipmentResponsesPdfServerErrorConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfServerError::class => false];
    }
}