<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\Ecommerce;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClient;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInternalServerError;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInvalidRequestSyntax;

/**
 * What MyParcel answered for one order or one product of a push.
 *
 * A push answers with one item per order or product. An item is the object `{"status": 202}` when
 * MyParcel accepted it. Otherwise it is a problem, which the spec describes with the
 * `ProblemDetails*` models.
 *
 *     foreach ((new PushResultReader())->read($response) as $result) {
 *         if (!$result->isAccepted()) {
 *             // log $result->getProblem()?->detail
 *         }
 *     }
 */
final class PushResult
{
    /**
     * The status of an item that MyParcel accepted.
     */
    public const STATUS_ACCEPTED = 202;

    /**
     * @var \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInvalidRequestSyntax|\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInternalServerError|null
     */
    private $problem;

    /**
     * @var bool
     */
    private $accepted;

    private function __construct(bool $accepted, ProblemDetailsClient|ProblemDetailsInvalidRequestSyntax|ProblemDetailsInternalServerError|null $problem)
    {
        $this->accepted = $accepted;
        $this->problem  = $problem;
    }

    /**
     * Create the result for an item that MyParcel accepted.
     *
     * @internal For `PushResultReader`.
     */
    public static function accepted(): self
    {
        return new self(true, null);
    }

    /**
     * Create the result for an item that MyParcel did not accept.
     *
     * @internal For `PushResultReader`.
     */
    public static function problem(ProblemDetailsClient|ProblemDetailsInvalidRequestSyntax|ProblemDetailsInternalServerError|null $problem): self
    {
        return new self(false, $problem);
    }

    /**
     * Tell if MyParcel accepted the order or the product. MyParcel handles an accepted item later:
     * it is in the queue, it is not processed yet.
     */
    public function isAccepted(): bool
    {
        return $this->accepted;
    }

    /**
     * Get the problem that MyParcel sent for the item. A problem with a `type` that the spec does not
     * name comes as a `ProblemDetailsClient` for a 4xx status, or as a
     * `ProblemDetailsInternalServerError` for a 5xx status, with that `type` as the raw text. Null
     * for an accepted item, and for an item without a known `type` and without a 4xx or 5xx status.
     */
    public function getProblem(): ProblemDetailsClient|ProblemDetailsInvalidRequestSyntax|ProblemDetailsInternalServerError|null
    {
        return $this->problem;
    }
}
