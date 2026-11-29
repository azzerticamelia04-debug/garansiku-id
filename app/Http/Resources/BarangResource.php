<?php

namespace App\Http\Resources;

use App\Services\GaransiService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BarangResource extends JsonResource
{
    /**
     * Mengubah satu data barang menjadi array JSON.
     * Sisa hari dan status warna dihitung otomatis setiap kali data ditampilkan.
     */
    public function toArray(Request $request): array
    {
        $garansi = app(GaransiService::class);
        $sisaHari = $garansi->hitungSisaHari($this->tanggal_expire);

        return [
            'id' => $this->id,
            'nama_barang' => $this->nama_barang,
            'tanggal_pembelian' => $this->tanggal_pembelian->format('Y-m-d'),
            'masa_garansi' => $this->masa_garansi,
            'satuan_garansi' => $this->satuan_garansi,
            'tanggal_expire' => $this->tanggal_expire->format('Y-m-d'),
            'harga' => $this->harga,
            'tempat_pembelian' => $this->tempat_pembelian,
            'jenis_barang' => $this->jenis_barang,
            'sisa_hari' => $sisaHari,
            'status_garansi' => $garansi->tentukanStatus($sisaHari),
        ];
    }
}
