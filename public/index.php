<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Demo\Calculator;
use Demo\Greeter;

$greeter = new Greeter();
$calculator = new Calculator();

echo $greeter->greet('SonarQube') . PHP_EOL;
echo '2 + 3 = ' . $calculator->add(2, 3) . PHP_EOL;
