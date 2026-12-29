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
class RefShipmentGeneralSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentGeneralSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentGeneralSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentGeneralSettings();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentGeneralSettings::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('save_recipient_address', $data)) {
            $object->saveRecipientAddress = is_int($data['save_recipient_address']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['save_recipient_address']) ?? $data['save_recipient_address'] : $data['save_recipient_address'];
        }
        if (\array_key_exists('delivery_notification', $data)) {
            $object->deliveryNotification = is_int($data['delivery_notification']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['delivery_notification']) ?? $data['delivery_notification'] : $data['delivery_notification'];
        }
        if (\array_key_exists('delivery_notification_email', $data)) {
            $values = [];
            foreach ($data['delivery_notification_email'] as $value) {
                $values[] = $value;
            }
            $object->deliveryNotificationEmail = $values;
        }
        if (\array_key_exists('disable_auto_detect_pickup', $data)) {
            $object->disableAutoDetectPickup = is_int($data['disable_auto_detect_pickup']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_auto_detect_pickup']) ?? $data['disable_auto_detect_pickup'] : $data['disable_auto_detect_pickup'];
        }
        if (\array_key_exists('printer_identifier', $data)) {
            $object->printerIdentifier = $data['printer_identifier'];
        }
        if (\array_key_exists('cancellable_until', $data)) {
            $value_1 = $data['cancellable_until'];
            if (is_string($data['cancellable_until']) and false !== \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['cancellable_until']) or is_string($data['cancellable_until']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['cancellable_until'])) {
                $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['cancellable_until']);
                if (false === $date) {
                    if (is_string($data['cancellable_until']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['cancellable_until'])) {
                        try {
                            $date = new \DateTime($data['cancellable_until']);
                        } catch (\Exception) {
                            throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\InvalidDateException($data['cancellable_until'], 'Y-m-d\TH:i:sP');
                        }
                    } else {
                        throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\InvalidDateException($data['cancellable_until'], 'Y-m-d\TH:i:sP');
                    }
                }
                $value_1 = $date;
            } elseif (is_string($data['cancellable_until'])) {
                $value_1 = $data['cancellable_until'];
            } elseif (is_string($data['cancellable_until'])) {
                throw new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\Normalizer\InvalidDateException($data['cancellable_until'], 'Y-m-d\TH:i:sP');
            }
            $object->cancellableUntil = $value_1;
        }
        if (\array_key_exists('tracktrace', $data)) {
            $object->tracktrace = $this->denormalizer->denormalize($data['tracktrace'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentGeneralSettingsTracktrace::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('saveRecipientAddress', get_object_vars($data))) {
            $dataArray['save_recipient_address'] = $data->saveRecipientAddress instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->saveRecipientAddress->value : $data->saveRecipientAddress;
        }
        if (array_key_exists('deliveryNotification', get_object_vars($data))) {
            $dataArray['delivery_notification'] = $data->deliveryNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->deliveryNotification->value : $data->deliveryNotification;
        }
        if (array_key_exists('deliveryNotificationEmail', get_object_vars($data))) {
            $values = null;
            if (null !== $data->deliveryNotificationEmail) {
                $values = [];
                foreach ($data->deliveryNotificationEmail as $value) {
                    $values[] = $value;
                }
            }
            $dataArray['delivery_notification_email'] = $values;
        }
        if (array_key_exists('disableAutoDetectPickup', get_object_vars($data))) {
            $dataArray['disable_auto_detect_pickup'] = $data->disableAutoDetectPickup instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableAutoDetectPickup->value : $data->disableAutoDetectPickup;
        }
        if (array_key_exists('printerIdentifier', get_object_vars($data))) {
            $dataArray['printer_identifier'] = $data->printerIdentifier;
        }
        if (array_key_exists('cancellableUntil', get_object_vars($data)) && null !== ($data->cancellableUntil ?? null)) {
            $value_1 = $data->cancellableUntil;
            if (is_object($data->cancellableUntil)) {
                $value_1 = $data->cancellableUntil->format('000000' === $data->cancellableUntil->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
            } elseif (is_string($data->cancellableUntil)) {
                $value_1 = $data->cancellableUntil;
            }
            $dataArray['cancellable_until'] = $value_1;
        }
        if (array_key_exists('tracktrace', get_object_vars($data))) {
            $normalized = $data->tracktrace === null ? null : $this->normalizer->normalize($data->tracktrace, 'json', $ownValidationContext);
            $dataArray['tracktrace'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShipmentGeneralSettingsConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShipmentGeneralSettingsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentGeneralSettings::class => false];
    }
}