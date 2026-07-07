<?php

declare(strict_types=1);

namespace Demo\Tests;

use Demo\Greeter;
use PHPUnit\Framework\TestCase;

final class GreeterTest extends TestCase
{
    public function testGreetReturnsMessageWithName(): void
    {
        $greeter = new Greeter();

        self::assertSame('Hello, SonarQube!', $greeter->greet('SonarQube'));
    }

    public function testGreetReturnsGuestForBlankName(): void
    {
        $greeter = new Greeter();

        self::assertSame('Hello, guest!', $greeter->greet('   '));
    }
}
