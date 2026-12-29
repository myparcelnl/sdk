<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalAndPatternProperties;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\AdditionalPropertiesInterface;
class PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A clear and detailed description of the goods within this group.
     *
     * @var string
     */
    public string $description;
    /**
     * The Harmonized System (HS) code for the goods in this group, a globally recognized classification for traded products.
     *
     * @var string
     */
    public string $hsCode;
    /**
     * The total quantity of individual items within this specific group.
     *
     * @var int
     */
    public int $numberOfItems;
    /**
     * A monetary value represented by split integral and fractional parts to avoid floating point errors.
     *
     * @var Money
     */
    public Money $totalValue;
    /**
     * The total weight of all items within this specific group.
     *
     * @var PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeight
     */
    public PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeight $totalWeight;
    /**
     * ISO 3166-1 alpha-2 country code.
     *
     * @var string
     */
    public string $countryCodeOfOrigin;
    /**
     * Reference to the product in an external product catalog.
     *
     * @var string
     */
    public string $externalProductReference;
    /**
     * The TARIC document code that identifies a document, certificate, exemption or condition for goods that are subject to the EU Deforestation Regulation (EUDR), e.g. C716 or Y129.
     *
     * @var string
     */
    public string $taricDocumentCode;
    /**
     * The EUDR Due Diligence Statement (DDS) reference numbers for the goods in this group, e.g. 25NL0000000001.
     *
     * @var list<string>
     */
    public array $ddsReferenceNumbers;
    public function definedProperties(): array
    {
        return ['description' => 'description', 'hsCode' => 'hsCode', 'numberOfItems' => 'numberOfItems', 'totalValue' => 'totalValue', 'totalWeight' => 'totalWeight', 'countryCodeOfOrigin' => 'countryCodeOfOrigin', 'externalProductReference' => 'externalProductReference', 'taricDocumentCode' => 'taricDocumentCode', 'ddsReferenceNumbers' => 'ddsReferenceNumbers'];
    }
}