<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class PrintersGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<PrinterResponse>
     */
    public array $results;
    public function definedProperties(): array
    {
        return ['results' => 'results'];
    }
}