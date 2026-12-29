<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services;

use MyParcelNL\Sdk\Model\Account\CarrierOptions;
use MyParcelNL\Sdk\Services\Web\CarrierOptionsWebService;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

class CarrierOptionsServiceTest extends TestCase
{
    /**
     * @throws \MyParcelNL\Sdk\Exception\ApiException
     * @throws \MyParcelNL\Sdk\Exception\AccountNotActiveException
     * @throws \MyParcelNL\Sdk\Exception\MissingFieldException
     * @throws \Exception
     * @throws \Exception
     */
    public function testGetCarrierOptions(): void
    {
        // Mock response for GET /carrier_management/shops/67890/carrier_options
        $carrierOptionsMockResponse = [
            'response' => json_encode([
                'data' => [
                    'carrier_options' => [
                        [
                            'enabled' => true,
                            'optional' => false,
                            'carrier_id' => 1,
                            'carrier' => [
                                'id' => 1
                            ],
                            'label' => 'PostNL',
                            'type' => 'delivery'
                        ],
                        [
                            'enabled' => true,
                            'optional' => true,
                            'carrier_id' => 8,
                            'carrier' => [
                                'id' => 8
                            ],
                            'label' => 'DPD',
                            'type' => 'delivery'
                        ]
                    ]
                ]
            ]),
            'headers' => [],
            'code' => 200
        ];

        $mockCurl = $this->mockCurl();
        
        $mockCurl->shouldReceive('write')->once()->andReturnSelf();
        $mockCurl->shouldReceive('getResponse')->once()->andReturn($carrierOptionsMockResponse);
        $mockCurl->shouldReceive('close')->once()->andReturnSelf();

        $result = (new CarrierOptionsWebService())
            ->setApiKey($this->getApiKey())
            ->getCarrierOptions(67890);

        self::assertInstanceOf(CarrierOptions::class, $result->first());
    }
}
