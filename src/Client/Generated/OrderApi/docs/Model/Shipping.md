# # Shipping

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**additional_context** | **string** | Additional shipping context of the order. | [optional]
**carrier** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\Carrier**](Carrier.md) |  | [optional]
**custom_contract_id** | **string** | The unique identifier of the contract. | [optional]
**customs_declaration** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\ShippingCustomsDeclarationResponse**](ShippingCustomsDeclarationResponse.md) |  | [optional]
**delivery** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\DeliveryOutput**](DeliveryOutput.md) |  | [optional]
**direction** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\ShipmentDirection**](ShipmentDirection.md) |  | [optional]
**disable_auto_detect_pickup** | **bool** | When set to true, this field disables the automatic detection and change of a recipient&#39;s address to a pickup location, particularly when the recipient&#39;s address is very close to or within the same building as a pickup point. | [optional]
**number_of_labels** | **int** |  | [optional]
**options** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\ShipmentOptionsOutput**](ShipmentOptionsOutput.md) |  | [optional]
**package_type** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\PackageType**](PackageType.md) |  | [optional]
**pickup** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\Pickup**](Pickup.md) |  | [optional]
**recipient** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\ShippingRecipient**](ShippingRecipient.md) |  | [optional]
**allowed_carriers** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\Carrier[]**](Carrier.md) | The carriers that can ship this order. When present, only these carriers can be chosen. When empty, no carrier can be chosen. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
