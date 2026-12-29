<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class ShippingCustomsDeclarationResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The identifying number of the commercial invoice associated with this shipment.
     *
     * @var string
     */
    public string $invoiceNumber;
    /**
     * The primary reason or purpose for the international shipment.
     *
     * @var ShippingCustomsDeclarationResponsePurpose|string
     */
    public ShippingCustomsDeclarationResponsePurpose|string $purpose;
    /**
     * The total weight of all items declared within this customs declaration.
     *
     * @var ShippingCustomsDeclarationResponseTotalWeight
     */
    public ShippingCustomsDeclarationResponseTotalWeight $totalWeight;
    public function definedProperties(): array
    {
        return ['invoiceNumber' => 'invoiceNumber', 'purpose' => 'purpose', 'totalWeight' => 'totalWeight'];
    }
}