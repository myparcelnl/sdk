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
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShop::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('account_id', $data)) {
            $object->accountId = $data['account_id'];
            unset($data['account_id']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value = $data['name'];
            if (is_string($data['name'])) {
                $value = $data['name'];
            } elseif (is_null($data['name'])) {
                $value = $data['name'];
            }
            $object->name = $value;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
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
        if (\array_key_exists('billing', $data) && $data['billing'] !== null) {
            $object->billing = $this->denormalizer->denormalize($data['billing'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling::class, 'json', $context);
            unset($data['billing']);
        }
        elseif (\array_key_exists('billing', $data)) {
            $object->billing = null;
            unset($data['billing']);
        }
        if (\array_key_exists('return', $data) && $data['return'] !== null) {
            $object->return = $this->denormalizer->denormalize($data['return'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseReturn::class, 'json', $context);
            unset($data['return']);
        }
        elseif (\array_key_exists('return', $data)) {
            $object->return = null;
            unset($data['return']);
        }
        if (\array_key_exists('tracktrace', $data) && $data['tracktrace'] !== null) {
            $object->tracktrace = $this->denormalizer->denormalize($data['tracktrace'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseTracktrace::class, 'json', $context);
            unset($data['tracktrace']);
        }
        elseif (\array_key_exists('tracktrace', $data)) {
            $object->tracktrace = null;
            unset($data['tracktrace']);
        }
        if (\array_key_exists('general_settings', $data) && $data['general_settings'] !== null) {
            $object->generalSettings = $this->denormalizer->denormalize($data['general_settings'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings::class, 'json', $context);
            unset($data['general_settings']);
        }
        elseif (\array_key_exists('general_settings', $data)) {
            $object->generalSettings = null;
            unset($data['general_settings']);
        }
        if (\array_key_exists('shipment_options', $data)) {
            $values = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject();
            foreach ($data['shipment_options'] as $key => $value_1) {
                $values[$key] = $value_1;
            }
            $object->shipmentOptions = $values;
            unset($data['shipment_options']);
        }
        if (\array_key_exists('delivery_address', $data) && $data['delivery_address'] !== null) {
            $object->deliveryAddress = $this->denormalizer->denormalize($data['delivery_address'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseDeliveryAddress::class, 'json', $context);
            unset($data['delivery_address']);
        }
        elseif (\array_key_exists('delivery_address', $data)) {
            $object->deliveryAddress = null;
            unset($data['delivery_address']);
        }
        if (\array_key_exists('branding', $data) && $data['branding'] !== null) {
            $object->branding = $this->denormalizer->denormalize($data['branding'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBranding::class, 'json', $context);
            unset($data['branding']);
        }
        elseif (\array_key_exists('branding', $data)) {
            $object->branding = null;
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
        foreach ($data as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_2;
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
        if (null !== ($data->accountId ?? null)) {
            $dataArray['account_id'] = $data->accountId;
        }
        if (array_key_exists('name', get_object_vars($data))) {
            if (null !== $data->name) {
                $value = $data->name;
                if (is_string($data->name)) {
                    $value = $data->name;
                } elseif (is_null($data->name)) {
                    $value = $data->name;
                }
                $dataArray['name'] = $value;
            } else {
                $dataArray['name'] = null;
            }
        }
        if (null !== ($data->platformId ?? null)) {
            $dataArray['platform_id'] = $data->platformId instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsPlatformId ? $data->platformId->value : $data->platformId;
        }
        if (null !== ($data->hidden ?? null)) {
            $dataArray['hidden'] = $data->hidden instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hidden->value : $data->hidden;
        }
        if (array_key_exists('billing', get_object_vars($data))) {
            if (null !== $data->billing) {
                $normalized = $this->normalizer->normalize($data->billing, 'json', $nestedContext);
                $dataArray['billing'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
            } else {
                $dataArray['billing'] = null;
            }
        }
        if (array_key_exists('return', get_object_vars($data))) {
            $normalized_1 = $data->return === null ? null : $this->normalizer->normalize($data->return, 'json', $nestedContext);
            $dataArray['return'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('tracktrace', get_object_vars($data))) {
            $normalized_2 = $data->tracktrace === null ? null : $this->normalizer->normalize($data->tracktrace, 'json', $nestedContext);
            $dataArray['tracktrace'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('generalSettings', get_object_vars($data))) {
            $normalized_3 = $data->generalSettings === null ? null : $this->normalizer->normalize($data->generalSettings, 'json', $nestedContext);
            $dataArray['general_settings'] = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('shipmentOptions', get_object_vars($data))) {
            $values = null;
            if (null !== $data->shipmentOptions) {
                $values = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject();
                foreach ($data->shipmentOptions as $key => $value_1) {
                    $values[$key] = $value_1;
                }
            }
            $dataArray['shipment_options'] = $values;
        }
        if (array_key_exists('deliveryAddress', get_object_vars($data))) {
            $normalized_4 = $data->deliveryAddress === null ? null : $this->normalizer->normalize($data->deliveryAddress, 'json', $nestedContext);
            $dataArray['delivery_address'] = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('branding', get_object_vars($data))) {
            $normalized_5 = $data->branding === null ? null : $this->normalizer->normalize($data->branding, 'json', $nestedContext);
            $dataArray['branding'] = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('returnReasonSettings', get_object_vars($data))) {
            $normalized_6 = $data->returnReasonSettings === null ? null : $this->normalizer->normalize($data->returnReasonSettings, 'json', $nestedContext);
            $dataArray['return_reason_settings'] = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('features', get_object_vars($data))) {
            $normalized_7 = $data->features === null ? null : $this->normalizer->normalize($data->features, 'json', $ownValidationContext);
            $dataArray['features'] = \is_iterable($normalized_7) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (null !== ($data->created ?? null)) {
            $dataArray['created'] = $data->created;
        }
        if (null !== ($data->modified ?? null)) {
            $dataArray['modified'] = $data->modified;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_2;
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