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
class AddressesGetResponse200Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('results', $data)) {
            $values = [];
            foreach ($data['results'] as $value) {
                $value_1 = $value;
                if (is_array($value) and \array_key_exists('city', $value) and \array_key_exists('postOfficeBox', $value) and \array_key_exists('street', $value) and \array_key_exists('countryCode', $value) and \array_key_exists('postalCode', $value) and (isset($value['countryCode']) and $value['countryCode'] == 'BE')) {
                    $value_1 = $this->denormalizer->denormalize($value, \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressBelgium::class, 'json', $context);
                } elseif (is_array($value) and \array_key_exists('city', $value) and \array_key_exists('postOfficeBox', $value) and \array_key_exists('street', $value) and (\array_key_exists('countryCode', $value) and ($value['countryCode'] == 'AC' or $value['countryCode'] == 'AD' or $value['countryCode'] == 'AE' or $value['countryCode'] == 'AF' or $value['countryCode'] == 'AG' or $value['countryCode'] == 'AI' or $value['countryCode'] == 'AL' or $value['countryCode'] == 'AM' or $value['countryCode'] == 'AO' or $value['countryCode'] == 'AQ' or $value['countryCode'] == 'AR' or $value['countryCode'] == 'AS' or $value['countryCode'] == 'AT' or $value['countryCode'] == 'AU' or $value['countryCode'] == 'AW' or $value['countryCode'] == 'AX' or $value['countryCode'] == 'AZ' or $value['countryCode'] == 'BA' or $value['countryCode'] == 'BB' or $value['countryCode'] == 'BD' or $value['countryCode'] == 'BF' or $value['countryCode'] == 'BG' or $value['countryCode'] == 'BH' or $value['countryCode'] == 'BI' or $value['countryCode'] == 'BJ' or $value['countryCode'] == 'BL' or $value['countryCode'] == 'BM' or $value['countryCode'] == 'BN' or $value['countryCode'] == 'BO' or $value['countryCode'] == 'BQ' or $value['countryCode'] == 'BR' or $value['countryCode'] == 'BS' or $value['countryCode'] == 'BT' or $value['countryCode'] == 'BV' or $value['countryCode'] == 'BW' or $value['countryCode'] == 'BY' or $value['countryCode'] == 'BZ' or $value['countryCode'] == 'CA' or $value['countryCode'] == 'CC' or $value['countryCode'] == 'CD' or $value['countryCode'] == 'CF' or $value['countryCode'] == 'CG' or $value['countryCode'] == 'CH' or $value['countryCode'] == 'CI' or $value['countryCode'] == 'CK' or $value['countryCode'] == 'CL' or $value['countryCode'] == 'CM' or $value['countryCode'] == 'CN' or $value['countryCode'] == 'CO' or $value['countryCode'] == 'CR' or $value['countryCode'] == 'CU' or $value['countryCode'] == 'CV' or $value['countryCode'] == 'CW' or $value['countryCode'] == 'CX' or $value['countryCode'] == 'CY' or $value['countryCode'] == 'CZ' or $value['countryCode'] == 'DE' or $value['countryCode'] == 'DG' or $value['countryCode'] == 'DJ' or $value['countryCode'] == 'DK' or $value['countryCode'] == 'DM' or $value['countryCode'] == 'DO' or $value['countryCode'] == 'DZ' or $value['countryCode'] == 'EA' or $value['countryCode'] == 'EC' or $value['countryCode'] == 'EE' or $value['countryCode'] == 'EG' or $value['countryCode'] == 'EH' or $value['countryCode'] == 'ER' or $value['countryCode'] == 'ES' or $value['countryCode'] == 'ET' or $value['countryCode'] == 'FI' or $value['countryCode'] == 'FJ' or $value['countryCode'] == 'FK' or $value['countryCode'] == 'FM' or $value['countryCode'] == 'FO' or $value['countryCode'] == 'FR' or $value['countryCode'] == 'GA' or $value['countryCode'] == 'GB' or $value['countryCode'] == 'GD' or $value['countryCode'] == 'GE' or $value['countryCode'] == 'GF' or $value['countryCode'] == 'GG' or $value['countryCode'] == 'GH' or $value['countryCode'] == 'GI' or $value['countryCode'] == 'GL' or $value['countryCode'] == 'GM' or $value['countryCode'] == 'GN' or $value['countryCode'] == 'GP' or $value['countryCode'] == 'GQ' or $value['countryCode'] == 'GR' or $value['countryCode'] == 'GS' or $value['countryCode'] == 'GT' or $value['countryCode'] == 'GU' or $value['countryCode'] == 'GW' or $value['countryCode'] == 'GY' or $value['countryCode'] == 'HK' or $value['countryCode'] == 'HM' or $value['countryCode'] == 'HN' or $value['countryCode'] == 'HR' or $value['countryCode'] == 'HT' or $value['countryCode'] == 'HU' or $value['countryCode'] == 'IC' or $value['countryCode'] == 'ID' or $value['countryCode'] == 'IE' or $value['countryCode'] == 'IL' or $value['countryCode'] == 'IM' or $value['countryCode'] == 'IN' or $value['countryCode'] == 'IO' or $value['countryCode'] == 'IQ' or $value['countryCode'] == 'IR' or $value['countryCode'] == 'IS' or $value['countryCode'] == 'IT' or $value['countryCode'] == 'JE' or $value['countryCode'] == 'JM' or $value['countryCode'] == 'JO' or $value['countryCode'] == 'JP' or $value['countryCode'] == 'KE' or $value['countryCode'] == 'KG' or $value['countryCode'] == 'KH' or $value['countryCode'] == 'KI' or $value['countryCode'] == 'KM' or $value['countryCode'] == 'KN' or $value['countryCode'] == 'KP' or $value['countryCode'] == 'KR' or $value['countryCode'] == 'KW' or $value['countryCode'] == 'KY' or $value['countryCode'] == 'KZ' or $value['countryCode'] == 'LA' or $value['countryCode'] == 'LB' or $value['countryCode'] == 'LC' or $value['countryCode'] == 'LI' or $value['countryCode'] == 'LK' or $value['countryCode'] == 'LR' or $value['countryCode'] == 'LS' or $value['countryCode'] == 'LT' or $value['countryCode'] == 'LU' or $value['countryCode'] == 'LV' or $value['countryCode'] == 'LY' or $value['countryCode'] == 'MA' or $value['countryCode'] == 'MC' or $value['countryCode'] == 'MD' or $value['countryCode'] == 'ME' or $value['countryCode'] == 'MF' or $value['countryCode'] == 'MG' or $value['countryCode'] == 'MH' or $value['countryCode'] == 'MK' or $value['countryCode'] == 'ML' or $value['countryCode'] == 'MM' or $value['countryCode'] == 'MN' or $value['countryCode'] == 'MO' or $value['countryCode'] == 'MP' or $value['countryCode'] == 'MQ' or $value['countryCode'] == 'MR' or $value['countryCode'] == 'MS' or $value['countryCode'] == 'MT' or $value['countryCode'] == 'MU' or $value['countryCode'] == 'MV' or $value['countryCode'] == 'MW' or $value['countryCode'] == 'MX' or $value['countryCode'] == 'MY' or $value['countryCode'] == 'MZ' or $value['countryCode'] == 'NA' or $value['countryCode'] == 'NC' or $value['countryCode'] == 'NE' or $value['countryCode'] == 'NF' or $value['countryCode'] == 'NG' or $value['countryCode'] == 'NI' or $value['countryCode'] == 'NO' or $value['countryCode'] == 'NP' or $value['countryCode'] == 'NR' or $value['countryCode'] == 'NU' or $value['countryCode'] == 'NZ' or $value['countryCode'] == 'OM' or $value['countryCode'] == 'PA' or $value['countryCode'] == 'PE' or $value['countryCode'] == 'PF' or $value['countryCode'] == 'PG' or $value['countryCode'] == 'PH' or $value['countryCode'] == 'PK' or $value['countryCode'] == 'PL' or $value['countryCode'] == 'PM' or $value['countryCode'] == 'PN' or $value['countryCode'] == 'PR' or $value['countryCode'] == 'PS' or $value['countryCode'] == 'PT' or $value['countryCode'] == 'PW' or $value['countryCode'] == 'PY' or $value['countryCode'] == 'QA' or $value['countryCode'] == 'RE' or $value['countryCode'] == 'RO' or $value['countryCode'] == 'RS' or $value['countryCode'] == 'RU' or $value['countryCode'] == 'RW' or $value['countryCode'] == 'SA' or $value['countryCode'] == 'SB' or $value['countryCode'] == 'SC' or $value['countryCode'] == 'SD' or $value['countryCode'] == 'SE' or $value['countryCode'] == 'SG' or $value['countryCode'] == 'SH' or $value['countryCode'] == 'SI' or $value['countryCode'] == 'SJ' or $value['countryCode'] == 'SK' or $value['countryCode'] == 'SL' or $value['countryCode'] == 'SM' or $value['countryCode'] == 'SN' or $value['countryCode'] == 'SO' or $value['countryCode'] == 'SR' or $value['countryCode'] == 'SS' or $value['countryCode'] == 'ST' or $value['countryCode'] == 'SV' or $value['countryCode'] == 'SX' or $value['countryCode'] == 'SY' or $value['countryCode'] == 'SZ' or $value['countryCode'] == 'TA' or $value['countryCode'] == 'TC' or $value['countryCode'] == 'TD' or $value['countryCode'] == 'TF' or $value['countryCode'] == 'TG' or $value['countryCode'] == 'TH' or $value['countryCode'] == 'TJ' or $value['countryCode'] == 'TK' or $value['countryCode'] == 'TL' or $value['countryCode'] == 'TM' or $value['countryCode'] == 'TN' or $value['countryCode'] == 'TO' or $value['countryCode'] == 'TR' or $value['countryCode'] == 'TT' or $value['countryCode'] == 'TV' or $value['countryCode'] == 'TW' or $value['countryCode'] == 'TZ' or $value['countryCode'] == 'UA' or $value['countryCode'] == 'UG' or $value['countryCode'] == 'UM' or $value['countryCode'] == 'US' or $value['countryCode'] == 'UY' or $value['countryCode'] == 'UZ' or $value['countryCode'] == 'VA' or $value['countryCode'] == 'VC' or $value['countryCode'] == 'VE' or $value['countryCode'] == 'VG' or $value['countryCode'] == 'VI' or $value['countryCode'] == 'VN' or $value['countryCode'] == 'VU' or $value['countryCode'] == 'WF' or $value['countryCode'] == 'WS' or $value['countryCode'] == 'XC' or $value['countryCode'] == 'XK' or $value['countryCode'] == 'XL' or $value['countryCode'] == 'XM' or $value['countryCode'] == 'YE' or $value['countryCode'] == 'YT' or $value['countryCode'] == 'ZA' or $value['countryCode'] == 'ZM' or $value['countryCode'] == 'ZW')) and (isset($value['countryCode']) and \in_array($value['countryCode'], ['AC', 'AD', 'AE', 'AF', 'AG', 'AI', 'AL', 'AM', 'AO', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AW', 'AX', 'AZ', 'BA', 'BB', 'BD', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BL', 'BM', 'BN', 'BO', 'BQ', 'BR', 'BS', 'BT', 'BV', 'BW', 'BY', 'BZ', 'CA', 'CC', 'CD', 'CF', 'CG', 'CH', 'CI', 'CK', 'CL', 'CM', 'CN', 'CO', 'CR', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DE', 'DG', 'DJ', 'DK', 'DM', 'DO', 'DZ', 'EA', 'EC', 'EE', 'EG', 'EH', 'ER', 'ES', 'ET', 'FI', 'FJ', 'FK', 'FM', 'FO', 'FR', 'GA', 'GB', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GL', 'GM', 'GN', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GW', 'GY', 'HK', 'HM', 'HN', 'HR', 'HT', 'HU', 'IC', 'ID', 'IE', 'IL', 'IM', 'IN', 'IO', 'IQ', 'IR', 'IS', 'IT', 'JE', 'JM', 'JO', 'JP', 'KE', 'KG', 'KH', 'KI', 'KM', 'KN', 'KP', 'KR', 'KW', 'KY', 'KZ', 'LA', 'LB', 'LC', 'LI', 'LK', 'LR', 'LS', 'LT', 'LU', 'LV', 'LY', 'MA', 'MC', 'MD', 'ME', 'MF', 'MG', 'MH', 'MK', 'ML', 'MM', 'MN', 'MO', 'MP', 'MQ', 'MR', 'MS', 'MT', 'MU', 'MV', 'MW', 'MX', 'MY', 'MZ', 'NA', 'NC', 'NE', 'NF', 'NG', 'NI', 'NO', 'NP', 'NR', 'NU', 'NZ', 'OM', 'PA', 'PE', 'PF', 'PG', 'PH', 'PK', 'PL', 'PM', 'PN', 'PR', 'PS', 'PT', 'PW', 'PY', 'QA', 'RE', 'RO', 'RS', 'RU', 'RW', 'SA', 'SB', 'SC', 'SD', 'SE', 'SG', 'SH', 'SI', 'SJ', 'SK', 'SL', 'SM', 'SN', 'SO', 'SR', 'SS', 'ST', 'SV', 'SX', 'SY', 'SZ', 'TA', 'TC', 'TD', 'TF', 'TG', 'TH', 'TJ', 'TK', 'TL', 'TM', 'TN', 'TO', 'TR', 'TT', 'TV', 'TW', 'TZ', 'UA', 'UG', 'UM', 'US', 'UY', 'UZ', 'VA', 'VC', 'VE', 'VG', 'VI', 'VN', 'VU', 'WF', 'WS', 'XC', 'XK', 'XL', 'XM', 'YE', 'YT', 'ZA', 'ZM', 'ZW']))) {
                    $value_1 = $this->denormalizer->denormalize($value, \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational::class, 'json', $context);
                } elseif (is_array($value) and \array_key_exists('city', $value) and \array_key_exists('postOfficeBox', $value) and \array_key_exists('street', $value) and \array_key_exists('countryCode', $value) and \array_key_exists('postalCode', $value) and (isset($value['countryCode']) and $value['countryCode'] == 'NL')) {
                    $value_1 = $this->denormalizer->denormalize($value, \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressNetherlands::class, 'json', $context);
                }
                $values[] = $value_1;
            }
            $object->results = $values;
            unset($data['results']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (null !== ($data->results ?? null)) {
            $values = [];
            foreach ($data->results as $value) {
                $value_1 = $value;
                if (is_object($value)) {
                    $normalized = $this->normalizer->normalize($value, 'json', $ownValidationContext);
                    $value_1 = \is_iterable($normalized) ? new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\JsonObject($normalized) : $normalized;
                } elseif (is_object($value)) {
                    $normalized_1 = $this->normalizer->normalize($value, 'json', $ownValidationContext);
                    $value_1 = \is_iterable($normalized_1) ? new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\JsonObject($normalized_1) : $normalized_1;
                } elseif (is_object($value)) {
                    $normalized_2 = $this->normalizer->normalize($value, 'json', $ownValidationContext);
                    $value_1 = \is_iterable($normalized_2) ? new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\JsonObject($normalized_2) : $normalized_2;
                }
                $values[] = $value_1;
            }
            $dataArray['results'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Validator\AddressesGetResponse200Constraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Validator\AddressesGetResponse200Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200::class => false];
    }
}