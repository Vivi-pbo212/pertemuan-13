<?php

// Kode awal sebelum refactor (melanggar OCP & DIP, serta berpotensi code smell)
class KasirAwal
{
    public function bayar(float $total, string $jenis): float
    {
        if ($jenis === 'pelajar') {
            return $total * 0.9;
        } elseif ($jenis === 'member') {
            return $total - 5000;
        }

        return $total;
    }
}
