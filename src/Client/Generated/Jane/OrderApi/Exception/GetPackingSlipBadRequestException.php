<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception;

class GetPackingSlipBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInvalidRequestSyntax
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInvalidRequestSyntax $model,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Invalid request syntax, or a request that cannot be processed');
    }
    public function getModel(): \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClient|\MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInvalidRequestSyntax
    {
        return $this->model;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}