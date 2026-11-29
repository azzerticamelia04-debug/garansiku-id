<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreBarangRequest extends FormRequest
{
    /**
     * Semua pengguna boleh menambah barang (aplikasi tanpa login).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Merapikan input sebelum divalidasi:
     * "Tahun " atau "TAHUN" diubah menjadi "tahun".
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->satuan_garansi)) {
            $this->merge([
                'satuan_garansi' => strtolower(trim($this->satuan_garansi)),
            ]);
        }
    }

    /**
     * Aturan validasi. Perhatikan: tanggal_expire TIDAK ada di sini
     * karena dihitung oleh backend, bukan dikirim pengguna.
     */
    public function rules(): array
    {
        return [
            'nama_barang' => ['required', 'string', 'max:150'],
            'tanggal_pembelian' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'masa_garansi' => ['required', 'integer', 'min:1', 'max:100'],
            'satuan_garansi' => ['required', 'in:bulan,tahun'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'tempat_pembelian' => ['required', 'string', 'max:150'],
            'jenis_barang' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * Pesan error dalam bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'date_format' => 'Format :attribute harus YYYY-MM-DD (contoh: 2025-11-28).',
            'before_or_equal' => ':attribute tidak boleh lebih dari hari ini.',
            'in' => ':attribute harus berisi "bulan" atau "tahun".',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute melebihi batas maksimal (:max).',
        ];
    }

    /**
     * Nama kolom yang tampil ramah di pesan error.
     */
    public function attributes(): array
    {
        return [
            'nama_barang' => 'Nama barang',
            'tanggal_pembelian' => 'Tanggal pembelian',
            'masa_garansi' => 'Lama garansi',
            'satuan_garansi' => 'Satuan garansi',
            'harga' => 'Harga',
            'tempat_pembelian' => 'Tempat pembelian',
            'jenis_barang' => 'Jenis barang',
        ];
    }

    /**
     * Jika validasi gagal, kembalikan JSON dengan status 422
     * (bukan redirect ke halaman lain).
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors(),
        ], 422));
    }
}