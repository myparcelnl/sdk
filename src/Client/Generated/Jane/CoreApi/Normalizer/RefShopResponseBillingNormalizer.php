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
class RefShopResponseBillingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $this->denormalizer->denormalize($data['address'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingAddress::class, 'json', $context);
            unset($data['address']);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
            unset($data['address']);
        }
        if (\array_key_exists('iban', $data) && $data['iban'] !== null) {
            $value = $data['iban'];
            if (is_string($data['iban'])) {
                $value = $data['iban'];
            } elseif (is_null($data['iban'])) {
                $value = $data['iban'];
            }
            $object->iban = $value;
            unset($data['iban']);
        }
        elseif (\array_key_exists('iban', $data)) {
            $object->iban = null;
            unset($data['iban']);
        }
        if (\array_key_exists('bic', $data) && $data['bic'] !== null) {
            $value_1 = $data['bic'];
            if (is_string($data['bic'])) {
                $value_1 = $data['bic'];
            } elseif (is_null($data['bic'])) {
                $value_1 = $data['bic'];
            }
            $object->bic = $value_1;
            unset($data['bic']);
        }
        elseif (\array_key_exists('bic', $data)) {
            $object->bic = null;
            unset($data['bic']);
        }
        if (\array_key_exists('eori_number', $data) && $data['eori_number'] !== null) {
            $value_2 = $data['eori_number'];
            if (is_string($data['eori_number'])) {
                $value_2 = $data['eori_number'];
            } elseif (is_null($data['eori_number'])) {
                $value_2 = $data['eori_number'];
            }
            $object->eoriNumber = $value_2;
            unset($data['eori_number']);
        }
        elseif (\array_key_exists('eori_number', $data)) {
            $object->eoriNumber = null;
            unset($data['eori_number']);
        }
        if (\array_key_exists('eori_number_uk', $data) && $data['eori_number_uk'] !== null) {
            $value_3 = $data['eori_number_uk'];
            if (is_string($data['eori_number_uk'])) {
                $value_3 = $data['eori_number_uk'];
            } elseif (is_null($data['eori_number_uk'])) {
                $value_3 = $data['eori_number_uk'];
            }
            $object->eoriNumberUk = $value_3;
            unset($data['eori_number_uk']);
        }
        elseif (\array_key_exists('eori_number_uk', $data)) {
            $object->eoriNumberUk = null;
            unset($data['eori_number_uk']);
        }
        if (\array_key_exists('vat_number', $data) && $data['vat_number'] !== null) {
            $value_4 = $data['vat_number'];
            if (is_string($data['vat_number'])) {
                $value_4 = $data['vat_number'];
            } elseif (is_null($data['vat_number'])) {
                $value_4 = $data['vat_number'];
            }
            $object->vatNumber = $value_4;
            unset($data['vat_number']);
        }
        elseif (\array_key_exists('vat_number', $data)) {
            $object->vatNumber = null;
            unset($data['vat_number']);
        }
        if (\array_key_exists('vat_number_ch', $data) && $data['vat_number_ch'] !== null) {
            $value_5 = $data['vat_number_ch'];
            if (is_string($data['vat_number_ch'])) {
                $value_5 = $data['vat_number_ch'];
            } elseif (is_null($data['vat_number_ch'])) {
                $value_5 = $data['vat_number_ch'];
            }
            $object->vatNumberCh = $value_5;
            unset($data['vat_number_ch']);
        }
        elseif (\array_key_exists('vat_number_ch', $data)) {
            $object->vatNumberCh = null;
            unset($data['vat_number_ch']);
        }
        if (\array_key_exists('vat_number_uk', $data) && $data['vat_number_uk'] !== null) {
            $value_6 = $data['vat_number_uk'];
            if (is_string($data['vat_number_uk'])) {
                $value_6 = $data['vat_number_uk'];
            } elseif (is_null($data['vat_number_uk'])) {
                $value_6 = $data['vat_number_uk'];
            }
            $object->vatNumberUk = $value_6;
            unset($data['vat_number_uk']);
        }
        elseif (\array_key_exists('vat_number_uk', $data)) {
            $object->vatNumberUk = null;
            unset($data['vat_number_uk']);
        }
        if (\array_key_exists('voec_number', $data) && $data['voec_number'] !== null) {
            $value_7 = $data['voec_number'];
            if (is_string($data['voec_number'])) {
                $value_7 = $data['voec_number'];
            } elseif (is_null($data['voec_number'])) {
                $value_7 = $data['voec_number'];
            }
            $object->voecNumber = $value_7;
            unset($data['voec_number']);
        }
        elseif (\array_key_exists('voec_number', $data)) {
            $object->voecNumber = null;
            unset($data['voec_number']);
        }
        if (\array_key_exists('vat_tariff', $data) && $data['vat_tariff'] !== null) {
            $value_8 = $data['vat_tariff'];
            if (is_int($data['vat_tariff'])) {
                $value_8 = $data['vat_tariff'];
            } elseif (is_null($data['vat_tariff'])) {
                $value_8 = $data['vat_tariff'];
            }
            $object->vatTariff = $value_8;
            unset($data['vat_tariff']);
        }
        elseif (\array_key_exists('vat_tariff', $data)) {
            $object->vatTariff = null;
            unset($data['vat_tariff']);
        }
        if (\array_key_exists('vat_type', $data) && $data['vat_type'] !== null) {
            $value_9 = $data['vat_type'];
            if (is_string($data['vat_type'])) {
                $value_9 = $data['vat_type'];
            } elseif (is_null($data['vat_type'])) {
                $value_9 = $data['vat_type'];
            }
            $object->vatType = $value_9;
            unset($data['vat_type']);
        }
        elseif (\array_key_exists('vat_type', $data)) {
            $object->vatType = null;
            unset($data['vat_type']);
        }
        if (\array_key_exists('coc', $data) && $data['coc'] !== null) {
            $value_10 = $data['coc'];
            if (is_string($data['coc'])) {
                $value_10 = $data['coc'];
            } elseif (is_null($data['coc'])) {
                $value_10 = $data['coc'];
            }
            $object->coc = $value_10;
            unset($data['coc']);
        }
        elseif (\array_key_exists('coc', $data)) {
            $object->coc = null;
            unset($data['coc']);
        }
        if (\array_key_exists('routing_number', $data) && $data['routing_number'] !== null) {
            $value_11 = $data['routing_number'];
            if (is_string($data['routing_number'])) {
                $value_11 = $data['routing_number'];
            } elseif (is_null($data['routing_number'])) {
                $value_11 = $data['routing_number'];
            }
            $object->routingNumber = $value_11;
            unset($data['routing_number']);
        }
        elseif (\array_key_exists('routing_number', $data)) {
            $object->routingNumber = null;
            unset($data['routing_number']);
        }
        if (\array_key_exists('pec_email', $data) && $data['pec_email'] !== null) {
            $value_12 = $data['pec_email'];
            if (is_string($data['pec_email'])) {
                $value_12 = $data['pec_email'];
            } elseif (is_null($data['pec_email'])) {
                $value_12 = $data['pec_email'];
            }
            $object->pecEmail = $value_12;
            unset($data['pec_email']);
        }
        elseif (\array_key_exists('pec_email', $data)) {
            $object->pecEmail = null;
            unset($data['pec_email']);
        }
        if (\array_key_exists('legal_name', $data) && $data['legal_name'] !== null) {
            $value_13 = $data['legal_name'];
            if (is_string($data['legal_name'])) {
                $value_13 = $data['legal_name'];
            } elseif (is_null($data['legal_name'])) {
                $value_13 = $data['legal_name'];
            }
            $object->legalName = $value_13;
            unset($data['legal_name']);
        }
        elseif (\array_key_exists('legal_name', $data)) {
            $object->legalName = null;
            unset($data['legal_name']);
        }
        if (\array_key_exists('billing_method', $data) && $data['billing_method'] !== null) {
            $value_14 = $data['billing_method'];
            if (is_int($data['billing_method'])) {
                $value_14 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod::tryFrom($data['billing_method']) ?? $data['billing_method'];
            } elseif (is_null($data['billing_method'])) {
                $value_14 = $data['billing_method'];
            }
            $object->billingMethod = $value_14;
            unset($data['billing_method']);
        }
        elseif (\array_key_exists('billing_method', $data)) {
            $object->billingMethod = null;
            unset($data['billing_method']);
        }
        if (\array_key_exists('send_invoice_reminders', $data) && $data['send_invoice_reminders'] !== null) {
            $value_15 = $data['send_invoice_reminders'];
            if (is_int($data['send_invoice_reminders'])) {
                $value_15 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['send_invoice_reminders']) ?? $data['send_invoice_reminders'];
            } elseif (is_null($data['send_invoice_reminders'])) {
                $value_15 = $data['send_invoice_reminders'];
            }
            $object->sendInvoiceReminders = $value_15;
            unset($data['send_invoice_reminders']);
        }
        elseif (\array_key_exists('send_invoice_reminders', $data)) {
            $object->sendInvoiceReminders = null;
            unset($data['send_invoice_reminders']);
        }
        if (\array_key_exists('cycle', $data) && $data['cycle'] !== null) {
            $value_16 = $data['cycle'];
            if (is_string($data['cycle'])) {
                $value_16 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingCycle::tryFrom($data['cycle']) ?? $data['cycle'];
            } elseif (is_null($data['cycle'])) {
                $value_16 = $data['cycle'];
            }
            $object->cycle = $value_16;
            unset($data['cycle']);
        }
        elseif (\array_key_exists('cycle', $data)) {
            $object->cycle = null;
            unset($data['cycle']);
        }
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $value_17 = $data['reference'];
            if (is_string($data['reference'])) {
                $value_17 = $data['reference'];
            } elseif (is_null($data['reference'])) {
                $value_17 = $data['reference'];
            }
            $object->reference = $value_17;
            unset($data['reference']);
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
            unset($data['reference']);
        }
        if (\array_key_exists('cc_main_email_in_billing_emails', $data) && $data['cc_main_email_in_billing_emails'] !== null) {
            $value_18 = $data['cc_main_email_in_billing_emails'];
            if (is_int($data['cc_main_email_in_billing_emails'])) {
                $value_18 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['cc_main_email_in_billing_emails']) ?? $data['cc_main_email_in_billing_emails'];
            } elseif (is_null($data['cc_main_email_in_billing_emails'])) {
                $value_18 = $data['cc_main_email_in_billing_emails'];
            }
            $object->ccMainEmailInBillingEmails = $value_18;
            unset($data['cc_main_email_in_billing_emails']);
        }
        elseif (\array_key_exists('cc_main_email_in_billing_emails', $data)) {
            $object->ccMainEmailInBillingEmails = null;
            unset($data['cc_main_email_in_billing_emails']);
        }
        if (\array_key_exists('disable_invoice_emails', $data) && $data['disable_invoice_emails'] !== null) {
            $value_19 = $data['disable_invoice_emails'];
            if (is_int($data['disable_invoice_emails'])) {
                $value_19 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_invoice_emails']) ?? $data['disable_invoice_emails'];
            } elseif (is_null($data['disable_invoice_emails'])) {
                $value_19 = $data['disable_invoice_emails'];
            }
            $object->disableInvoiceEmails = $value_19;
            unset($data['disable_invoice_emails']);
        }
        elseif (\array_key_exists('disable_invoice_emails', $data)) {
            $object->disableInvoiceEmails = null;
            unset($data['disable_invoice_emails']);
        }
        if (\array_key_exists('sdd_auth_status', $data) && $data['sdd_auth_status'] !== null) {
            $value_20 = $data['sdd_auth_status'];
            if (is_int($data['sdd_auth_status'])) {
                $value_20 = $data['sdd_auth_status'];
            } elseif (is_null($data['sdd_auth_status'])) {
                $value_20 = $data['sdd_auth_status'];
            }
            $object->sddAuthStatus = $value_20;
            unset($data['sdd_auth_status']);
        }
        elseif (\array_key_exists('sdd_auth_status', $data)) {
            $object->sddAuthStatus = null;
            unset($data['sdd_auth_status']);
        }
        if (\array_key_exists('sdd_auth_code', $data) && $data['sdd_auth_code'] !== null) {
            $value_21 = $data['sdd_auth_code'];
            if (is_string($data['sdd_auth_code'])) {
                $value_21 = $data['sdd_auth_code'];
            } elseif (is_null($data['sdd_auth_code'])) {
                $value_21 = $data['sdd_auth_code'];
            }
            $object->sddAuthCode = $value_21;
            unset($data['sdd_auth_code']);
        }
        elseif (\array_key_exists('sdd_auth_code', $data)) {
            $object->sddAuthCode = null;
            unset($data['sdd_auth_code']);
        }
        if (\array_key_exists('sdd_auth_date', $data) && $data['sdd_auth_date'] !== null) {
            $value_22 = $data['sdd_auth_date'];
            if (is_string($data['sdd_auth_date'])) {
                $value_22 = $data['sdd_auth_date'];
            } elseif (is_null($data['sdd_auth_date'])) {
                $value_22 = $data['sdd_auth_date'];
            }
            $object->sddAuthDate = $value_22;
            unset($data['sdd_auth_date']);
        }
        elseif (\array_key_exists('sdd_auth_date', $data)) {
            $object->sddAuthDate = null;
            unset($data['sdd_auth_date']);
        }
        foreach ($data as $key => $value_23) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_23;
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
        if (array_key_exists('iban', get_object_vars($data))) {
            $value = $data->iban;
            if (is_string($data->iban)) {
                $value = $data->iban;
            } elseif (is_null($data->iban)) {
                $value = $data->iban;
            }
            $dataArray['iban'] = $value;
        }
        if (array_key_exists('bic', get_object_vars($data))) {
            $value_1 = $data->bic;
            if (is_string($data->bic)) {
                $value_1 = $data->bic;
            } elseif (is_null($data->bic)) {
                $value_1 = $data->bic;
            }
            $dataArray['bic'] = $value_1;
        }
        if (array_key_exists('eoriNumber', get_object_vars($data))) {
            $value_2 = $data->eoriNumber;
            if (is_string($data->eoriNumber)) {
                $value_2 = $data->eoriNumber;
            } elseif (is_null($data->eoriNumber)) {
                $value_2 = $data->eoriNumber;
            }
            $dataArray['eori_number'] = $value_2;
        }
        if (array_key_exists('eoriNumberUk', get_object_vars($data))) {
            $value_3 = $data->eoriNumberUk;
            if (is_string($data->eoriNumberUk)) {
                $value_3 = $data->eoriNumberUk;
            } elseif (is_null($data->eoriNumberUk)) {
                $value_3 = $data->eoriNumberUk;
            }
            $dataArray['eori_number_uk'] = $value_3;
        }
        if (array_key_exists('vatNumber', get_object_vars($data))) {
            $value_4 = $data->vatNumber;
            if (is_string($data->vatNumber)) {
                $value_4 = $data->vatNumber;
            } elseif (is_null($data->vatNumber)) {
                $value_4 = $data->vatNumber;
            }
            $dataArray['vat_number'] = $value_4;
        }
        if (array_key_exists('vatNumberCh', get_object_vars($data))) {
            $value_5 = $data->vatNumberCh;
            if (is_string($data->vatNumberCh)) {
                $value_5 = $data->vatNumberCh;
            } elseif (is_null($data->vatNumberCh)) {
                $value_5 = $data->vatNumberCh;
            }
            $dataArray['vat_number_ch'] = $value_5;
        }
        if (array_key_exists('vatNumberUk', get_object_vars($data))) {
            $value_6 = $data->vatNumberUk;
            if (is_string($data->vatNumberUk)) {
                $value_6 = $data->vatNumberUk;
            } elseif (is_null($data->vatNumberUk)) {
                $value_6 = $data->vatNumberUk;
            }
            $dataArray['vat_number_uk'] = $value_6;
        }
        if (array_key_exists('voecNumber', get_object_vars($data))) {
            $value_7 = $data->voecNumber;
            if (is_string($data->voecNumber)) {
                $value_7 = $data->voecNumber;
            } elseif (is_null($data->voecNumber)) {
                $value_7 = $data->voecNumber;
            }
            $dataArray['voec_number'] = $value_7;
        }
        if (array_key_exists('vatTariff', get_object_vars($data))) {
            $value_8 = $data->vatTariff;
            if (is_int($data->vatTariff)) {
                $value_8 = $data->vatTariff;
            } elseif (is_null($data->vatTariff)) {
                $value_8 = $data->vatTariff;
            }
            $dataArray['vat_tariff'] = $value_8;
        }
        if (array_key_exists('vatType', get_object_vars($data))) {
            $value_9 = $data->vatType;
            if (is_string($data->vatType)) {
                $value_9 = $data->vatType;
            } elseif (is_null($data->vatType)) {
                $value_9 = $data->vatType;
            }
            $dataArray['vat_type'] = $value_9;
        }
        if (array_key_exists('coc', get_object_vars($data))) {
            $value_10 = $data->coc;
            if (is_string($data->coc)) {
                $value_10 = $data->coc;
            } elseif (is_null($data->coc)) {
                $value_10 = $data->coc;
            }
            $dataArray['coc'] = $value_10;
        }
        if (array_key_exists('routingNumber', get_object_vars($data))) {
            $value_11 = $data->routingNumber;
            if (is_string($data->routingNumber)) {
                $value_11 = $data->routingNumber;
            } elseif (is_null($data->routingNumber)) {
                $value_11 = $data->routingNumber;
            }
            $dataArray['routing_number'] = $value_11;
        }
        if (array_key_exists('pecEmail', get_object_vars($data))) {
            $value_12 = $data->pecEmail;
            if (is_string($data->pecEmail)) {
                $value_12 = $data->pecEmail;
            } elseif (is_null($data->pecEmail)) {
                $value_12 = $data->pecEmail;
            }
            $dataArray['pec_email'] = $value_12;
        }
        if (array_key_exists('legalName', get_object_vars($data))) {
            $value_13 = $data->legalName;
            if (is_string($data->legalName)) {
                $value_13 = $data->legalName;
            } elseif (is_null($data->legalName)) {
                $value_13 = $data->legalName;
            }
            $dataArray['legal_name'] = $value_13;
        }
        if (array_key_exists('billingMethod', get_object_vars($data))) {
            $value_14 = $data->billingMethod;
            if ($data->billingMethod instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod || is_int($data->billingMethod)) {
                $value_14 = $data->billingMethod instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod ? $data->billingMethod->value : $data->billingMethod;
            } elseif (is_null($data->billingMethod)) {
                $value_14 = $data->billingMethod;
            }
            $dataArray['billing_method'] = $value_14;
        }
        if (array_key_exists('sendInvoiceReminders', get_object_vars($data))) {
            $value_15 = $data->sendInvoiceReminders;
            if ($data->sendInvoiceReminders instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->sendInvoiceReminders)) {
                $value_15 = $data->sendInvoiceReminders instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->sendInvoiceReminders->value : $data->sendInvoiceReminders;
            } elseif (is_null($data->sendInvoiceReminders)) {
                $value_15 = $data->sendInvoiceReminders;
            }
            $dataArray['send_invoice_reminders'] = $value_15;
        }
        if (array_key_exists('cycle', get_object_vars($data))) {
            $value_16 = $data->cycle;
            if ($data->cycle instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingCycle || is_string($data->cycle)) {
                $value_16 = $data->cycle instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingCycle ? $data->cycle->value : $data->cycle;
            } elseif (is_null($data->cycle)) {
                $value_16 = $data->cycle;
            }
            $dataArray['cycle'] = $value_16;
        }
        if (array_key_exists('reference', get_object_vars($data))) {
            $value_17 = $data->reference;
            if (is_string($data->reference)) {
                $value_17 = $data->reference;
            } elseif (is_null($data->reference)) {
                $value_17 = $data->reference;
            }
            $dataArray['reference'] = $value_17;
        }
        if (array_key_exists('ccMainEmailInBillingEmails', get_object_vars($data))) {
            $value_18 = $data->ccMainEmailInBillingEmails;
            if ($data->ccMainEmailInBillingEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->ccMainEmailInBillingEmails)) {
                $value_18 = $data->ccMainEmailInBillingEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->ccMainEmailInBillingEmails->value : $data->ccMainEmailInBillingEmails;
            } elseif (is_null($data->ccMainEmailInBillingEmails)) {
                $value_18 = $data->ccMainEmailInBillingEmails;
            }
            $dataArray['cc_main_email_in_billing_emails'] = $value_18;
        }
        if (array_key_exists('disableInvoiceEmails', get_object_vars($data))) {
            $value_19 = $data->disableInvoiceEmails;
            if ($data->disableInvoiceEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->disableInvoiceEmails)) {
                $value_19 = $data->disableInvoiceEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableInvoiceEmails->value : $data->disableInvoiceEmails;
            } elseif (is_null($data->disableInvoiceEmails)) {
                $value_19 = $data->disableInvoiceEmails;
            }
            $dataArray['disable_invoice_emails'] = $value_19;
        }
        if (array_key_exists('sddAuthStatus', get_object_vars($data))) {
            $value_20 = $data->sddAuthStatus;
            if (is_int($data->sddAuthStatus)) {
                $value_20 = $data->sddAuthStatus;
            } elseif (is_null($data->sddAuthStatus)) {
                $value_20 = $data->sddAuthStatus;
            }
            $dataArray['sdd_auth_status'] = $value_20;
        }
        if (array_key_exists('sddAuthCode', get_object_vars($data))) {
            $value_21 = $data->sddAuthCode;
            if (is_string($data->sddAuthCode)) {
                $value_21 = $data->sddAuthCode;
            } elseif (is_null($data->sddAuthCode)) {
                $value_21 = $data->sddAuthCode;
            }
            $dataArray['sdd_auth_code'] = $value_21;
        }
        if (array_key_exists('sddAuthDate', get_object_vars($data))) {
            $value_22 = $data->sddAuthDate;
            if (is_string($data->sddAuthDate)) {
                $value_22 = $data->sddAuthDate;
            } elseif (is_null($data->sddAuthDate)) {
                $value_22 = $data->sddAuthDate;
            }
            $dataArray['sdd_auth_date'] = $value_22;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_23) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_23;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseBillingConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseBillingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBilling::class => false];
    }
}