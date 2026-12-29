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
class RefShopResponseGeneralSettingsUpsExpressSaverConsentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('given', $data) && $data['given'] !== null) {
            $value = $data['given'];
            if (is_bool($data['given'])) {
                $value = $data['given'];
            } elseif (is_null($data['given'])) {
                $value = $data['given'];
            }
            $object->given = $value;
            unset($data['given']);
        }
        elseif (\array_key_exists('given', $data)) {
            $object->given = null;
            unset($data['given']);
        }
        if (\array_key_exists('timestamp', $data) && $data['timestamp'] !== null) {
            $value_1 = $data['timestamp'];
            if (is_string($data['timestamp'])) {
                $value_1 = $data['timestamp'];
            } elseif (is_null($data['timestamp'])) {
                $value_1 = $data['timestamp'];
            }
            $object->timestamp = $value_1;
            unset($data['timestamp']);
        }
        elseif (\array_key_exists('timestamp', $data)) {
            $object->timestamp = null;
            unset($data['timestamp']);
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
        if (array_key_exists('given', get_object_vars($data))) {
            $value = $data->given;
            if (is_bool($data->given)) {
                $value = $data->given;
            } elseif (is_null($data->given)) {
                $value = $data->given;
            }
            $dataArray['given'] = $value;
        }
        if (array_key_exists('timestamp', get_object_vars($data))) {
            $value_1 = $data->timestamp;
            if (is_string($data->timestamp)) {
                $value_1 = $data->timestamp;
            } elseif (is_null($data->timestamp)) {
                $value_1 = $data->timestamp;
            }
            $dataArray['timestamp'] = $value_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseGeneralSettingsUpsExpressSaverConsentConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseGeneralSettingsUpsExpressSaverConsentConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseGeneralSettingsUpsExpressSaverConsent::class => false];
    }
}