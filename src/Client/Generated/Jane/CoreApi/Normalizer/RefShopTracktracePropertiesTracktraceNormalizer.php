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
class RefShopTracktracePropertiesTracktraceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopTracktracePropertiesTracktrace::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopTracktracePropertiesTracktrace::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopTracktracePropertiesTracktrace();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('email_on_handed_to_courier', $data)) {
            $object->emailOnHandedToCourier = is_int($data['email_on_handed_to_courier']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['email_on_handed_to_courier']) ?? $data['email_on_handed_to_courier'] : $data['email_on_handed_to_courier'];
        }
        if (\array_key_exists('send_track_trace_emails', $data)) {
            $object->sendTrackTraceEmails = is_int($data['send_track_trace_emails']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['send_track_trace_emails']) ?? $data['send_track_trace_emails'] : $data['send_track_trace_emails'];
        }
        if (\array_key_exists('bcc', $data)) {
            $object->bcc = is_int($data['bcc']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['bcc']) ?? $data['bcc'] : $data['bcc'];
        }
        if (\array_key_exists('bcc_email', $data)) {
            $object->bccEmail = $data['bcc_email'];
        }
        if (\array_key_exists('default_email_template', $data)) {
            $object->defaultEmailTemplate = $data['default_email_template'];
        }
        if (\array_key_exists('from_address_email', $data)) {
            $object->fromAddressEmail = $data['from_address_email'];
        }
        if (\array_key_exists('from_address_company', $data)) {
            $object->fromAddressCompany = $data['from_address_company'];
        }
        if (\array_key_exists('delivery_notification', $data)) {
            $object->deliveryNotification = is_int($data['delivery_notification']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['delivery_notification']) ?? $data['delivery_notification'] : $data['delivery_notification'];
        }
        if (\array_key_exists('carrier_email_basic_notification', $data)) {
            $object->carrierEmailBasicNotification = is_int($data['carrier_email_basic_notification']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['carrier_email_basic_notification']) ?? $data['carrier_email_basic_notification'] : $data['carrier_email_basic_notification'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('emailOnHandedToCourier', get_object_vars($data))) {
            $dataArray['email_on_handed_to_courier'] = $data->emailOnHandedToCourier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->emailOnHandedToCourier->value : $data->emailOnHandedToCourier;
        }
        if (array_key_exists('sendTrackTraceEmails', get_object_vars($data))) {
            $dataArray['send_track_trace_emails'] = $data->sendTrackTraceEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->sendTrackTraceEmails->value : $data->sendTrackTraceEmails;
        }
        if (array_key_exists('bcc', get_object_vars($data))) {
            $dataArray['bcc'] = $data->bcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->bcc->value : $data->bcc;
        }
        if (array_key_exists('bccEmail', get_object_vars($data))) {
            $dataArray['bcc_email'] = $data->bccEmail;
        }
        if (array_key_exists('defaultEmailTemplate', get_object_vars($data))) {
            $dataArray['default_email_template'] = $data->defaultEmailTemplate;
        }
        if (array_key_exists('fromAddressEmail', get_object_vars($data))) {
            $dataArray['from_address_email'] = $data->fromAddressEmail;
        }
        if (array_key_exists('fromAddressCompany', get_object_vars($data))) {
            $dataArray['from_address_company'] = $data->fromAddressCompany;
        }
        if (array_key_exists('deliveryNotification', get_object_vars($data))) {
            $dataArray['delivery_notification'] = $data->deliveryNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->deliveryNotification->value : $data->deliveryNotification;
        }
        if (array_key_exists('carrierEmailBasicNotification', get_object_vars($data))) {
            $dataArray['carrier_email_basic_notification'] = $data->carrierEmailBasicNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->carrierEmailBasicNotification->value : $data->carrierEmailBasicNotification;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopTracktracePropertiesTracktraceConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopTracktracePropertiesTracktraceConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopTracktracePropertiesTracktrace::class => false];
    }
}