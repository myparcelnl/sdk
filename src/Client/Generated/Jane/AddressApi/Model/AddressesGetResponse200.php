<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\AddressApi\Runtime\AdditionalPropertiesInterface;
class AddressesGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * When `countryCode`=`NL` and there is no house number suffix supplied then the result will be all the addresses under that house number, and currently that is under 300. For other countries the result is limited to the default 5 or the specified limit.
     *
     * @var list<AddressBelgium>|list<AddressInternational>|list<AddressNetherlands>
     */
    public array $results;
    public function definedProperties(): array
    {
        return ['results' => 'results'];
    }
}