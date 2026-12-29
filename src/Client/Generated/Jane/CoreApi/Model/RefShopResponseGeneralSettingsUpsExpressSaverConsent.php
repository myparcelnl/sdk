<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseGeneralSettingsUpsExpressSaverConsent implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool|null
     */
    public ?bool $given;
    /**
     * @var string|null
     */
    public ?string $timestamp;
    public function definedProperties(): array
    {
        return ['given' => 'given', 'timestamp' => 'timestamp'];
    }
}