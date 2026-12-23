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
class RefShopReturnPropertiesReturnNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopReturnPropertiesReturn::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopReturnPropertiesReturn::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopReturnPropertiesReturn();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['address'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefAddressAddressReturnAddress::class, 'json', $context);
        }
        if (\array_key_exists('bcc', $data)) {
            $object->bcc = is_int($data['bcc']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['bcc']) ?? $data['bcc'] : $data['bcc'];
        }
        if (\array_key_exists('contribution', $data) && $data['contribution'] !== null) {
            $object->contribution = $this->denormalizer->denormalize($data['contribution'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesMoney::class, 'json', $context);
        }
        elseif (\array_key_exists('contribution', $data)) {
            $object->contribution = null;
        }
        if (\array_key_exists('email_address_for_tracktrace_return_shipments', $data) && $data['email_address_for_tracktrace_return_shipments'] !== null) {
            $value = $data['email_address_for_tracktrace_return_shipments'];
            if (is_string($data['email_address_for_tracktrace_return_shipments'])) {
                $value = $data['email_address_for_tracktrace_return_shipments'];
            } elseif (is_null($data['email_address_for_tracktrace_return_shipments'])) {
                $value = $data['email_address_for_tracktrace_return_shipments'];
            }
            $object->emailAddressForTracktraceReturnShipments = $value;
        }
        elseif (\array_key_exists('email_address_for_tracktrace_return_shipments', $data)) {
            $object->emailAddressForTracktraceReturnShipments = null;
        }
        if (\array_key_exists('from_address_email', $data)) {
            $object->fromAddressEmail = $data['from_address_email'];
        }
        if (\array_key_exists('from_address_name', $data)) {
            $object->fromAddressName = $data['from_address_name'];
        }
        if (\array_key_exists('link_expires_after', $data)) {
            $object->linkExpiresAfter = $data['link_expires_after'];
        }
        if (\array_key_exists('send_tracktrace_email_for_return_shipments', $data)) {
            $object->sendTracktraceEmailForReturnShipments = is_int($data['send_tracktrace_email_for_return_shipments']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['send_tracktrace_email_for_return_shipments']) ?? $data['send_tracktrace_email_for_return_shipments'] : $data['send_tracktrace_email_for_return_shipments'];
        }
        if (\array_key_exists('settle_printerless_return_cost', $data)) {
            $object->settlePrinterlessReturnCost = is_int($data['settle_printerless_return_cost']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['settle_printerless_return_cost']) ?? $data['settle_printerless_return_cost'] : $data['settle_printerless_return_cost'];
        }
        if (\array_key_exists('use_custom_description', $data)) {
            $object->useCustomDescription = is_int($data['use_custom_description']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_custom_description']) ?? $data['use_custom_description'] : $data['use_custom_description'];
        }
        if (\array_key_exists('use_printerless_return', $data)) {
            $object->usePrinterlessReturn = is_int($data['use_printerless_return']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_printerless_return']) ?? $data['use_printerless_return'] : $data['use_printerless_return'];
        }
        if (\array_key_exists('use_shop_shipment_options', $data)) {
            $object->useShopShipmentOptions = is_int($data['use_shop_shipment_options']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_shop_shipment_options']) ?? $data['use_shop_shipment_options'] : $data['use_shop_shipment_options'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('address', get_object_vars($data))) {
            $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['address'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('bcc', get_object_vars($data))) {
            $dataArray['bcc'] = $data->bcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->bcc->value : $data->bcc;
        }
        if (array_key_exists('contribution', get_object_vars($data))) {
            $normalized_1 = $data->contribution === null ? null : $this->normalizer->normalize($data->contribution, 'json', $context);
            $dataArray['contribution'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('emailAddressForTracktraceReturnShipments', get_object_vars($data))) {
            $value = $data->emailAddressForTracktraceReturnShipments;
            if (is_string($data->emailAddressForTracktraceReturnShipments)) {
                $value = $data->emailAddressForTracktraceReturnShipments;
            } elseif (is_null($data->emailAddressForTracktraceReturnShipments)) {
                $value = $data->emailAddressForTracktraceReturnShipments;
            }
            $dataArray['email_address_for_tracktrace_return_shipments'] = $value;
        }
        if (array_key_exists('fromAddressEmail', get_object_vars($data))) {
            $dataArray['from_address_email'] = $data->fromAddressEmail;
        }
        if (array_key_exists('fromAddressName', get_object_vars($data))) {
            $dataArray['from_address_name'] = $data->fromAddressName;
        }
        if (array_key_exists('linkExpiresAfter', get_object_vars($data))) {
            $dataArray['link_expires_after'] = $data->linkExpiresAfter;
        }
        if (array_key_exists('sendTracktraceEmailForReturnShipments', get_object_vars($data))) {
            $dataArray['send_tracktrace_email_for_return_shipments'] = $data->sendTracktraceEmailForReturnShipments instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->sendTracktraceEmailForReturnShipments->value : $data->sendTracktraceEmailForReturnShipments;
        }
        if (array_key_exists('settlePrinterlessReturnCost', get_object_vars($data))) {
            $dataArray['settle_printerless_return_cost'] = $data->settlePrinterlessReturnCost instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->settlePrinterlessReturnCost->value : $data->settlePrinterlessReturnCost;
        }
        if (array_key_exists('useCustomDescription', get_object_vars($data))) {
            $dataArray['use_custom_description'] = $data->useCustomDescription instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useCustomDescription->value : $data->useCustomDescription;
        }
        if (array_key_exists('usePrinterlessReturn', get_object_vars($data))) {
            $dataArray['use_printerless_return'] = $data->usePrinterlessReturn instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->usePrinterlessReturn->value : $data->usePrinterlessReturn;
        }
        if (array_key_exists('useShopShipmentOptions', get_object_vars($data))) {
            $dataArray['use_shop_shipment_options'] = $data->useShopShipmentOptions instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useShopShipmentOptions->value : $data->useShopShipmentOptions;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopReturnPropertiesReturnConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopReturnPropertiesReturnConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopReturnPropertiesReturn::class => false];
    }
}