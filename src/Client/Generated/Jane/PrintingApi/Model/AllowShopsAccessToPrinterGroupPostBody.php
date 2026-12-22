<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class AllowShopsAccessToPrinterGroupPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Printer group ID.
     *
     * @var string
     */
    public string $printerGroupId;
    /**
     * Shop IDs that can access this printer group.
     *
     * @var list<string>
     */
    public array $shopIds;
    public function definedProperties(): array
    {
        return ['printerGroupId' => 'printerGroupId', 'shopIds' => 'shopIds'];
    }
}