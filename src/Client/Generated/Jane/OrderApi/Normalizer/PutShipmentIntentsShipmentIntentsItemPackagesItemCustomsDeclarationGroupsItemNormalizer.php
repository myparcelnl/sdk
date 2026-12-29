<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('description', $data)) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        if (\array_key_exists('hsCode', $data)) {
            $object->hsCode = $data['hsCode'];
            unset($data['hsCode']);
        }
        if (\array_key_exists('numberOfItems', $data)) {
            $object->numberOfItems = $data['numberOfItems'];
            unset($data['numberOfItems']);
        }
        if (\array_key_exists('totalValue', $data)) {
            $object->totalValue = $this->denormalizer->denormalize($data['totalValue'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Money::class, 'json', $context);
            unset($data['totalValue']);
        }
        if (\array_key_exists('totalWeight', $data)) {
            $object->totalWeight = $this->denormalizer->denormalize($data['totalWeight'], \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeight::class, 'json', $context);
            unset($data['totalWeight']);
        }
        if (\array_key_exists('countryCodeOfOrigin', $data)) {
            $object->countryCodeOfOrigin = $data['countryCodeOfOrigin'];
            unset($data['countryCodeOfOrigin']);
        }
        if (\array_key_exists('externalProductReference', $data)) {
            $object->externalProductReference = $data['externalProductReference'];
            unset($data['externalProductReference']);
        }
        if (\array_key_exists('taricDocumentCode', $data)) {
            $object->taricDocumentCode = $data['taricDocumentCode'];
            unset($data['taricDocumentCode']);
        }
        if (\array_key_exists('ddsReferenceNumbers', $data)) {
            $values = [];
            foreach ($data['ddsReferenceNumbers'] as $value) {
                $values[] = $value;
            }
            $object->ddsReferenceNumbers = $values;
            unset($data['ddsReferenceNumbers']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('description', get_object_vars($data))) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('hsCode', get_object_vars($data))) {
            $dataArray['hsCode'] = $data->hsCode;
        }
        if (array_key_exists('numberOfItems', get_object_vars($data))) {
            $dataArray['numberOfItems'] = $data->numberOfItems;
        }
        if (array_key_exists('totalValue', get_object_vars($data))) {
            $normalized = $data->totalValue === null ? null : $this->normalizer->normalize($data->totalValue, 'json', $ownValidationContext);
            $dataArray['totalValue'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('totalWeight', get_object_vars($data))) {
            $normalized_1 = $data->totalWeight === null ? null : $this->normalizer->normalize($data->totalWeight, 'json', $ownValidationContext);
            $dataArray['totalWeight'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('countryCodeOfOrigin', get_object_vars($data))) {
            $dataArray['countryCodeOfOrigin'] = $data->countryCodeOfOrigin;
        }
        if (array_key_exists('externalProductReference', get_object_vars($data))) {
            $dataArray['externalProductReference'] = $data->externalProductReference;
        }
        if (array_key_exists('taricDocumentCode', get_object_vars($data))) {
            $dataArray['taricDocumentCode'] = $data->taricDocumentCode;
        }
        if (array_key_exists('ddsReferenceNumbers', get_object_vars($data))) {
            $values = null;
            if (null !== $data->ddsReferenceNumbers) {
                $values = [];
                foreach ($data->ddsReferenceNumbers as $value) {
                    $values[] = $value;
                }
            }
            $dataArray['ddsReferenceNumbers'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem::class => false];
    }
}