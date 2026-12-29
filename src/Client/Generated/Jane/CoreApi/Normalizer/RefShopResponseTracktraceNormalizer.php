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
class RefShopResponseTracktraceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseTracktrace::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseTracktrace::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseTracktrace();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseTracktrace::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('email_on_handed_to_courier', $data) && $data['email_on_handed_to_courier'] !== null) {
            $value = $data['email_on_handed_to_courier'];
            if (is_int($data['email_on_handed_to_courier'])) {
                $value = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['email_on_handed_to_courier']) ?? $data['email_on_handed_to_courier'];
            } elseif (is_null($data['email_on_handed_to_courier'])) {
                $value = $data['email_on_handed_to_courier'];
            }
            $object->emailOnHandedToCourier = $value;
            unset($data['email_on_handed_to_courier']);
        }
        elseif (\array_key_exists('email_on_handed_to_courier', $data)) {
            $object->emailOnHandedToCourier = null;
            unset($data['email_on_handed_to_courier']);
        }
        if (\array_key_exists('send_track_trace_emails', $data) && $data['send_track_trace_emails'] !== null) {
            $value_1 = $data['send_track_trace_emails'];
            if (is_int($data['send_track_trace_emails'])) {
                $value_1 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['send_track_trace_emails']) ?? $data['send_track_trace_emails'];
            } elseif (is_null($data['send_track_trace_emails'])) {
                $value_1 = $data['send_track_trace_emails'];
            }
            $object->sendTrackTraceEmails = $value_1;
            unset($data['send_track_trace_emails']);
        }
        elseif (\array_key_exists('send_track_trace_emails', $data)) {
            $object->sendTrackTraceEmails = null;
            unset($data['send_track_trace_emails']);
        }
        if (\array_key_exists('bcc', $data) && $data['bcc'] !== null) {
            $value_2 = $data['bcc'];
            if (is_int($data['bcc'])) {
                $value_2 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['bcc']) ?? $data['bcc'];
            } elseif (is_null($data['bcc'])) {
                $value_2 = $data['bcc'];
            }
            $object->bcc = $value_2;
            unset($data['bcc']);
        }
        elseif (\array_key_exists('bcc', $data)) {
            $object->bcc = null;
            unset($data['bcc']);
        }
        if (\array_key_exists('bcc_email', $data) && $data['bcc_email'] !== null) {
            $value_3 = $data['bcc_email'];
            if (is_string($data['bcc_email'])) {
                $value_3 = $data['bcc_email'];
            } elseif (is_null($data['bcc_email'])) {
                $value_3 = $data['bcc_email'];
            }
            $object->bccEmail = $value_3;
            unset($data['bcc_email']);
        }
        elseif (\array_key_exists('bcc_email', $data)) {
            $object->bccEmail = null;
            unset($data['bcc_email']);
        }
        if (\array_key_exists('default_email_template', $data) && $data['default_email_template'] !== null) {
            $value_4 = $data['default_email_template'];
            if (is_int($data['default_email_template'])) {
                $value_4 = $data['default_email_template'];
            } elseif (is_null($data['default_email_template'])) {
                $value_4 = $data['default_email_template'];
            }
            $object->defaultEmailTemplate = $value_4;
            unset($data['default_email_template']);
        }
        elseif (\array_key_exists('default_email_template', $data)) {
            $object->defaultEmailTemplate = null;
            unset($data['default_email_template']);
        }
        if (\array_key_exists('from_address_email', $data) && $data['from_address_email'] !== null) {
            $value_5 = $data['from_address_email'];
            if (is_string($data['from_address_email'])) {
                $value_5 = $data['from_address_email'];
            } elseif (is_null($data['from_address_email'])) {
                $value_5 = $data['from_address_email'];
            }
            $object->fromAddressEmail = $value_5;
            unset($data['from_address_email']);
        }
        elseif (\array_key_exists('from_address_email', $data)) {
            $object->fromAddressEmail = null;
            unset($data['from_address_email']);
        }
        if (\array_key_exists('from_address_company', $data) && $data['from_address_company'] !== null) {
            $value_6 = $data['from_address_company'];
            if (is_string($data['from_address_company'])) {
                $value_6 = $data['from_address_company'];
            } elseif (is_null($data['from_address_company'])) {
                $value_6 = $data['from_address_company'];
            }
            $object->fromAddressCompany = $value_6;
            unset($data['from_address_company']);
        }
        elseif (\array_key_exists('from_address_company', $data)) {
            $object->fromAddressCompany = null;
            unset($data['from_address_company']);
        }
        if (\array_key_exists('delivery_notification', $data) && $data['delivery_notification'] !== null) {
            $value_7 = $data['delivery_notification'];
            if (is_int($data['delivery_notification'])) {
                $value_7 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['delivery_notification']) ?? $data['delivery_notification'];
            } elseif (is_null($data['delivery_notification'])) {
                $value_7 = $data['delivery_notification'];
            }
            $object->deliveryNotification = $value_7;
            unset($data['delivery_notification']);
        }
        elseif (\array_key_exists('delivery_notification', $data)) {
            $object->deliveryNotification = null;
            unset($data['delivery_notification']);
        }
        if (\array_key_exists('carrier_email_basic_notification', $data) && $data['carrier_email_basic_notification'] !== null) {
            $value_8 = $data['carrier_email_basic_notification'];
            if (is_int($data['carrier_email_basic_notification'])) {
                $value_8 = \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean::tryFrom($data['carrier_email_basic_notification']) ?? $data['carrier_email_basic_notification'];
            } elseif (is_null($data['carrier_email_basic_notification'])) {
                $value_8 = $data['carrier_email_basic_notification'];
            }
            $object->carrierEmailBasicNotification = $value_8;
            unset($data['carrier_email_basic_notification']);
        }
        elseif (\array_key_exists('carrier_email_basic_notification', $data)) {
            $object->carrierEmailBasicNotification = null;
            unset($data['carrier_email_basic_notification']);
        }
        if (\array_key_exists('company', $data) && $data['company'] !== null) {
            $value_9 = $data['company'];
            if (is_string($data['company'])) {
                $value_9 = $data['company'];
            } elseif (is_null($data['company'])) {
                $value_9 = $data['company'];
            }
            $object->company = $value_9;
            unset($data['company']);
        }
        elseif (\array_key_exists('company', $data)) {
            $object->company = null;
            unset($data['company']);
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
        if (array_key_exists('emailOnHandedToCourier', get_object_vars($data))) {
            $value = $data->emailOnHandedToCourier;
            if ($data->emailOnHandedToCourier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->emailOnHandedToCourier)) {
                $value = $data->emailOnHandedToCourier instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->emailOnHandedToCourier->value : $data->emailOnHandedToCourier;
            } elseif (is_null($data->emailOnHandedToCourier)) {
                $value = $data->emailOnHandedToCourier;
            }
            $dataArray['email_on_handed_to_courier'] = $value;
        }
        if (array_key_exists('sendTrackTraceEmails', get_object_vars($data))) {
            $value_1 = $data->sendTrackTraceEmails;
            if ($data->sendTrackTraceEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->sendTrackTraceEmails)) {
                $value_1 = $data->sendTrackTraceEmails instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->sendTrackTraceEmails->value : $data->sendTrackTraceEmails;
            } elseif (is_null($data->sendTrackTraceEmails)) {
                $value_1 = $data->sendTrackTraceEmails;
            }
            $dataArray['send_track_trace_emails'] = $value_1;
        }
        if (array_key_exists('bcc', get_object_vars($data))) {
            $value_2 = $data->bcc;
            if ($data->bcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->bcc)) {
                $value_2 = $data->bcc instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->bcc->value : $data->bcc;
            } elseif (is_null($data->bcc)) {
                $value_2 = $data->bcc;
            }
            $dataArray['bcc'] = $value_2;
        }
        if (array_key_exists('bccEmail', get_object_vars($data))) {
            $value_3 = $data->bccEmail;
            if (is_string($data->bccEmail)) {
                $value_3 = $data->bccEmail;
            } elseif (is_null($data->bccEmail)) {
                $value_3 = $data->bccEmail;
            }
            $dataArray['bcc_email'] = $value_3;
        }
        if (array_key_exists('defaultEmailTemplate', get_object_vars($data))) {
            $value_4 = $data->defaultEmailTemplate;
            if (is_int($data->defaultEmailTemplate)) {
                $value_4 = $data->defaultEmailTemplate;
            } elseif (is_null($data->defaultEmailTemplate)) {
                $value_4 = $data->defaultEmailTemplate;
            }
            $dataArray['default_email_template'] = $value_4;
        }
        if (array_key_exists('fromAddressEmail', get_object_vars($data))) {
            $value_5 = $data->fromAddressEmail;
            if (is_string($data->fromAddressEmail)) {
                $value_5 = $data->fromAddressEmail;
            } elseif (is_null($data->fromAddressEmail)) {
                $value_5 = $data->fromAddressEmail;
            }
            $dataArray['from_address_email'] = $value_5;
        }
        if (array_key_exists('fromAddressCompany', get_object_vars($data))) {
            $value_6 = $data->fromAddressCompany;
            if (is_string($data->fromAddressCompany)) {
                $value_6 = $data->fromAddressCompany;
            } elseif (is_null($data->fromAddressCompany)) {
                $value_6 = $data->fromAddressCompany;
            }
            $dataArray['from_address_company'] = $value_6;
        }
        if (array_key_exists('deliveryNotification', get_object_vars($data))) {
            $value_7 = $data->deliveryNotification;
            if ($data->deliveryNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->deliveryNotification)) {
                $value_7 = $data->deliveryNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->deliveryNotification->value : $data->deliveryNotification;
            } elseif (is_null($data->deliveryNotification)) {
                $value_7 = $data->deliveryNotification;
            }
            $dataArray['delivery_notification'] = $value_7;
        }
        if (array_key_exists('carrierEmailBasicNotification', get_object_vars($data))) {
            $value_8 = $data->carrierEmailBasicNotification;
            if ($data->carrierEmailBasicNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean || is_int($data->carrierEmailBasicNotification)) {
                $value_8 = $data->carrierEmailBasicNotification instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean ? $data->carrierEmailBasicNotification->value : $data->carrierEmailBasicNotification;
            } elseif (is_null($data->carrierEmailBasicNotification)) {
                $value_8 = $data->carrierEmailBasicNotification;
            }
            $dataArray['carrier_email_basic_notification'] = $value_8;
        }
        if (array_key_exists('company', get_object_vars($data))) {
            $value_9 = $data->company;
            if (is_string($data->company)) {
                $value_9 = $data->company;
            } elseif (is_null($data->company)) {
                $value_9 = $data->company;
            }
            $dataArray['company'] = $value_9;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_10;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseTracktraceConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseTracktraceConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseTracktrace::class => false];
    }
}