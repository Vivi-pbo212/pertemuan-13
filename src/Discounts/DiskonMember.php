<?php

declare(strict_types=1);

namespace App\Discounts;

use App\Contracts\Diskon;

class DiskonMember implements Diskon
{
    private const POTONGAN = 5000.0;

    public function hitung(float $total): float
    {
        return max(0.0, $total - self::POTONGAN);
    }
}
