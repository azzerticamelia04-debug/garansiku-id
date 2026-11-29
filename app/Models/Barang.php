<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    /**
     * Nama tabel ditulis manual karena Laravel secara bawaan
     * mencari tabel "barangs" (bentuk jamak bahasa Inggris).
     */
    protected $table = 'barang';

    /**
     * Kolom yang boleh diisi lewat create() / fill().
     */
    protected $fillable = [
        'nama_barang',
        'tanggal_pembelian',
        'masa_garansi',
        'satuan_garansi',
        'tanggal_expire',
        'harga',
        'tempat_pembelian',
        'jenis_barang',
    ];

    /**
     * Pengubah tipe data otomatis saat data dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'tanggal_pembelian' => 'date:Y-m-d',
            'tanggal_expire' => 'date:Y-m-d',
            'masa_garansi' => 'integer',
            'harga' => 'decimal:2',
        ];
    }
}