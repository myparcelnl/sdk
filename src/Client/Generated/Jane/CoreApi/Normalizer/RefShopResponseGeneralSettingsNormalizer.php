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
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettings::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('auto_save_addresses', $data) && $data['auto_save_addresses'] !== null) {
            $value = $data['auto_save_addresses'];
            if (is_int($data['auto_save_addresses'])) {
                $value = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['auto_save_addresses']) ?? $data['auto_save_addresses'];
            } elseif (is_null($data['auto_save_addresses'])) {
                $value = $data['auto_save_addresses'];
            }
            $object->autoSaveAddresses = $value;
            unset($data['auto_save_addresses']);
        }
        elseif (\array_key_exists('auto_save_addresses', $data)) {
            $object->autoSaveAddresses = null;
            unset($data['auto_save_addresses']);
        }
        if (\array_key_exists('autosplit', $data) && $data['autosplit'] !== null) {
            $value_1 = $data['autosplit'];
            if (is_int($data['autosplit'])) {
                $value_1 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['autosplit']) ?? $data['autosplit'];
            } elseif (is_null($data['autosplit'])) {
                $value_1 = $data['autosplit'];
            }
            $object->autosplit = $value_1;
            unset($data['autosplit']);
        }
        elseif (\array_key_exists('autosplit', $data)) {
            $object->autosplit = null;
            unset($data['autosplit']);
        }
        if (\array_key_exists('carrier', $data) && $data['carrier'] !== null) {
            $value_2 = $data['carrier'];
            if (is_int($data['carrier'])) {
                $value_2 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsCarrier::tryFrom($data['carrier']) ?? $data['carrier'];
            } elseif (is_null($data['carrier'])) {
                $value_2 = $data['carrier'];
            }
            $object->carrier = $value_2;
            unset($data['carrier']);
        }
        elseif (\array_key_exists('carrier', $data)) {
            $object->carrier = null;
            unset($data['carrier']);
        }
        if (\array_key_exists('combi_label', $data) && $data['combi_label'] !== null) {
            $value_3 = $data['combi_label'];
            if (is_int($data['combi_label'])) {
                $value_3 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['combi_label']) ?? $data['combi_label'];
            } elseif (is_null($data['combi_label'])) {
                $value_3 = $data['combi_label'];
            }
            $object->combiLabel = $value_3;
            unset($data['combi_label']);
        }
        elseif (\array_key_exists('combi_label', $data)) {
            $object->combiLabel = null;
            unset($data['combi_label']);
        }
        if (\array_key_exists('default_collect_address_id', $data) && $data['default_collect_address_id'] !== null) {
            $value_4 = $data['default_collect_address_id'];
            if (is_int($data['default_collect_address_id'])) {
                $value_4 = $data['default_collect_address_id'];
            } elseif (is_null($data['default_collect_address_id'])) {
                $value_4 = $data['default_collect_address_id'];
            }
            $object->defaultCollectAddressId = $value_4;
            unset($data['default_collect_address_id']);
        }
        elseif (\array_key_exists('default_collect_address_id', $data)) {
            $object->defaultCollectAddressId = null;
            unset($data['default_collect_address_id']);
        }
        if (\array_key_exists('fulfilment_mode', $data) && $data['fulfilment_mode'] !== null) {
            $value_5 = $data['fulfilment_mode'];
            if (is_string($data['fulfilment_mode'])) {
                $value_5 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseFulfilmentMode::tryFrom($data['fulfilment_mode']) ?? $data['fulfilment_mode'];
            } elseif (is_null($data['fulfilment_mode'])) {
                $value_5 = $data['fulfilment_mode'];
            }
            $object->fulfilmentMode = $value_5;
            unset($data['fulfilment_mode']);
        }
        elseif (\array_key_exists('fulfilment_mode', $data)) {
            $object->fulfilmentMode = null;
            unset($data['fulfilment_mode']);
        }
        if (\array_key_exists('disable_label_headline', $data) && $data['disable_label_headline'] !== null) {
            $value_6 = $data['disable_label_headline'];
            if (is_int($data['disable_label_headline'])) {
                $value_6 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_label_headline']) ?? $data['disable_label_headline'];
            } elseif (is_null($data['disable_label_headline'])) {
                $value_6 = $data['disable_label_headline'];
            }
            $object->disableLabelHeadline = $value_6;
            unset($data['disable_label_headline']);
        }
        elseif (\array_key_exists('disable_label_headline', $data)) {
            $object->disableLabelHeadline = null;
            unset($data['disable_label_headline']);
        }
        if (\array_key_exists('disable_email_sent_with_line', $data) && $data['disable_email_sent_with_line'] !== null) {
            $value_7 = $data['disable_email_sent_with_line'];
            if (is_int($data['disable_email_sent_with_line'])) {
                $value_7 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_email_sent_with_line']) ?? $data['disable_email_sent_with_line'];
            } elseif (is_null($data['disable_email_sent_with_line'])) {
                $value_7 = $data['disable_email_sent_with_line'];
            }
            $object->disableEmailSentWithLine = $value_7;
            unset($data['disable_email_sent_with_line']);
        }
        elseif (\array_key_exists('disable_email_sent_with_line', $data)) {
            $object->disableEmailSentWithLine = null;
            unset($data['disable_email_sent_with_line']);
        }
        if (\array_key_exists('has_seen_digital_stamp_print_notification', $data) && $data['has_seen_digital_stamp_print_notification'] !== null) {
            $value_8 = $data['has_seen_digital_stamp_print_notification'];
            if (is_int($data['has_seen_digital_stamp_print_notification'])) {
                $value_8 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_seen_digital_stamp_print_notification']) ?? $data['has_seen_digital_stamp_print_notification'];
            } elseif (is_null($data['has_seen_digital_stamp_print_notification'])) {
                $value_8 = $data['has_seen_digital_stamp_print_notification'];
            }
            $object->hasSeenDigitalStampPrintNotification = $value_8;
            unset($data['has_seen_digital_stamp_print_notification']);
        }
        elseif (\array_key_exists('has_seen_digital_stamp_print_notification', $data)) {
            $object->hasSeenDigitalStampPrintNotification = null;
            unset($data['has_seen_digital_stamp_print_notification']);
        }
        if (\array_key_exists('label_description', $data) && $data['label_description'] !== null) {
            $value_9 = $data['label_description'];
            if (is_string($data['label_description'])) {
                $value_9 = $data['label_description'];
            } elseif (is_null($data['label_description'])) {
                $value_9 = $data['label_description'];
            }
            $object->labelDescription = $value_9;
            unset($data['label_description']);
        }
        elseif (\array_key_exists('label_description', $data)) {
            $object->labelDescription = null;
            unset($data['label_description']);
        }
        if (\array_key_exists('label_format', $data) && $data['label_format'] !== null) {
            $value_10 = $data['label_format'];
            if (is_string($data['label_format'])) {
                $value_10 = $data['label_format'];
            } elseif (is_null($data['label_format'])) {
                $value_10 = $data['label_format'];
            }
            $object->labelFormat = $value_10;
            unset($data['label_format']);
        }
        elseif (\array_key_exists('label_format', $data)) {
            $object->labelFormat = null;
            unset($data['label_format']);
        }
        if (\array_key_exists('label_format_locked', $data) && $data['label_format_locked'] !== null) {
            $value_11 = $data['label_format_locked'];
            if (is_int($data['label_format_locked'])) {
                $value_11 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['label_format_locked']) ?? $data['label_format_locked'];
            } elseif (is_null($data['label_format_locked'])) {
                $value_11 = $data['label_format_locked'];
            }
            $object->labelFormatLocked = $value_11;
            unset($data['label_format_locked']);
        }
        elseif (\array_key_exists('label_format_locked', $data)) {
            $object->labelFormatLocked = null;
            unset($data['label_format_locked']);
        }
        if (\array_key_exists('postage_paid', $data) && $data['postage_paid'] !== null) {
            $value_12 = $data['postage_paid'];
            if (is_int($data['postage_paid'])) {
                $value_12 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['postage_paid']) ?? $data['postage_paid'];
            } elseif (is_null($data['postage_paid'])) {
                $value_12 = $data['postage_paid'];
            }
            $object->postagePaid = $value_12;
            unset($data['postage_paid']);
        }
        elseif (\array_key_exists('postage_paid', $data)) {
            $object->postagePaid = null;
            unset($data['postage_paid']);
        }
        if (\array_key_exists('picqer', $data) && $data['picqer'] !== null) {
            $value_13 = $data['picqer'];
            if (is_int($data['picqer'])) {
                $value_13 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['picqer']) ?? $data['picqer'];
            } elseif (is_null($data['picqer'])) {
                $value_13 = $data['picqer'];
            }
            $object->picqer = $value_13;
            unset($data['picqer']);
        }
        elseif (\array_key_exists('picqer', $data)) {
            $object->picqer = null;
            unset($data['picqer']);
        }
        if (\array_key_exists('preferred_locale', $data) && $data['preferred_locale'] !== null) {
            $value_14 = $data['preferred_locale'];
            if (is_string($data['preferred_locale'])) {
                $value_14 = $data['preferred_locale'];
            } elseif (is_null($data['preferred_locale'])) {
                $value_14 = $data['preferred_locale'];
            }
            $object->preferredLocale = $value_14;
            unset($data['preferred_locale']);
        }
        elseif (\array_key_exists('preferred_locale', $data)) {
            $object->preferredLocale = null;
            unset($data['preferred_locale']);
        }
        if (\array_key_exists('reminder_email', $data) && $data['reminder_email'] !== null) {
            $value_15 = $data['reminder_email'];
            if (is_int($data['reminder_email'])) {
                $value_15 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['reminder_email']) ?? $data['reminder_email'];
            } elseif (is_null($data['reminder_email'])) {
                $value_15 = $data['reminder_email'];
            }
            $object->reminderEmail = $value_15;
            unset($data['reminder_email']);
        }
        elseif (\array_key_exists('reminder_email', $data)) {
            $object->reminderEmail = null;
            unset($data['reminder_email']);
        }
        if (\array_key_exists('total_shipments_on_overview', $data) && $data['total_shipments_on_overview'] !== null) {
            $value_16 = $data['total_shipments_on_overview'];
            if (is_int($data['total_shipments_on_overview'])) {
                $value_16 = $data['total_shipments_on_overview'];
            } elseif (is_null($data['total_shipments_on_overview'])) {
                $value_16 = $data['total_shipments_on_overview'];
            }
            $object->totalShipmentsOnOverview = $value_16;
            unset($data['total_shipments_on_overview']);
        }
        elseif (\array_key_exists('total_shipments_on_overview', $data)) {
            $object->totalShipmentsOnOverview = null;
            unset($data['total_shipments_on_overview']);
        }
        if (\array_key_exists('use_logo_email', $data) && $data['use_logo_email'] !== null) {
            $value_17 = $data['use_logo_email'];
            if (is_int($data['use_logo_email'])) {
                $value_17 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_logo_email']) ?? $data['use_logo_email'];
            } elseif (is_null($data['use_logo_email'])) {
                $value_17 = $data['use_logo_email'];
            }
            $object->useLogoEmail = $value_17;
            unset($data['use_logo_email']);
        }
        elseif (\array_key_exists('use_logo_email', $data)) {
            $object->useLogoEmail = null;
            unset($data['use_logo_email']);
        }
        if (\array_key_exists('use_logo_label', $data) && $data['use_logo_label'] !== null) {
            $value_18 = $data['use_logo_label'];
            if (is_int($data['use_logo_label'])) {
                $value_18 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_logo_label']) ?? $data['use_logo_label'];
            } elseif (is_null($data['use_logo_label'])) {
                $value_18 = $data['use_logo_label'];
            }
            $object->useLogoLabel = $value_18;
            unset($data['use_logo_label']);
        }
        elseif (\array_key_exists('use_logo_label', $data)) {
            $object->useLogoLabel = null;
            unset($data['use_logo_label']);
        }
        if (\array_key_exists('use_logo_tracktrace', $data) && $data['use_logo_tracktrace'] !== null) {
            $value_19 = $data['use_logo_tracktrace'];
            if (is_int($data['use_logo_tracktrace'])) {
                $value_19 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_logo_tracktrace']) ?? $data['use_logo_tracktrace'];
            } elseif (is_null($data['use_logo_tracktrace'])) {
                $value_19 = $data['use_logo_tracktrace'];
            }
            $object->useLogoTracktrace = $value_19;
            unset($data['use_logo_tracktrace']);
        }
        elseif (\array_key_exists('use_logo_tracktrace', $data)) {
            $object->useLogoTracktrace = null;
            unset($data['use_logo_tracktrace']);
        }
        if (\array_key_exists('weight', $data) && $data['weight'] !== null) {
            $value_20 = $data['weight'];
            if (is_int($data['weight'])) {
                $value_20 = $data['weight'];
            } elseif (is_null($data['weight'])) {
                $value_20 = $data['weight'];
            }
            $object->weight = $value_20;
            unset($data['weight']);
        }
        elseif (\array_key_exists('weight', $data)) {
            $object->weight = null;
            unset($data['weight']);
        }
        if (\array_key_exists('ups_express_saver_consent', $data) && $data['ups_express_saver_consent'] !== null) {
            $object->upsExpressSaverConsent = $this->denormalizer->denormalize($data['ups_express_saver_consent'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent::class, 'json', $context);
            unset($data['ups_express_saver_consent']);
        }
        elseif (\array_key_exists('ups_express_saver_consent', $data)) {
            $object->upsExpressSaverConsent = null;
            unset($data['ups_express_saver_consent']);
        }
        if (\array_key_exists('zonos_organization_id', $data) && $data['zonos_organization_id'] !== null) {
            $value_21 = $data['zonos_organization_id'];
            if (is_string($data['zonos_organization_id'])) {
                $value_21 = $data['zonos_organization_id'];
            } elseif (is_null($data['zonos_organization_id'])) {
                $value_21 = $data['zonos_organization_id'];
            }
            $object->zonosOrganizationId = $value_21;
            unset($data['zonos_organization_id']);
        }
        elseif (\array_key_exists('zonos_organization_id', $data)) {
            $object->zonosOrganizationId = null;
            unset($data['zonos_organization_id']);
        }
        foreach ($data as $key => $value_22) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_22;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('autoSaveAddresses', get_object_vars($data))) {
            $value = $data->autoSaveAddresses;
            if ($data->autoSaveAddresses instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->autoSaveAddresses)) {
                $value = $data->autoSaveAddresses instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->autoSaveAddresses->value : $data->autoSaveAddresses;
            } elseif (is_null($data->autoSaveAddresses)) {
                $value = $data->autoSaveAddresses;
            }
            $dataArray['auto_save_addresses'] = $value;
        }
        if (array_key_exists('autosplit', get_object_vars($data))) {
            $value_1 = $data->autosplit;
            if ($data->autosplit instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->autosplit)) {
                $value_1 = $data->autosplit instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->autosplit->value : $data->autosplit;
            } elseif (is_null($data->autosplit)) {
                $value_1 = $data->autosplit;
            }
            $dataArray['autosplit'] = $value_1;
        }
        if (array_key_exists('carrier', get_object_vars($data))) {
            $value_2 = $data->carrier;
            if ($data->carrier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsCarrier || is_int($data->carrier)) {
                $value_2 = $data->carrier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsCarrier ? $data->carrier->value : $data->carrier;
            } elseif (is_null($data->carrier)) {
                $value_2 = $data->carrier;
            }
            $dataArray['carrier'] = $value_2;
        }
        if (array_key_exists('combiLabel', get_object_vars($data))) {
            $value_3 = $data->combiLabel;
            if ($data->combiLabel instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->combiLabel)) {
                $value_3 = $data->combiLabel instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->combiLabel->value : $data->combiLabel;
            } elseif (is_null($data->combiLabel)) {
                $value_3 = $data->combiLabel;
            }
            $dataArray['combi_label'] = $value_3;
        }
        if (array_key_exists('defaultCollectAddressId', get_object_vars($data))) {
            $value_4 = $data->defaultCollectAddressId;
            if (is_int($data->defaultCollectAddressId)) {
                $value_4 = $data->defaultCollectAddressId;
            } elseif (is_null($data->defaultCollectAddressId)) {
                $value_4 = $data->defaultCollectAddressId;
            }
            $dataArray['default_collect_address_id'] = $value_4;
        }
        if (array_key_exists('fulfilmentMode', get_object_vars($data))) {
            $value_5 = $data->fulfilmentMode;
            if ($data->fulfilmentMode instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseFulfilmentMode || is_string($data->fulfilmentMode)) {
                $value_5 = $data->fulfilmentMode instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseFulfilmentMode ? $data->fulfilmentMode->value : $data->fulfilmentMode;
            } elseif (is_null($data->fulfilmentMode)) {
                $value_5 = $data->fulfilmentMode;
            }
            $dataArray['fulfilment_mode'] = $value_5;
        }
        if (array_key_exists('disableLabelHeadline', get_object_vars($data))) {
            $value_6 = $data->disableLabelHeadline;
            if ($data->disableLabelHeadline instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->disableLabelHeadline)) {
                $value_6 = $data->disableLabelHeadline instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableLabelHeadline->value : $data->disableLabelHeadline;
            } elseif (is_null($data->disableLabelHeadline)) {
                $value_6 = $data->disableLabelHeadline;
            }
            $dataArray['disable_label_headline'] = $value_6;
        }
        if (array_key_exists('disableEmailSentWithLine', get_object_vars($data))) {
            $value_7 = $data->disableEmailSentWithLine;
            if ($data->disableEmailSentWithLine instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->disableEmailSentWithLine)) {
                $value_7 = $data->disableEmailSentWithLine instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableEmailSentWithLine->value : $data->disableEmailSentWithLine;
            } elseif (is_null($data->disableEmailSentWithLine)) {
                $value_7 = $data->disableEmailSentWithLine;
            }
            $dataArray['disable_email_sent_with_line'] = $value_7;
        }
        if (array_key_exists('hasSeenDigitalStampPrintNotification', get_object_vars($data))) {
            $value_8 = $data->hasSeenDigitalStampPrintNotification;
            if ($data->hasSeenDigitalStampPrintNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->hasSeenDigitalStampPrintNotification)) {
                $value_8 = $data->hasSeenDigitalStampPrintNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasSeenDigitalStampPrintNotification->value : $data->hasSeenDigitalStampPrintNotification;
            } elseif (is_null($data->hasSeenDigitalStampPrintNotification)) {
                $value_8 = $data->hasSeenDigitalStampPrintNotification;
            }
            $dataArray['has_seen_digital_stamp_print_notification'] = $value_8;
        }
        if (array_key_exists('labelDescription', get_object_vars($data))) {
            $value_9 = $data->labelDescription;
            if (is_string($data->labelDescription)) {
                $value_9 = $data->labelDescription;
            } elseif (is_null($data->labelDescription)) {
                $value_9 = $data->labelDescription;
            }
            $dataArray['label_description'] = $value_9;
        }
        if (array_key_exists('labelFormat', get_object_vars($data))) {
            $value_10 = $data->labelFormat;
            if (is_string($data->labelFormat)) {
                $value_10 = $data->labelFormat;
            } elseif (is_null($data->labelFormat)) {
                $value_10 = $data->labelFormat;
            }
            $dataArray['label_format'] = $value_10;
        }
        if (array_key_exists('labelFormatLocked', get_object_vars($data))) {
            $value_11 = $data->labelFormatLocked;
            if ($data->labelFormatLocked instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->labelFormatLocked)) {
                $value_11 = $data->labelFormatLocked instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->labelFormatLocked->value : $data->labelFormatLocked;
            } elseif (is_null($data->labelFormatLocked)) {
                $value_11 = $data->labelFormatLocked;
            }
            $dataArray['label_format_locked'] = $value_11;
        }
        if (array_key_exists('postagePaid', get_object_vars($data))) {
            $value_12 = $data->postagePaid;
            if ($data->postagePaid instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->postagePaid)) {
                $value_12 = $data->postagePaid instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->postagePaid->value : $data->postagePaid;
            } elseif (is_null($data->postagePaid)) {
                $value_12 = $data->postagePaid;
            }
            $dataArray['postage_paid'] = $value_12;
        }
        if (array_key_exists('picqer', get_object_vars($data))) {
            $value_13 = $data->picqer;
            if ($data->picqer instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->picqer)) {
                $value_13 = $data->picqer instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->picqer->value : $data->picqer;
            } elseif (is_null($data->picqer)) {
                $value_13 = $data->picqer;
            }
            $dataArray['picqer'] = $value_13;
        }
        if (array_key_exists('preferredLocale', get_object_vars($data))) {
            $value_14 = $data->preferredLocale;
            if (is_string($data->preferredLocale)) {
                $value_14 = $data->preferredLocale;
            } elseif (is_null($data->preferredLocale)) {
                $value_14 = $data->preferredLocale;
            }
            $dataArray['preferred_locale'] = $value_14;
        }
        if (array_key_exists('reminderEmail', get_object_vars($data))) {
            $value_15 = $data->reminderEmail;
            if ($data->reminderEmail instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->reminderEmail)) {
                $value_15 = $data->reminderEmail instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->reminderEmail->value : $data->reminderEmail;
            } elseif (is_null($data->reminderEmail)) {
                $value_15 = $data->reminderEmail;
            }
            $dataArray['reminder_email'] = $value_15;
        }
        if (array_key_exists('totalShipmentsOnOverview', get_object_vars($data))) {
            $value_16 = $data->totalShipmentsOnOverview;
            if (is_int($data->totalShipmentsOnOverview)) {
                $value_16 = $data->totalShipmentsOnOverview;
            } elseif (is_null($data->totalShipmentsOnOverview)) {
                $value_16 = $data->totalShipmentsOnOverview;
            }
            $dataArray['total_shipments_on_overview'] = $value_16;
        }
        if (array_key_exists('useLogoEmail', get_object_vars($data))) {
            $value_17 = $data->useLogoEmail;
            if ($data->useLogoEmail instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->useLogoEmail)) {
                $value_17 = $data->useLogoEmail instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useLogoEmail->value : $data->useLogoEmail;
            } elseif (is_null($data->useLogoEmail)) {
                $value_17 = $data->useLogoEmail;
            }
            $dataArray['use_logo_email'] = $value_17;
        }
        if (array_key_exists('useLogoLabel', get_object_vars($data))) {
            $value_18 = $data->useLogoLabel;
            if ($data->useLogoLabel instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->useLogoLabel)) {
                $value_18 = $data->useLogoLabel instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useLogoLabel->value : $data->useLogoLabel;
            } elseif (is_null($data->useLogoLabel)) {
                $value_18 = $data->useLogoLabel;
            }
            $dataArray['use_logo_label'] = $value_18;
        }
        if (array_key_exists('useLogoTracktrace', get_object_vars($data))) {
            $value_19 = $data->useLogoTracktrace;
            if ($data->useLogoTracktrace instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->useLogoTracktrace)) {
                $value_19 = $data->useLogoTracktrace instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useLogoTracktrace->value : $data->useLogoTracktrace;
            } elseif (is_null($data->useLogoTracktrace)) {
                $value_19 = $data->useLogoTracktrace;
            }
            $dataArray['use_logo_tracktrace'] = $value_19;
        }
        if (array_key_exists('weight', get_object_vars($data))) {
            $value_20 = $data->weight;
            if (is_int($data->weight)) {
                $value_20 = $data->weight;
            } elseif (is_null($data->weight)) {
                $value_20 = $data->weight;
            }
            $dataArray['weight'] = $value_20;
        }
        if (array_key_exists('upsExpressSaverConsent', get_object_vars($data))) {
            $normalized = $data->upsExpressSaverConsent === null ? null : $this->normalizer->normalize($data->upsExpressSaverConsent, 'json', $ownValidationContext);
            $dataArray['ups_express_saver_consent'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('zonosOrganizationId', get_object_vars($data))) {
            $value_21 = $data->zonosOrganizationId;
            if (is_string($data->zonosOrganizationId)) {
                $value_21 = $data->zonosOrganizationId;
            } elseif (is_null($data->zonosOrganizationId)) {
                $value_21 = $data->zonosOrganizationId;
            }
            $dataArray['zonos_organization_id'] = $value_21;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_22) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_22;
            }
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