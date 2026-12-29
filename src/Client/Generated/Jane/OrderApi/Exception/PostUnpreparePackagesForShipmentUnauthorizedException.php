<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Exception;

class PostUnpreparePackagesForShipmentUnauthorizedException extends UnauthorizedException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnauthorizedResponse
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnauthorizedResponse $unauthorizedResponse,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Invalid or missing credentials');
    }
    public function getUnauthorizedResponse(): \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnauthorizedResponse
    {
        return $this->unauthorizedResponse;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}