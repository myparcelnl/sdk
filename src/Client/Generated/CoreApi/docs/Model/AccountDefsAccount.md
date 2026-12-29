# # AccountDefsAccount

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** |  |
**contact_id** | **int** |  | [optional]
**platform_id** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsPlatformId**](AccountDefsPlatformId.md) |  |
**origin_id** | **int** |  | [optional]
**status** | **int** |  |
**terms_agreed** | **bool** |  | [optional]
**username** | **string** | Username of the main user of the account. | [optional]
**first_name** | **string** | From the account contact. | [optional]
**last_name** | **string** | From the account contact. | [optional]
**gender** | **string** | From the account contact. | [optional]
**email** | **string** | From the account contact. | [optional]
**phone** | **string** | From the account contact. | [optional]
**general_settings** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsGeneralSettings**](AccountDefsGeneralSettings.md) |  |
**additional_info** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsAdditionalInfo**](AccountDefsAdditionalInfo.md) |  | [optional]
**shipment_estimates** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsAccountShipmentEstimatesInner[]**](AccountDefsAccountShipmentEstimatesInner.md) |  | [optional]
**created** | **string** | Creation time, as &#x60;Y-m-d H:i:s&#x60;. |
**modified** | **string** | Last modification time, as &#x60;Y-m-d H:i:s&#x60;. |
**carrier_references** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsAccountCarrierReferencesInner[]**](AccountDefsAccountCarrierReferencesInner.md) |  | [optional]
**contact** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsContactResponse**](AccountDefsContactResponse.md) |  | [optional]
**shops** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsShop[]**](AccountDefsShop.md) | The shops of the account that the user may access. |
**users** | [**\MyParcelNL\Sdk\Client\Generated\CoreApi\Model\AccountDefsUser[]**](AccountDefsUser.md) | All users of the account, or only the requesting user if they may not manage users. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
