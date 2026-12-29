<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class ShipmentResponsesPdfPaymentRequired
{
    /**
     * @var ShipmentResponsesPdfPaymentRequiredData
     */
    public ShipmentResponsesPdfPaymentRequiredData $data;
    /**
     * The requested resource is not available until the client makes a payment.
     *
     * @var CommonHttpStatusCode4xxClientError402PaymentRequired|int
     */
    public CommonHttpStatusCode4xxClientError402PaymentRequired|int $status;
}