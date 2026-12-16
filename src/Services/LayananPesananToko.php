<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Diskon;

class LayananPesananToko
{
    public function __construct(
        private readonly Kasir $kasir,
        private readonly Diskon $diskonBawaan
    ) {
    }

    public function prosesCheckout(float $subtotal, ?Diskon $diskonKhusus = null): array
    {
        $diskonDipakai = $diskonKhusus ?? $this->diskonBawaan;
        $totalBayar = $this->kasir->bayar($subtotal, $diskonDipakai);

        return [
            'subtotal' => $subtotal,
            'diskon_class' => $diskonDipakai::class,
            'total_bayar' => $totalBayar,
        ];
    }
}
