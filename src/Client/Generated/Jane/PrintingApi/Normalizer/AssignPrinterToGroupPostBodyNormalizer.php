<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AssignPrinterToGroupPostBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('printerGroupId', $data)) {
            $object->printerGroupId = $data['printerGroupId'];
            unset($data['printerGroupId']);
        }
        if (\array_key_exists('printerId', $data)) {
            $object->printerId = $data['printerId'];
            unset($data['printerId']);
        }
        if (\array_key_exists('format', $data)) {
            $object->format = is_string($data['format']) ? \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBodyFormat::tryFrom($data['format']) ?? $data['format'] : $data['format'];
            unset($data['format']);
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
        if (null !== ($data->printerGroupId ?? null)) {
            $dataArray['printerGroupId'] = $data->printerGroupId;
        }
        if (null !== ($data->printerId ?? null)) {
            $dataArray['printerId'] = $data->printerId;
        }
        if (null !== ($data->format ?? null)) {
            $dataArray['format'] = $data->format instanceof \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBodyFormat ? $data->format->value : $data->format;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Validator\AssignPrinterToGroupPostBodyConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Validator\AssignPrinterToGroupPostBodyConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody::class => false];
    }
}