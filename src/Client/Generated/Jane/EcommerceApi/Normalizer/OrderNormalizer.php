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
class OrderNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('orderedAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['orderedAt']);
            if (false === $date) {
                if (is_string($data['orderedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['orderedAt'])) {
                    try {
                        $date = new \DateTime($data['orderedAt']);
                    } catch (\Exception) {
                        throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\InvalidDateException($data['orderedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\InvalidDateException($data['orderedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->orderedAt = $date;
            unset($data['orderedAt']);
        }
        if (\array_key_exists('sourceId', $data)) {
            $object->sourceId = $data['sourceId'];
            unset($data['sourceId']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = is_string($data['status']) ? \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderStatus::tryFrom($data['status']) ?? $data['status'] : $data['status'];
            unset($data['status']);
        }
        if (\array_key_exists('billingDetails', $data)) {
            $object->billingDetails = $this->denormalizer->denormalize($data['billingDetails'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\BillingDetails::class, 'json', $context);
            unset($data['billingDetails']);
        }
        if (\array_key_exists('customerReference', $data)) {
            $object->customerReference = $data['customerReference'];
            unset($data['customerReference']);
        }
        if (\array_key_exists('lines', $data)) {
            $values = [];
            foreach ($data['lines'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderLine::class, 'json', $context);
            }
            $object->lines = $values;
            unset($data['lines']);
        }
        if (\array_key_exists('shipping', $data)) {
            $object->shipping = $this->denormalizer->denormalize($data['shipping'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipping::class, 'json', $context);
            unset($data['shipping']);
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
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (null !== ($data->orderedAt ?? null)) {
            $dataArray['orderedAt'] = $data->orderedAt->format('000000' === $data->orderedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->sourceId ?? null)) {
            $dataArray['sourceId'] = $data->sourceId;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status instanceof \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderStatus ? $data->status->value : $data->status;
        }
        if (array_key_exists('billingDetails', get_object_vars($data))) {
            $normalized = $data->billingDetails === null ? null : $this->normalizer->normalize($data->billingDetails, 'json', $nestedContext);
            $dataArray['billingDetails'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('customerReference', get_object_vars($data))) {
            $dataArray['customerReference'] = $data->customerReference;
        }
        if (array_key_exists('lines', get_object_vars($data))) {
            $values = null;
            if (null !== $data->lines) {
                $values = [];
                foreach ($data->lines as $value) {
                    $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $nestedContext);
                    $values[] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized_1) : $normalized_1;
                }
            }
            $dataArray['lines'] = $values;
        }
        if (array_key_exists('shipping', get_object_vars($data))) {
            $normalized_2 = $data->shipping === null ? null : $this->normalizer->normalize($data->shipping, 'json', $ownValidationContext);
            $dataArray['shipping'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\OrderConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\OrderConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Order::class => false];
    }
}