<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class PickupLocation
{
    /**
     * @var ShipmentResponsesPickupLocationsDefinitionsAddress
     */
    public ShipmentResponsesPickupLocationsDefinitionsAddress $address;
    /**
     * @var list<ShipmentResponsesPickupLocationsDefinitionsPossibilitiesItem>
     */
    public array $possibilities;
    /**
     * @var ShipmentResponsesPickupLocationsDefinitionsLocation
     */
    public ShipmentResponsesPickupLocationsDefinitionsLocation $location;
}