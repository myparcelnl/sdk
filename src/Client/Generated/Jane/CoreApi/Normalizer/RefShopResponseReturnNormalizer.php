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
class RefShopResponseReturnNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturn::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturn::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturn();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturn::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $this->denormalizer->denormalize($data['address'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturnAddress::class, 'json', $context);
            unset($data['address']);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
            unset($data['address']);
        }
        if (\array_key_exists('contribution', $data) && $data['contribution'] !== null) {
            $object->contribution = $this->denormalizer->denormalize($data['contribution'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturnContribution::class, 'json', $context);
            unset($data['contribution']);
        }
        elseif (\array_key_exists('contribution', $data)) {
            $object->contribution = null;
            unset($data['contribution']);
        }
        if (\array_key_exists('bcc', $data) && $data['bcc'] !== null) {
            $value = $data['bcc'];
            if (is_int($data['bcc'])) {
                $value = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['bcc']) ?? $data['bcc'];
            } elseif (is_null($data['bcc'])) {
                $value = $data['bcc'];
            }
            $object->bcc = $value;
            unset($data['bcc']);
        }
        elseif (\array_key_exists('bcc', $data)) {
            $object->bcc = null;
            unset($data['bcc']);
        }
        if (\array_key_exists('email_address_for_tracktrace_return_shipments', $data) && $data['email_address_for_tracktrace_return_shipments'] !== null) {
            $value_1 = $data['email_address_for_tracktrace_return_shipments'];
            if (is_string($data['email_address_for_tracktrace_return_shipments'])) {
                $value_1 = $data['email_address_for_tracktrace_return_shipments'];
            } elseif (is_null($data['email_address_for_tracktrace_return_shipments'])) {
                $value_1 = $data['email_address_for_tracktrace_return_shipments'];
            }
            $object->emailAddressForTracktraceReturnShipments = $value_1;
            unset($data['email_address_for_tracktrace_return_shipments']);
        }
        elseif (\array_key_exists('email_address_for_tracktrace_return_shipments', $data)) {
            $object->emailAddressForTracktraceReturnShipments = null;
            unset($data['email_address_for_tracktrace_return_shipments']);
        }
        if (\array_key_exists('from_address_email', $data) && $data['from_address_email'] !== null) {
            $value_2 = $data['from_address_email'];
            if (is_string($data['from_address_email'])) {
                $value_2 = $data['from_address_email'];
            } elseif (is_null($data['from_address_email'])) {
                $value_2 = $data['from_address_email'];
            }
            $object->fromAddressEmail = $value_2;
            unset($data['from_address_email']);
        }
        elseif (\array_key_exists('from_address_email', $data)) {
            $object->fromAddressEmail = null;
            unset($data['from_address_email']);
        }
        if (\array_key_exists('from_address_name', $data) && $data['from_address_name'] !== null) {
            $value_3 = $data['from_address_name'];
            if (is_string($data['from_address_name'])) {
                $value_3 = $data['from_address_name'];
            } elseif (is_null($data['from_address_name'])) {
                $value_3 = $data['from_address_name'];
            }
            $object->fromAddressName = $value_3;
            unset($data['from_address_name']);
        }
        elseif (\array_key_exists('from_address_name', $data)) {
            $object->fromAddressName = null;
            unset($data['from_address_name']);
        }
        if (\array_key_exists('link_expires_after', $data) && $data['link_expires_after'] !== null) {
            $value_4 = $data['link_expires_after'];
            if (is_int($data['link_expires_after'])) {
                $value_4 = $data['link_expires_after'];
            } elseif (is_null($data['link_expires_after'])) {
                $value_4 = $data['link_expires_after'];
            }
            $object->linkExpiresAfter = $value_4;
            unset($data['link_expires_after']);
        }
        elseif (\array_key_exists('link_expires_after', $data)) {
            $object->linkExpiresAfter = null;
            unset($data['link_expires_after']);
        }
        if (\array_key_exists('send_tracktrace_email_for_return_shipments', $data) && $data['send_tracktrace_email_for_return_shipments'] !== null) {
            $value_5 = $data['send_tracktrace_email_for_return_shipments'];
            if (is_int($data['send_tracktrace_email_for_return_shipments'])) {
                $value_5 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['send_tracktrace_email_for_return_shipments']) ?? $data['send_tracktrace_email_for_return_shipments'];
            } elseif (is_null($data['send_tracktrace_email_for_return_shipments'])) {
                $value_5 = $data['send_tracktrace_email_for_return_shipments'];
            }
            $object->sendTracktraceEmailForReturnShipments = $value_5;
            unset($data['send_tracktrace_email_for_return_shipments']);
        }
        elseif (\array_key_exists('send_tracktrace_email_for_return_shipments', $data)) {
            $object->sendTracktraceEmailForReturnShipments = null;
            unset($data['send_tracktrace_email_for_return_shipments']);
        }
        if (\array_key_exists('settle_printerless_return_cost', $data) && $data['settle_printerless_return_cost'] !== null) {
            $value_6 = $data['settle_printerless_return_cost'];
            if (is_int($data['settle_printerless_return_cost'])) {
                $value_6 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['settle_printerless_return_cost']) ?? $data['settle_printerless_return_cost'];
            } elseif (is_null($data['settle_printerless_return_cost'])) {
                $value_6 = $data['settle_printerless_return_cost'];
            }
            $object->settlePrinterlessReturnCost = $value_6;
            unset($data['settle_printerless_return_cost']);
        }
        elseif (\array_key_exists('settle_printerless_return_cost', $data)) {
            $object->settlePrinterlessReturnCost = null;
            unset($data['settle_printerless_return_cost']);
        }
        if (\array_key_exists('use_custom_description', $data) && $data['use_custom_description'] !== null) {
            $value_7 = $data['use_custom_description'];
            if (is_int($data['use_custom_description'])) {
                $value_7 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_custom_description']) ?? $data['use_custom_description'];
            } elseif (is_null($data['use_custom_description'])) {
                $value_7 = $data['use_custom_description'];
            }
            $object->useCustomDescription = $value_7;
            unset($data['use_custom_description']);
        }
        elseif (\array_key_exists('use_custom_description', $data)) {
            $object->useCustomDescription = null;
            unset($data['use_custom_description']);
        }
        if (\array_key_exists('use_printerless_return', $data) && $data['use_printerless_return'] !== null) {
            $value_8 = $data['use_printerless_return'];
            if (is_int($data['use_printerless_return'])) {
                $value_8 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_printerless_return']) ?? $data['use_printerless_return'];
            } elseif (is_null($data['use_printerless_return'])) {
                $value_8 = $data['use_printerless_return'];
            }
            $object->usePrinterlessReturn = $value_8;
            unset($data['use_printerless_return']);
        }
        elseif (\array_key_exists('use_printerless_return', $data)) {
            $object->usePrinterlessReturn = null;
            unset($data['use_printerless_return']);
        }
        if (\array_key_exists('use_shop_shipment_options', $data) && $data['use_shop_shipment_options'] !== null) {
            $value_9 = $data['use_shop_shipment_options'];
            if (is_int($data['use_shop_shipment_options'])) {
                $value_9 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_shop_shipment_options']) ?? $data['use_shop_shipment_options'];
            } elseif (is_null($data['use_shop_shipment_options'])) {
                $value_9 = $data['use_shop_shipment_options'];
            }
            $object->useShopShipmentOptions = $value_9;
            unset($data['use_shop_shipment_options']);
        }
        elseif (\array_key_exists('use_shop_shipment_options', $data)) {
            $object->useShopShipmentOptions = null;
            unset($data['use_shop_shipment_options']);
        }
        foreach ($data as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_10;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('address', get_object_vars($data))) {
            $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $ownValidationContext);
            $dataArray['address'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('contribution', get_object_vars($data))) {
            $normalized_1 = $data->contribution === null ? null : $this->normalizer->normalize($data->contribution, 'json', $ownValidationContext);
            $dataArray['contribution'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('bcc', get_object_vars($data))) {
            $value = $data->bcc;
            if ($data->bcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->bcc)) {
                $value = $data->bcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->bcc->value : $data->bcc;
            } elseif (is_null($data->bcc)) {
                $value = $data->bcc;
            }
            $dataArray['bcc'] = $value;
        }
        if (array_key_exists('emailAddressForTracktraceReturnShipments', get_object_vars($data))) {
            $value_1 = $data->emailAddressForTracktraceReturnShipments;
            if (is_string($data->emailAddressForTracktraceReturnShipments)) {
                $value_1 = $data->emailAddressForTracktraceReturnShipments;
            } elseif (is_null($data->emailAddressForTracktraceReturnShipments)) {
                $value_1 = $data->emailAddressForTracktraceReturnShipments;
            }
            $dataArray['email_address_for_tracktrace_return_shipments'] = $value_1;
        }
        if (array_key_exists('fromAddressEmail', get_object_vars($data))) {
            $value_2 = $data->fromAddressEmail;
            if (is_string($data->fromAddressEmail)) {
                $value_2 = $data->fromAddressEmail;
            } elseif (is_null($data->fromAddressEmail)) {
                $value_2 = $data->fromAddressEmail;
            }
            $dataArray['from_address_email'] = $value_2;
        }
        if (array_key_exists('fromAddressName', get_object_vars($data))) {
            $value_3 = $data->fromAddressName;
            if (is_string($data->fromAddressName)) {
                $value_3 = $data->fromAddressName;
            } elseif (is_null($data->fromAddressName)) {
                $value_3 = $data->fromAddressName;
            }
            $dataArray['from_address_name'] = $value_3;
        }
        if (array_key_exists('linkExpiresAfter', get_object_vars($data))) {
            $value_4 = $data->linkExpiresAfter;
            if (is_int($data->linkExpiresAfter)) {
                $value_4 = $data->linkExpiresAfter;
            } elseif (is_null($data->linkExpiresAfter)) {
                $value_4 = $data->linkExpiresAfter;
            }
            $dataArray['link_expires_after'] = $value_4;
        }
        if (array_key_exists('sendTracktraceEmailForReturnShipments', get_object_vars($data))) {
            $value_5 = $data->sendTracktraceEmailForReturnShipments;
            if ($data->sendTracktraceEmailForReturnShipments instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->sendTracktraceEmailForReturnShipments)) {
                $value_5 = $data->sendTracktraceEmailForReturnShipments instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->sendTracktraceEmailForReturnShipments->value : $data->sendTracktraceEmailForReturnShipments;
            } elseif (is_null($data->sendTracktraceEmailForReturnShipments)) {
                $value_5 = $data->sendTracktraceEmailForReturnShipments;
            }
            $dataArray['send_tracktrace_email_for_return_shipments'] = $value_5;
        }
        if (array_key_exists('settlePrinterlessReturnCost', get_object_vars($data))) {
            $value_6 = $data->settlePrinterlessReturnCost;
            if ($data->settlePrinterlessReturnCost instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->settlePrinterlessReturnCost)) {
                $value_6 = $data->settlePrinterlessReturnCost instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->settlePrinterlessReturnCost->value : $data->settlePrinterlessReturnCost;
            } elseif (is_null($data->settlePrinterlessReturnCost)) {
                $value_6 = $data->settlePrinterlessReturnCost;
            }
            $dataArray['settle_printerless_return_cost'] = $value_6;
        }
        if (array_key_exists('useCustomDescription', get_object_vars($data))) {
            $value_7 = $data->useCustomDescription;
            if ($data->useCustomDescription instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->useCustomDescription)) {
                $value_7 = $data->useCustomDescription instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useCustomDescription->value : $data->useCustomDescription;
            } elseif (is_null($data->useCustomDescription)) {
                $value_7 = $data->useCustomDescription;
            }
            $dataArray['use_custom_description'] = $value_7;
        }
        if (array_key_exists('usePrinterlessReturn', get_object_vars($data))) {
            $value_8 = $data->usePrinterlessReturn;
            if ($data->usePrinterlessReturn instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->usePrinterlessReturn)) {
                $value_8 = $data->usePrinterlessReturn instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->usePrinterlessReturn->value : $data->usePrinterlessReturn;
            } elseif (is_null($data->usePrinterlessReturn)) {
                $value_8 = $data->usePrinterlessReturn;
            }
            $dataArray['use_printerless_return'] = $value_8;
        }
        if (array_key_exists('useShopShipmentOptions', get_object_vars($data))) {
            $value_9 = $data->useShopShipmentOptions;
            if ($data->useShopShipmentOptions instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->useShopShipmentOptions)) {
                $value_9 = $data->useShopShipmentOptions instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useShopShipmentOptions->value : $data->useShopShipmentOptions;
            } elseif (is_null($data->useShopShipmentOptions)) {
                $value_9 = $data->useShopShipmentOptions;
            }
            $dataArray['use_shop_shipment_options'] = $value_9;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_10;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseReturnConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseReturnConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturn::class => false];
    }
}