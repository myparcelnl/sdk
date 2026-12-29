<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\AdditionalPropertiesInterface;
class ContactOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * An email address.
     *
     * @var string
     */
    public string $emailAddress;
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
     * Discriminator for private contacts.
     *
     * @var ContactOneOf1Type|string
     */
    public ContactOneOf1Type|string $type;
    /**
     * The name of the contact person.
     *
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['emailAddress' => 'emailAddress', 'locale' => 'locale', 'phoneNumber' => 'phoneNumber', 'type' => 'type', 'name' => 'name'];
    }
}