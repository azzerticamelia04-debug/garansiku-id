<?php

namespace App\Services;

use Carbon\Carbon;
use InvalidArgumentException;

class GaransiService
{
    /**
     * Daftar satuan garansi yang diperbolehkan.
     */
    private const SATUAN_VALID = ['bulan', 'tahun'];

    /**
     * Menghitung tanggal berakhirnya garansi.
     * Rumus: tanggal pembelian + lama garansi.
     * Contoh: 2025-11-28 + 2 tahun = 2027-11-28.
     */
    public function hitungTanggalExpire(string $tanggalPembelian, int $masaGaransi, string $satuanGaransi): Carbon
    {
        $satuan = strtolower($satuanGaransi);

        if (!in_array($satuan, self::SATUAN_VALID, true)) {
            throw new InvalidArgumentException("Satuan garansi tidak valid: {$satuanGaransi}");
        }

        if ($masaGaransi < 1) {
            throw new InvalidArgumentException('Masa garansi harus minimal 1.');
        }

        $tanggal = Carbon::parse($tanggalPembelian)->startOfDay();

        // "NoOverflow" mencegah tanggal meloncat ke bulan berikutnya,
        // misalnya 31 Jan + 1 bulan menjadi 28 Feb (bukan 3 Mar).
        if ($satuan === 'bulan') {
            return $tanggal->addMonthsNoOverflow($masaGaransi);
        }

        return $tanggal->addYearsNoOverflow($masaGaransi);
    }

    /**
     * Menghitung sisa hari garansi dari hari ini.
     * Hasil positif = masih berlaku, 0 = berakhir hari ini, negatif = sudah berakhir.
     */
    public function hitungSisaHari(Carbon|string $tanggalExpire): int
    {
        $expire = Carbon::parse($tanggalExpire)->startOfDay();

        return (int) Carbon::today()->diffInDays($expire, false);
    }

    /**
     * Menentukan status dan warna berdasarkan sisa hari garansi.
     */
    public function tentukanStatus(int $sisaHari): array
    {
        if ($sisaHari < 0) {
            return ['kode' => 'expired', 'label' => 'Garansi berakhir', 'warna' => 'abu-abu'];
        }

        if ($sisaHari === 0) {
            return ['kode' => 'hari_ini', 'label' => 'Hari ini expired', 'warna' => 'merah'];
        }

        if ($sisaHari <= 7) {
            return ['kode' => 'merah', 'label' => 'Segera berakhir', 'warna' => 'merah'];
        }

        if ($sisaHari <= 14) {
            return ['kode' => 'oranye', 'label' => 'Hampir berakhir', 'warna' => 'oranye'];
        }

        if ($sisaHari <= 30) {
            return ['kode' => 'kuning', 'label' => 'Perlu diperhatikan', 'warna' => 'kuning'];
        }

        return ['kode' => 'hijau', 'label' => 'Garansi aman', 'warna' => 'hijau'];
    }
}