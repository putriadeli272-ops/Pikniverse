<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$dian = User::where('email', 'dian@gmail.com')->first();
if ($dian) {
    $dian->points = 22;
    $dian->save();
    echo "Dian Saraswati: 22 Poin (Siap tukar 20 Poin Paket A)\n";
}

$budi = User::where('email', 'budi@gmail.com')->first();
if ($budi) {
    $budi->points = 64;
    $budi->save();
    echo "Budi Santoso: 64 Poin (Siap tukar 60 Poin Paket B)\n";
}

$putri = User::where('email', 'putriadeli272@gmail.com')->first();
if ($putri) {
    $putri->points = 0;
    $putri->save();
    echo "Putri Adelia: 0 Poin (Siap uji coba dapat +2 Poin saat pesan)\n";
}
