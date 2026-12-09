<?php

require_once 'Rekening.php';
require_once 'Siswa.php';

if (PHP_SAPI !== 'cli') {
    echo "<pre>";
}

// Uji sesuai contoh di template
$a = new Rekening('001', 'Andi');
$a->setor(100000);
echo "Saldo awal {$a->getPemilik()}: " . $a->getSaldo() . "\n";

// Uji setor tidak valid (<= 0), tarik, dan transfer
$b = new Rekening('002', 'Budi');
echo "Setor -5000: " . ($a->setor(-5000) ? 'Berhasil' : 'Gagal') . "\n";
echo "Tarik 20000: " . ($a->tarik(20000) ? 'Berhasil' : 'Gagal') . "\n";
echo "Tarik 500000 (melebihi saldo): " . ($a->tarik(500000) ? 'Berhasil' : 'Gagal') . "\n";
echo "Transfer 30000 ke Budi: " . ($a->transfer($b, 30000) ? 'Berhasil' : 'Gagal') . "\n";

echo "\nSaldo akhir {$a->getPemilik()}: Rp " . number_format($a->getSaldo(), 0, ',', '.') . "\n";
echo "Riwayat {$a->getPemilik()}:\n";
foreach ($a->getRiwayat() as $item) {
    echo " - {$item}\n";
}

echo "\nSaldo akhir {$b->getPemilik()}: Rp " . number_format($b->getSaldo(), 0, ',', '.') . "\n";
echo "Riwayat {$b->getPemilik()}:\n";
foreach ($b->getRiwayat() as $item) {
    echo " - {$item}\n";
}

// Uji class Siswa
echo "\n=== UJI CLASS SISWA ===\n";
$siswa = new Siswa();
echo "Set nama kosong: " . ($siswa->setNama('   ') ? 'Berhasil' : 'Gagal') . "\n";
echo "Set nama valid: " . ($siswa->setNama('Siti Aminah') ? 'Berhasil' : 'Gagal') . "\n";
echo "Set nilai 150 (di luar 0-100): " . ($siswa->setNilai(150) ? 'Berhasil' : 'Gagal') . "\n";
echo "Set nilai 90: " . ($siswa->setNilai(90) ? 'Berhasil' : 'Gagal') . "\n";
echo "Data Siswa -> Nama: {$siswa->getNama()}, Nilai: {$siswa->getNilai()}\n";

/*
 * 2 CONTOH AKSES ILEGAL YANG DITOLAK PHP
 *
 * Contoh 1: Mengubah properti private $saldo pada Rekening secara langsung
 * dari luar class.
 *
 *   $a->saldo = 99999999;
 *
 * Error PHP yang dihasilkan:
 * Fatal error: Uncaught Error: Cannot access private property Rekening::$saldo
 *
 * Contoh 2: Mengakses atau mengubah properti private $nilai pada Siswa
 * secara langsung tanpa melalui setter setNilai().
 *
 *   $siswa->nilai = 1000;
 *
 * Error PHP yang dihasilkan:
 * Fatal error: Uncaught Error: Cannot access private property Siswa::$nilai
 */

if (PHP_SAPI !== 'cli') {
    echo "</pre>";
}