<?php
declare(strict_types=1);

namespace App\Core;

final class Money
{
    public static function format(float $amount): string
    {
        $decimals = fmod($amount, 1.0) === 0.0 ? 0 : 2;

        return number_format($amount, $decimals, ',', ' ') . ' ₽';
    }
}
