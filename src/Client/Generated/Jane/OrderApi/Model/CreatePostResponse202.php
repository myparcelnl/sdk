<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class CreatePostResponse202 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<CreatePostResponse202ResultsItemAnyOf0|CreatePostResponse202ResultsItemAnyOf1|ProblemDetailsInternalServerError>
     */
    public array $results;
    public function definedProperties(): array
    {
        return ['results' => 'results'];
    }
}