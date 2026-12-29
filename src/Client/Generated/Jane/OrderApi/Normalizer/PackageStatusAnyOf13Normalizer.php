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
class PackageStatusAnyOf13Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('group', $data)) {
            $object->group = is_string($data['group']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13Group::tryFrom($data['group']) ?? $data['group'] : $data['group'];
            unset($data['group']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = is_string($data['name']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13Name::tryFrom($data['name']) ?? $data['name'] : $data['name'];
            unset($data['name']);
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
        if (null !== ($data->group ?? null)) {
            $dataArray['group'] = $data->group instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13Group ? $data->group->value : $data->group;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13Name ? $data->name->value : $data->name;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\PackageStatusAnyOf13Constraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\PackageStatusAnyOf13Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13::class => false];
    }
}