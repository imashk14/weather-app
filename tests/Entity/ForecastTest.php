<?php

namespace App\Tests\Entity;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ForecastTest extends TestCase
{
    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(int $celcius, float $expectedFahrenheit): void
    {
        $forecast = new \App\Entity\Forecast();
        $forecast->setTemperature($celcius);

        $this->assertEqualsWithDelta($expectedFahrenheit, $forecast->getFahrenheit(), 0.01);
    }

    public static function dataGetFahrenheit(): array
    {
        return [
            [0, 32.0],
            [100, 212.0],
            [-100, -148.0],
            [-40, -40.0],
            [37, 98.6],
            [-273, -459.4],
            [20, 68.0],
            [-18, -0.4],
            [1, 33.8],
            [50, 122.0],
        ];
    }
}
