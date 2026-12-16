<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Diskon;

class Kasir
{
    public function bayar(float $total, Diskon $diskon): float
    {
        return $diskon->hitung($total);
    }
}
