# # PutPackagesGroupsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The package group id. Omit to create a new package group, include to update an existing package group. | [optional]
**packages** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\PutPackagesGroupsInnerPackagesInner[]**](PutPackagesGroupsInnerPackagesInner.md) | All packages in this package group. Packages of this group that are left out are removed, an empty array removes the package group. |
**shipment** | [**\MyParcelNL\Sdk\Client\Generated\OrderApi\Model\PutPackagesGroupsInnerShipment**](PutPackagesGroupsInnerShipment.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
