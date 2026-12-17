<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

$rekeningEga = new Rekening('001', 'Ega Apriliani');
$rekeningEga->setor(100000);
$rekeningEga->tarik(25000);

$rekeningTujuan = new Rekening('002', 'Teman Kelas');
$rekeningEga->transfer($rekeningTujuan, 30000);

echo "Saldo Ega: " . $rekeningEga->getSaldo() . "\n";
echo "Saldo Tujuan: " . $rekeningTujuan->getSaldo() . "\n";
foreach ($rekeningEga->getRiwayat() as $log) {
    echo "- {$log}\n";
}

echo str_repeat('-', 50) . "\n";

$siswa = new Siswa('Ega Apriliani', 90);
echo "Siswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

/*
 * Contoh akses ilegal yang ditolak PHP:
 * 1. Mengakses properti private secara langsung dari luar class:
 *    echo $rekeningEga->saldo;
 *    -> Fatal error: Uncaught Error: Cannot access private property Rekening::$saldo
 *
 * 2. Memanggil method private/tidak ada atau mengisi nilai di luar batas validasi setter:
 *    $siswa->setNilai(150);
 *    -> Fatal error / Uncaught InvalidArgumentException karena nilai di luar 0-100.
 */
