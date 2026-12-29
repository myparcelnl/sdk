<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer;

use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressNetherlands::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressNetherlandsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressBelgium::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressBelgiumNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressInternational::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressInternationalNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInternalServerError::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInvalidRequestSyntax::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\ProblemDetailsInvalidRequestSyntaxErrorsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\UnauthorizedResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\UnauthorizedResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\Validate::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ValidateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model\AddressesGetResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressesGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
        $this->normalizersCache = [];
    }
    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
        $this->normalizersCache = [];
    }
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressNetherlandsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressNetherlandsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressBelgiumNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressBelgiumNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressInternationalNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressInternationalNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\UnauthorizedResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\UnauthorizedResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ValidateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\ValidateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressesGetResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Normalizer\AddressesGetResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\ReferenceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}