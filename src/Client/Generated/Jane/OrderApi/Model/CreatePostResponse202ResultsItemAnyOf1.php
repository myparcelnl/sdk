<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CreatePostResponse202ResultsItemAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var float
     */
    public float $status;
    /**
     * @var CreatePostResponse202ResultsItemAnyOf1Type|string
     */
    public CreatePostResponse202ResultsItemAnyOf1Type|string $type;
    /**
     * @var list<CreatePostResponse202ResultsItemAnyOf1ErrorsItem>
     */
    public array $errors;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'type' => 'type', 'errors' => 'errors'];
    }
}