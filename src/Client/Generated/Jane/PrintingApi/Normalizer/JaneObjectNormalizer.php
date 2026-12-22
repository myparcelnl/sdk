<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\ValidatorTrait;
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
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrinterGroupResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterGroupResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrinterResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\SsePrintEventMessageOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\SsePrintEventMessageOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\SsePrintEventMessageOneOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\SsePrintEventMessageOneOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsClientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClientErrorsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsClientErrorsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInternalServerError::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntax::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntaxErrorsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsUnsupportedMediaType::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsUnsupportedMediaTypeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnauthorizedResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\UnauthorizedResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrinterGroupsGetResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterGroupsGetResponse200Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\PrintersGetResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrintersGetResponse200Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\StatusGetResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\StatusGetResponse200Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AllowShopsAccessToPrinterGroupPostBody::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\AllowShopsAccessToPrinterGroupPostBodyNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\AssignPrinterToGroupPostBody::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\AssignPrinterToGroupPostBodyNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\CreatePrinterGroupPostBody::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\CreatePrinterGroupPostBodyNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\CreatePrinterGroupPostResponse201::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\CreatePrinterGroupPostResponse201Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\EnableDirectPrintingPostResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\EnableDirectPrintingPostResponse200Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\EnableDirectPrintingPostResponse200Credentials::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\EnableDirectPrintingPostResponse200CredentialsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RemovePrinterGroupPostBody::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RemovePrinterGroupPostBodyNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostBody::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RenamePrinterGroupPostBodyNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\RenamePrinterGroupPostResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RenamePrinterGroupPostResponse200Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\UnassignPrinterFromGroupPostBody::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\UnassignPrinterFromGroupPostBodyNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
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
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterGroupResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterGroupResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\SsePrintEventMessageOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\SsePrintEventMessageOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\SsePrintEventMessageOneOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\SsePrintEventMessageOneOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsClientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsClientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsClientErrorsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsClientErrorsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsUnsupportedMediaTypeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\ProblemDetailsUnsupportedMediaTypeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\UnauthorizedResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\UnauthorizedResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterGroupsGetResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrinterGroupsGetResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrintersGetResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\PrintersGetResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\StatusGetResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\StatusGetResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\AllowShopsAccessToPrinterGroupPostBodyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\AllowShopsAccessToPrinterGroupPostBodyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\AssignPrinterToGroupPostBodyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\AssignPrinterToGroupPostBodyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\CreatePrinterGroupPostBodyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\CreatePrinterGroupPostBodyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\CreatePrinterGroupPostResponse201Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\CreatePrinterGroupPostResponse201Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\EnableDirectPrintingPostResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\EnableDirectPrintingPostResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\EnableDirectPrintingPostResponse200CredentialsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\EnableDirectPrintingPostResponse200CredentialsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RemovePrinterGroupPostBodyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RemovePrinterGroupPostBodyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RenamePrinterGroupPostBodyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RenamePrinterGroupPostBodyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RenamePrinterGroupPostResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\RenamePrinterGroupPostResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\UnassignPrinterFromGroupPostBodyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Normalizer\UnassignPrinterFromGroupPostBodyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\ReferenceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\Normalizer\ReferenceNormalizer(),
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