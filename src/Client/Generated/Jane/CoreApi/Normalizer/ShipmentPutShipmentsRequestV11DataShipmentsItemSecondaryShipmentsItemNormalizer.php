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
class ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('account_id', $data)) {
            $object->accountId = $data['account_id'];
        }
        if (\array_key_exists('shop_id', $data)) {
            $object->shopId = $data['shop_id'];
        }
        if (\array_key_exists('reference_identifier', $data)) {
            $value = $data['reference_identifier'];
            if (is_int($data['reference_identifier'])) {
                $value = $data['reference_identifier'];
            } elseif (is_string($data['reference_identifier'])) {
                $value = $data['reference_identifier'];
            }
            $object->referenceIdentifier = $value;
        }
        if (\array_key_exists('recipient', $data)) {
            $object->recipient = $this->denormalizer->denormalize($data['recipient'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemRecipient::class, 'json', $context);
        }
        if (\array_key_exists('recipients', $data)) {
            $values = [];
            foreach ($data['recipients'] as $value_1) {
                $values[] = $value_1;
            }
            $object->recipients = $values;
        }
        if (\array_key_exists('physical_properties', $data)) {
            $object->physicalProperties = $this->denormalizer->denormalize($data['physical_properties'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemPhysicalProperties::class, 'json', $context);
        }
        if (\array_key_exists('options', $data)) {
            $object->options = $this->denormalizer->denormalize($data['options'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentShipmentOptions::class, 'json', $context);
        }
        if (\array_key_exists('customs_declaration', $data)) {
            $object->customsDeclaration = $this->denormalizer->denormalize($data['customs_declaration'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentCustomsDeclaration::class, 'json', $context);
        }
        if (\array_key_exists('carrier', $data)) {
            $object->carrier = is_int($data['carrier']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesCarrier::tryFrom($data['carrier']) ?? $data['carrier'] : $data['carrier'];
        }
        if (\array_key_exists('pickup', $data) && $data['pickup'] !== null) {
            $object->pickup = $this->denormalizer->denormalize($data['pickup'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentPickup::class, 'json', $context);
        }
        elseif (\array_key_exists('pickup', $data)) {
            $object->pickup = null;
        }
        if (\array_key_exists('drop_off_point', $data) && $data['drop_off_point'] !== null) {
            $object->dropOffPoint = $this->denormalizer->denormalize($data['drop_off_point'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemDropOffPoint::class, 'json', $context);
        }
        elseif (\array_key_exists('drop_off_point', $data)) {
            $object->dropOffPoint = null;
        }
        if (\array_key_exists('note', $data)) {
            $object->note = $data['note'];
        }
        if (\array_key_exists('status', $data)) {
            $object->status = is_int($data['status']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemStatus::tryFrom($data['status']) ?? $data['status'] : $data['status'];
        }
        if (\array_key_exists('delivered', $data)) {
            $object->delivered = is_int($data['delivered']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemDelivered::tryFrom($data['delivered']) ?? $data['delivered'] : $data['delivered'];
        }
        if (\array_key_exists('general_settings', $data)) {
            $object->generalSettings = $this->denormalizer->denormalize($data['general_settings'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemGeneralSettings::class, 'json', $context);
        }
        if (\array_key_exists('multi_collo_main_shipment_id', $data) && $data['multi_collo_main_shipment_id'] !== null) {
            $value_2 = $data['multi_collo_main_shipment_id'];
            if (is_int($data['multi_collo_main_shipment_id'])) {
                $value_2 = $data['multi_collo_main_shipment_id'];
            } elseif (is_null($data['multi_collo_main_shipment_id'])) {
                $value_2 = $data['multi_collo_main_shipment_id'];
            }
            $object->multiColloMainShipmentId = $value_2;
        }
        elseif (\array_key_exists('multi_collo_main_shipment_id', $data)) {
            $object->multiColloMainShipmentId = null;
        }
        if (\array_key_exists('hidden', $data)) {
            $object->hidden = is_int($data['hidden']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemHidden::tryFrom($data['hidden']) ?? $data['hidden'] : $data['hidden'];
        }
        if (\array_key_exists('shipped_items', $data)) {
            $values_1 = [];
            foreach ($data['shipped_items'] as $value_3) {
                $values_1[] = $this->denormalizer->denormalize($value_3, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemShippedItemsItem::class, 'json', $context);
            }
            $object->shippedItems = $values_1;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('id', get_object_vars($data))) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('accountId', get_object_vars($data))) {
            $dataArray['account_id'] = $data->accountId;
        }
        if (array_key_exists('shopId', get_object_vars($data))) {
            $dataArray['shop_id'] = $data->shopId;
        }
        if (array_key_exists('referenceIdentifier', get_object_vars($data)) && null !== ($data->referenceIdentifier ?? null)) {
            $value = $data->referenceIdentifier;
            if (is_int($data->referenceIdentifier)) {
                $value = $data->referenceIdentifier;
            } elseif (is_string($data->referenceIdentifier)) {
                $value = $data->referenceIdentifier;
            }
            $dataArray['reference_identifier'] = $value;
        }
        if (array_key_exists('recipient', get_object_vars($data))) {
            $normalized = $data->recipient === null ? null : $this->normalizer->normalize($data->recipient, 'json', $ownValidationContext);
            $dataArray['recipient'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('recipients', get_object_vars($data))) {
            $values = null;
            if (null !== $data->recipients) {
                $values = [];
                foreach ($data->recipients as $value_1) {
                    $values[] = $value_1;
                }
            }
            $dataArray['recipients'] = $values;
        }
        if (array_key_exists('physicalProperties', get_object_vars($data))) {
            $normalized_1 = $data->physicalProperties === null ? null : $this->normalizer->normalize($data->physicalProperties, 'json', $ownValidationContext);
            $dataArray['physical_properties'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('options', get_object_vars($data))) {
            $normalized_2 = $data->options === null ? null : $this->normalizer->normalize($data->options, 'json', $ownValidationContext);
            $dataArray['options'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('customsDeclaration', get_object_vars($data))) {
            $normalized_3 = $data->customsDeclaration === null ? null : $this->normalizer->normalize($data->customsDeclaration, 'json', $ownValidationContext);
            $dataArray['customs_declaration'] = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('carrier', get_object_vars($data))) {
            $dataArray['carrier'] = $data->carrier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesCarrier ? $data->carrier->value : $data->carrier;
        }
        if (array_key_exists('pickup', get_object_vars($data))) {
            $normalized_4 = $data->pickup === null ? null : $this->normalizer->normalize($data->pickup, 'json', $ownValidationContext);
            $dataArray['pickup'] = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('dropOffPoint', get_object_vars($data))) {
            $normalized_5 = $data->dropOffPoint === null ? null : $this->normalizer->normalize($data->dropOffPoint, 'json', $ownValidationContext);
            $dataArray['drop_off_point'] = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('note', get_object_vars($data))) {
            $dataArray['note'] = $data->note;
        }
        if (array_key_exists('status', get_object_vars($data))) {
            $dataArray['status'] = $data->status instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemStatus ? $data->status->value : $data->status;
        }
        if (array_key_exists('delivered', get_object_vars($data))) {
            $dataArray['delivered'] = $data->delivered instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemDelivered ? $data->delivered->value : $data->delivered;
        }
        if (array_key_exists('generalSettings', get_object_vars($data))) {
            $normalized_6 = $data->generalSettings === null ? null : $this->normalizer->normalize($data->generalSettings, 'json', $ownValidationContext);
            $dataArray['general_settings'] = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('multiColloMainShipmentId', get_object_vars($data))) {
            $value_2 = $data->multiColloMainShipmentId;
            if (is_int($data->multiColloMainShipmentId)) {
                $value_2 = $data->multiColloMainShipmentId;
            } elseif (is_null($data->multiColloMainShipmentId)) {
                $value_2 = $data->multiColloMainShipmentId;
            }
            $dataArray['multi_collo_main_shipment_id'] = $value_2;
        }
        if (array_key_exists('hidden', get_object_vars($data))) {
            $dataArray['hidden'] = $data->hidden instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemHidden ? $data->hidden->value : $data->hidden;
        }
        if (array_key_exists('shippedItems', get_object_vars($data))) {
            $values_1 = null;
            if (null !== $data->shippedItems) {
                $values_1 = [];
                foreach ($data->shippedItems as $value_3) {
                    $normalized_7 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $ownValidationContext);
                    $values_1[] = \is_iterable($normalized_7) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_7) : $normalized_7;
                }
            }
            $dataArray['shipped_items'] = $values_1;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItemConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentPutShipmentsRequestV11DataShipmentsItemSecondaryShipmentsItem::class => false];
    }
}