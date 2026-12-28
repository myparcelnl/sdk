# # PutShipmentIntents

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique identifier of the order. |
**shipment_intents** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\PutShipmentIntentsShipmentIntentsInner[]**](PutShipmentIntentsShipmentIntentsInner.md) | Every shipment intent the order must have after this request. An existing shipment intent that is left out is removed, and an existing package that is in none of the shipment intents is removed from the order. An empty array removes every shipment intent and its packages. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
