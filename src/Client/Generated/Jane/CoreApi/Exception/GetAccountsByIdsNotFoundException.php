<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception;

class GetAccountsByIdsNotFoundException extends NotFoundException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountResponsesAccounts
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountResponsesAccounts $accountResponsesAccounts,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('None of the accounts was found. The `accounts` array is empty.');
    }
    public function getAccountResponsesAccounts(): \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountResponsesAccounts
    {
        return $this->accountResponsesAccounts;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}