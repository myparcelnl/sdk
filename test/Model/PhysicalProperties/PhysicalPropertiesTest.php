<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Model\PhysicalProperties;

use MyParcelNL\Sdk\Model\PhysicalProperties;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

class PhysicalPropertiesTest extends TestCase
{
    public function testDefaults()
    {
        $physicalProperties = new PhysicalProperties();

        $this->assertEquals(10, $physicalProperties->getWeight());
        $this->assertEquals(10, $physicalProperties->getLength());
        $this->assertEquals(10, $physicalProperties->getWidth());
        $this->assertEquals(10, $physicalProperties->getHeight());
    }

    public function testConstructor()
    {
        $array = [
            'weight' => $this->faker->numberBetween(200, 10000),
            'length' => $this->faker->numberBetween(1, 100),
            'width'  => $this->faker->numberBetween(1, 100),
            'height' => $this->faker->numberBetween(1, 100),
        ];

        $physicalProperties = new PhysicalProperties($array);

        $this->assertEquals($array['weight'], $physicalProperties->getWeight());
        $this->assertEquals($array['length'], $physicalProperties->getLength());
        $this->assertEquals($array['width'], $physicalProperties->getWidth());
        $this->assertEquals($array['height'], $physicalProperties->getHeight());
    }
}
