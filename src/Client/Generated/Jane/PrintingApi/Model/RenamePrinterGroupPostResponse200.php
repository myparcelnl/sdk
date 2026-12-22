<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class RenamePrinterGroupPostResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Printer group ID.
     *
     * @var string
     */
    public string $id;
    /**
     * Printer group name.
     *
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name'];
    }
}