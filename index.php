<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Contracts/Diskon.php';
require_once __DIR__ . '/src/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/src/Discounts/DiskonMember.php';
require_once __DIR__ . '/src/Discounts/TanpaDiskon.php';
require_once __DIR__ . '/src/Services/Kasir.php';
require_once __DIR__ . '/src/Services/LayananPesananToko.php';

use App\Discounts\DiskonMember;
use App\Discounts\DiskonPelajar;
use App\Discounts\TanpaDiskon;
use App\Services\Kasir;
use App\Services\LayananPesananToko;

$kasir = new Kasir();

echo "Bayar Pelajar (100000): " . $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
echo "Bayar Member  (100000): " . $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
echo "Tanpa Diskon  (100000): " . $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;

$layananToko = new LayananPesananToko($kasir, new DiskonPelajar());
$hasil = $layananToko->prosesCheckout(100000);
echo "Checkout Layanan Toko: " . json_encode($hasil) . PHP_EOL;
