<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class UnassignPrinterFromGroupPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Printer group ID.
     *
     * @var string
     */
    public string $printerGroupId;
    /**
     * Designated format of the printer.
     *
     * @var UnassignPrinterFromGroupPostBodyFormat|string
     */
    public UnassignPrinterFromGroupPostBodyFormat|string $format;
    public function definedProperties(): array
    {
        return ['printerGroupId' => 'printerGroupId', 'format' => 'format'];
    }
}