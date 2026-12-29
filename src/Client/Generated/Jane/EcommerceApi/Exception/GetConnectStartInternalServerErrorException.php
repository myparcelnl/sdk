<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception;

class GetConnectStartInternalServerErrorException extends InternalServerErrorException
{
    public function __construct(
        /**
         * @var mixed The decoded JSON body, or the raw body of another content type
         */
        private readonly mixed $body,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('HTML error page.');
    }
    public function getBody(): mixed
    {
        return $this->body;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}