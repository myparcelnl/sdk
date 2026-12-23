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
class AccountDefsShopNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShop::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShop::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShop();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('account_id', $data)) {
            $object->accountId = $data['account_id'];
            unset($data['account_id']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('platform_id', $data)) {
            $object->platformId = is_int($data['platform_id']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsPlatformId::tryFrom($data['platform_id']) ?? $data['platform_id'] : $data['platform_id'];
            unset($data['platform_id']);
        }
        if (\array_key_exists('hidden', $data)) {
            $object->hidden = is_int($data['hidden']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['hidden']) ?? $data['hidden'] : $data['hidden'];
            unset($data['hidden']);
        }
        if (\array_key_exists('billing', $data)) {
            $object->billing = $this->denormalizer->denormalize($data['billing'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling::class, 'json', $context);
            unset($data['billing']);
        }
        if (\array_key_exists('return', $data)) {
            $object->return = $this->denormalizer->denormalize($data['return'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopReturnPropertiesReturn::class, 'json', $context);
            unset($data['return']);
        }
        if (\array_key_exists('tracktrace', $data)) {
            $object->tracktrace = $this->denormalizer->denormalize($data['tracktrace'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopTracktracePropertiesTracktrace::class, 'json', $context);
            unset($data['tracktrace']);
        }
        if (\array_key_exists('general_settings', $data)) {
            $object->generalSettings = $this->denormalizer->denormalize($data['general_settings'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings::class, 'json', $context);
            unset($data['general_settings']);
        }
        if (\array_key_exists('shipment_options', $data)) {
            $object->shipmentOptions = $data['shipment_options'];
            unset($data['shipment_options']);
        }
        if (\array_key_exists('delivery_address', $data) && $data['delivery_address'] !== null) {
            $value = $data['delivery_address'];
            if (is_array($data['delivery_address']) and \array_key_exists('cc', $data['delivery_address']) and \array_key_exists('city', $data['delivery_address']) and \array_key_exists('company', $data['delivery_address']) and \array_key_exists('email', $data['delivery_address']) and \array_key_exists('first_name', $data['delivery_address']) and \array_key_exists('last_name', $data['delivery_address']) and \array_key_exists('number', $data['delivery_address']) and \array_key_exists('phone', $data['delivery_address']) and \array_key_exists('postal_code', $data['delivery_address']) and \array_key_exists('street', $data['delivery_address'])) {
                $value = $this->denormalizer->denormalize($data['delivery_address'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopDeliveryAddressPropertiesDeliveryAddress::class, 'json', $context);
            } elseif (is_null($data['delivery_address'])) {
                $value = $data['delivery_address'];
            }
            $object->deliveryAddress = $value;
            unset($data['delivery_address']);
        }
        elseif (\array_key_exists('delivery_address', $data)) {
            $object->deliveryAddress = null;
            unset($data['delivery_address']);
        }
        if (\array_key_exists('branding', $data)) {
            $object->branding = $this->denormalizer->denormalize($data['branding'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShopBranding::class, 'json', $context);
            unset($data['branding']);
        }
        if (\array_key_exists('return_reason_settings', $data) && $data['return_reason_settings'] !== null) {
            $object->returnReasonSettings = $this->denormalizer->denormalize($data['return_reason_settings'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopReturnReasonSettingsPropertiesReturnReasonSettings::class, 'json', $context);
            unset($data['return_reason_settings']);
        }
        elseif (\array_key_exists('return_reason_settings', $data)) {
            $object->returnReasonSettings = null;
            unset($data['return_reason_settings']);
        }
        if (\array_key_exists('features', $data) && $data['features'] !== null) {
            $object->features = $this->denormalizer->denormalize($data['features'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShopFeatures::class, 'json', $context);
            unset($data['features']);
        }
        elseif (\array_key_exists('features', $data)) {
            $object->features = null;
            unset($data['features']);
        }
        if (\array_key_exists('created', $data)) {
            $object->created = $data['created'];
            unset($data['created']);
        }
        if (\array_key_exists('modified', $data)) {
            $object->modified = $data['modified'];
            unset($data['modified']);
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
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->accountId ?? null)) {
            $dataArray['account_id'] = $data->accountId;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (null !== ($data->platformId ?? null)) {
            $dataArray['platform_id'] = $data->platformId instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsPlatformId ? $data->platformId->value : $data->platformId;
        }
        if (null !== ($data->hidden ?? null)) {
            $dataArray['hidden'] = $data->hidden instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hidden->value : $data->hidden;
        }
        if (null !== ($data->billing ?? null)) {
            $normalized = $this->normalizer->normalize($data->billing, 'json', $context);
            $dataArray['billing'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('return', get_object_vars($data))) {
            $normalized_1 = $data->return === null ? null : $this->normalizer->normalize($data->return, 'json', $context);
            $dataArray['return'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('tracktrace', get_object_vars($data))) {
            $normalized_2 = $data->tracktrace === null ? null : $this->normalizer->normalize($data->tracktrace, 'json', $context);
            $dataArray['tracktrace'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('generalSettings', get_object_vars($data))) {
            $normalized_3 = $data->generalSettings === null ? null : $this->normalizer->normalize($data->generalSettings, 'json', $context);
            $dataArray['general_settings'] = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('shipmentOptions', get_object_vars($data)) && null !== ($data->shipmentOptions ?? null)) {
            $dataArray['shipment_options'] = $data->shipmentOptions;
        }
        if (array_key_exists('deliveryAddress', get_object_vars($data))) {
            $value = $data->deliveryAddress;
            if (is_object($data->deliveryAddress)) {
                $normalized_4 = $this->normalizer->normalize($data->deliveryAddress, 'json', $context);
                $value = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_null($data->deliveryAddress)) {
                $value = $data->deliveryAddress;
            }
            $dataArray['delivery_address'] = $value;
        }
        if (array_key_exists('branding', get_object_vars($data))) {
            $normalized_5 = $data->branding === null ? null : $this->normalizer->normalize($data->branding, 'json', $context);
            $dataArray['branding'] = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('returnReasonSettings', get_object_vars($data))) {
            $normalized_6 = $data->returnReasonSettings === null ? null : $this->normalizer->normalize($data->returnReasonSettings, 'json', $context);
            $dataArray['return_reason_settings'] = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('features', get_object_vars($data))) {
            $normalized_7 = $data->features === null ? null : $this->normalizer->normalize($data->features, 'json', $context);
            $dataArray['features'] = \is_iterable($normalized_7) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (null !== ($data->created ?? null)) {
            $dataArray['created'] = $data->created;
        }
        if (null !== ($data->modified ?? null)) {
            $dataArray['modified'] = $data->modified;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsShopConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsShopConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShop::class => false];
    }
}