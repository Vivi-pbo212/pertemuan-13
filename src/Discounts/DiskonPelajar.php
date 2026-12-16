<?php

declare(strict_types=1);

namespace App\Discounts;

use App\Contracts\Diskon;

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}
