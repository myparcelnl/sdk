<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception;

class GetShipmentsLabelsPaymentRequiredException extends PaymentRequiredException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesBulkShipmentLabelsPaymentRequired|\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPaymentInstructions
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesBulkShipmentLabelsPaymentRequired|\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPaymentInstructions $shipmentResponsesPaymentInstructions,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Payment Required');
    }
    public function getShipmentResponsesPaymentInstructions(): \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesBulkShipmentLabelsPaymentRequired|\MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPaymentInstructions
    {
        return $this->shipmentResponsesPaymentInstructions;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}