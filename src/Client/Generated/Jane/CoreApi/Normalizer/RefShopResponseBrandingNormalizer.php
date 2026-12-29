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
class RefShopResponseBrandingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBranding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBranding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBranding();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBranding::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('use_consumer_portal', $data) && \is_int($data['use_consumer_portal'])) {
            $data['use_consumer_portal'] = (bool) $data['use_consumer_portal'];
        }
        if (\array_key_exists('enable_track_trace', $data) && \is_int($data['enable_track_trace'])) {
            $data['enable_track_trace'] = (bool) $data['enable_track_trace'];
        }
        if (\array_key_exists('enable_returns', $data) && \is_int($data['enable_returns'])) {
            $data['enable_returns'] = (bool) $data['enable_returns'];
        }
        if (\array_key_exists('allow_creating_related_returns', $data) && \is_int($data['allow_creating_related_returns'])) {
            $data['allow_creating_related_returns'] = (bool) $data['allow_creating_related_returns'];
        }
        if (\array_key_exists('related_returns_use_return_contributions', $data) && \is_int($data['related_returns_use_return_contributions'])) {
            $data['related_returns_use_return_contributions'] = (bool) $data['related_returns_use_return_contributions'];
        }
        if (\array_key_exists('related_returns_use_shop_shipment_options', $data) && \is_int($data['related_returns_use_shop_shipment_options'])) {
            $data['related_returns_use_shop_shipment_options'] = (bool) $data['related_returns_use_shop_shipment_options'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('shop_id', $data)) {
            $object->shopId = $data['shop_id'];
            unset($data['shop_id']);
        }
        if (\array_key_exists('accent_color', $data) && $data['accent_color'] !== null) {
            $value = $data['accent_color'];
            if (is_string($data['accent_color'])) {
                $value = $data['accent_color'];
            } elseif (is_null($data['accent_color'])) {
                $value = $data['accent_color'];
            }
            $object->accentColor = $value;
            unset($data['accent_color']);
        }
        elseif (\array_key_exists('accent_color', $data)) {
            $object->accentColor = null;
            unset($data['accent_color']);
        }
        if (\array_key_exists('subdomain', $data) && $data['subdomain'] !== null) {
            $value_1 = $data['subdomain'];
            if (is_string($data['subdomain'])) {
                $value_1 = $data['subdomain'];
            } elseif (is_null($data['subdomain'])) {
                $value_1 = $data['subdomain'];
            }
            $object->subdomain = $value_1;
            unset($data['subdomain']);
        }
        elseif (\array_key_exists('subdomain', $data)) {
            $object->subdomain = null;
            unset($data['subdomain']);
        }
        if (\array_key_exists('use_consumer_portal', $data)) {
            $object->useConsumerPortal = $data['use_consumer_portal'];
            unset($data['use_consumer_portal']);
        }
        if (\array_key_exists('enable_track_trace', $data)) {
            $object->enableTrackTrace = $data['enable_track_trace'];
            unset($data['enable_track_trace']);
        }
        if (\array_key_exists('enable_returns', $data)) {
            $object->enableReturns = $data['enable_returns'];
            unset($data['enable_returns']);
        }
        if (\array_key_exists('allow_creating_related_returns', $data)) {
            $object->allowCreatingRelatedReturns = $data['allow_creating_related_returns'];
            unset($data['allow_creating_related_returns']);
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
        if (\array_key_exists('banner', $data) && $data['banner'] !== null) {
            $value_2 = $data['banner'];
            if (is_string($data['banner'])) {
                $value_2 = $data['banner'];
            } elseif (is_null($data['banner'])) {
                $value_2 = $data['banner'];
            }
            $object->banner = $value_2;
            unset($data['banner']);
        }
        elseif (\array_key_exists('banner', $data)) {
            $object->banner = null;
            unset($data['banner']);
        }
        if (\array_key_exists('logo', $data) && $data['logo'] !== null) {
            $value_3 = $data['logo'];
            if (is_string($data['logo'])) {
                $value_3 = $data['logo'];
            } elseif (is_null($data['logo'])) {
                $value_3 = $data['logo'];
            }
            $object->logo = $value_3;
            unset($data['logo']);
        }
        elseif (\array_key_exists('logo', $data)) {
            $object->logo = null;
            unset($data['logo']);
        }
        if (\array_key_exists('label_logo', $data) && $data['label_logo'] !== null) {
            $value_4 = $data['label_logo'];
            if (is_string($data['label_logo'])) {
                $value_4 = $data['label_logo'];
            } elseif (is_null($data['label_logo'])) {
                $value_4 = $data['label_logo'];
            }
            $object->labelLogo = $value_4;
            unset($data['label_logo']);
        }
        elseif (\array_key_exists('label_logo', $data)) {
            $object->labelLogo = null;
            unset($data['label_logo']);
        }
        if (\array_key_exists('created', $data)) {
            $object->created = $data['created'];
            unset($data['created']);
        }
        if (\array_key_exists('modified', $data)) {
            $object->modified = $data['modified'];
            unset($data['modified']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('id', get_object_vars($data))) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('shopId', get_object_vars($data))) {
            $dataArray['shop_id'] = $data->shopId;
        }
        if (array_key_exists('accentColor', get_object_vars($data))) {
            $value = $data->accentColor;
            if (is_string($data->accentColor)) {
                $value = $data->accentColor;
            } elseif (is_null($data->accentColor)) {
                $value = $data->accentColor;
            }
            $dataArray['accent_color'] = $value;
        }
        if (array_key_exists('subdomain', get_object_vars($data))) {
            $value_1 = $data->subdomain;
            if (is_string($data->subdomain)) {
                $value_1 = $data->subdomain;
            } elseif (is_null($data->subdomain)) {
                $value_1 = $data->subdomain;
            }
            $dataArray['subdomain'] = $value_1;
        }
        if (array_key_exists('useConsumerPortal', get_object_vars($data))) {
            $dataArray['use_consumer_portal'] = $data->useConsumerPortal;
        }
        if (array_key_exists('enableTrackTrace', get_object_vars($data))) {
            $dataArray['enable_track_trace'] = $data->enableTrackTrace;
        }
        if (array_key_exists('enableReturns', get_object_vars($data))) {
            $dataArray['enable_returns'] = $data->enableReturns;
        }
        if (array_key_exists('allowCreatingRelatedReturns', get_object_vars($data))) {
            $dataArray['allow_creating_related_returns'] = $data->allowCreatingRelatedReturns;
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
        if (array_key_exists('banner', get_object_vars($data))) {
            $value_2 = $data->banner;
            if (is_string($data->banner)) {
                $value_2 = $data->banner;
            } elseif (is_null($data->banner)) {
                $value_2 = $data->banner;
            }
            $dataArray['banner'] = $value_2;
        }
        if (array_key_exists('logo', get_object_vars($data))) {
            $value_3 = $data->logo;
            if (is_string($data->logo)) {
                $value_3 = $data->logo;
            } elseif (is_null($data->logo)) {
                $value_3 = $data->logo;
            }
            $dataArray['logo'] = $value_3;
        }
        if (array_key_exists('labelLogo', get_object_vars($data))) {
            $value_4 = $data->labelLogo;
            if (is_string($data->labelLogo)) {
                $value_4 = $data->labelLogo;
            } elseif (is_null($data->labelLogo)) {
                $value_4 = $data->labelLogo;
            }
            $dataArray['label_logo'] = $value_4;
        }
        if (array_key_exists('created', get_object_vars($data))) {
            $dataArray['created'] = $data->created;
        }
        if (array_key_exists('modified', get_object_vars($data))) {
            $dataArray['modified'] = $data->modified;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseBrandingConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Validator\RefShopResponseBrandingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefShopResponseBranding::class => false];
    }
}