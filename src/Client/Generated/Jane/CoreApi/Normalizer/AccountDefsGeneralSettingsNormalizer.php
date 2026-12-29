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
class AccountDefsGeneralSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettings();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettings::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('is_test', $data)) {
            $object->isTest = is_int($data['is_test']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['is_test']) ?? $data['is_test'] : $data['is_test'];
        }
        if (\array_key_exists('has_carrier_contract', $data)) {
            $object->hasCarrierContract = is_int($data['has_carrier_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_contract']) ?? $data['has_carrier_contract'] : $data['has_carrier_contract'];
        }
        if (\array_key_exists('has_carrier_mail_contract', $data)) {
            $object->hasCarrierMailContract = is_int($data['has_carrier_mail_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_mail_contract']) ?? $data['has_carrier_mail_contract'] : $data['has_carrier_mail_contract'];
        }
        if (\array_key_exists('has_carrier_small_package_contract', $data)) {
            $object->hasCarrierSmallPackageContract = is_int($data['has_carrier_small_package_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_small_package_contract']) ?? $data['has_carrier_small_package_contract'] : $data['has_carrier_small_package_contract'];
        }
        if (\array_key_exists('has_carrier_cbs_mailbox_contract', $data)) {
            $object->hasCarrierCbsMailboxContract = is_int($data['has_carrier_cbs_mailbox_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_cbs_mailbox_contract']) ?? $data['has_carrier_cbs_mailbox_contract'] : $data['has_carrier_cbs_mailbox_contract'];
        }
        if (\array_key_exists('has_carrier_cbs_small_package_contract', $data)) {
            $object->hasCarrierCbsSmallPackageContract = is_int($data['has_carrier_cbs_small_package_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_cbs_small_package_contract']) ?? $data['has_carrier_cbs_small_package_contract'] : $data['has_carrier_cbs_small_package_contract'];
        }
        if (\array_key_exists('has_carrier_cbs_contract', $data)) {
            $object->hasCarrierCbsContract = is_int($data['has_carrier_cbs_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_cbs_contract']) ?? $data['has_carrier_cbs_contract'] : $data['has_carrier_cbs_contract'];
        }
        if (\array_key_exists('has_carrier_international_package_contract', $data)) {
            $object->hasCarrierInternationalPackageContract = is_int($data['has_carrier_international_package_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_international_package_contract']) ?? $data['has_carrier_international_package_contract'] : $data['has_carrier_international_package_contract'];
        }
        if (\array_key_exists('has_carrier_crossdock_contract', $data)) {
            $object->hasCarrierCrossdockContract = is_int($data['has_carrier_crossdock_contract']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['has_carrier_crossdock_contract']) ?? $data['has_carrier_crossdock_contract'] : $data['has_carrier_crossdock_contract'];
        }
        if (\array_key_exists('order_mode', $data)) {
            $object->orderMode = is_int($data['order_mode']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['order_mode']) ?? $data['order_mode'] : $data['order_mode'];
        }
        if (\array_key_exists('allow_printerless_return', $data)) {
            $object->allowPrinterlessReturn = is_int($data['allow_printerless_return']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['allow_printerless_return']) ?? $data['allow_printerless_return'] : $data['allow_printerless_return'];
        }
        if (\array_key_exists('notification_center', $data)) {
            $object->notificationCenter = is_int($data['notification_center']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['notification_center']) ?? $data['notification_center'] : $data['notification_center'];
        }
        if (\array_key_exists('show_cumulio_dashboard', $data)) {
            $object->showCumulioDashboard = is_int($data['show_cumulio_dashboard']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['show_cumulio_dashboard']) ?? $data['show_cumulio_dashboard'] : $data['show_cumulio_dashboard'];
        }
        if (\array_key_exists('show_fulfilment_menu_item', $data)) {
            $object->showFulfilmentMenuItem = is_int($data['show_fulfilment_menu_item']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['show_fulfilment_menu_item']) ?? $data['show_fulfilment_menu_item'] : $data['show_fulfilment_menu_item'];
        }
        if (\array_key_exists('fulfilment', $data)) {
            $object->fulfilment = is_int($data['fulfilment']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['fulfilment']) ?? $data['fulfilment'] : $data['fulfilment'];
        }
        if (\array_key_exists('order_settings', $data)) {
            $object->orderSettings = $this->denormalizer->denormalize($data['order_settings'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettingsOrderSettings::class, 'json', $context);
        }
        if (\array_key_exists('affiliate_bcc', $data)) {
            $object->affiliateBcc = is_int($data['affiliate_bcc']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['affiliate_bcc']) ?? $data['affiliate_bcc'] : $data['affiliate_bcc'];
        }
        if (\array_key_exists('affiliate_fee', $data)) {
            $object->affiliateFee = $this->denormalizer->denormalize($data['affiliate_fee'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettingsAffiliateFee::class, 'json', $context);
        }
        if (\array_key_exists('use_mfa', $data)) {
            $object->useMfa = is_int($data['use_mfa']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['use_mfa']) ?? $data['use_mfa'] : $data['use_mfa'];
        }
        if (\array_key_exists('mfa_required', $data) && $data['mfa_required'] !== null) {
            $value = $data['mfa_required'];
            if (is_int($data['mfa_required'])) {
                $value = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['mfa_required']) ?? $data['mfa_required'];
            } elseif (is_null($data['mfa_required'])) {
                $value = $data['mfa_required'];
            }
            $object->mfaRequired = $value;
        }
        elseif (\array_key_exists('mfa_required', $data)) {
            $object->mfaRequired = null;
        }
        if (\array_key_exists('dhl_new_business_discount', $data) && $data['dhl_new_business_discount'] !== null) {
            $value_1 = $data['dhl_new_business_discount'];
            if (is_int($data['dhl_new_business_discount'])) {
                $value_1 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['dhl_new_business_discount']) ?? $data['dhl_new_business_discount'];
            } elseif (is_null($data['dhl_new_business_discount'])) {
                $value_1 = $data['dhl_new_business_discount'];
            }
            $object->dhlNewBusinessDiscount = $value_1;
        }
        elseif (\array_key_exists('dhl_new_business_discount', $data)) {
            $object->dhlNewBusinessDiscount = null;
        }
        if (\array_key_exists('postnl_weight_unit_grams', $data)) {
            $object->postnlWeightUnitGrams = is_int($data['postnl_weight_unit_grams']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['postnl_weight_unit_grams']) ?? $data['postnl_weight_unit_grams'] : $data['postnl_weight_unit_grams'];
        }
        if (\array_key_exists('postnl_mailbox_international', $data)) {
            $object->postnlMailboxInternational = is_int($data['postnl_mailbox_international']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['postnl_mailbox_international']) ?? $data['postnl_mailbox_international'] : $data['postnl_mailbox_international'];
        }
        if (\array_key_exists('postnl_ppa', $data)) {
            $object->postnlPpa = is_int($data['postnl_ppa']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['postnl_ppa']) ?? $data['postnl_ppa'] : $data['postnl_ppa'];
        }
        if (\array_key_exists('my_returns', $data)) {
            $object->myReturns = is_string($data['my_returns']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettingsMyReturns::tryFrom($data['my_returns']) ?? $data['my_returns'] : $data['my_returns'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('isTest', get_object_vars($data))) {
            $dataArray['is_test'] = $data->isTest instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->isTest->value : $data->isTest;
        }
        if (array_key_exists('hasCarrierContract', get_object_vars($data))) {
            $dataArray['has_carrier_contract'] = $data->hasCarrierContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierContract->value : $data->hasCarrierContract;
        }
        if (array_key_exists('hasCarrierMailContract', get_object_vars($data))) {
            $dataArray['has_carrier_mail_contract'] = $data->hasCarrierMailContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierMailContract->value : $data->hasCarrierMailContract;
        }
        if (array_key_exists('hasCarrierSmallPackageContract', get_object_vars($data))) {
            $dataArray['has_carrier_small_package_contract'] = $data->hasCarrierSmallPackageContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierSmallPackageContract->value : $data->hasCarrierSmallPackageContract;
        }
        if (array_key_exists('hasCarrierCbsMailboxContract', get_object_vars($data))) {
            $dataArray['has_carrier_cbs_mailbox_contract'] = $data->hasCarrierCbsMailboxContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierCbsMailboxContract->value : $data->hasCarrierCbsMailboxContract;
        }
        if (array_key_exists('hasCarrierCbsSmallPackageContract', get_object_vars($data))) {
            $dataArray['has_carrier_cbs_small_package_contract'] = $data->hasCarrierCbsSmallPackageContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierCbsSmallPackageContract->value : $data->hasCarrierCbsSmallPackageContract;
        }
        if (array_key_exists('hasCarrierCbsContract', get_object_vars($data))) {
            $dataArray['has_carrier_cbs_contract'] = $data->hasCarrierCbsContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierCbsContract->value : $data->hasCarrierCbsContract;
        }
        if (array_key_exists('hasCarrierInternationalPackageContract', get_object_vars($data))) {
            $dataArray['has_carrier_international_package_contract'] = $data->hasCarrierInternationalPackageContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierInternationalPackageContract->value : $data->hasCarrierInternationalPackageContract;
        }
        if (array_key_exists('hasCarrierCrossdockContract', get_object_vars($data))) {
            $dataArray['has_carrier_crossdock_contract'] = $data->hasCarrierCrossdockContract instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->hasCarrierCrossdockContract->value : $data->hasCarrierCrossdockContract;
        }
        if (array_key_exists('orderMode', get_object_vars($data))) {
            $dataArray['order_mode'] = $data->orderMode instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->orderMode->value : $data->orderMode;
        }
        if (array_key_exists('allowPrinterlessReturn', get_object_vars($data))) {
            $dataArray['allow_printerless_return'] = $data->allowPrinterlessReturn instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->allowPrinterlessReturn->value : $data->allowPrinterlessReturn;
        }
        if (array_key_exists('notificationCenter', get_object_vars($data))) {
            $dataArray['notification_center'] = $data->notificationCenter instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->notificationCenter->value : $data->notificationCenter;
        }
        if (array_key_exists('showCumulioDashboard', get_object_vars($data))) {
            $dataArray['show_cumulio_dashboard'] = $data->showCumulioDashboard instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->showCumulioDashboard->value : $data->showCumulioDashboard;
        }
        if (array_key_exists('showFulfilmentMenuItem', get_object_vars($data))) {
            $dataArray['show_fulfilment_menu_item'] = $data->showFulfilmentMenuItem instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->showFulfilmentMenuItem->value : $data->showFulfilmentMenuItem;
        }
        if (array_key_exists('fulfilment', get_object_vars($data))) {
            $dataArray['fulfilment'] = $data->fulfilment instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->fulfilment->value : $data->fulfilment;
        }
        if (array_key_exists('orderSettings', get_object_vars($data))) {
            $normalized = $data->orderSettings === null ? null : $this->normalizer->normalize($data->orderSettings, 'json', $ownValidationContext);
            $dataArray['order_settings'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('affiliateBcc', get_object_vars($data))) {
            $dataArray['affiliate_bcc'] = $data->affiliateBcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->affiliateBcc->value : $data->affiliateBcc;
        }
        if (array_key_exists('affiliateFee', get_object_vars($data))) {
            $normalized_1 = $data->affiliateFee === null ? null : $this->normalizer->normalize($data->affiliateFee, 'json', $ownValidationContext);
            $dataArray['affiliate_fee'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('useMfa', get_object_vars($data))) {
            $dataArray['use_mfa'] = $data->useMfa instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->useMfa->value : $data->useMfa;
        }
        if (array_key_exists('mfaRequired', get_object_vars($data))) {
            $value = $data->mfaRequired;
            if ($data->mfaRequired instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->mfaRequired)) {
                $value = $data->mfaRequired instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->mfaRequired->value : $data->mfaRequired;
            } elseif (is_null($data->mfaRequired)) {
                $value = $data->mfaRequired;
            }
            $dataArray['mfa_required'] = $value;
        }
        if (array_key_exists('dhlNewBusinessDiscount', get_object_vars($data))) {
            $value_1 = $data->dhlNewBusinessDiscount;
            if ($data->dhlNewBusinessDiscount instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->dhlNewBusinessDiscount)) {
                $value_1 = $data->dhlNewBusinessDiscount instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->dhlNewBusinessDiscount->value : $data->dhlNewBusinessDiscount;
            } elseif (is_null($data->dhlNewBusinessDiscount)) {
                $value_1 = $data->dhlNewBusinessDiscount;
            }
            $dataArray['dhl_new_business_discount'] = $value_1;
        }
        if (array_key_exists('postnlWeightUnitGrams', get_object_vars($data))) {
            $dataArray['postnl_weight_unit_grams'] = $data->postnlWeightUnitGrams instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->postnlWeightUnitGrams->value : $data->postnlWeightUnitGrams;
        }
        if (array_key_exists('postnlMailboxInternational', get_object_vars($data))) {
            $dataArray['postnl_mailbox_international'] = $data->postnlMailboxInternational instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->postnlMailboxInternational->value : $data->postnlMailboxInternational;
        }
        if (array_key_exists('postnlPpa', get_object_vars($data))) {
            $dataArray['postnl_ppa'] = $data->postnlPpa instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->postnlPpa->value : $data->postnlPpa;
        }
        if (array_key_exists('myReturns', get_object_vars($data))) {
            $dataArray['my_returns'] = $data->myReturns instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettingsMyReturns ? $data->myReturns->value : $data->myReturns;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsGeneralSettingsConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsGeneralSettingsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettings::class => false];
    }
}