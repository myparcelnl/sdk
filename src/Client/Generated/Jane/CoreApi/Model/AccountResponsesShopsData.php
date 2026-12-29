<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountResponsesShopsData implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<AccountDefsShop>
     */
    public array $shops;
    /**
     * Total number of results.
     *
     * @var int
     */
    public int $results;
    /**
     * Only in a response without `ids`.
     *
     * @var int
     */
    public int $page;
    /**
     * Page size. Only in a response without `ids`.
     *
     * @var int
     */
    public int $size;
    public function definedProperties(): array
    {
        return ['shops' => 'shops', 'results' => 'results', 'page' => 'page', 'size' => 'size'];
    }
}