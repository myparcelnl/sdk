<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model;

enum PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationPurpose : string
{
    case CommercialGoods = 'COMMERCIAL_GOODS';
    case CommercialSample = 'COMMERCIAL_SAMPLE';
    case Documents = 'DOCUMENTS';
    case Gift = 'GIFT';
    case ReturnedGoods = 'RETURNED_GOODS';
}