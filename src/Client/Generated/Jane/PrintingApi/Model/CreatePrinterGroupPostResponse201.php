<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\PrintingApi\Runtime\AdditionalPropertiesInterface;
class CreatePrinterGroupPostResponse201 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Printer group ID.
     *
     * @var string
     */
    public string $id;
    /**
     * Printer group created at.
     *
     * @var \DateTimeInterface
     */
    public \DateTimeInterface $createdAt;
    /**
     * Printer group name.
     *
     * @var string
     */
    public string $name;
    /**
     * Shop IDs that can access this printer group.
     *
     * @var list<string>
     */
    public array $shopIds;
    /**
     * A4 printer ID.
     *
     * @var string
     */
    public string $a4PrinterId;
    /**
     * A6 printer ID.
     *
     * @var string
     */
    public string $a6PrinterId;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'createdAt' => 'createdAt', 'name' => 'name', 'shopIds' => 'shopIds', 'a4PrinterId' => 'a4PrinterId', 'a6PrinterId' => 'a6PrinterId'];
    }
}