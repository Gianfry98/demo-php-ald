<?php

declare(strict_types=1);

namespace Demo;

final class Calculator
{
    public function add(int $left, int $right): int
    {
        return $left + $right;
    }

    public function divide(int $left, int $right): float
    {
        if ($right === 0) {
            throw new \InvalidArgumentException('Cannot divide by zero.');
        }

        return $left / $right;
    }
}
