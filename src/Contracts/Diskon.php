<?php

declare(strict_types=1);

namespace App\Contracts;

interface Diskon
{
    public function hitung(float $total): float;
}
