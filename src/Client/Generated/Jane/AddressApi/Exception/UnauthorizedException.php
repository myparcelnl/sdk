<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Exception;

abstract class UnauthorizedException extends \RuntimeException implements ClientException, WithResponseInterface
{
    public function __construct(string $message)
    {
        parent::__construct($message, 401);
    }
}