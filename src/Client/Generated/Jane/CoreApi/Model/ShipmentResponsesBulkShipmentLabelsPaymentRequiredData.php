<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class ShipmentResponsesBulkShipmentLabelsPaymentRequiredData
{
    /**
     * The payments for the labels. Present for each `Accept` header without `shipment_label_link`.
     *
     * @var list<BillingDefsPaymentData>
     */
    public array $paymentInstructions;
    /**
     * The unpaid shipments, and the shipments that a pending payment blocks. Present for an `Accept` header with
     * `shipment_label_link`.
     *
     * @var ShipmentResponsesBulkShipmentLabelsPaymentRequiredDataShipments
     */
    public ShipmentResponsesBulkShipmentLabelsPaymentRequiredDataShipments $shipments;
}