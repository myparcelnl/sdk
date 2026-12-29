<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception;

class GetPdfByHashPaymentRequiredException extends PaymentRequiredException
{
    public function __construct(
        /**
         * @var \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfPaymentRequired
         */
        private readonly \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfPaymentRequired $shipmentResponsesPdfPaymentRequired,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('The labels are not prepared, because a shipment is not paid yet.');
    }
    public function getShipmentResponsesPdfPaymentRequired(): \MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\ShipmentResponsesPdfPaymentRequired
    {
        return $this->shipmentResponsesPdfPaymentRequired;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}