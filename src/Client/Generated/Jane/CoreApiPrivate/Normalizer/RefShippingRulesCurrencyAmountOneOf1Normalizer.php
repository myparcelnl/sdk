<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class RefShippingRulesCurrencyAmountOneOf1Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Model\RefShippingRulesCurrencyAmountOneOf1::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Model\RefShippingRulesCurrencyAmountOneOf1::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Model\RefShippingRulesCurrencyAmountOneOf1();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('amount', $data) && $data['amount'] !== null) {
            $value = $data['amount'];
            if (is_null($data['amount'])) {
                $value = $data['amount'];
            } elseif (is_int($data['amount'])) {
                $value = $data['amount'];
            }
            $object->amount = $value;
        }
        elseif (\array_key_exists('amount', $data)) {
            $object->amount = null;
        }
        if (\array_key_exists('currency', $data) && $data['currency'] !== null) {
            $value_1 = $data['currency'];
            if (is_null($data['currency'])) {
                $value_1 = $data['currency'];
            } elseif (is_string($data['currency'])) {
                $value_1 = $data['currency'];
            }
            $object->currency = $value_1;
        }
        elseif (\array_key_exists('currency', $data)) {
            $object->currency = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->amount ?? null)) {
            $value = $data->amount;
            if (is_null($data->amount)) {
                $value = $data->amount;
            } elseif (is_int($data->amount)) {
                $value = $data->amount;
            }
            $dataArray['amount'] = $value;
        }
        if (null !== ($data->currency ?? null)) {
            $value_1 = $data->currency;
            if (is_null($data->currency)) {
                $value_1 = $data->currency;
            } elseif (is_string($data->currency)) {
                $value_1 = $data->currency;
            }
            $dataArray['currency'] = $value_1;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Validator\RefShippingRulesCurrencyAmountOneOf1Constraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Validator\RefShippingRulesCurrencyAmountOneOf1Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApiPrivate\Model\RefShippingRulesCurrencyAmountOneOf1::class => false];
    }
}