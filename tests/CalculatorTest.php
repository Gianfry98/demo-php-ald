<?php

declare(strict_types=1);

namespace Demo\Tests;

use Demo\Calculator;
use PHPUnit\Framework\TestCase;

final class CalculatorTest extends TestCase
{
    public function testAddReturnsSum(): void
    {
        $calculator = new Calculator();

        self::assertSame(5, $calculator->add(2, 3));
    }

    public function testDivideReturnsQuotient(): void
    {
        $calculator = new Calculator();

        self::assertSame(2.5, $calculator->divide(5, 2));
    }

    public function testDivideByZeroThrowsException(): void
    {
        $calculator = new Calculator();

        $this->expectException(\InvalidArgumentException::class);

        $calculator->divide(10, 0);
    }
}
