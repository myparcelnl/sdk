<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services\Ecommerce;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClient;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClientErrorsItem;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsClientType;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInternalServerError;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ProblemDetailsInvalidRequestSyntax;
use MyParcelNL\Sdk\Services\Ecommerce\PushResult;
use MyParcelNL\Sdk\Services\Ecommerce\PushResultReader;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

/**
 * The reader turns the answer of a push into one result per order or product.
 */
final class PushResultReaderTest extends TestCase
{
    private const ACCEPTED = '{"status":202}';

    private const CLIENT_PROBLEM = <<<'JSON'
        {
            "type": "urn:problem:client",
            "status": 400,
            "title": "Bad Request",
            "detail": "The order is not valid.",
            "instance": "urn:uuid:6f1e6f3e-0000-4000-8000-000000000000",
            "errors": [{"detail": "The status is not allowed.", "pointer": "/body/1"}]
        }
        JSON;

    private const SYNTAX_PROBLEM = <<<'JSON'
        {
            "type": "urn:problem:invalid-request-syntax",
            "status": 400,
            "title": "Bad Request",
            "detail": "The body is not valid JSON.",
            "instance": "urn:uuid:6f1e6f3e-0000-4000-8000-000000000002"
        }
        JSON;

    private const SERVER_PROBLEM = <<<'JSON'
        {
            "type": "urn:problem:server",
            "status": 500,
            "title": "Internal Server Error",
            "detail": "Something went wrong.",
            "instance": "urn:uuid:6f1e6f3e-0000-4000-8000-000000000001"
        }
        JSON;

    public function testAnAcceptedItemReadsAsAccepted(): void
    {
        $result = $this->read(self::ACCEPTED)[0];

        self::assertTrue($result->isAccepted());
        self::assertNull($result->getProblem());
    }

    public function testAProblemReadsAsTheGeneratedModelForItsType(): void
    {
        $result  = $this->read(self::CLIENT_PROBLEM)[0];
        $problem = $result->getProblem();

        self::assertFalse($result->isAccepted());
        self::assertInstanceOf(ProblemDetailsClient::class, $problem);
        self::assertSame(ProblemDetailsClientType::UrnProblemClient, $problem->type);
        self::assertSame('The order is not valid.', $problem->detail);
        self::assertInstanceOf(ProblemDetailsClientErrorsItem::class, $problem->errors[0]);
        self::assertSame('/body/1', $problem->errors[0]->pointer);
    }

    public function testEachProblemTypeHasItsOwnModel(): void
    {
        $results = $this->read(self::SERVER_PROBLEM, self::SYNTAX_PROBLEM);

        self::assertInstanceOf(ProblemDetailsInternalServerError::class, $results[0]->getProblem());
        self::assertInstanceOf(ProblemDetailsInvalidRequestSyntax::class, $results[1]->getProblem());
    }

    public function testTheResultsKeepTheOrderOfTheAnswer(): void
    {
        $results = $this->read(self::ACCEPTED, self::CLIENT_PROBLEM, self::ACCEPTED);

        self::assertSame(
            [true, false, true],
            array_map(static fn (PushResult $result): bool => $result->isAccepted(), $results)
        );
    }

    public function testAProblemOfANewTypeKeepsItsFieldsInTheModelForItsStatus(): void
    {
        $results = $this->read(
            '{"type":"urn:problem:a-new-type","status":422,"title":"Unprocessable","detail":"The order is closed.","errors":[{"detail":"Closed.","pointer":"/body/0"}]}',
            '{"type":"urn:problem:another-new-type","status":503,"title":"Unavailable","detail":"Try again later."}'
        );

        $clientProblem = $results[0]->getProblem();
        $serverProblem = $results[1]->getProblem();

        self::assertFalse($results[0]->isAccepted());
        self::assertInstanceOf(ProblemDetailsClient::class, $clientProblem);
        self::assertSame('urn:problem:a-new-type', $clientProblem->type);
        self::assertSame(422, $clientProblem->status);
        self::assertSame('The order is closed.', $clientProblem->detail);
        self::assertSame('/body/0', $clientProblem->errors[0]->pointer);

        self::assertFalse($results[1]->isAccepted());
        self::assertInstanceOf(ProblemDetailsInternalServerError::class, $serverProblem);
        self::assertSame('urn:problem:another-new-type', $serverProblem->type);
        self::assertSame('Try again later.', $serverProblem->detail);
    }

    public function testAnItemThatIsNotAProblemIsNotAcceptedAndHasNoProblemModel(): void
    {
        // MyParcel did not say that it accepted the item, so the SDK does not say it either.
        $results = $this->read('{}', '{"status":200}', '{"status":"400"}');

        foreach ($results as $result) {
            self::assertFalse($result->isAccepted());
            self::assertNull($result->getProblem());
        }
    }

    public function testAnEmptyAnswerGivesNoResults(): void
    {
        self::assertSame([], $this->read());
    }

    /**
     * Read an answer with these items, decoded as the generated client decodes it.
     *
     * @return \MyParcelNL\Sdk\Services\Ecommerce\PushResult[]
     */
    private function read(string ...$items): array
    {
        return (new PushResultReader())->read(json_decode('[' . implode(',', $items) . ']', false, 512, JSON_THROW_ON_ERROR));
    }
}
