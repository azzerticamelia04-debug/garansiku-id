<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Resources\BarangResource;
use App\Http\Traits\ApiResponse;
use App\Models\Barang;
use App\Services\GaransiService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Throwable;

class BarangController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly GaransiService $garansi
    ) {
    }

    /**
     * GET /api/barang
     * Menampilkan semua barang. Urutan: garansi paling cepat habis di atas,
     * garansi yang sudah berakhir di bagian bawah.
     */
    public function index(): JsonResponse
    {
        try {
            $daftar = Barang::all()
                ->sortBy(function (Barang $barang) {
                    $sisa = $this->garansi->hitungSisaHari($barang->tanggal_expire);

                    return $sisa < 0 ? [1, -$sisa] : [0, $sisa];
                })
                ->values();

            return $this->sukses(
                'Daftar barang berhasil diambil',
                BarangResource::collection($daftar)->resolve()
            );
        } catch (Throwable $e) {
            report($e);

            return $this->gagal('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * GET /api/barang/{id}
     * Menampilkan detail satu barang.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $barang = Barang::find($id);

            if (!$barang) {
                return $this->gagal('Barang tidak ditemukan', 404);
            }

            return $this->sukses(
                'Detail barang berhasil diambil',
                (new BarangResource($barang))->resolve()
            );
        } catch (Throwable $e) {
            report($e);

            return $this->gagal('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * POST /api/barang
     * Menyimpan barang baru. tanggal_expire dihitung oleh backend.
     */
    public function store(StoreBarangRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $tanggalExpire = $this->garansi->hitungTanggalExpire(
                $data['tanggal_pembelian'],
                (int) $data['masa_garansi'],
                $data['satuan_garansi']
            );

            $barang = Barang::create([
                ...$data,
                'tanggal_expire' => $tanggalExpire->toDateString(),
            ]);

            return $this->sukses(
                'Barang berhasil ditambahkan',
                (new BarangResource($barang))->resolve(),
                201
            );
        } catch (InvalidArgumentException $e) {
            return $this->gagal($e->getMessage(), 400);
        } catch (Throwable $e) {
            report($e);

            return $this->gagal('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * DELETE /api/barang/{id}
     * Menghapus barang.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $barang = Barang::find($id);

            if (!$barang) {
                return $this->gagal('Barang tidak ditemukan', 404);
            }

            $barang->delete();

            return $this->sukses('Barang berhasil dihapus');
        } catch (Throwable $e) {
            report($e);

            return $this->gagal('Terjadi kesalahan pada server', 500);
        }
    }
}