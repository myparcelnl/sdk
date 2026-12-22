<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception;

class PostAllowShopsAccessToPrinterGroupBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntax
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntax $model,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Invalid request syntax, or a request that cannot be processed');
    }
    public function getModel(): \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsInvalidRequestSyntax
    {
        return $this->model;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}