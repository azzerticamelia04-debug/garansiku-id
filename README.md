# Garansiku.Id

Aplikasi web untuk mencatat barang yang dibeli dan memantau masa garansinya. Pengguna cukup memasukkan data pembelian, lalu aplikasi menghitung tanggal berakhirnya garansi, sisa harinya, dan menandai barang dengan warna sesuai tingkat urgensi.

## Tujuan Aplikasi

Memudahkan pengguna mengetahui barang mana yang masa garansinya hampir habis atau sudah kedaluwarsa, sehingga garansi tidak terlewat saat barang membutuhkan klaim atau servis.

## Teknologi yang Digunakan

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel 13, RESTful API, Eloquent ORM |
| Frontend | HTML5, CSS3, JavaScript Vanilla, Fetch API |
| Database | MySQL 8.4 |
| Format data | JSON |
| Version control | Git dan GitHub |
| Containerization | Docker dan Docker Compose |
| Arsitektur | Client-Server (frontend sebagai client, REST API Laravel sebagai server) |

## Fitur Aplikasi

1. Halaman utama Garansiku.Id.
2. Daftar barang dalam bentuk kartu (card).
3. Tambah barang melalui tombol **Tambah Barang** dengan formulir modal (pop-up).
4. Data tersimpan di database MySQL.
5. Tanggal berakhirnya garansi dihitung otomatis oleh backend.
6. Sisa hari garansi dihitung otomatis dari tanggal hari ini.
7. Pengelompokan tampilan berdasarkan sisa masa garansi (badge berwarna).
8. Hapus barang yang tidak diperlukan.
9. Notifikasi saat data berhasil ditambahkan atau dihapus.
10. Pesan kesalahan jika validasi gagal atau server tidak dapat dihubungi.
11. Tampilan loading saat data diambil dan pesan jika data kosong.

### Aturan warna garansi

| Sisa garansi | Warna badge |
|---|---|
| Berakhir hari ini | Merah (teks "hari ini expired") |
| 1 sampai 7 hari | Merah |
| 8 sampai 14 hari | Oranye |
| 15 sampai 30 hari | Kuning |
| Lebih dari 30 hari | Hijau |
| Sudah berakhir | Abu-abu |

Contoh perhitungan: Samsung S26 Ultra dibeli 28/11/2025 dengan garansi 2 tahun, maka garansi berakhir 28/11/2027.

## Struktur Database

Nama database: `garansiku_db`. Tabel utama: `barang` (dibuat dengan migration Laravel).

| No | Kolom | Tipe data | Keterangan |
|---|---|---|---|
| 1 | `id` | BIGINT | Primary key, identitas barang |
| 2 | `nama_barang` | VARCHAR(150) | Nama barang |
| 3 | `tanggal_pembelian` | DATE | Tanggal pembelian barang |
| 4 | `masa_garansi` | INT | Lama garansi dalam angka |
| 5 | `satuan_garansi` | VARCHAR(10) | Satuan garansi (`bulan` atau `tahun`) |
| 6 | `tanggal_expire` | DATE | Tanggal berakhirnya garansi (dihitung backend) |
| 7 | `harga` | DECIMAL(15,2) | Harga pembelian barang |
| 8 | `tempat_pembelian` | VARCHAR(150) | Lokasi atau toko pembelian |
| 9 | `jenis_barang` | VARCHAR(100) | Kategori atau jenis barang |
| 10 | `created_at` | TIMESTAMP | Waktu data dibuat |
| 11 | `updated_at` | TIMESTAMP | Waktu data diperbarui |

## Daftar Endpoint API

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/barang` | Menampilkan semua barang |
| GET | `/api/barang/{id}` | Menampilkan detail barang |
| POST | `/api/barang` | Menambahkan barang |
| DELETE | `/api/barang/{id}` | Menghapus barang |

Format request dan response adalah JSON. Nilai `tanggal_expire` tidak diambil dari input pengguna, melainkan selalu dihitung oleh backend.

### Contoh request `POST /api/barang`

```json
{
  "nama_barang": "Samsung S26 Ultra",
  "tanggal_pembelian": "2025-11-28",
  "masa_garansi": 2,
  "satuan_garansi": "tahun",
  "harga": 15000000,
  "tempat_pembelian": "Hartono Mall",
  "jenis_barang": "Elektronik"
}
```

### Contoh response berhasil (201)

```json
{
  "success": true,
  "message": "Barang berhasil ditambahkan",
  "data": {
    "id": 1,
    "nama_barang": "Samsung S26 Ultra",
    "tanggal_pembelian": "2025-11-28",
    "masa_garansi": 2,
    "satuan_garansi": "tahun",
    "tanggal_expire": "2027-11-28",
    "harga": "15000000.00",
    "tempat_pembelian": "Hartono Mall",
    "jenis_barang": "Elektronik",
    "sisa_hari": 364,
    "status_garansi": {
      "kode": "hijau",
      "label": "Garansi aman",
      "warna": "hijau"
    }
  }
}
```

### Contoh response validasi gagal (422)

```json
{
  "success": false,
  "message": "Validasi gagal",
  "errors": {
    "masa_garansi": ["Lama garansi minimal 1."]
  }
}
```

### Status code HTTP

| Kode | Arti |
|---|---|
| 200 | Permintaan berhasil |
| 201 | Data berhasil dibuat |
| 400 | Permintaan tidak valid |
| 404 | Data atau endpoint tidak ditemukan |
| 405 | Method HTTP tidak diizinkan |
| 422 | Validasi input gagal |
| 500 | Terjadi kesalahan server |

## Struktur Folder Penting

```
app/
  Http/
    Controllers/BarangController.php   Menerima request dan mengirim response
    Requests/StoreBarangRequest.php    Validasi data barang
    Resources/BarangResource.php       Bentuk JSON barang (termasuk sisa hari dan status)
    Traits/ApiResponse.php             Format response JSON seragam
  Models/Barang.php                    Model Eloquent tabel barang
  Services/GaransiService.php          Logika hitung tanggal expire, sisa hari, dan status warna
bootstrap/app.php                      Registrasi route API dan penanganan error JSON
database/migrations/                   Migration tabel barang
resources/views/garansiku.blade.php    Halaman frontend (HTML, CSS, JavaScript)
routes/api.php                         Route REST API
routes/web.php                         Route halaman utama
docker/entrypoint.sh                   Menjalankan migration lalu aplikasi di dalam container
Dockerfile                             Image aplikasi Laravel
docker-compose.yml                     Layanan aplikasi dan MySQL
```

## Instalasi dan Menjalankan dengan Docker (Disarankan)

Dengan cara ini **tidak perlu menginstal PHP, Composer, maupun MySQL**. Semuanya berjalan di dalam container.

### Prasyarat

- [Git](https://git-scm.com/downloads)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (pada Windows gunakan backend WSL 2)

Pastikan Docker sudah berjalan:

```bash
docker --version
docker compose version
```

### Langkah menjalankan

```bash
git clone https://github.com/azzerticamelia04-debug/garansiku-id.git
cd garansiku-id
docker compose up -d --build
```

Proses pertama membutuhkan beberapa menit (mengunduh image dan paket Composer). Setelah selesai:

- Aplikasi: <http://localhost:8000>
- MySQL dari komputer host: `127.0.0.1` port `3307` (user `garansiku`, password `garansiku_pass`, database `garansiku_db`)

Tabel database dibuat otomatis oleh migration saat container aplikasi menyala.

### Perintah Docker yang sering dipakai

| Tujuan | Perintah |
|---|---|
| Bangun dan jalankan | `docker compose up -d --build` |
| Jalankan (image sudah ada) | `docker compose up -d` |
| Lihat status container | `docker compose ps` |
| Lihat log aplikasi | `docker compose logs -f app` (keluar dengan `Ctrl+C`) |
| Hentikan sementara | `docker compose stop` |
| Nyalakan lagi | `docker compose start` |
| Hentikan dan hapus container (data tetap aman) | `docker compose down` |
| Hapus container **dan seluruh data database** | `docker compose down -v` |

Data MySQL disimpan di volume Docker `mysql_data`, sehingga tidak hilang ketika container dihentikan atau dihapus (selama tidak memakai opsi `-v`).

Setelah mengubah kode, jalankan `docker compose up -d --build` agar image diperbarui.

### Variabel environment

Semua pengaturan memiliki nilai bawaan dan dapat diubah lewat file `.env` di folder proyek atau variabel environment saat menjalankan perintah, misalnya `APP_PORT=8080 docker compose up -d`.

| Variabel | Bawaan | Keterangan |
|---|---|---|
| `APP_PORT` | `8000` | Port aplikasi di komputer host |
| `DB_FORWARD_PORT` | `3307` | Port MySQL di komputer host |
| `DB_DATABASE` | `garansiku_db` | Nama database |
| `DB_USERNAME` | `garansiku` | User database |
| `DB_PASSWORD` | `garansiku_pass` | Password user database |
| `DB_ROOT_PASSWORD` | `root_pass` | Password root MySQL |
| `APP_KEY` | dibuat otomatis | Jika kosong, dibuat sementara setiap container menyala |
| `APP_ENV` | `production` | Lingkungan aplikasi |
| `APP_DEBUG` | `false` | Mode debug |

## Menjalankan Secara Lokal (Tanpa Docker)

### Prasyarat

- PHP 8.3 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`)
- Composer 2
- MySQL 8

### Langkah

1. Clone repository dan masuk ke foldernya.

   ```bash
   git clone https://github.com/azzerticamelia04-debug/garansiku-id.git
   cd garansiku-id
   ```

2. Buat database dan user di MySQL.

   ```sql
   CREATE DATABASE garansiku_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'garansiku'@'localhost' IDENTIFIED BY 'garansiku_pass';
   GRANT ALL PRIVILEGES ON garansiku_db.* TO 'garansiku'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. Instal dependency, salin pengaturan, dan buat key aplikasi.

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   Sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env` jika konfigurasi MySQL berbeda.

4. Jalankan migration dan server.

   ```bash
   php artisan migrate
   php artisan serve
   ```

5. Buka <http://127.0.0.1:8000>.

## Pengujian

### Cara menguji API

Menggunakan `curl` (atau Thunder Client / Postman dengan alamat dan body yang sama):

```bash
# Daftar barang
curl -s -H "Accept: application/json" http://localhost:8000/api/barang

# Detail barang
curl -s -H "Accept: application/json" http://localhost:8000/api/barang/1

# Tambah barang
curl -s -X POST -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"nama_barang":"Laptop Uji","tanggal_pembelian":"2026-01-15","masa_garansi":2,"satuan_garansi":"tahun","harga":9500000,"tempat_pembelian":"Toko Komputer","jenis_barang":"Elektronik"}' \
  http://localhost:8000/api/barang

# Hapus barang
curl -s -X DELETE -H "Accept: application/json" http://localhost:8000/api/barang/1
```

### Tabel pengujian

| No | Skenario pengujian | Input | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| 1 | Tambah barang dengan data valid | Laptop Uji, 2026-01-15, 2 tahun, Rp 9.500.000 | Status 201, `tanggal_expire` 2028-01-15 | Status 201, id 1, `tanggal_expire` 2028-01-15 | Lulus |
| 2 | Tambah barang dengan input kosong | Semua kolom string kosong | Status 422, pesan "wajib diisi" untuk 7 kolom | Status 422, 7 pesan "wajib diisi" | Lulus |
| 3a | Format tanggal salah | `28/11/2025` | Status 422, pesan format YYYY-MM-DD | Status 422, pesan format YYYY-MM-DD | Lulus |
| 3b | Tanggal pembelian di masa depan | `2030-01-01` | Status 422, tidak boleh lebih dari hari ini | Status 422, pesan sesuai | Lulus |
| 4a | Masa garansi 0 | `masa_garansi: 0` | Status 422, minimal 1 | Status 422, "Lama garansi minimal 1." | Lulus |
| 4b | Masa garansi berupa huruf | `masa_garansi: "abc"` | Status 422, harus angka bulat | Status 422, "Lama garansi harus berupa angka bulat." | Lulus |
| 4c | Satuan garansi tidak valid | `satuan_garansi: "minggu"` | Status 422, harus bulan atau tahun | Status 422, pesan sesuai | Lulus |
| 5 | Menghapus barang | DELETE `/api/barang/1` | Status 200, daftar menjadi kosong | Status 200 "Barang berhasil dihapus", `data: []` | Lulus |
| 6 | Menghapus barang yang ID-nya tidak ditemukan | DELETE `/api/barang/99999` | Status 404 | Status 404 "Barang tidak ditemukan" | Lulus |
| 7a | Mengakses API ketika server tidak berjalan | `curl` setelah `docker compose stop app` | Gagal terhubung | `curl: (7)`, status 000 | Lulus |
| 7b | Frontend ketika server tidak berjalan | Kirim formulir dan hapus barang dari browser | Muncul notifikasi error | Notifikasi merah "Server tidak dapat dihubungi..." | Lulus |
| 8a | Hitung expire (bulan) | 2026-06-30 + 6 bulan | 2026-12-30 | 2026-12-30 | Lulus |
| 8b | Hitung expire (akhir bulan) | 2026-01-31 + 1 bulan | 2026-02-28 | 2026-02-28 | Lulus |
| 8c | Hitung expire (tahun kabisat) | 2024-02-29 + 1 tahun | 2025-02-28 | 2025-02-28 | Lulus |
| 8d | Contoh dari ketentuan tugas | 2025-11-28 + 2 tahun | 2027-11-28 | 2027-11-28 | Lulus |
| 8e | Pengguna mengirim `tanggal_expire` palsu | 2026-01-01 + 3 bulan, mengirim expire 2000-01-01 | 2026-04-01 (dihitung backend) | 2026-04-01 | Lulus |
| 9 | Pengelompokan warna garansi | Sisa -3, 0, 1, 7, 8, 14, 15, 30, 31 hari | expired, hari_ini, merah, merah, oranye, oranye, kuning, kuning, hijau | Sama; tampilan browser berwarna sesuai | Lulus |
| 10a | Data tetap ada setelah browser ditutup dan dibuka lagi | Tutup dan buka browser | Barang tetap tampil | Data muncul | Lulus |
| 10b | Data tetap ada setelah container dihapus dan dibuat ulang | `docker compose down` lalu `up -d` | Jumlah data tetap | 9 data sebelum dan sesudah | Lulus |
| 11 | Menjalankan dari clone GitHub tanpa `vendor` dan `.env` | `git clone`, lalu `docker compose up -d --build` | Aplikasi menyala, tabel dibuat otomatis | Aplikasi menyala, migration otomatis, tambah barang berhasil | Lulus |

## Penerapan OOP

- **Encapsulation**: `private const SATUAN_VALID` pada `GaransiService`, `private readonly GaransiService $garansi` pada `BarangController`, serta `protected $fillable` pada `Barang` menyembunyikan dan membatasi data dari akses luar.
- **Inheritance**: `Barang extends Model` mewarisi `create()`, `find()`, `delete()`, dan pengelolaan timestamp; `StoreBarangRequest extends FormRequest`; `BarangResource extends JsonResource`.
- **Polymorphism**: method `rules()`, `messages()`, `authorize()`, dan `failedValidation()` pada `StoreBarangRequest`, serta `toArray()` pada `BarangResource`, menimpa (override) method milik class induk.

## Screenshot Aplikasi

### Halaman utama dengan daftar barang

![Halaman utama](docs/screenshots/01-halaman-utama.png)

### Formulir tambah barang

![Formulir tambah barang](docs/screenshots/02-tambah-barang.png)

### Validasi formulir

![Validasi formulir](docs/screenshots/03-validasi-form.png)

### Aplikasi berjalan dengan Docker

![Docker berjalan](docs/screenshots/04-docker-berjalan.png)

### Response API detail barang

![Response API](docs/screenshots/05-api-detail-barang.png)

## Identitas

- Nama: AZ'ZERTI_CAMELIA_PUTRI_ANDRIYANTO
- NIM: 2371020004
- Mata kuliah: KOMPREHENSIF_PEMROGRAMAN