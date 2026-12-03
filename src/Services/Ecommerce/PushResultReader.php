<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\Ecommerce;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClient;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClientType;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInternalServerError;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInternalServerErrorType;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInvalidRequestSyntax;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInvalidRequestSyntaxType;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Normalizer\JaneObjectNormalizer;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Reads the answer of an order push or a product push into one result per item.
 *
 * The spec describes an item as `anyOf` four schemas, without a `discriminator`. Jane therefore
 * cannot pick a model, and the generated client returns the decoded JSON. This class picks the
 * generated `ProblemDetails*` model by the `type` of the item.
 *
 *     $response = $api->postWebhookOrder(requestBody: [$order]);
 *     $results  = (new PushResultReader())->read($response);
 *
 * @todo janephp#1177: when the spec gives each item a discriminator, such as `type`, and a Jane
 *       release has this change, the generated client returns a model per item. Then check if
 *       this class can go.
 */
final class PushResultReader
{
    /**
     * The generated model per problem `type` of the spec.
     */
    private const PROBLEM_MODELS = [
        ProblemDetailsClientType::UrnProblemClient->value                            => ProblemDetailsClient::class,
        ProblemDetailsInvalidRequestSyntaxType::UrnProblemInvalidRequestSyntax->value => ProblemDetailsInvalidRequestSyntax::class,
        ProblemDetailsInternalServerErrorType::UrnProblemServer->value               => ProblemDetailsInternalServerError::class,
    ];

    /**
     * @var \Symfony\Component\Serializer\Serializer
     */
    private $serializer;

    /**
     * Create the serializer that reads a problem into its generated model. It has the same
     * normalizers as the serializer of the generated client.
     */
    public function __construct()
    {
        $this->serializer = new Serializer([new ArrayDenormalizer(), new JaneObjectNormalizer()]);
    }

    /**
     * Read the decoded answer of a push into one `PushResult` per item.
     *
     * @param  array<int, mixed> $response What `postWebhookOrder()` or `postWebhookProduct()` returned.
     * @return \MyParcelNL\Sdk\Services\Ecommerce\PushResult[] One result per item, in the order of the response.
     */
    public function read(array $response): array
    {
        $results = [];

        foreach ($response as $item) {
            // The generated client gives each item as an object. The serializer reads an array.
            $results[] = $this->result((array) json_decode((string) json_encode($item), true));
        }

        return $results;
    }

    /**
     * @param array<string, mixed> $item One item of the answer, such as `['status' => 202]`.
     */
    private function result(array $item): PushResult
    {
        if (PushResult::STATUS_ACCEPTED === ($item['status'] ?? null)) {
            return PushResult::accepted();
        }

        $model = self::PROBLEM_MODELS[$item['type'] ?? ''] ?? null;

        return PushResult::problem(null === $model ? null : $this->serializer->denormalize($item, $model));
    }
}
