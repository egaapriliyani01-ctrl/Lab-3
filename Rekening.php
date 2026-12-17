<?php

declare(strict_types=1);

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0.0;
    private array $riwayatTransaksi = [];

    public function __construct(string $nomor, string $pemilik, float $saldoAwal = 0.0)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        if ($saldoAwal > 0) {
            $this->setor($saldoAwal);
        }
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayatTransaksi[] = sprintf("Setor: +%.2f | Saldo: %.2f", $jumlah, $this->saldo);

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayatTransaksi[] = sprintf("Tarik: -%.2f | Saldo: %.2f", $jumlah, $this->saldo);

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayatTransaksi[] = sprintf(
            "Transfer ke %s (%s): -%.2f | Saldo: %.2f",
            $tujuan->pemilik,
            $tujuan->nomor,
            $jumlah,
            $this->saldo
        );

        $tujuan->riwayatTransaksi[] = sprintf(
            "Terima transfer dari %s (%s): +%.2f | Saldo: %.2f",
            $this->pemilik,
            $this->nomor,
            $jumlah,
            $tujuan->saldo
        );

        return true;
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayatTransaksi;
    }
}
