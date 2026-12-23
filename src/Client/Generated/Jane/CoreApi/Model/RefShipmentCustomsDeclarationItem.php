<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class RefShipmentCustomsDeclarationItem
{
    /**
     * @var string
     */
    public string $description;
    /**
     * @var int
     */
    public int $amount;
    /**
     * @var int
     */
    public int $weight;
    /**
     * Money amount with currency
     *
     * @var RefTypesMoney
     */
    public RefTypesMoney $itemValue;
    /**
     * @var string
     */
    public string $classification;
    /**
     * @var mixed
     */
    public $country;
    /**
     * Reference to the product in an external product catalog. Required for PostNL shipments to the United States and Puerto Rico, where it must contain the Zonos Catalog Item ID (e.g. `catalog_item_` followed by 13 characters).
     *
     * @var string|null
     */
    public ?string $externalProductReference;
    /**
     * TARIC document code that identifies a document, certificate, exemption or condition linked to a product that is subject to the EU Deforestation Regulation (EUDR), e.g. `C716` or `Y129`.
     *
     * @var string|null
     */
    public ?string $taricDocumentCode;
    /**
     * A list of EUDR Due Diligence Statement (DDS) reference numbers, each consisting of two digits for the year, two uppercase letters for the country code and ten digits, e.g. `25NL0000000001`. DHL accepts at most one DDS reference number per item, UPS at most five.
     *
     * @var list<string>
     */
    public array $ddsReferenceNumbers;
}