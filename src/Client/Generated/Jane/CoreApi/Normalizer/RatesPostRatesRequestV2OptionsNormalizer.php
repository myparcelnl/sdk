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
class RatesPostRatesRequestV2OptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2Options::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2Options::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2Options();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2Options::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('additionalInsurance', $data)) {
            $object->additionalInsurance = $data['additionalInsurance'];
        }
        if (\array_key_exists('deliverAtPostalPoint', $data)) {
            $object->deliverAtPostalPoint = $data['deliverAtPostalPoint'];
        }
        if (\array_key_exists('freshFood', $data)) {
            $object->freshFood = $data['freshFood'];
        }
        if (\array_key_exists('frozen', $data)) {
            $object->frozen = $data['frozen'];
        }
        if (\array_key_exists('hideSender', $data)) {
            $object->hideSender = $data['hideSender'];
        }
        if (\array_key_exists('insurance', $data)) {
            $value = $data['insurance'];
            if ((is_array($data['insurance']) and \array_key_exists('insuredAmount', $data['insurance'])) && ([] !== \array_intersect_key($data['insurance'], ['insuredAmount' => true]) && [] === \array_intersect_key($data['insurance'], ['currency' => true, 'amount' => true]))) {
                $value = $this->denormalizer->denormalize($data['insurance'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2OptionsInsuranceOneOf0::class, 'json', $context);
            } elseif ((is_array($data['insurance']) and (\array_key_exists('currency', $data['insurance']) and ($data['insurance']['currency'] == '' or $data['insurance']['currency'] == 'EUR')) and \array_key_exists('amount', $data['insurance'])) && ([] !== \array_intersect_key($data['insurance'], ['currency' => true, 'amount' => true]) && [] === \array_intersect_key($data['insurance'], ['insuredAmount' => true]))) {
                $value = $this->denormalizer->denormalize($data['insurance'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesMoney::class, 'json', $context);
            }
            $object->insurance = $value;
        }
        if (\array_key_exists('noTracking', $data)) {
            $object->noTracking = $data['noTracking'];
        }
        if (\array_key_exists('oversizedPackage', $data)) {
            $object->oversizedPackage = $data['oversizedPackage'];
        }
        if (\array_key_exists('priorityDelivery', $data)) {
            $object->priorityDelivery = $data['priorityDelivery'];
        }
        if (\array_key_exists('recipientOnlyDelivery', $data)) {
            $object->recipientOnlyDelivery = $data['recipientOnlyDelivery'];
        }
        if (\array_key_exists('returnOnFirstFailedDelivery', $data)) {
            $object->returnOnFirstFailedDelivery = $data['returnOnFirstFailedDelivery'];
        }
        if (\array_key_exists('requiresAgeVerification', $data)) {
            $object->requiresAgeVerification = $data['requiresAgeVerification'];
        }
        if (\array_key_exists('requiresCashOnDelivery', $data)) {
            $object->requiresCashOnDelivery = $this->denormalizer->denormalize($data['requiresCashOnDelivery'], \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2OptionsRequiresCashOnDelivery::class, 'json', $context);
        }
        if (\array_key_exists('requiresReceiptCode', $data)) {
            $object->requiresReceiptCode = $data['requiresReceiptCode'];
        }
        if (\array_key_exists('requiresSignature', $data)) {
            $object->requiresSignature = $data['requiresSignature'];
        }
        if (\array_key_exists('sameDayDelivery', $data)) {
            $object->sameDayDelivery = $data['sameDayDelivery'];
        }
        if (\array_key_exists('saturdayDelivery', $data)) {
            $object->saturdayDelivery = $data['saturdayDelivery'];
        }
        if (\array_key_exists('scheduledCollection', $data)) {
            $object->scheduledCollection = $data['scheduledCollection'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('additionalInsurance', get_object_vars($data)) && null !== ($data->additionalInsurance ?? null)) {
            $dataArray['additionalInsurance'] = $data->additionalInsurance;
        }
        if (array_key_exists('deliverAtPostalPoint', get_object_vars($data)) && null !== ($data->deliverAtPostalPoint ?? null)) {
            $dataArray['deliverAtPostalPoint'] = $data->deliverAtPostalPoint;
        }
        if (array_key_exists('freshFood', get_object_vars($data)) && null !== ($data->freshFood ?? null)) {
            $dataArray['freshFood'] = $data->freshFood;
        }
        if (array_key_exists('frozen', get_object_vars($data)) && null !== ($data->frozen ?? null)) {
            $dataArray['frozen'] = $data->frozen;
        }
        if (array_key_exists('hideSender', get_object_vars($data)) && null !== ($data->hideSender ?? null)) {
            $dataArray['hideSender'] = $data->hideSender;
        }
        if (array_key_exists('insurance', get_object_vars($data)) && null !== ($data->insurance ?? null)) {
            $value = $data->insurance;
            if (is_object($data->insurance)) {
                $normalized = $this->normalizer->normalize($data->insurance, 'json', $ownValidationContext);
                $value = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->insurance)) {
                $normalized_1 = $this->normalizer->normalize($data->insurance, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['insurance'] = $value;
        }
        if (array_key_exists('noTracking', get_object_vars($data)) && null !== ($data->noTracking ?? null)) {
            $dataArray['noTracking'] = $data->noTracking;
        }
        if (array_key_exists('oversizedPackage', get_object_vars($data)) && null !== ($data->oversizedPackage ?? null)) {
            $dataArray['oversizedPackage'] = $data->oversizedPackage;
        }
        if (array_key_exists('priorityDelivery', get_object_vars($data)) && null !== ($data->priorityDelivery ?? null)) {
            $dataArray['priorityDelivery'] = $data->priorityDelivery;
        }
        if (array_key_exists('recipientOnlyDelivery', get_object_vars($data)) && null !== ($data->recipientOnlyDelivery ?? null)) {
            $dataArray['recipientOnlyDelivery'] = $data->recipientOnlyDelivery;
        }
        if (array_key_exists('returnOnFirstFailedDelivery', get_object_vars($data)) && null !== ($data->returnOnFirstFailedDelivery ?? null)) {
            $dataArray['returnOnFirstFailedDelivery'] = $data->returnOnFirstFailedDelivery;
        }
        if (array_key_exists('requiresAgeVerification', get_object_vars($data)) && null !== ($data->requiresAgeVerification ?? null)) {
            $dataArray['requiresAgeVerification'] = $data->requiresAgeVerification;
        }
        if (array_key_exists('requiresCashOnDelivery', get_object_vars($data))) {
            $normalized_2 = $data->requiresCashOnDelivery === null ? null : $this->normalizer->normalize($data->requiresCashOnDelivery, 'json', $ownValidationContext);
            $dataArray['requiresCashOnDelivery'] = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('requiresReceiptCode', get_object_vars($data)) && null !== ($data->requiresReceiptCode ?? null)) {
            $dataArray['requiresReceiptCode'] = $data->requiresReceiptCode;
        }
        if (array_key_exists('requiresSignature', get_object_vars($data)) && null !== ($data->requiresSignature ?? null)) {
            $dataArray['requiresSignature'] = $data->requiresSignature;
        }
        if (array_key_exists('sameDayDelivery', get_object_vars($data)) && null !== ($data->sameDayDelivery ?? null)) {
            $dataArray['sameDayDelivery'] = $data->sameDayDelivery;
        }
        if (array_key_exists('saturdayDelivery', get_object_vars($data)) && null !== ($data->saturdayDelivery ?? null)) {
            $dataArray['saturdayDelivery'] = $data->saturdayDelivery;
        }
        if (array_key_exists('scheduledCollection', get_object_vars($data)) && null !== ($data->scheduledCollection ?? null)) {
            $dataArray['scheduledCollection'] = $data->scheduledCollection;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RatesPostRatesRequestV2OptionsConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RatesPostRatesRequestV2OptionsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RatesPostRatesRequestV2Options::class => false];
    }
}