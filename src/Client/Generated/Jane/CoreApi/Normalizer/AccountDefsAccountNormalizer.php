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
class AccountDefsAccountNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccount::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccount::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccount();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccount::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('contact_id', $data) && $data['contact_id'] !== null) {
            $value = $data['contact_id'];
            if (is_int($data['contact_id'])) {
                $value = $data['contact_id'];
            } elseif (is_null($data['contact_id'])) {
                $value = $data['contact_id'];
            }
            $object->contactId = $value;
            unset($data['contact_id']);
        }
        elseif (\array_key_exists('contact_id', $data)) {
            $object->contactId = null;
            unset($data['contact_id']);
        }
        if (\array_key_exists('platform_id', $data)) {
            $object->platformId = is_int($data['platform_id']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsPlatformId::tryFrom($data['platform_id']) ?? $data['platform_id'] : $data['platform_id'];
            unset($data['platform_id']);
        }
        if (\array_key_exists('origin_id', $data) && $data['origin_id'] !== null) {
            $value_1 = $data['origin_id'];
            if (is_int($data['origin_id'])) {
                $value_1 = $data['origin_id'];
            } elseif (is_null($data['origin_id'])) {
                $value_1 = $data['origin_id'];
            }
            $object->originId = $value_1;
            unset($data['origin_id']);
        }
        elseif (\array_key_exists('origin_id', $data)) {
            $object->originId = null;
            unset($data['origin_id']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
            unset($data['status']);
        }
        if (\array_key_exists('terms_agreed', $data) && $data['terms_agreed'] !== null) {
            $value_2 = $data['terms_agreed'];
            if (is_bool($data['terms_agreed'])) {
                $value_2 = $data['terms_agreed'];
            } elseif (is_null($data['terms_agreed'])) {
                $value_2 = $data['terms_agreed'];
            }
            $object->termsAgreed = $value_2;
            unset($data['terms_agreed']);
        }
        elseif (\array_key_exists('terms_agreed', $data)) {
            $object->termsAgreed = null;
            unset($data['terms_agreed']);
        }
        if (\array_key_exists('username', $data) && $data['username'] !== null) {
            $value_3 = $data['username'];
            if (is_string($data['username'])) {
                $value_3 = $data['username'];
            } elseif (is_null($data['username'])) {
                $value_3 = $data['username'];
            }
            $object->username = $value_3;
            unset($data['username']);
        }
        elseif (\array_key_exists('username', $data)) {
            $object->username = null;
            unset($data['username']);
        }
        if (\array_key_exists('first_name', $data) && $data['first_name'] !== null) {
            $value_4 = $data['first_name'];
            if (is_string($data['first_name'])) {
                $value_4 = $data['first_name'];
            } elseif (is_null($data['first_name'])) {
                $value_4 = $data['first_name'];
            }
            $object->firstName = $value_4;
            unset($data['first_name']);
        }
        elseif (\array_key_exists('first_name', $data)) {
            $object->firstName = null;
            unset($data['first_name']);
        }
        if (\array_key_exists('last_name', $data) && $data['last_name'] !== null) {
            $value_5 = $data['last_name'];
            if (is_string($data['last_name'])) {
                $value_5 = $data['last_name'];
            } elseif (is_null($data['last_name'])) {
                $value_5 = $data['last_name'];
            }
            $object->lastName = $value_5;
            unset($data['last_name']);
        }
        elseif (\array_key_exists('last_name', $data)) {
            $object->lastName = null;
            unset($data['last_name']);
        }
        if (\array_key_exists('gender', $data) && $data['gender'] !== null) {
            $value_6 = $data['gender'];
            if (is_string($data['gender'])) {
                $value_6 = $data['gender'];
            } elseif (is_null($data['gender'])) {
                $value_6 = $data['gender'];
            }
            $object->gender = $value_6;
            unset($data['gender']);
        }
        elseif (\array_key_exists('gender', $data)) {
            $object->gender = null;
            unset($data['gender']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $value_7 = $data['email'];
            if (is_string($data['email'])) {
                $value_7 = $data['email'];
            } elseif (is_null($data['email'])) {
                $value_7 = $data['email'];
            }
            $object->email = $value_7;
            unset($data['email']);
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
            unset($data['email']);
        }
        if (\array_key_exists('phone', $data) && $data['phone'] !== null) {
            $value_8 = $data['phone'];
            if (is_string($data['phone'])) {
                $value_8 = $data['phone'];
            } elseif (is_null($data['phone'])) {
                $value_8 = $data['phone'];
            }
            $object->phone = $value_8;
            unset($data['phone']);
        }
        elseif (\array_key_exists('phone', $data)) {
            $object->phone = null;
            unset($data['phone']);
        }
        if (\array_key_exists('general_settings', $data)) {
            $object->generalSettings = $this->denormalizer->denormalize($data['general_settings'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsGeneralSettings::class, 'json', $context);
            unset($data['general_settings']);
        }
        if (\array_key_exists('additional_info', $data) && $data['additional_info'] !== null) {
            $object->additionalInfo = $this->denormalizer->denormalize($data['additional_info'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAdditionalInfo::class, 'json', $context);
            unset($data['additional_info']);
        }
        elseif (\array_key_exists('additional_info', $data)) {
            $object->additionalInfo = null;
            unset($data['additional_info']);
        }
        if (\array_key_exists('shipment_estimates', $data) && $data['shipment_estimates'] !== null) {
            $values = [];
            foreach ($data['shipment_estimates'] as $value_9) {
                $values[] = $this->denormalizer->denormalize($value_9, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccountShipmentEstimatesItem::class, 'json', $context);
            }
            $object->shipmentEstimates = $values;
            unset($data['shipment_estimates']);
        }
        elseif (\array_key_exists('shipment_estimates', $data)) {
            $object->shipmentEstimates = null;
            unset($data['shipment_estimates']);
        }
        if (\array_key_exists('created', $data)) {
            $object->created = $data['created'];
            unset($data['created']);
        }
        if (\array_key_exists('modified', $data)) {
            $object->modified = $data['modified'];
            unset($data['modified']);
        }
        if (\array_key_exists('carrier_references', $data)) {
            $values_1 = [];
            foreach ($data['carrier_references'] as $value_10) {
                $values_1[] = $this->denormalizer->denormalize($value_10, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccountCarrierReferencesItem::class, 'json', $context);
            }
            $object->carrierReferences = $values_1;
            unset($data['carrier_references']);
        }
        if (\array_key_exists('contact', $data) && $data['contact'] !== null) {
            $value_11 = $data['contact'];
            if (is_array($data['contact'])) {
                $value_11 = $this->denormalizer->denormalize($data['contact'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse::class, 'json', $context);
            } elseif (is_null($data['contact'])) {
                $value_11 = $data['contact'];
            }
            $object->contact = $value_11;
            unset($data['contact']);
        }
        elseif (\array_key_exists('contact', $data)) {
            $object->contact = null;
            unset($data['contact']);
        }
        if (\array_key_exists('shops', $data)) {
            $values_2 = [];
            foreach ($data['shops'] as $value_12) {
                $values_2[] = $this->denormalizer->denormalize($value_12, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsShop::class, 'json', $context);
            }
            $object->shops = $values_2;
            unset($data['shops']);
        }
        if (\array_key_exists('users', $data)) {
            $values_3 = [];
            foreach ($data['users'] as $value_13) {
                $values_3[] = $this->denormalizer->denormalize($value_13, \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsUser::class, 'json', $context);
            }
            $object->users = $values_3;
            unset($data['users']);
        }
        foreach ($data as $key => $value_14) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_14;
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
        if (array_key_exists('contactId', get_object_vars($data))) {
            $value = $data->contactId;
            if (is_int($data->contactId)) {
                $value = $data->contactId;
            } elseif (is_null($data->contactId)) {
                $value = $data->contactId;
            }
            $dataArray['contact_id'] = $value;
        }
        if (null !== ($data->platformId ?? null)) {
            $dataArray['platform_id'] = $data->platformId instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsPlatformId ? $data->platformId->value : $data->platformId;
        }
        if (array_key_exists('originId', get_object_vars($data))) {
            $value_1 = $data->originId;
            if (is_int($data->originId)) {
                $value_1 = $data->originId;
            } elseif (is_null($data->originId)) {
                $value_1 = $data->originId;
            }
            $dataArray['origin_id'] = $value_1;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('termsAgreed', get_object_vars($data))) {
            $value_2 = $data->termsAgreed;
            if (is_bool($data->termsAgreed)) {
                $value_2 = $data->termsAgreed;
            } elseif (is_null($data->termsAgreed)) {
                $value_2 = $data->termsAgreed;
            }
            $dataArray['terms_agreed'] = $value_2;
        }
        if (array_key_exists('username', get_object_vars($data))) {
            $value_3 = $data->username;
            if (is_string($data->username)) {
                $value_3 = $data->username;
            } elseif (is_null($data->username)) {
                $value_3 = $data->username;
            }
            $dataArray['username'] = $value_3;
        }
        if (array_key_exists('firstName', get_object_vars($data))) {
            $value_4 = $data->firstName;
            if (is_string($data->firstName)) {
                $value_4 = $data->firstName;
            } elseif (is_null($data->firstName)) {
                $value_4 = $data->firstName;
            }
            $dataArray['first_name'] = $value_4;
        }
        if (array_key_exists('lastName', get_object_vars($data))) {
            $value_5 = $data->lastName;
            if (is_string($data->lastName)) {
                $value_5 = $data->lastName;
            } elseif (is_null($data->lastName)) {
                $value_5 = $data->lastName;
            }
            $dataArray['last_name'] = $value_5;
        }
        if (array_key_exists('gender', get_object_vars($data))) {
            $value_6 = $data->gender;
            if (is_string($data->gender)) {
                $value_6 = $data->gender;
            } elseif (is_null($data->gender)) {
                $value_6 = $data->gender;
            }
            $dataArray['gender'] = $value_6;
        }
        if (array_key_exists('email', get_object_vars($data))) {
            $value_7 = $data->email;
            if (is_string($data->email)) {
                $value_7 = $data->email;
            } elseif (is_null($data->email)) {
                $value_7 = $data->email;
            }
            $dataArray['email'] = $value_7;
        }
        if (array_key_exists('phone', get_object_vars($data))) {
            $value_8 = $data->phone;
            if (is_string($data->phone)) {
                $value_8 = $data->phone;
            } elseif (is_null($data->phone)) {
                $value_8 = $data->phone;
            }
            $dataArray['phone'] = $value_8;
        }
        if (null !== ($data->generalSettings ?? null)) {
            $normalized = $this->normalizer->normalize($data->generalSettings, 'json', $nestedContext);
            $dataArray['general_settings'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('additionalInfo', get_object_vars($data))) {
            $normalized_1 = $data->additionalInfo === null ? null : $this->normalizer->normalize($data->additionalInfo, 'json', $nestedContext);
            $dataArray['additional_info'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('shipmentEstimates', get_object_vars($data))) {
            $values = null;
            if (null !== $data->shipmentEstimates) {
                $values = [];
                foreach ($data->shipmentEstimates as $value_9) {
                    $normalized_2 = $value_9 === null ? null : $this->normalizer->normalize($value_9, 'json', $ownValidationContext);
                    $values[] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_2) : $normalized_2;
                }
            }
            $dataArray['shipment_estimates'] = $values;
        }
        if (null !== ($data->created ?? null)) {
            $dataArray['created'] = $data->created;
        }
        if (null !== ($data->modified ?? null)) {
            $dataArray['modified'] = $data->modified;
        }
        if (array_key_exists('carrierReferences', get_object_vars($data))) {
            $values_1 = null;
            if (null !== $data->carrierReferences) {
                $values_1 = [];
                foreach ($data->carrierReferences as $value_10) {
                    $normalized_3 = $value_10 === null ? null : $this->normalizer->normalize($value_10, 'json', $ownValidationContext);
                    $values_1[] = \is_iterable($normalized_3) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_3) : $normalized_3;
                }
            }
            $dataArray['carrier_references'] = $values_1;
        }
        if (array_key_exists('contact', get_object_vars($data))) {
            $value_11 = $data->contact;
            if (is_object($data->contact)) {
                $normalized_4 = $this->normalizer->normalize($data->contact, 'json', $ownValidationContext);
                $value_11 = \is_iterable($normalized_4) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_null($data->contact)) {
                $value_11 = $data->contact;
            }
            $dataArray['contact'] = $value_11;
        }
        if (null !== ($data->shops ?? null)) {
            $values_2 = [];
            foreach ($data->shops as $value_12) {
                $normalized_5 = $value_12 === null ? null : $this->normalizer->normalize($value_12, 'json', $nestedContext);
                $values_2[] = \is_iterable($normalized_5) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['shops'] = $values_2;
        }
        if (array_key_exists('users', get_object_vars($data))) {
            $values_3 = null;
            if (null !== $data->users) {
                $values_3 = [];
                foreach ($data->users as $value_13) {
                    $normalized_6 = $value_13 === null ? null : $this->normalizer->normalize($value_13, 'json', $nestedContext);
                    $values_3[] = \is_iterable($normalized_6) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_6) : $normalized_6;
                }
            }
            $dataArray['users'] = $values_3;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_14) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_14;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsAccountConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsAccountConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsAccount::class => false];
    }
}