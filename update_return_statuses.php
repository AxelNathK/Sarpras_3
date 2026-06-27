<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
    ->where('STATUS_PEMINJAMAN_INV', 'Pengembalian Ditolak')
    ->update(['STATUS_PEMINJAMAN_INV' => 'Dikembalikan, Kondisi Invalid']);

Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
    ->where('STATUS_PEMINJAMAN_INV', 'Pengembalian Diterima')
    ->update(['STATUS_PEMINJAMAN_INV' => 'Dikembalikan, Kondisi Valid']);

Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
    ->where('STATUS_PEMINJAMAN', 'Pengembalian Ditolak')
    ->update(['STATUS_PEMINJAMAN' => 'Dikembalikan, Kondisi Invalid']);

Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
    ->where('STATUS_PEMINJAMAN', 'Pengembalian Diterima')
    ->update(['STATUS_PEMINJAMAN' => 'Dikembalikan, Kondisi Valid']);

echo json_encode([
    'valid_inv' => Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
        ->where('STATUS_PEMINJAMAN_INV', 'Dikembalikan, Kondisi Valid')
        ->count(),
    'invalid_inv' => Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
        ->where('STATUS_PEMINJAMAN_INV', 'Dikembalikan, Kondisi Invalid')
        ->count(),
    'valid_header' => Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
        ->where('STATUS_PEMINJAMAN', 'Dikembalikan, Kondisi Valid')
        ->count(),
    'invalid_header' => Illuminate\Support\Facades\DB::table('tr_peminjaman_inventaris')
        ->where('STATUS_PEMINJAMAN', 'Dikembalikan, Kondisi Invalid')
        ->count(),
], JSON_PRETTY_PRINT);
