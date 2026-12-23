<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class EnableDirectPrintingPostResponse200Credentials implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $email;
    /**
     * @var string
     */
    public string $password;
    public function definedProperties(): array
    {
        return ['email' => 'email', 'password' => 'password'];
    }
}