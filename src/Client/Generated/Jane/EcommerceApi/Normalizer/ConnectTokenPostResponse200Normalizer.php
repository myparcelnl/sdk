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
class ConnectTokenPostResponse200Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('accessToken', $data)) {
            $object->accessToken = $data['accessToken'];
            unset($data['accessToken']);
        }
        if (\array_key_exists('connectionId', $data)) {
            $object->connectionId = $data['connectionId'];
            unset($data['connectionId']);
        }
        if (\array_key_exists('tokenType', $data)) {
            $object->tokenType = is_string($data['tokenType']) ? \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200TokenType::tryFrom($data['tokenType']) ?? $data['tokenType'] : $data['tokenType'];
            unset($data['tokenType']);
        }
        if (\array_key_exists('expiresIn', $data)) {
            $object->expiresIn = $data['expiresIn'];
            unset($data['expiresIn']);
        }
        if (\array_key_exists('refreshExpiresIn', $data)) {
            $object->refreshExpiresIn = $data['refreshExpiresIn'];
            unset($data['refreshExpiresIn']);
        }
        if (\array_key_exists('scope', $data)) {
            $object->scope = $data['scope'];
            unset($data['scope']);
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
        if (null !== ($data->accessToken ?? null)) {
            $dataArray['accessToken'] = $data->accessToken;
        }
        if (null !== ($data->connectionId ?? null)) {
            $dataArray['connectionId'] = $data->connectionId;
        }
        if (null !== ($data->tokenType ?? null)) {
            $dataArray['tokenType'] = $data->tokenType instanceof \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200TokenType ? $data->tokenType->value : $data->tokenType;
        }
        if (null !== ($data->expiresIn ?? null)) {
            $dataArray['expiresIn'] = $data->expiresIn;
        }
        if (null !== ($data->refreshExpiresIn ?? null)) {
            $dataArray['refreshExpiresIn'] = $data->refreshExpiresIn;
        }
        if (null !== ($data->scope ?? null)) {
            $dataArray['scope'] = $data->scope;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\ConnectTokenPostResponse200Constraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\ConnectTokenPostResponse200Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200::class => false];
    }
}