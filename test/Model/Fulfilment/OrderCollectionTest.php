<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Model\Fulfilment;

use DateTime;
use Faker\Factory;
use MyParcelNL\Sdk\Adapter\DeliveryOptions\AbstractDeliveryOptionsAdapter;
use MyParcelNL\Sdk\Collection\Fulfilment\OrderCollection;
use MyParcelNL\Sdk\Factory\DeliveryOptionsAdapterFactory;
use MyParcelNL\Sdk\Model\Carrier\CarrierPostNL;
use MyParcelNL\Sdk\Model\Consignment\AbstractConsignment;
use MyParcelNL\Sdk\Model\Consignment\DropOffPoint;
use MyParcelNL\Sdk\Model\CustomsDeclaration;
use MyParcelNL\Sdk\Model\Fulfilment\Order;
use MyParcelNL\Sdk\Model\Fulfilment\OrderLine;
use MyParcelNL\Sdk\Model\Fulfilment\Product;
use MyParcelNL\Sdk\Model\MyParcelCustomsItem;
use MyParcelNL\Sdk\Model\Recipient;
use MyParcelNL\Sdk\Support\Collection;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

class OrderCollectionTest extends TestCase
{
    private const DROP_OFF_POINT = [
        'cc'            => 'NL',
        'city'          => 'Leiden',
        'location_code' => 'ed14eb91-7374-4dcc-a41d-34c0d3e45c01',
        'location_name' => 'Dropoff',
        'number'        => '2',
        'number_suffix' => 'H',
        'postal_code'   => '2321 TD',
        'street'        => 'Telderskade',
    ];

    /**
     * @throws \MyParcelNL\Sdk\Exception\AccountNotActiveException
     * @throws \MyParcelNL\Sdk\Exception\ApiException
     * @throws \MyParcelNL\Sdk\Exception\MissingFieldException
     * @throws \Exception
     */
    public function testQuery(): void
    {
        $apiKey = $this->getApiKey();
        $mockResponse = [
            'response' => json_encode([
                'data' => [
                    'orders' => [
                        [
                            'uuid' => 'test-uuid-1',
                            'external_identifier' => 'test-external-id-1',
                            'language' => 'NL',
                            'status' => 'processing',
                            'type' => 'test'
                        ],
                        [
                            'uuid' => 'test-uuid-2',
                            'external_identifier' => 'test-external-id-2',
                            'language' => 'NL',
                            'status' => 'processing',
                            'type' => 'test'
                        ]
                    ]
                ]
            ]),
            'headers' => [],
            'code' => 200
        ];
        
        $mockCurl = $this->mockCurl();
        $mockCurl->shouldReceive('write')->once()->andReturnSelf();
        $mockCurl->shouldReceive('getResponse')->once()->andReturn($mockResponse);
        $mockCurl->shouldReceive('close')->once()->andReturnSelf();
        
        $collection = OrderCollection::query($apiKey);

        self::assertNotEmpty($collection->toArray());
    }

    /**
     * Create 3 Orders, each with 3 filled in OrderLines, put them in an OrderCollection and save them.
     *
     * @throws \MyParcelNL\Sdk\Exception\AccountNotActiveException
     * @throws \MyParcelNL\Sdk\Exception\ApiException
     * @throws \MyParcelNL\Sdk\Exception\MissingFieldException
     * @throws \Exception
     */
    public function testSave(): void
    {
        $this->faker     = Factory::create('nl_NL');
        $apiKey          = $this->getApiKey();
        $orderCollection = (new OrderCollection())->setApiKey($apiKey);

        // 3 orders
        for ($i = 0; $i < 3; $i++) {
            $deliveryOptions = DeliveryOptionsAdapterFactory::create(
                [
                    'carrier'      => CarrierPostNL::NAME,
                    'date'         => (new DateTime())->format('Y-m-d H:i:s'),
                    'deliveryType' => AbstractConsignment::DELIVERY_TYPES_NAMES[$i],
                    'packageType'  => AbstractConsignment::PACKAGE_TYPE_PACKAGE_NAME,
                ]
            );

            $order      = $this->generateOrder($deliveryOptions);
            $orderLines = $this->generateOrderLines(3);

            $order->setOrderLines($orderLines);
            $order->setWeight($orderLines->sum('weight'));
            $orderCollection->push($order);
        }
        
        // Prepare mock response for the save API call
        $saveResponse = $this->prepareSaveResponse($orderCollection);
        
        // Set up the mock
        $mockCurl = $this->mockCurl();
        $mockCurl->shouldReceive('write')->once()->andReturnSelf();
        $mockCurl->shouldReceive('getResponse')->once()->andReturn($saveResponse);
        $mockCurl->shouldReceive('close')->once()->andReturnSelf();
        
        $savedOrderCollection = $orderCollection->save();
        self::assertEquals($savedOrderCollection->count(), $orderCollection->count());

        $i = 0;
        $savedOrderCollection->each(
            static function (Order $savedOrder) use (&$i, $orderCollection) {
                /**
                 * @var \MyParcelNL\Sdk\Model\Fulfilment\Order $originalOrder
                 */
                $originalOrder = $orderCollection->all()[$i];

                self::assertEquals(
                    3,
                    $savedOrder->getOrderLines()
                        ->count()
                );
                self::assertIsString($savedOrder->getUuid());
                self::assertIsString($savedOrder->getExternalIdentifier());
                self::assertIsString($savedOrder->getLanguage());
                self::assertIsString($savedOrder->getType());
                self::assertIsString($savedOrder->getStatus());

                self::assertArraySame(
                    $originalOrder->getInvoiceAddress()
                        ->toArray(),
                    $savedOrder->getInvoiceAddress()
                        ->toArray(),
                    'invoice address is not the same'
                );
                self::assertArraySame(
                    $originalOrder->getRecipient()
                        ->toArray(),
                    $savedOrder->getRecipient()
                        ->toArray(),
                    'recipient is not the same'
                );

                $savedOrder
                    ->getOrderLines()
                    ->each(static function (OrderLine $orderLine) {
                        self::assertIsString($orderLine->getUuid(), 'uuid is missing in order line');
                    });

                $i++;
            }
        );
    }

    /**
     * @throws \Exception
     */
    public function testSaveSendsTheExternalProductReference(): void
    {
        $item = $this->saveAndCaptureCustomsItem('catalog_item_abc123def456g');

        self::assertSame('catalog_item_abc123def456g', $item['external_product_reference']);
    }

    /**
     * @throws \Exception
     */
    public function testSaveSendsAnUnsetExternalProductReferenceAsNull(): void
    {
        self::assertSame(
            [
                'description'                => 'Shoes',
                'amount'                     => 2,
                'weight'                     => 500,
                'item_value'                 => ['amount' => 1000, 'currency' => 'EUR'],
                'classification'             => '640399',
                'country'                    => 'NL',
                'external_product_reference' => null,
            ],
            $this->saveAndCaptureCustomsItem(null)
        );
    }

    /**
     * Saves one order with one customs item and returns that item as it was sent.
     *
     * @throws \Exception
     */
    private function saveAndCaptureCustomsItem(?string $externalProductReference): array
    {
        $customsDeclaration = (new CustomsDeclaration())
            ->setContents(AbstractConsignment::PACKAGE_CONTENTS_COMMERCIAL_GOODS)
            ->setInvoice('1234');
        $customsDeclaration->setWeight(500);
        $customsDeclaration->addCustomsItem(
            (new MyParcelCustomsItem())
                ->setDescription('Shoes')
                ->setAmount(2)
                ->setWeight(500)
                ->setItemValue(1000)
                ->setClassification('640399')
                ->setCountry(AbstractConsignment::CC_NL)
                ->setExternalProductReference($externalProductReference)
        );

        $orderLines = $this->generateOrderLines();
        $order      = $this->generateOrder(
            DeliveryOptionsAdapterFactory::create(
                [
                    'carrier'      => CarrierPostNL::NAME,
                    'date'         => (new DateTime())->format('Y-m-d H:i:s'),
                    'deliveryType' => AbstractConsignment::DELIVERY_TYPE_STANDARD_NAME,
                    'packageType'  => AbstractConsignment::PACKAGE_TYPE_PACKAGE_NAME,
                ]
            )
        )
            ->setOrderLines($orderLines)
            ->setWeight($orderLines->sum('weight'))
            ->setCustomsDeclaration($customsDeclaration);

        $orderCollection = (new OrderCollection([$order]))->setApiKey($this->getApiKey());

        $body     = null;
        $mockCurl = $this->mockCurl();
        $mockCurl->shouldReceive('write')
            ->once()
            ->andReturnUsing(static function (...$arguments) use (&$body, $mockCurl) {
                $body = json_decode(end($arguments), true);

                return $mockCurl;
            });
        $mockCurl->shouldReceive('getResponse')->once()->andReturn($this->prepareSaveResponse($orderCollection));
        $mockCurl->shouldReceive('close')->once()->andReturnSelf();

        $orderCollection->save();

        return $body['data']['orders'][0]['shipment']['customs_declaration']['items'][0];
    }

    /**
     * @param  \MyParcelNL\Sdk\Adapter\DeliveryOptions\AbstractDeliveryOptionsAdapter $deliveryOptions
     *
     * @return \MyParcelNL\Sdk\Model\Fulfilment\Order
     * @throws \Exception
     */
    protected function generateOrder(AbstractDeliveryOptionsAdapter $deliveryOptions): Order
    {
        return (new Order())
            ->setStatus($this->faker->randomElement(['open', 'processing', 'completed']))
            ->setDeliveryOptions($deliveryOptions)
            ->setExternalIdentifier($this->faker->uuid)
            ->setFulfilmentPartnerIdentifier($this->faker->uuid)
            ->setInvoiceAddress($this->generateRecipient())
            ->setRecipient($this->generateRecipient())
            ->setLanguage('NL')
            ->setType($this->faker->word)
            ->setOrderDate((new DateTime())->format('Y-M-d'))
            ;
    }

    /**
     * @param  \MyParcelNL\Sdk\Model\Fulfilment\Product $product
     *
     * @return \MyParcelNL\Sdk\Model\Fulfilment\OrderLine
     */
    protected function generateOrderLine(Product $product): OrderLine
    {
        // Calculate random prices with or without vat
        $priceAfterVat = $this->faker->numberBetween(100, 10000);
        $vat           = (int) ($priceAfterVat * $this->faker->randomElement([0, 0.09, 0.21]));
        $price         = ($priceAfterVat - $vat);

        return (new OrderLine())
            ->setUuid($this->faker->uuid)
            ->setInstructions([
                'wrapping' => implode(' ', $this->faker->words(4)),
            ])
            ->setQuantity($this->faker->numberBetween(1, 20))
            ->setPrice($price)
            ->setPriceAfterVat($priceAfterVat)
            ->setVat($vat)
            ->setProduct($product);
    }

    /**
     * @param  int $amount
     *
     * @return \MyParcelNL\Sdk\Support\Collection
     */
    protected function generateOrderLines(int $amount = 1): Collection
    {
        $orderLines = new Collection();

        for ($i = 0; $i < $amount; $i++) {
            $product   = $this->generateProduct();
            $orderLine = $this->generateOrderLine($product);
            $orderLines->push($orderLine);
        }

        return $orderLines;
    }

    /**
     * @return \MyParcelNL\Sdk\Model\Fulfilment\Product
     */
    protected function generateProduct(): Product
    {
        return (new Product())
            ->setDescription(implode(' ', $this->faker->words(10)))
            ->setEan($this->faker->uuid)
            ->setExternalIdentifier($this->faker->uuid)
            ->setName(implode(' ', $this->faker->words(22)))
            ->setSku(str_pad((string) $this->faker->numberBetween(100, 1000), 10, '0', STR_PAD_LEFT))
            ->setUuid($this->faker->uuid)
            ->setHeight($this->faker->numberBetween(100, 1000))
            ->setLength($this->faker->numberBetween(100, 1000))
            ->setWeight($this->faker->numberBetween(100, 1000))
            ->setWidth($this->faker->numberBetween(100, 1000));
    }

    /**
     * @return \MyParcelNL\Sdk\Model\Recipient
     */
    protected function generateRecipient(): Recipient
    {
        return (new Recipient())
            ->setCc('NL')
            ->setCity($this->faker->city)
            ->setCompany($this->faker->company)
            ->setEmail($this->faker->email)
            ->setPerson(substr($this->faker->name(), 0, 50))
            ->setPhone($this->faker->phoneNumber)
            ->setPostalCode($this->faker->postcode)
            ->setStreet(substr($this->faker->streetAddress, 0, 40));
    }
    
    /**
     * Prepares a mock API response for saving orders
     * 
     * @param \MyParcelNL\Sdk\Collection\Fulfilment\OrderCollection $orderCollection
     * 
     * @return array
     */
    protected function prepareSaveResponse(OrderCollection $orderCollection): array
    {
        $responseData = [];
        
        // Copy all orders and assign UUIDs and other server-generated fields
        foreach ($orderCollection as $index => $order) {
            // Build the response data structure that matches what the API returns
            $orderData = [
                // Top-level order fields
                'uuid' => $order->getUuid() ?: "generated-uuid-{$index}",
                'external_identifier' => $order->getExternalIdentifier(),
                'fulfilment_partner_identifier' => $order->getFulfilmentPartnerIdentifier(),
                'language' => $order->getLanguage(),
                'order_date' => $order->getOrderDateString('Y-m-d H:i:s'),
                'status' => $order->getStatus(),
                'type' => $order->getType(),
                'order_shipments' => [],
                
                // Invoice address
                'invoice_address' => $order->getInvoiceAddress() ? $order->getInvoiceAddress()->toArray() : [],
                
                // Order lines with UUIDs
                'order_lines' => [],
                
                // Shipment data (nested structure expected by Order constructor)
                'shipment' => [
                    'recipient' => $order->getRecipient() ? $order->getRecipient()->toArray() : [],
                ]
            ];
            
            // Add order lines with UUIDs
            if ($order->getOrderLines()) {
                foreach ($order->getOrderLines() as $lineIndex => $orderLine) {
                    $lineData = $orderLine->toArray();
                    $lineData['uuid'] = $orderLine->getUuid() ?: "generated-line-uuid-{$index}-{$lineIndex}";
                    $orderData['order_lines'][] = $lineData;
                }
            }
            
            $responseData[] = $orderData;
        }
        
        return [
            'response' => json_encode([
                'data' => [
                    'orders' => $responseData
                ]
            ]),
            'headers' => [],
            'code' => 200
        ];
    }
}
