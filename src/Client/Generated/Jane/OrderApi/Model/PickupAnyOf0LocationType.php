<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

enum PickupAnyOf0LocationType : string
{
    case ClickCollect = 'CLICK_COLLECT';
    case ParcelLocker = 'PARCEL_LOCKER';
    case ParcelPoint = 'PARCEL_POINT';
    case PostOffice = 'POST_OFFICE';
    case PostPoint = 'POST_POINT';
}