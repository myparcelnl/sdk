<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class MultiEmailContactOneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A value that is either a full locale or just a language code.
     *
     * @var string
     */
    public $locale;
    /**
     * The phone number of the contact.
     *
     * @var string
     */
    public string $phoneNumber;
    /**
     * Discriminator for business contacts.
     *
     * @var MultiEmailContactOneOf0Type|string
     */
    public MultiEmailContactOneOf0Type|string $type;
    /**
     * The name of the company.
     *
     * @var string
     */
    public string $company;
    /**
     * The name of the contact person.
     *
     * @var string
     */
    public string $attention;
    /**
     * The email addresses of the contact. The first email address will be used as the primary email address. The remaining will be used as extra email addresses if the right permissions are present.
     *
     * @var list<string>
     */
    public array $emailAddresses;
    public function definedProperties(): array
    {
        return ['locale' => 'locale', 'phoneNumber' => 'phoneNumber', 'type' => 'type', 'company' => 'company', 'attention' => 'attention', 'emailAddresses' => 'emailAddresses'];
    }
}