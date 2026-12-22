<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class RefShipmentIncoterms
{
    /**
     * The Incoterms® rule: the terms of delivery of the Shipment.
     * 
     * Besides the official ICC Incoterms® 2020 rules, this includes variants that a carrier distinguishes. Each variant is
     * prefixed with the official rule it is based on. Which rules carriers accept depends on the carrier and the route:
     * use the capabilities to find the rules that are offered for a Shipment.
     * 
     *
     * @var ShipmentDefsIncotermsRule|string
     */
    public ShipmentDefsIncotermsRule|string $rule;
}