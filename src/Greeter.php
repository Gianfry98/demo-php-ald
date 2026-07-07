<?php

declare(strict_types=1);

namespace Demo;

final class Greeter
{
    public function greet(string $name): string
    {
        $cleanName = trim($name);

        if ($cleanName === '') {
            return 'Hello, guest!';
        }

        return sprintf('Hello, %s!', $cleanName);
    }
}
