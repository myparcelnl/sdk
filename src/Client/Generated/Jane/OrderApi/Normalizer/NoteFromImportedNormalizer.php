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
class NoteFromImportedNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = is_string($data['type']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImportedType::tryFrom($data['type']) ?? $data['type'] : $data['type'];
            unset($data['type']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('notedAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['notedAt']);
            if (false === $date) {
                if (is_string($data['notedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['notedAt'])) {
                    try {
                        $date = new \DateTime($data['notedAt']);
                    } catch (\Exception) {
                        throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\InvalidDateException($data['notedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\InvalidDateException($data['notedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->notedAt = $date;
            unset($data['notedAt']);
        }
        if (\array_key_exists('origin', $data)) {
            $object->origin = is_string($data['origin']) ? \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImportedOrigin::tryFrom($data['origin']) ?? $data['origin'] : $data['origin'];
            unset($data['origin']);
        }
        if (\array_key_exists('text', $data)) {
            $object->text = $data['text'];
            unset($data['text']);
        }
        if (\array_key_exists('author', $data)) {
            $object->author = $data['author'];
            unset($data['author']);
        }
        if (\array_key_exists('locale', $data)) {
            $value = $data['locale'];
            if (is_string($data['locale'])) {
                $value = $data['locale'];
            } elseif (is_string($data['locale'])) {
                $value = $data['locale'];
            }
            $object->locale = $value;
            unset($data['locale']);
        }
        if (\array_key_exists('updatedAt', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_1) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
            unset($data['updatedAt']);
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
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImportedType ? $data->type->value : $data->type;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->notedAt ?? null)) {
            $dataArray['notedAt'] = $data->notedAt->format('000000' === $data->notedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->origin ?? null)) {
            $dataArray['origin'] = $data->origin instanceof \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImportedOrigin ? $data->origin->value : $data->origin;
        }
        if (null !== ($data->text ?? null)) {
            $dataArray['text'] = $data->text;
        }
        if (array_key_exists('author', get_object_vars($data))) {
            $dataArray['author'] = $data->author;
        }
        if (array_key_exists('locale', get_object_vars($data)) && null !== ($data->locale ?? null)) {
            $value = $data->locale;
            if (is_string($data->locale)) {
                $value = $data->locale;
            } elseif (is_string($data->locale)) {
                $value = $data->locale;
            }
            $dataArray['locale'] = $value;
        }
        if (array_key_exists('updatedAt', get_object_vars($data))) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\NoteFromImportedConstraint::class, static fn() => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Validator\NoteFromImportedConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported::class => false];
    }
}