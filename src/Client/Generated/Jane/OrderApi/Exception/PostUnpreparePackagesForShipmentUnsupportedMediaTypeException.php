<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception;

class PostUnpreparePackagesForShipmentUnsupportedMediaTypeException extends UnsupportedMediaTypeException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsUnsupportedMediaType
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsUnsupportedMediaType $problemDetailsUnsupportedMediaType,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Unsupported media type. Send the request body as application/json.');
    }
    public function getProblemDetailsUnsupportedMediaType(): \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsUnsupportedMediaType
    {
        return $this->problemDetailsUnsupportedMediaType;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}