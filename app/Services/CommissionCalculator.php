<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

class CommissionCalculator

{
    public static function rate(float $price): float
    {
        if ($price < 0) {
            throw new InvalidArgumentException('O valor do serviço não pode ser negativo.');
        }


        if ($price > 10000) {
            return 0.20;
        }
        if ($price > 1000) {
            return 0.10;
        }
        return 0.05;
    }

    public static function calculate(float $price): float
    {
        
        return round($price * self::rate($price), 2);
    }
}
