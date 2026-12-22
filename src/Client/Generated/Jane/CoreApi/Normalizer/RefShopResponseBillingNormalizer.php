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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['address'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingAddress::class, 'json', $context);
            unset($data['address']);
        }
        if (\array_key_exists('iban', $data)) {
            $object->iban = $data['iban'];
            unset($data['iban']);
        }
        if (\array_key_exists('bic', $data) && $data['bic'] !== null) {
            $value = $data['bic'];
            if (is_string($data['bic'])) {
                $value = $data['bic'];
            } elseif (is_null($data['bic'])) {
                $value = $data['bic'];
            }
            $object->bic = $value;
            unset($data['bic']);
        }
        elseif (\array_key_exists('bic', $data)) {
            $object->bic = null;
            unset($data['bic']);
        }
        if (\array_key_exists('eori_number', $data)) {
            $object->eoriNumber = $data['eori_number'];
            unset($data['eori_number']);
        }
        if (\array_key_exists('eori_number_uk', $data)) {
            $object->eoriNumberUk = $data['eori_number_uk'];
            unset($data['eori_number_uk']);
        }
        if (\array_key_exists('vat_number', $data)) {
            $object->vatNumber = $data['vat_number'];
            unset($data['vat_number']);
        }
        if (\array_key_exists('vat_number_ch', $data)) {
            $object->vatNumberCh = $data['vat_number_ch'];
            unset($data['vat_number_ch']);
        }
        if (\array_key_exists('vat_number_uk', $data)) {
            $object->vatNumberUk = $data['vat_number_uk'];
            unset($data['vat_number_uk']);
        }
        if (\array_key_exists('voec_number', $data)) {
            $object->voecNumber = $data['voec_number'];
            unset($data['voec_number']);
        }
        if (\array_key_exists('vat_tariff', $data)) {
            $object->vatTariff = $data['vat_tariff'];
            unset($data['vat_tariff']);
        }
        if (\array_key_exists('vat_type', $data)) {
            $object->vatType = $data['vat_type'];
            unset($data['vat_type']);
        }
        if (\array_key_exists('coc', $data)) {
            $object->coc = $data['coc'];
            unset($data['coc']);
        }
        if (\array_key_exists('routing_number', $data) && $data['routing_number'] !== null) {
            $value_1 = $data['routing_number'];
            if (is_string($data['routing_number'])) {
                $value_1 = $data['routing_number'];
            } elseif (is_null($data['routing_number'])) {
                $value_1 = $data['routing_number'];
            }
            $object->routingNumber = $value_1;
            unset($data['routing_number']);
        }
        elseif (\array_key_exists('routing_number', $data)) {
            $object->routingNumber = null;
            unset($data['routing_number']);
        }
        if (\array_key_exists('pec_email', $data) && $data['pec_email'] !== null) {
            $value_2 = $data['pec_email'];
            if (is_string($data['pec_email'])) {
                $value_2 = $data['pec_email'];
            } elseif (is_null($data['pec_email'])) {
                $value_2 = $data['pec_email'];
            }
            $object->pecEmail = $value_2;
            unset($data['pec_email']);
        }
        elseif (\array_key_exists('pec_email', $data)) {
            $object->pecEmail = null;
            unset($data['pec_email']);
        }
        if (\array_key_exists('legal_name', $data)) {
            $object->legalName = $data['legal_name'];
            unset($data['legal_name']);
        }
        if (\array_key_exists('billing_method', $data)) {
            $object->billingMethod = is_int($data['billing_method']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod::tryFrom($data['billing_method']) ?? $data['billing_method'] : $data['billing_method'];
            unset($data['billing_method']);
        }
        if (\array_key_exists('send_invoice_reminders', $data)) {
            $object->sendInvoiceReminders = is_int($data['send_invoice_reminders']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['send_invoice_reminders']) ?? $data['send_invoice_reminders'] : $data['send_invoice_reminders'];
            unset($data['send_invoice_reminders']);
        }
        if (\array_key_exists('cycle', $data)) {
            $object->cycle = is_string($data['cycle']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingCycle::tryFrom($data['cycle']) ?? $data['cycle'] : $data['cycle'];
            unset($data['cycle']);
        }
        if (\array_key_exists('reference', $data)) {
            $object->reference = $data['reference'];
            unset($data['reference']);
        }
        if (\array_key_exists('cc_main_email_in_billing_emails', $data)) {
            $object->ccMainEmailInBillingEmails = is_int($data['cc_main_email_in_billing_emails']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['cc_main_email_in_billing_emails']) ?? $data['cc_main_email_in_billing_emails'] : $data['cc_main_email_in_billing_emails'];
            unset($data['cc_main_email_in_billing_emails']);
        }
        if (\array_key_exists('disable_invoice_emails', $data)) {
            $object->disableInvoiceEmails = is_int($data['disable_invoice_emails']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['disable_invoice_emails']) ?? $data['disable_invoice_emails'] : $data['disable_invoice_emails'];
            unset($data['disable_invoice_emails']);
        }
        if (\array_key_exists('sdd_auth_status', $data) && $data['sdd_auth_status'] !== null) {
            $value_3 = $data['sdd_auth_status'];
            if (is_int($data['sdd_auth_status'])) {
                $value_3 = $data['sdd_auth_status'];
            } elseif (is_null($data['sdd_auth_status'])) {
                $value_3 = $data['sdd_auth_status'];
            }
            $object->sddAuthStatus = $value_3;
            unset($data['sdd_auth_status']);
        }
        elseif (\array_key_exists('sdd_auth_status', $data)) {
            $object->sddAuthStatus = null;
            unset($data['sdd_auth_status']);
        }
        if (\array_key_exists('sdd_auth_code', $data) && $data['sdd_auth_code'] !== null) {
            $value_4 = $data['sdd_auth_code'];
            if (is_string($data['sdd_auth_code'])) {
                $value_4 = $data['sdd_auth_code'];
            } elseif (is_null($data['sdd_auth_code'])) {
                $value_4 = $data['sdd_auth_code'];
            }
            $object->sddAuthCode = $value_4;
            unset($data['sdd_auth_code']);
        }
        elseif (\array_key_exists('sdd_auth_code', $data)) {
            $object->sddAuthCode = null;
            unset($data['sdd_auth_code']);
        }
        if (\array_key_exists('sdd_auth_date', $data) && $data['sdd_auth_date'] !== null) {
            $value_5 = $data['sdd_auth_date'];
            if (is_string($data['sdd_auth_date'])) {
                $value_5 = $data['sdd_auth_date'];
            } elseif (is_null($data['sdd_auth_date'])) {
                $value_5 = $data['sdd_auth_date'];
            }
            $object->sddAuthDate = $value_5;
            unset($data['sdd_auth_date']);
        }
        elseif (\array_key_exists('sdd_auth_date', $data)) {
            $object->sddAuthDate = null;
            unset($data['sdd_auth_date']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
            }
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
        if (array_key_exists('iban', get_object_vars($data))) {
            $dataArray['iban'] = $data->iban;
        }
        if (array_key_exists('bic', get_object_vars($data))) {
            $value = $data->bic;
            if (is_string($data->bic)) {
                $value = $data->bic;
            } elseif (is_null($data->bic)) {
                $value = $data->bic;
            }
            $dataArray['bic'] = $value;
        }
        if (array_key_exists('eoriNumber', get_object_vars($data))) {
            $dataArray['eori_number'] = $data->eoriNumber;
        }
        if (array_key_exists('eoriNumberUk', get_object_vars($data))) {
            $dataArray['eori_number_uk'] = $data->eoriNumberUk;
        }
        if (array_key_exists('vatNumber', get_object_vars($data))) {
            $dataArray['vat_number'] = $data->vatNumber;
        }
        if (array_key_exists('vatNumberCh', get_object_vars($data))) {
            $dataArray['vat_number_ch'] = $data->vatNumberCh;
        }
        if (array_key_exists('vatNumberUk', get_object_vars($data))) {
            $dataArray['vat_number_uk'] = $data->vatNumberUk;
        }
        if (array_key_exists('voecNumber', get_object_vars($data))) {
            $dataArray['voec_number'] = $data->voecNumber;
        }
        if (array_key_exists('vatTariff', get_object_vars($data))) {
            $dataArray['vat_tariff'] = $data->vatTariff;
        }
        if (array_key_exists('vatType', get_object_vars($data))) {
            $dataArray['vat_type'] = $data->vatType;
        }
        if (array_key_exists('coc', get_object_vars($data))) {
            $dataArray['coc'] = $data->coc;
        }
        if (array_key_exists('routingNumber', get_object_vars($data))) {
            $value_1 = $data->routingNumber;
            if (is_string($data->routingNumber)) {
                $value_1 = $data->routingNumber;
            } elseif (is_null($data->routingNumber)) {
                $value_1 = $data->routingNumber;
            }
            $dataArray['routing_number'] = $value_1;
        }
        if (array_key_exists('pecEmail', get_object_vars($data))) {
            $value_2 = $data->pecEmail;
            if (is_string($data->pecEmail)) {
                $value_2 = $data->pecEmail;
            } elseif (is_null($data->pecEmail)) {
                $value_2 = $data->pecEmail;
            }
            $dataArray['pec_email'] = $value_2;
        }
        if (array_key_exists('legalName', get_object_vars($data))) {
            $dataArray['legal_name'] = $data->legalName;
        }
        if (array_key_exists('billingMethod', get_object_vars($data))) {
            $dataArray['billing_method'] = $data->billingMethod instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod ? $data->billingMethod->value : $data->billingMethod;
        }
        if (array_key_exists('sendInvoiceReminders', get_object_vars($data))) {
            $dataArray['send_invoice_reminders'] = $data->sendInvoiceReminders instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->sendInvoiceReminders->value : $data->sendInvoiceReminders;
        }
        if (array_key_exists('cycle', get_object_vars($data))) {
            $dataArray['cycle'] = $data->cycle instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBillingCycle ? $data->cycle->value : $data->cycle;
        }
        if (array_key_exists('reference', get_object_vars($data))) {
            $dataArray['reference'] = $data->reference;
        }
        if (array_key_exists('ccMainEmailInBillingEmails', get_object_vars($data))) {
            $dataArray['cc_main_email_in_billing_emails'] = $data->ccMainEmailInBillingEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->ccMainEmailInBillingEmails->value : $data->ccMainEmailInBillingEmails;
        }
        if (array_key_exists('disableInvoiceEmails', get_object_vars($data))) {
            $dataArray['disable_invoice_emails'] = $data->disableInvoiceEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->disableInvoiceEmails->value : $data->disableInvoiceEmails;
        }
        if (array_key_exists('sddAuthStatus', get_object_vars($data))) {
            $value_3 = $data->sddAuthStatus;
            if (is_int($data->sddAuthStatus)) {
                $value_3 = $data->sddAuthStatus;
            } elseif (is_null($data->sddAuthStatus)) {
                $value_3 = $data->sddAuthStatus;
            }
            $dataArray['sdd_auth_status'] = $value_3;
        }
        if (array_key_exists('sddAuthCode', get_object_vars($data))) {
            $value_4 = $data->sddAuthCode;
            if (is_string($data->sddAuthCode)) {
                $value_4 = $data->sddAuthCode;
            } elseif (is_null($data->sddAuthCode)) {
                $value_4 = $data->sddAuthCode;
            }
            $dataArray['sdd_auth_code'] = $value_4;
        }
        if (array_key_exists('sddAuthDate', get_object_vars($data))) {
            $value_5 = $data->sddAuthDate;
            if (is_string($data->sddAuthDate)) {
                $value_5 = $data->sddAuthDate;
            } elseif (is_null($data->sddAuthDate)) {
                $value_5 = $data->sddAuthDate;
            }
            $dataArray['sdd_auth_date'] = $value_5;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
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