<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception;

class GetShopsByIdsNotFoundException extends NotFoundException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountResponsesShops
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountResponsesShops $accountResponsesShops,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('None of the shops was found. The `shops` array is empty.');
    }
    public function getAccountResponsesShops(): \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountResponsesShops
    {
        return $this->accountResponsesShops;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}