<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

enum ShipmentDefsMainStatus : string
{
    case Registered = 'registered';
    case HandedToCarrier = 'handed_to_carrier';
    case Sorting = 'sorting';
    case Distribution = 'distribution';
    case Delivered = 'delivered';
}