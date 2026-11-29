<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel barang.
     */
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 150);
            $table->date('tanggal_pembelian');
            $table->integer('masa_garansi');
            $table->string('satuan_garansi', 10);
            $table->date('tanggal_expire');
            $table->decimal('harga', 15, 2);
            $table->string('tempat_pembelian', 150);
            $table->string('jenis_barang', 100);
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration (menghapus tabel barang).
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};