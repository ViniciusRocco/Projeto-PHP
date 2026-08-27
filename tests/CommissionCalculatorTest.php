<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Services\CommissionCalculator;

$cases = [
    [100.00, 5.00], [1000.00, 50.00], [1000.01, 100.00],
    [10000.00, 1000.00], [10000.01, 2000.00], [15000.00, 3000.00],
];

foreach ($cases as [$price, $expected]) {
    $actual = CommissionCalculator::calculate($price);
    if (abs($actual - $expected) > 0.001) {
        fwrite(STDERR, "Falha para {$price}: esperado {$expected}, obtido {$actual}." . PHP_EOL);
        exit(1);
    }
}

echo 'CommissionCalculator: 6 testes aprovados.' . PHP_EOL;
