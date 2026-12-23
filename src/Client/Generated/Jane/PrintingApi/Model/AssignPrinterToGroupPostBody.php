<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class AssignPrinterToGroupPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Printer group ID.
     *
     * @var string
     */
    public string $printerGroupId;
    /**
     * Printer ID.
     *
     * @var string
     */
    public string $printerId;
    /**
     * Designated format of the printer.
     *
     * @var AssignPrinterToGroupPostBodyFormat|string
     */
    public AssignPrinterToGroupPostBodyFormat|string $format;
    public function definedProperties(): array
    {
        return ['printerGroupId' => 'printerGroupId', 'printerId' => 'printerId', 'format' => 'format'];
    }
}