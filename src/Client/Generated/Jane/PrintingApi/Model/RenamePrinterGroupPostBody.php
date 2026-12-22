<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class RenamePrinterGroupPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Printer group ID.
     *
     * @var string
     */
    public string $printerGroupId;
    /**
     * New printer group name.
     *
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['printerGroupId' => 'printerGroupId', 'name' => 'name'];
    }
}