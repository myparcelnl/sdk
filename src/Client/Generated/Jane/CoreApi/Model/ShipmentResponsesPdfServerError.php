<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class ShipmentResponsesPdfServerError implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A human-readable description of the error.
     *
     * @var string
     */
    public string $message;
    /**
     * Internal request ID, useful for debugging purposes.
     *
     * @var string
     */
    public string $requestId;
    /**
     * The server failed to fulfill an apparently valid request
     *
     * @var int
     */
    public int $statusCode;
    /**
     * @var list<CommonErrorSystem>
     */
    public array $errors;
    /**
     * The reason why the PDF could not be prepared. Only present when the preparation failed. This is a list of
     * errors, or an object with the validation errors for each error code.
     * 
     *
     * @var list<CommonErrorUser|CommonErrorSystem>
     */
    public array $error;
    public function definedProperties(): array
    {
        return ['message' => 'message', 'requestId' => 'request_id', 'statusCode' => 'status_code', 'errors' => 'errors', 'error' => 'error'];
    }
}