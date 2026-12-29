<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AddressInternationalNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('latitude', $data) && \is_int($data['latitude'])) {
            $data['latitude'] = (float) $data['latitude'];
        }
        if (\array_key_exists('longitude', $data) && \is_int($data['longitude'])) {
            $data['longitude'] = (float) $data['longitude'];
        }
        if (\array_key_exists('postOfficeBox', $data) && \is_int($data['postOfficeBox'])) {
            $data['postOfficeBox'] = (bool) $data['postOfficeBox'];
        }
        if (\array_key_exists('city', $data)) {
            $object->city = $data['city'];
            unset($data['city']);
        }
        if (\array_key_exists('postOfficeBox', $data)) {
            $object->postOfficeBox = $data['postOfficeBox'];
            unset($data['postOfficeBox']);
        }
        if (\array_key_exists('street', $data)) {
            $object->street = $data['street'];
            unset($data['street']);
        }
        if (\array_key_exists('houseNumber', $data)) {
            $object->houseNumber = $data['houseNumber'];
            unset($data['houseNumber']);
        }
        if (\array_key_exists('latitude', $data)) {
            $object->latitude = $data['latitude'];
            unset($data['latitude']);
        }
        if (\array_key_exists('longitude', $data)) {
            $object->longitude = $data['longitude'];
            unset($data['longitude']);
        }
        if (\array_key_exists('municipality', $data)) {
            $object->municipality = $data['municipality'];
            unset($data['municipality']);
        }
        if (\array_key_exists('countryCode', $data)) {
            $object->countryCode = is_string($data['countryCode']) ? \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternationalCountryCode::tryFrom($data['countryCode']) ?? $data['countryCode'] : $data['countryCode'];
            unset($data['countryCode']);
        }
        if (\array_key_exists('houseNumberSuffix', $data)) {
            $object->houseNumberSuffix = $data['houseNumberSuffix'];
            unset($data['houseNumberSuffix']);
        }
        if (\array_key_exists('postalCode', $data)) {
            $object->postalCode = $data['postalCode'];
            unset($data['postalCode']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->city ?? null)) {
            $dataArray['city'] = $data->city;
        }
        if (null !== ($data->postOfficeBox ?? null)) {
            $dataArray['postOfficeBox'] = $data->postOfficeBox;
        }
        if (null !== ($data->street ?? null)) {
            $dataArray['street'] = $data->street;
        }
        if (array_key_exists('houseNumber', get_object_vars($data))) {
            $dataArray['houseNumber'] = $data->houseNumber;
        }
        if (array_key_exists('latitude', get_object_vars($data))) {
            $dataArray['latitude'] = $data->latitude;
        }
        if (array_key_exists('longitude', get_object_vars($data))) {
            $dataArray['longitude'] = $data->longitude;
        }
        if (array_key_exists('municipality', get_object_vars($data))) {
            $dataArray['municipality'] = $data->municipality;
        }
        if (null !== ($data->countryCode ?? null)) {
            $dataArray['countryCode'] = $data->countryCode instanceof \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternationalCountryCode ? $data->countryCode->value : $data->countryCode;
        }
        if (array_key_exists('houseNumberSuffix', get_object_vars($data))) {
            $dataArray['houseNumberSuffix'] = $data->houseNumberSuffix;
        }
        if (array_key_exists('postalCode', get_object_vars($data))) {
            $dataArray['postalCode'] = $data->postalCode;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Validator\AddressInternationalConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Validator\AddressInternationalConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational::class => false];
    }
}