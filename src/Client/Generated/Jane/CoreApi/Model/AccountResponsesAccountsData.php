<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class AccountResponsesAccountsData implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<AccountDefsAccount>
     */
    public array $accounts;
    /**
     * Only in a search response, without `ids`.
     *
     * @var int
     */
    public int $page;
    /**
     * Total number of results. Only in a search response, without `ids`.
     *
     * @var int
     */
    public int $results;
    /**
     * Page size. Only in a search response, without `ids`.
     *
     * @var int
     */
    public int $size;
    public function definedProperties(): array
    {
        return ['accounts' => 'accounts', 'page' => 'page', 'results' => 'results', 'size' => 'size'];
    }
}