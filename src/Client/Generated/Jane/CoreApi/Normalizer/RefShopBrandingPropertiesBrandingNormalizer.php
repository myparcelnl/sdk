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
class RefShopBrandingPropertiesBrandingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopBrandingPropertiesBranding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopBrandingPropertiesBranding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopBrandingPropertiesBranding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('allow_creating_related_returns', $data) && \is_int($data['allow_creating_related_returns'])) {
            $data['allow_creating_related_returns'] = (bool) $data['allow_creating_related_returns'];
        }
        if (\array_key_exists('enable_returns', $data) && \is_int($data['enable_returns'])) {
            $data['enable_returns'] = (bool) $data['enable_returns'];
        }
        if (\array_key_exists('enable_track_trace', $data) && \is_int($data['enable_track_trace'])) {
            $data['enable_track_trace'] = (bool) $data['enable_track_trace'];
        }
        if (\array_key_exists('related_returns_use_return_contributions', $data) && \is_int($data['related_returns_use_return_contributions'])) {
            $data['related_returns_use_return_contributions'] = (bool) $data['related_returns_use_return_contributions'];
        }
        if (\array_key_exists('related_returns_use_shop_shipment_options', $data) && \is_int($data['related_returns_use_shop_shipment_options'])) {
            $data['related_returns_use_shop_shipment_options'] = (bool) $data['related_returns_use_shop_shipment_options'];
        }
        if (\array_key_exists('use_consumer_portal', $data) && \is_int($data['use_consumer_portal'])) {
            $data['use_consumer_portal'] = (bool) $data['use_consumer_portal'];
        }
        if (\array_key_exists('accent_color', $data)) {
            $object->accentColor = $data['accent_color'];
            unset($data['accent_color']);
        }
        if (\array_key_exists('allow_creating_related_returns', $data)) {
            $object->allowCreatingRelatedReturns = $data['allow_creating_related_returns'];
            unset($data['allow_creating_related_returns']);
        }
        if (\array_key_exists('enable_returns', $data)) {
            $object->enableReturns = $data['enable_returns'];
            unset($data['enable_returns']);
        }
        if (\array_key_exists('enable_track_trace', $data)) {
            $object->enableTrackTrace = $data['enable_track_trace'];
            unset($data['enable_track_trace']);
        }
        if (\array_key_exists('related_returns_allowed_period', $data)) {
            $object->relatedReturnsAllowedPeriod = $data['related_returns_allowed_period'];
            unset($data['related_returns_allowed_period']);
        }
        if (\array_key_exists('related_returns_use_return_contributions', $data)) {
            $object->relatedReturnsUseReturnContributions = $data['related_returns_use_return_contributions'];
            unset($data['related_returns_use_return_contributions']);
        }
        if (\array_key_exists('related_returns_use_shop_shipment_options', $data)) {
            $object->relatedReturnsUseShopShipmentOptions = $data['related_returns_use_shop_shipment_options'];
            unset($data['related_returns_use_shop_shipment_options']);
        }
        if (\array_key_exists('subdomain', $data)) {
            $object->subdomain = $data['subdomain'];
            unset($data['subdomain']);
        }
        if (\array_key_exists('use_consumer_portal', $data)) {
            $object->useConsumerPortal = $data['use_consumer_portal'];
            unset($data['use_consumer_portal']);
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
        if (null !== ($data->accentColor ?? null)) {
            $dataArray['accent_color'] = $data->accentColor;
        }
        if (array_key_exists('allowCreatingRelatedReturns', get_object_vars($data))) {
            $dataArray['allow_creating_related_returns'] = $data->allowCreatingRelatedReturns;
        }
        if (null !== ($data->enableReturns ?? null)) {
            $dataArray['enable_returns'] = $data->enableReturns;
        }
        if (null !== ($data->enableTrackTrace ?? null)) {
            $dataArray['enable_track_trace'] = $data->enableTrackTrace;
        }
        if (array_key_exists('relatedReturnsAllowedPeriod', get_object_vars($data))) {
            $dataArray['related_returns_allowed_period'] = $data->relatedReturnsAllowedPeriod;
        }
        if (array_key_exists('relatedReturnsUseReturnContributions', get_object_vars($data))) {
            $dataArray['related_returns_use_return_contributions'] = $data->relatedReturnsUseReturnContributions;
        }
        if (array_key_exists('relatedReturnsUseShopShipmentOptions', get_object_vars($data))) {
            $dataArray['related_returns_use_shop_shipment_options'] = $data->relatedReturnsUseShopShipmentOptions;
        }
        if (null !== ($data->subdomain ?? null)) {
            $dataArray['subdomain'] = $data->subdomain;
        }
        if (array_key_exists('useConsumerPortal', get_object_vars($data))) {
            $dataArray['use_consumer_portal'] = $data->useConsumerPortal;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopBrandingPropertiesBrandingConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopBrandingPropertiesBrandingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopBrandingPropertiesBranding::class => false];
    }
}