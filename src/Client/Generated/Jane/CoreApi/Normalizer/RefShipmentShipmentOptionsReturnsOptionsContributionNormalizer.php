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
class RefShipmentShipmentOptionsReturnsOptionsContributionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentShipmentOptionsReturnsOptionsContribution::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentShipmentOptionsReturnsOptionsContribution::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentShipmentOptionsReturnsOptionsContribution();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('amount', $data)) {
            $value = $data['amount'];
            if (is_int($data['amount'])) {
                $value = $data['amount'];
            } elseif (is_string($data['amount'])) {
                $value = $data['amount'];
            }
            $object->amount = $value;
            unset($data['amount']);
        }
        if (\array_key_exists('currency', $data)) {
            $object->currency = is_string($data['currency']) ? \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesMoneyCurrency::tryFrom($data['currency']) ?? $data['currency'] : $data['currency'];
            unset($data['currency']);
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
        if (null !== ($data->amount ?? null)) {
            $value = $data->amount;
            if (is_int($data->amount)) {
                $value = $data->amount;
            } elseif (is_string($data->amount)) {
                $value = $data->amount;
            }
            $dataArray['amount'] = $value;
        }
        if (null !== ($data->currency ?? null)) {
            $dataArray['currency'] = $data->currency instanceof \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesMoneyCurrency ? $data->currency->value : $data->currency;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShipmentShipmentOptionsReturnsOptionsContributionConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShipmentShipmentOptionsReturnsOptionsContributionConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShipmentShipmentOptionsReturnsOptionsContribution::class => false];
    }
}