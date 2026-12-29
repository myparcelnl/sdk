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
class OrderNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Order::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Order::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Order();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Order::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('orderedAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['orderedAt']);
            if (false === $date) {
                if (is_string($data['orderedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['orderedAt'])) {
                    try {
                        $date = new \DateTime($data['orderedAt']);
                    } catch (\Exception) {
                        throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\InvalidDateException($data['orderedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\InvalidDateException($data['orderedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->orderedAt = $date;
            unset($data['orderedAt']);
        }
        if (\array_key_exists('price', $data)) {
            $object->price = $this->denormalizer->denormalize($data['price'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Money::class, 'json', $context);
            unset($data['price']);
        }
        if (\array_key_exists('shopId', $data)) {
            $object->shopId = $data['shopId'];
            unset($data['shopId']);
        }
        if (\array_key_exists('shortId', $data)) {
            $object->shortId = $data['shortId'];
            unset($data['shortId']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = is_string($data['status']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderStatus::tryFrom($data['status']) ?? $data['status'] : $data['status'];
            unset($data['status']);
        }
        if (\array_key_exists('assignedUserId', $data)) {
            $object->assignedUserId = $data['assignedUserId'];
            unset($data['assignedUserId']);
        }
        if (\array_key_exists('billingDetails', $data)) {
            $object->billingDetails = $this->denormalizer->denormalize($data['billingDetails'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\BillingDetails::class, 'json', $context);
            unset($data['billingDetails']);
        }
        if (\array_key_exists('customerReference', $data)) {
            $object->customerReference = $data['customerReference'];
            unset($data['customerReference']);
        }
        if (\array_key_exists('externalReferences', $data)) {
            $value = $data['externalReferences'];
            if (is_array($data['externalReferences']) and \array_key_exists('source', $data['externalReferences']) and \array_key_exists('ecommercePlatform', $data['externalReferences']) and \array_key_exists('salesChannel', $data['externalReferences']) and (isset($data['externalReferences']['source']) and $data['externalReferences']['source'] == 'SALES_CHANNEL')) {
                $value = $this->denormalizer->denormalize($data['externalReferences'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferencesSalesChannel::class, 'json', $context);
            } elseif (is_array($data['externalReferences']) and \array_key_exists('source', $data['externalReferences']) and (isset($data['externalReferences']['source']) and $data['externalReferences']['source'] == 'MYPARCEL_SHOP')) {
                $value = $this->denormalizer->denormalize($data['externalReferences'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferencesMyParcelShop::class, 'json', $context);
            } elseif (is_array($data['externalReferences']) and \array_key_exists('source', $data['externalReferences']) and \array_key_exists('sourceId', $data['externalReferences']) and (isset($data['externalReferences']['source']) and $data['externalReferences']['source'] == 'IMPORT')) {
                $value = $this->denormalizer->denormalize($data['externalReferences'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferencesImport::class, 'json', $context);
            }
            $object->externalReferences = $value;
            unset($data['externalReferences']);
        }
        if (\array_key_exists('lines', $data)) {
            $values = [];
            foreach ($data['lines'] as $value_1) {
                $values[] = $this->denormalizer->denormalize($value_1, \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Line::class, 'json', $context);
            }
            $object->lines = $values;
            unset($data['lines']);
        }
        if (\array_key_exists('notes', $data)) {
            $values_1 = [];
            foreach ($data['notes'] as $value_2) {
                $value_3 = $value_2;
                if (is_array($value_2) and \array_key_exists('type', $value_2) and \array_key_exists('id', $value_2) and \array_key_exists('notedAt', $value_2) and (\array_key_exists('origin', $value_2) and $value_2['origin'] == 'SALES_CHANNEL') and \array_key_exists('text', $value_2) and (isset($value_2['type']) and $value_2['type'] == 'IMPORTED')) {
                    $value_3 = $this->denormalizer->denormalize($value_2, \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported::class, 'json', $context);
                } elseif (is_array($value_2) and \array_key_exists('type', $value_2) and \array_key_exists('id', $value_2) and \array_key_exists('notedAt', $value_2) and \array_key_exists('principal', $value_2) and \array_key_exists('text', $value_2) and (isset($value_2['type']) and $value_2['type'] == 'PRINCIPAL')) {
                    $value_3 = $this->denormalizer->denormalize($value_2, \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromPrincipal::class, 'json', $context);
                }
                $values_1[] = $value_3;
            }
            $object->notes = $values_1;
            unset($data['notes']);
        }
        if (\array_key_exists('packages', $data)) {
            $values_2 = [];
            foreach ($data['packages'] as $value_4) {
                $values_2[] = $this->denormalizer->denormalize($value_4, \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse::class, 'json', $context);
            }
            $object->packages = $values_2;
            unset($data['packages']);
        }
        if (\array_key_exists('rules', $data)) {
            $object->rules = $this->denormalizer->denormalize($data['rules'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRules::class, 'json', $context);
            unset($data['rules']);
        }
        if (\array_key_exists('shipping', $data)) {
            $object->shipping = $this->denormalizer->denormalize($data['shipping'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Shipping::class, 'json', $context);
            unset($data['shipping']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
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
        if (null !== ($data->orderedAt ?? null)) {
            $dataArray['orderedAt'] = $data->orderedAt->format('000000' === $data->orderedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->price ?? null)) {
            $normalized = $this->normalizer->normalize($data->price, 'json', $nestedContext);
            $dataArray['price'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->shopId ?? null)) {
            $dataArray['shopId'] = $data->shopId;
        }
        if (null !== ($data->shortId ?? null)) {
            $dataArray['shortId'] = $data->shortId;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderStatus ? $data->status->value : $data->status;
        }
        if (array_key_exists('assignedUserId', get_object_vars($data))) {
            $dataArray['assignedUserId'] = $data->assignedUserId;
        }
        if (array_key_exists('billingDetails', get_object_vars($data))) {
            $normalized_1 = $data->billingDetails === null ? null : $this->normalizer->normalize($data->billingDetails, 'json', $nestedContext);
            $dataArray['billingDetails'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('customerReference', get_object_vars($data))) {
            $dataArray['customerReference'] = $data->customerReference;
        }
        if (array_key_exists('externalReferences', get_object_vars($data)) && null !== ($data->externalReferences ?? null)) {
            $value = $data->externalReferences;
            if (is_object($data->externalReferences)) {
                $normalized_2 = $this->normalizer->normalize($data->externalReferences, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_object($data->externalReferences)) {
                $normalized_3 = $this->normalizer->normalize($data->externalReferences, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_object($data->externalReferences)) {
                $normalized_4 = $this->normalizer->normalize($data->externalReferences, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['externalReferences'] = $value;
        }
        if (array_key_exists('lines', get_object_vars($data))) {
            $values = null;
            if (null !== $data->lines) {
                $values = [];
                foreach ($data->lines as $value_1) {
                    $normalized_5 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $nestedContext);
                    $values[] = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_5) : $normalized_5;
                }
            }
            $dataArray['lines'] = $values;
        }
        if (array_key_exists('notes', get_object_vars($data))) {
            $values_1 = null;
            if (null !== $data->notes) {
                $values_1 = [];
                foreach ($data->notes as $value_2) {
                    $value_3 = $value_2;
                    if (is_object($value_2)) {
                        $normalized_6 = $this->normalizer->normalize($value_2, 'json', $ownValidationContext);
                        $value_3 = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_6) : $normalized_6;
                    } elseif (is_object($value_2)) {
                        $normalized_7 = $this->normalizer->normalize($value_2, 'json', $ownValidationContext);
                        $value_3 = \is_iterable($normalized_7) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_7) : $normalized_7;
                    }
                    $values_1[] = $value_3;
                }
            }
            $dataArray['notes'] = $values_1;
        }
        if (array_key_exists('packages', get_object_vars($data))) {
            $values_2 = null;
            if (null !== $data->packages) {
                $values_2 = [];
                foreach ($data->packages as $value_4) {
                    $normalized_8 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $nestedContext);
                    $values_2[] = \is_iterable($normalized_8) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_8) : $normalized_8;
                }
            }
            $dataArray['packages'] = $values_2;
        }
        if (array_key_exists('rules', get_object_vars($data))) {
            $normalized_9 = $data->rules === null ? null : $this->normalizer->normalize($data->rules, 'json', $ownValidationContext);
            $dataArray['rules'] = \is_iterable($normalized_9) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('shipping', get_object_vars($data))) {
            $normalized_10 = $data->shipping === null ? null : $this->normalizer->normalize($data->shipping, 'json', $nestedContext);
            $dataArray['shipping'] = \is_iterable($normalized_10) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\OrderConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\OrderConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Order::class => false];
    }
}