<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class OrderShipmentsCommandNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipmentsCommand::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipmentsCommand::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipmentsCommand();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('commandId', $data)) {
            $object->commandId = $data['commandId'];
            unset($data['commandId']);
        }
        if (\array_key_exists('connectionId', $data)) {
            $object->connectionId = $data['connectionId'];
            unset($data['connectionId']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = $data['type'];
            unset($data['type']);
        }
        if (\array_key_exists('order', $data)) {
            $object->order = $this->denormalizer->denormalize($data['order'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipmentsOrder::class, 'json', $context);
            unset($data['order']);
        }
        if (\array_key_exists('shipment', $data)) {
            $object->shipment = $this->denormalizer->denormalize($data['shipment'], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipmentsShipment::class, 'json', $context);
            unset($data['shipment']);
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
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (null !== ($data->commandId ?? null)) {
            $dataArray['commandId'] = $data->commandId;
        }
        if (null !== ($data->connectionId ?? null)) {
            $dataArray['connectionId'] = $data->connectionId;
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        if (null !== ($data->order ?? null)) {
            $normalized = $this->normalizer->normalize($data->order, 'json', $ownValidationContext);
            $dataArray['order'] = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->shipment ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->shipment, 'json', $ownValidationContext);
            $dataArray['shipment'] = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\OrderShipmentsCommandConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\OrderShipmentsCommandConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\OrderShipmentsCommand::class => false];
    }
}