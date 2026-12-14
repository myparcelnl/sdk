# # RefShipmentCustomsDeclarationItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**description** | **string** |  |
**amount** | **int** |  |
**weight** | **int** |  |
**item_value** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\RefTypesMoney**](RefTypesMoney.md) |  |
**classification** | **string** |  |
**country** | **string** |  | [optional]
**external_product_reference** | **string** | Reference to the product in an external product catalog. Required for PostNL shipments to the United States and Puerto Rico, where it must contain the Zonos Catalog Item ID (e.g. &#x60;catalog_item_&#x60; followed by 13 characters). | [optional]
**taric_document_code** | **string** | TARIC document code that identifies a document, certificate, exemption or condition linked to a product that is subject to the EU Deforestation Regulation (EUDR), e.g. &#x60;C716&#x60; or &#x60;Y129&#x60;. | [optional]
**dds_reference_numbers** | **string[]** | A list of EUDR Due Diligence Statement (DDS) reference numbers, each consisting of two digits for the year, two uppercase letters for the country code and ten digits, e.g. &#x60;25NL0000000001&#x60;. DHL accepts at most one DDS reference number per item, UPS at most five. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
