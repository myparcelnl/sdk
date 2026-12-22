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
class RefShopResponseGeneralSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('auto_save_addresses', $data)) {
            $object->autoSaveAddresses = is_int($data['auto_save_addresses']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['auto_save_addresses']) ?? $data['auto_save_addresses'] : $data['auto_save_addresses'];
        }
        if (\array_key_exists('autosplit', $data)) {
            $object->autosplit = is_int($data['autosplit']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['autosplit']) ?? $data['autosplit'] : $data['autosplit'];
        }
        if (\array_key_exists('carrier', $data)) {
            $object->carrier = is_int($data['carrier']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsCarrier::tryFrom($data['carrier']) ?? $data['carrier'] : $data['carrier'];
        }
        if (\array_key_exists('combi_label', $data)) {
            $object->combiLabel = is_int($data['combi_label']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['combi_label']) ?? $data['combi_label'] : $data['combi_label'];
        }
        if (\array_key_exists('default_collect_address_id', $data) && $data['default_collect_address_id'] !== null) {
            $value = $data['default_collect_address_id'];
            if (is_int($data['default_collect_address_id'])) {
                $value = $data['default_collect_address_id'];
            } elseif (is_null($data['default_collect_address_id'])) {
                $value = $data['default_collect_address_id'];
            }
            $object->defaultCollectAddressId = $value;
        }
        elseif (\array_key_exists('default_collect_address_id', $data)) {
            $object->defaultCollectAddressId = null;
        }
        if (\array_key_exists('fulfilment_mode', $data)) {
            $object->fulfilmentMode = is_string($data['fulfilment_mode']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsFulfilmentMode::tryFrom($data['fulfilment_mode']) ?? $data['fulfilment_mode'] : $data['fulfilment_mode'];
        }
        if (\array_key_exists('disable_label_headline', $data)) {
            $object->disableLabelHeadline = is_int($data['disable_label_headline']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_label_headline']) ?? $data['disable_label_headline'] : $data['disable_label_headline'];
        }
        if (\array_key_exists('disable_email_sent_with_line', $data)) {
            $object->disableEmailSentWithLine = is_int($data['disable_email_sent_with_line']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_email_sent_with_line']) ?? $data['disable_email_sent_with_line'] : $data['disable_email_sent_with_line'];
        }
        if (\array_key_exists('has_seen_digital_stamp_print_notification', $data)) {
            $object->hasSeenDigitalStampPrintNotification = is_int($data['has_seen_digital_stamp_print_notification']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_seen_digital_stamp_print_notification']) ?? $data['has_seen_digital_stamp_print_notification'] : $data['has_seen_digital_stamp_print_notification'];
        }
        if (\array_key_exists('label_description', $data) && $data['label_description'] !== null) {
            $value_1 = $data['label_description'];
            if (is_string($data['label_description'])) {
                $value_1 = $data['label_description'];
            } elseif (is_null($data['label_description'])) {
                $value_1 = $data['label_description'];
            }
            $object->labelDescription = $value_1;
        }
        elseif (\array_key_exists('label_description', $data)) {
            $object->labelDescription = null;
        }
        if (\array_key_exists('label_format', $data)) {
            $object->labelFormat = $data['label_format'];
        }
        if (\array_key_exists('label_format_locked', $data)) {
            $object->labelFormatLocked = is_int($data['label_format_locked']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['label_format_locked']) ?? $data['label_format_locked'] : $data['label_format_locked'];
        }
        if (\array_key_exists('postage_paid', $data)) {
            $object->postagePaid = is_int($data['postage_paid']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['postage_paid']) ?? $data['postage_paid'] : $data['postage_paid'];
        }
        if (\array_key_exists('picqer', $data)) {
            $object->picqer = is_int($data['picqer']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['picqer']) ?? $data['picqer'] : $data['picqer'];
        }
        if (\array_key_exists('preferred_locale', $data) && $data['preferred_locale'] !== null) {
            $value_2 = $data['preferred_locale'];
            if (is_string($data['preferred_locale'])) {
                $value_2 = $data['preferred_locale'];
            } elseif (is_null($data['preferred_locale'])) {
                $value_2 = $data['preferred_locale'];
            }
            $object->preferredLocale = $value_2;
        }
        elseif (\array_key_exists('preferred_locale', $data)) {
            $object->preferredLocale = null;
        }
        if (\array_key_exists('reminder_email', $data)) {
            $object->reminderEmail = is_int($data['reminder_email']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['reminder_email']) ?? $data['reminder_email'] : $data['reminder_email'];
        }
        if (\array_key_exists('total_shipments_on_overview', $data)) {
            $object->totalShipmentsOnOverview = $data['total_shipments_on_overview'];
        }
        if (\array_key_exists('use_logo_email', $data)) {
            $object->useLogoEmail = is_int($data['use_logo_email']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_logo_email']) ?? $data['use_logo_email'] : $data['use_logo_email'];
        }
        if (\array_key_exists('use_logo_label', $data)) {
            $object->useLogoLabel = is_int($data['use_logo_label']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_logo_label']) ?? $data['use_logo_label'] : $data['use_logo_label'];
        }
        if (\array_key_exists('use_logo_tracktrace', $data)) {
            $object->useLogoTracktrace = is_int($data['use_logo_tracktrace']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_logo_tracktrace']) ?? $data['use_logo_tracktrace'] : $data['use_logo_tracktrace'];
        }
        if (\array_key_exists('weight', $data)) {
            $object->weight = $data['weight'];
        }
        if (\array_key_exists('ups_express_saver_consent', $data) && $data['ups_express_saver_consent'] !== null) {
            $object->upsExpressSaverConsent = $this->denormalizer->denormalize($data['ups_express_saver_consent'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent::class, 'json', $context);
        }
        elseif (\array_key_exists('ups_express_saver_consent', $data)) {
            $object->upsExpressSaverConsent = null;
        }
        if (\array_key_exists('zonos_organization_id', $data) && $data['zonos_organization_id'] !== null) {
            $value_3 = $data['zonos_organization_id'];
            if (is_string($data['zonos_organization_id'])) {
                $value_3 = $data['zonos_organization_id'];
            } elseif (is_null($data['zonos_organization_id'])) {
                $value_3 = $data['zonos_organization_id'];
            }
            $object->zonosOrganizationId = $value_3;
        }
        elseif (\array_key_exists('zonos_organization_id', $data)) {
            $object->zonosOrganizationId = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('autoSaveAddresses', get_object_vars($data))) {
            $dataArray['auto_save_addresses'] = $data->autoSaveAddresses instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->autoSaveAddresses->value : $data->autoSaveAddresses;
        }
        if (array_key_exists('autosplit', get_object_vars($data))) {
            $dataArray['autosplit'] = $data->autosplit instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->autosplit->value : $data->autosplit;
        }
        if (array_key_exists('carrier', get_object_vars($data))) {
            $dataArray['carrier'] = $data->carrier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsCarrier ? $data->carrier->value : $data->carrier;
        }
        if (array_key_exists('combiLabel', get_object_vars($data))) {
            $dataArray['combi_label'] = $data->combiLabel instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->combiLabel->value : $data->combiLabel;
        }
        if (array_key_exists('defaultCollectAddressId', get_object_vars($data))) {
            $value = $data->defaultCollectAddressId;
            if (is_int($data->defaultCollectAddressId)) {
                $value = $data->defaultCollectAddressId;
            } elseif (is_null($data->defaultCollectAddressId)) {
                $value = $data->defaultCollectAddressId;
            }
            $dataArray['default_collect_address_id'] = $value;
        }
        if (array_key_exists('fulfilmentMode', get_object_vars($data))) {
            $dataArray['fulfilment_mode'] = $data->fulfilmentMode instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsFulfilmentMode ? $data->fulfilmentMode->value : $data->fulfilmentMode;
        }
        if (array_key_exists('disableLabelHeadline', get_object_vars($data))) {
            $dataArray['disable_label_headline'] = $data->disableLabelHeadline instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableLabelHeadline->value : $data->disableLabelHeadline;
        }
        if (array_key_exists('disableEmailSentWithLine', get_object_vars($data))) {
            $dataArray['disable_email_sent_with_line'] = $data->disableEmailSentWithLine instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableEmailSentWithLine->value : $data->disableEmailSentWithLine;
        }
        if (array_key_exists('hasSeenDigitalStampPrintNotification', get_object_vars($data))) {
            $dataArray['has_seen_digital_stamp_print_notification'] = $data->hasSeenDigitalStampPrintNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasSeenDigitalStampPrintNotification->value : $data->hasSeenDigitalStampPrintNotification;
        }
        if (array_key_exists('labelDescription', get_object_vars($data))) {
            $value_1 = $data->labelDescription;
            if (is_string($data->labelDescription)) {
                $value_1 = $data->labelDescription;
            } elseif (is_null($data->labelDescription)) {
                $value_1 = $data->labelDescription;
            }
            $dataArray['label_description'] = $value_1;
        }
        if (array_key_exists('labelFormat', get_object_vars($data))) {
            $dataArray['label_format'] = $data->labelFormat;
        }
        if (array_key_exists('labelFormatLocked', get_object_vars($data))) {
            $dataArray['label_format_locked'] = $data->labelFormatLocked instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->labelFormatLocked->value : $data->labelFormatLocked;
        }
        if (array_key_exists('postagePaid', get_object_vars($data))) {
            $dataArray['postage_paid'] = $data->postagePaid instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->postagePaid->value : $data->postagePaid;
        }
        if (array_key_exists('picqer', get_object_vars($data))) {
            $dataArray['picqer'] = $data->picqer instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->picqer->value : $data->picqer;
        }
        if (array_key_exists('preferredLocale', get_object_vars($data))) {
            $value_2 = $data->preferredLocale;
            if (is_string($data->preferredLocale)) {
                $value_2 = $data->preferredLocale;
            } elseif (is_null($data->preferredLocale)) {
                $value_2 = $data->preferredLocale;
            }
            $dataArray['preferred_locale'] = $value_2;
        }
        if (array_key_exists('reminderEmail', get_object_vars($data))) {
            $dataArray['reminder_email'] = $data->reminderEmail instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->reminderEmail->value : $data->reminderEmail;
        }
        if (array_key_exists('totalShipmentsOnOverview', get_object_vars($data))) {
            $dataArray['total_shipments_on_overview'] = $data->totalShipmentsOnOverview;
        }
        if (array_key_exists('useLogoEmail', get_object_vars($data))) {
            $dataArray['use_logo_email'] = $data->useLogoEmail instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useLogoEmail->value : $data->useLogoEmail;
        }
        if (array_key_exists('useLogoLabel', get_object_vars($data))) {
            $dataArray['use_logo_label'] = $data->useLogoLabel instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useLogoLabel->value : $data->useLogoLabel;
        }
        if (array_key_exists('useLogoTracktrace', get_object_vars($data))) {
            $dataArray['use_logo_tracktrace'] = $data->useLogoTracktrace instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useLogoTracktrace->value : $data->useLogoTracktrace;
        }
        if (array_key_exists('weight', get_object_vars($data))) {
            $dataArray['weight'] = $data->weight;
        }
        if (array_key_exists('upsExpressSaverConsent', get_object_vars($data))) {
            $normalized = $data->upsExpressSaverConsent === null ? null : $this->normalizer->normalize($data->upsExpressSaverConsent, 'json', $context);
            $dataArray['ups_express_saver_consent'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('zonosOrganizationId', get_object_vars($data))) {
            $value_3 = $data->zonosOrganizationId;
            if (is_string($data->zonosOrganizationId)) {
                $value_3 = $data->zonosOrganizationId;
            } elseif (is_null($data->zonosOrganizationId)) {
                $value_3 = $data->zonosOrganizationId;
            }
            $dataArray['zonos_organization_id'] = $value_3;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseGeneralSettingsConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseGeneralSettingsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings::class => false];
    }
}