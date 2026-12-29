<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class ShipmentDefsTrackTraceStatus
{
    /**
     * @var ShipmentDefsShipmentStatus|int
     */
    public ShipmentDefsShipmentStatus|int $current;
    /**
     * @var ShipmentDefsMainStatus|string|null
     */
    public ShipmentDefsMainStatus|string|null $main;
    /**
     * @var bool
     */
    public bool $final;
}