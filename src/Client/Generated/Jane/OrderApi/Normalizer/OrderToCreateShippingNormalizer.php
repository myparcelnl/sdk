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
class OrderToCreateShippingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShipping::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShipping::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShipping();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShipping::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('disableAutoDetectPickup', $data) && \is_int($data['disableAutoDetectPickup'])) {
            $data['disableAutoDetectPickup'] = (bool) $data['disableAutoDetectPickup'];
        }
        if (\array_key_exists('additionalContext', $data)) {
            $object->additionalContext = $data['additionalContext'];
            unset($data['additionalContext']);
        }
        if (\array_key_exists('carrier', $data)) {
            $object->carrier = is_string($data['carrier']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CarrierToCreate::tryFrom($data['carrier']) ?? $data['carrier'] : $data['carrier'];
            unset($data['carrier']);
        }
        if (\array_key_exists('customContractId', $data)) {
            $object->customContractId = $data['customContractId'];
            unset($data['customContractId']);
        }
        if (\array_key_exists('customsDeclaration', $data)) {
            $object->customsDeclaration = $this->denormalizer->denormalize($data['customsDeclaration'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippingCustomsDeclarationResponse::class, 'json', $context);
            unset($data['customsDeclaration']);
        }
        if (\array_key_exists('delivery', $data)) {
            $object->delivery = $this->denormalizer->denormalize($data['delivery'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryInput::class, 'json', $context);
            unset($data['delivery']);
        }
        if (\array_key_exists('direction', $data)) {
            $object->direction = is_string($data['direction']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentDirection::tryFrom($data['direction']) ?? $data['direction'] : $data['direction'];
            unset($data['direction']);
        }
        if (\array_key_exists('disableAutoDetectPickup', $data)) {
            $object->disableAutoDetectPickup = $data['disableAutoDetectPickup'];
            unset($data['disableAutoDetectPickup']);
        }
        if (\array_key_exists('numberOfLabels', $data)) {
            $object->numberOfLabels = $data['numberOfLabels'];
            unset($data['numberOfLabels']);
        }
        if (\array_key_exists('options', $data)) {
            $object->options = $this->denormalizer->denormalize($data['options'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInput::class, 'json', $context);
            unset($data['options']);
        }
        if (\array_key_exists('packageType', $data)) {
            $object->packageType = is_string($data['packageType']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageType::tryFrom($data['packageType']) ?? $data['packageType'] : $data['packageType'];
            unset($data['packageType']);
        }
        if (\array_key_exists('pickup', $data)) {
            $value = $data['pickup'];
            if ((is_array($data['pickup']) and \array_key_exists('address', $data['pickup']) and \array_key_exists('location', $data['pickup']) and (\array_key_exists('retailNetworkId', $data['pickup']) and ($data['pickup']['retailNetworkId'] == 'PNPNL-01' or $data['pickup']['retailNetworkId'] == 'PNPBE-01'))) && [] !== \array_intersect_key($data['pickup'], ['retailNetworkId' => true])) {
                $value = $this->denormalizer->denormalize($data['pickup'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf1::class, 'json', $context);
            } elseif ((is_array($data['pickup']) and \array_key_exists('address', $data['pickup']) and \array_key_exists('location', $data['pickup'])) && [] === \array_intersect_key($data['pickup'], ['retailNetworkId' => true])) {
                $value = $this->denormalizer->denormalize($data['pickup'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf0::class, 'json', $context);
            } elseif ((is_array($data['pickup']) and \array_key_exists('address', $data['pickup']) and \array_key_exists('location', $data['pickup'])) && [] === \array_intersect_key($data['pickup'], ['retailNetworkId' => true])) {
                $value = $this->denormalizer->denormalize($data['pickup'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf2::class, 'json', $context);
            }
            $object->pickup = $value;
            unset($data['pickup']);
        }
        if (\array_key_exists('recipient', $data)) {
            $object->recipient = $this->denormalizer->denormalize($data['recipient'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShippingRecipient::class, 'json', $context);
            unset($data['recipient']);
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
        if (array_key_exists('additionalContext', get_object_vars($data))) {
            $dataArray['additionalContext'] = $data->additionalContext;
        }
        if (array_key_exists('carrier', get_object_vars($data))) {
            $dataArray['carrier'] = $data->carrier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CarrierToCreate ? $data->carrier->value : $data->carrier;
        }
        if (array_key_exists('customContractId', get_object_vars($data))) {
            $dataArray['customContractId'] = $data->customContractId;
        }
        if (array_key_exists('customsDeclaration', get_object_vars($data))) {
            $normalized = $data->customsDeclaration === null ? null : $this->normalizer->normalize($data->customsDeclaration, 'json', $ownValidationContext);
            $dataArray['customsDeclaration'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('delivery', get_object_vars($data))) {
            $normalized_1 = $data->delivery === null ? null : $this->normalizer->normalize($data->delivery, 'json', $ownValidationContext);
            $dataArray['delivery'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('direction', get_object_vars($data))) {
            $dataArray['direction'] = $data->direction instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentDirection ? $data->direction->value : $data->direction;
        }
        if (array_key_exists('disableAutoDetectPickup', get_object_vars($data))) {
            $dataArray['disableAutoDetectPickup'] = $data->disableAutoDetectPickup;
        }
        if (array_key_exists('numberOfLabels', get_object_vars($data))) {
            $dataArray['numberOfLabels'] = $data->numberOfLabels;
        }
        if (array_key_exists('options', get_object_vars($data))) {
            $normalized_2 = $data->options === null ? null : $this->normalizer->normalize($data->options, 'json', $ownValidationContext);
            $dataArray['options'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('packageType', get_object_vars($data))) {
            $dataArray['packageType'] = $data->packageType instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageType ? $data->packageType->value : $data->packageType;
        }
        if (array_key_exists('pickup', get_object_vars($data)) && null !== ($data->pickup ?? null)) {
            $value = $data->pickup;
            if (is_object($data->pickup)) {
                $normalized_3 = $this->normalizer->normalize($data->pickup, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_object($data->pickup)) {
                $normalized_4 = $this->normalizer->normalize($data->pickup, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_object($data->pickup)) {
                $normalized_5 = $this->normalizer->normalize($data->pickup, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['pickup'] = $value;
        }
        if (array_key_exists('recipient', get_object_vars($data))) {
            $normalized_6 = $data->recipient === null ? null : $this->normalizer->normalize($data->recipient, 'json', $ownValidationContext);
            $dataArray['recipient'] = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\OrderToCreateShippingConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\OrderToCreateShippingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShipping::class => false];
    }
}