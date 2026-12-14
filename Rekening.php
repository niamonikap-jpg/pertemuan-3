<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo;

    /** @var array<int, string> */
    private array $riwayatTransaksi = [];

    public function __construct(string $nomor, string $pemilik, float $saldoAwal = 0.0)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->saldo = max(0.0, $saldoAwal);
        $this->riwayatTransaksi[] = "Akun dibuat ({$this->nomor} - {$this->pemilik}) dengan saldo awal "
            . number_format($this->saldo, 2);
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayatTransaksi[] = 'Setor: +' . number_format($jumlah, 2)
            . ' | Saldo: ' . number_format($this->saldo, 2);

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayatTransaksi[] = 'Tarik: -' . number_format($jumlah, 2)
            . ' | Saldo: ' . number_format($this->saldo, 2);

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayatTransaksi[] = "Transfer ke {$tujuan->nomor} ({$tujuan->pemilik}): -"
            . number_format($jumlah, 2) . ' | Saldo: ' . number_format($this->saldo, 2);
        $tujuan->riwayatTransaksi[] = "Transfer dari {$this->nomor} ({$this->pemilik}): +"
            . number_format($jumlah, 2) . ' | Saldo: ' . number_format($tujuan->saldo, 2);

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return array<int, string> */
    public function getRiwayat(): array
    {
        return $this->riwayatTransaksi;
    }
}
