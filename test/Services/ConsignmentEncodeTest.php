<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Services;

use MyParcelNL\Sdk\Services\ConsignmentEncode;
use MyParcelNL\Sdk\Test\Bootstrap\ConsignmentTestCase;

/**
 * Covers the external product reference in the customs items of a shipment request.
 */
class ConsignmentEncodeTest extends ConsignmentTestCase
{
    /**
     * @return array<string, array{string|null}>
     */
    public static function provideTestApiEncodeSendsTheExternalProductReferenceData(): array
    {
        return [
            'with a reference'    => ['catalog_item_abc123def456g'],
            'without a reference' => [null],
        ];
    }

    /**
     * @dataProvider provideTestApiEncodeSendsTheExternalProductReferenceData
     * @throws \Exception
     */
    public function testApiEncodeSendsTheExternalProductReference(?string $externalProductReference): void
    {
        $consignment = $this->generateConsignment(
            $this->getDefaultAddress('CA') + [self::CUSTOMS_DECLARATION => $this->getDefaultCustomsDeclaration()],
            true
        );
        $consignment->getItems()[0]->setExternalProductReference($externalProductReference);

        $item = (new ConsignmentEncode([$consignment]))->apiEncode()['customs_declaration']['items'][0];

        self::assertArrayHasKey('external_product_reference', $item);
        self::assertSame($externalProductReference, $item['external_product_reference']);
    }
}
