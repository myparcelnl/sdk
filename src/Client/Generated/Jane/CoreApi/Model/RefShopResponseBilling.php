<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Runtime\AdditionalPropertiesInterface;
class RefShopResponseBilling implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var RefShopResponseBillingAddress
     */
    public RefShopResponseBillingAddress $address;
    /**
     * @var string
     */
    public string $iban;
    /**
     * @var string|null
     */
    public ?string $bic;
    /**
     * @var string
     */
    public string $eoriNumber;
    /**
     * @var string
     */
    public string $eoriNumberUk;
    /**
     * @var string
     */
    public string $vatNumber;
    /**
     * @var string
     */
    public string $vatNumberCh;
    /**
     * @var string
     */
    public string $vatNumberUk;
    /**
     * @var string
     */
    public string $voecNumber;
    /**
     * @var int
     */
    public int $vatTariff;
    /**
     * @var string
     */
    public string $vatType;
    /**
     * @var string
     */
    public string $coc;
    /**
     * @var string|null
     */
    public ?string $routingNumber;
    /**
     * PEC email address (Posta Elettronica Certificata), used for certified email communication, mainly required in Italy in case an SDI is not available.
     *
     * @var string|null
     */
    public ?string $pecEmail;
    /**
     * @var string
     */
    public string $legalName;
    /**
     * How a shop pays for its shipments.
     *
     * @var BillingDefsBillingMethod|int
     */
    public BillingDefsBillingMethod|int $billingMethod;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $sendInvoiceReminders;
    /**
     * @var RefShopResponseBillingCycle|string
     */
    public RefShopResponseBillingCycle|string $cycle;
    /**
     * @var string
     */
    public string $reference;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $ccMainEmailInBillingEmails;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $disableInvoiceEmails;
    /**
     * Status of the direct debit authorisation.
     *
     * @var int|null
     */
    public ?int $sddAuthStatus;
    /**
     * Reference of the direct debit authorisation.
     *
     * @var string|null
     */
    public ?string $sddAuthCode;
    /**
     * Date of the direct debit authorisation, as `Y-m-d` or `Y-m-d H:i:s`. Can be an empty string.
     *
     * @var string|null
     */
    public ?string $sddAuthDate;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'iban' => 'iban', 'bic' => 'bic', 'eoriNumber' => 'eori_number', 'eoriNumberUk' => 'eori_number_uk', 'vatNumber' => 'vat_number', 'vatNumberCh' => 'vat_number_ch', 'vatNumberUk' => 'vat_number_uk', 'voecNumber' => 'voec_number', 'vatTariff' => 'vat_tariff', 'vatType' => 'vat_type', 'coc' => 'coc', 'routingNumber' => 'routing_number', 'pecEmail' => 'pec_email', 'legalName' => 'legal_name', 'billingMethod' => 'billing_method', 'sendInvoiceReminders' => 'send_invoice_reminders', 'cycle' => 'cycle', 'reference' => 'reference', 'ccMainEmailInBillingEmails' => 'cc_main_email_in_billing_emails', 'disableInvoiceEmails' => 'disable_invoice_emails', 'sddAuthStatus' => 'sdd_auth_status', 'sddAuthCode' => 'sdd_auth_code', 'sddAuthDate' => 'sdd_auth_date'];
    }
}