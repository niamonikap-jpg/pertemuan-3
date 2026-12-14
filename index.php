<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

$rekNia = new Rekening('001', 'Nia Monika Putri', 500000);
$rekTujuan = new Rekening('002', 'Siti Aminah', 100000);

$rekNia->setor(250000);
$rekNia->tarik(150000);
$rekNia->transfer($rekTujuan, 200000);

echo "Saldo Rekening Nia: " . number_format($rekNia->getSaldo(), 2) . "\n";
echo "Saldo Rekening Tujuan: " . number_format($rekTujuan->getSaldo(), 2) . "\n";

echo "\nRiwayat Rekening Nia:\n";
foreach ($rekNia->getRiwayat() as $log) {
    echo "- {$log}\n";
}

$siswa = new Siswa('Nia Monika Putri', 92);
echo "\nSiswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

/*
 * Contoh akses ilegal yang ditolak PHP:
 * 1. $rekNia->saldo = 999999999;
 *    -> Fatal error: Uncaught Error: Cannot access private property Rekening::$saldo
 *
 * 2. $siswa->nilai = 150;
 *    -> Fatal error: Uncaught Error: Cannot access private property Siswa::$nilai
 */
