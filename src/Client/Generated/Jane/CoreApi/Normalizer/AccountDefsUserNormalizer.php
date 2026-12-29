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
class AccountDefsUserNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsUser::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsUser::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsUser();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsUser::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('username', $data)) {
            $object->username = $data['username'];
            unset($data['username']);
        }
        if (\array_key_exists('all_shop_access', $data)) {
            $value = $data['all_shop_access'];
            if (is_bool($data['all_shop_access'])) {
                $value = $data['all_shop_access'];
            } elseif (is_int($data['all_shop_access'])) {
                $value = $data['all_shop_access'];
            }
            $object->allShopAccess = $value;
            unset($data['all_shop_access']);
        }
        if (\array_key_exists('created', $data)) {
            $object->created = $data['created'];
            unset($data['created']);
        }
        if (\array_key_exists('contact', $data) && $data['contact'] !== null) {
            $value_1 = $data['contact'];
            if (is_array($data['contact'])) {
                $value_1 = $this->denormalizer->denormalize($data['contact'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsContactResponse::class, 'json', $context);
            } elseif (is_null($data['contact'])) {
                $value_1 = $data['contact'];
            }
            $object->contact = $value_1;
            unset($data['contact']);
        }
        elseif (\array_key_exists('contact', $data)) {
            $object->contact = null;
            unset($data['contact']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('id', get_object_vars($data))) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('accountId', get_object_vars($data))) {
            $dataArray['account_id'] = $data->accountId;
        }
        if (array_key_exists('username', get_object_vars($data))) {
            $dataArray['username'] = $data->username;
        }
        if (array_key_exists('allShopAccess', get_object_vars($data)) && null !== ($data->allShopAccess ?? null)) {
            $value = $data->allShopAccess;
            if (is_bool($data->allShopAccess)) {
                $value = $data->allShopAccess;
            } elseif (is_int($data->allShopAccess)) {
                $value = $data->allShopAccess;
            }
            $dataArray['all_shop_access'] = $value;
        }
        if (array_key_exists('created', get_object_vars($data))) {
            $dataArray['created'] = $data->created;
        }
        if (array_key_exists('contact', get_object_vars($data))) {
            $value_1 = $data->contact;
            if (is_object($data->contact)) {
                $normalized = $this->normalizer->normalize($data->contact, 'json', $ownValidationContext);
                $value_1 = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->contact)) {
                $value_1 = $data->contact;
            }
            $dataArray['contact'] = $value_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsUserConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\AccountDefsUserConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsUser::class => false];
    }
}