<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Exception;

class PostSyncPrinterBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient $problemDetailsClient,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('The account is not enabled for direct printing');
    }
    public function getProblemDetailsClient(): \MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model\ProblemDetailsClient
    {
        return $this->problemDetailsClient;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}