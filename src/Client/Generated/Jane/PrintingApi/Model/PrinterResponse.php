<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class PrinterResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A Universally Unique Identifier (UUID).
     *
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var list<PrinterResponseFormatsItem|string>
     */
    public array $formats;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'formats' => 'formats'];
    }
}