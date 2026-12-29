<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Model;

use MyParcelNL\Sdk\Model\MyParcelCustomsItem;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

/**
 * Covers the optional external product reference of a customs item.
 */
class MyParcelCustomsItemTest extends TestCase
{
    public function testSetExternalProductReference(): void
    {
        $item = new MyParcelCustomsItem();
        self::assertNull($item->getExternalProductReference());

        $item->setExternalProductReference('catalog_item_abc123def456g');
        self::assertSame('catalog_item_abc123def456g', $item->getExternalProductReference());

        $item->setExternalProductReference(null);
        self::assertNull($item->getExternalProductReference());
    }
}
