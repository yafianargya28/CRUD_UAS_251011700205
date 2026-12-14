# UAS Rekayasa Web — Data Jadwal Kereta Api (NIM berakhiran 5)

Aplikasi Laravel (versi 12 ke atas) dengan **frontend publik** (tanpa login) dan **backend admin** (wajib login)
berisi CRUD lengkap, validasi input, DataTables, dan export PDF.

- Framework : Laravel 13 (kompatibel Laravel 12+), PHP 8.3+
- Frontend  : Blade, HTML, CSS, Bootstrap 5, jQuery + DataTables
- Backend   : Laravel murni — **tanpa** Filament / Livewire / Jetstream / Breeze / Nova / Voyager
- Database  : MySQL
- PDF       : barryvdh/laravel-dompdf

## Kolom wajib (Data Jadwal Kereta Api)

| Kolom wajib soal        | Kolom di tabel `jadwal_kereta` |
|-------------------------|--------------------------------|
| ID Jadwal               | `id_jadwal` (primary key)      |
| Gambar                  | `gambar`                       |
| Nama Kereta             | `nama_kereta`                  |
| Stasiun Awal            | `stasiun_awal`                 |
| Stasiun Tujuan          | `stasiun_tujuan`               |
| Waktu Keberangkatan     | `waktu_keberangkatan`          |
| Waktu Kedatangan        | `waktu_kedatangan`             |
| *(tambahan, opsional)*  | `kelas`, `harga_tiket`         |

## Cara menjalankan (Laragon / XAMPP)

1. Ganti nama folder project menjadi `crud_uas_<NIM>` (contoh `crud_uas_2023010205`) dan letakkan di `www` (Laragon) / `htdocs` (XAMPP).
2. Buat database MySQL kosong bernama `db_uas_<NIM>` (contoh `db_uas_2023010205`).
3. Buka terminal di folder project, lalu jalankan:

```bash
composer install
cp .env.example .env        # Windows CMD: copy .env.example .env
php artisan key:generate
```

4. Buka file `.env`, sesuaikan nama database dan kredensial MySQL:

```env
DB_DATABASE=db_uas_<NIM>
DB_USERNAME=root
DB_PASSWORD=
```

5. Buat tabel dan isi data contoh, lalu jalankan server:

```bash
php artisan migrate --seed
php artisan serve
```

Buka **http://localhost:8000**

> Tidak perlu `npm install` / `npm run build` — Bootstrap & Bootstrap Icons dimuat dari CDN
> (butuh internet), DataTables & jQuery sudah ada lokal di `public/DataTables`.

## Akun login admin (dari seeder)

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

Login di **/login** → otomatis masuk ke **/admin** (dashboard).

## Halaman

| URL                          | Akses  | Keterangan                                   |
|------------------------------|--------|----------------------------------------------|
| `/`                          | Publik | Beranda: hero, pencarian, statistik, jadwal  |
| `/jadwal`                    | Publik | Daftar jadwal + pencarian + filter kelas + paginasi |
| `/jadwal/{id}`               | Publik | Detail jadwal                                |
| `/tentang`                   | Publik | Tentang aplikasi                             |
| `/login`                     | Tamu   | Form login (username & password)             |
| `/admin`                     | Login  | Dashboard                                    |
| `/admin/jadwal`              | Login  | **Read** — daftar data (DataTables)          |
| `/admin/jadwal/create`       | Login  | **Create** — form tambah                     |
| `/admin/jadwal/{id}`         | Login  | Detail data                                  |
| `/admin/jadwal/{id}/edit`    | Login  | **Update** — form ubah                       |
| `DELETE /admin/jadwal/{id}`  | Login  | **Delete** — hapus data + file gambar        |
| `/admin/jadwal/export/pdf`   | Login  | Export laporan PDF                           |

## Pemetaan ke soal UAS

| Ketentuan soal                               | Implementasi |
|----------------------------------------------|--------------|
| (a) CRUD lengkap sesuai NIM                  | `app/Http/Controllers/JadwalKeretaController.php` — `index, create, store, show, edit, update, destroy` |
| (b) Bootstrap, responsif & menarik           | Semua view (`resources/views`) + `public/css/style.css` |
| (c) Kolom wajib + kolom tambahan             | `database/migrations/2026_12_13_000001_create_jadwal_kereta_table.php` |
| (d) Validasi input                           | `JadwalKeretaController::rules()` + pesan error bahasa Indonesia |
| (e) Export PDF                               | `JadwalKeretaController::exportPdf()` + `admin/jadwal/pdf.blade.php` |
| (f) Login dengan `username` & `password`     | Tabel `users` + `LoginController` + middleware `auth` pada route `/admin/*` |
| Controller, Model, Blade, DataTables         | `JadwalKeretaController`, `JadwalKereta`, `resources/views/admin/jadwal/*` |
| Redirect ke daftar setelah CRUD berhasil     | `redirect()->route('admin.jadwal.index')->with('success', ...)` |

### Aturan validasi

- `gambar` : wajib saat tambah, opsional saat ubah; jpg/jpeg/png/webp; maks. 2 MB
- `nama_kereta`, `stasiun_awal`, `stasiun_tujuan` : wajib, maks. 100 karakter; stasiun tujuan **tidak boleh sama** dengan stasiun awal
- `waktu_keberangkatan` : wajib, tanggal/waktu valid
- `waktu_kedatangan` : wajib, **harus setelah** waktu keberangkatan
- `kelas` : wajib, salah satu dari Ekonomi / Bisnis / Eksekutif / Priority
- `harga_tiket` : wajib, angka bulat ≥ 0

## Skenario pengujian (Testing)

1. Login dengan username/password salah → muncul pesan error. Login `admin` / `admin123` → masuk dashboard.
2. Buka `/admin` tanpa login → diarahkan ke `/login`.
3. **Create**: kirim form kosong → semua pesan validasi muncul. Isi benar → data tersimpan, redirect ke daftar.
4. **Read**: data tampil di DataTables (cari, urutkan, paginasi).
5. **Update**: ubah data (dengan/ tanpa ganti gambar) → daftar ter-update.
6. **Delete**: hapus data → data & file gambar hilang.
7. **Export PDF** → laporan terbuka di tab baru.

## Catatan

- Gambar yang diunggah disimpan di `public/uploads/kereta` (tidak perlu `php artisan storage:link`).
  File `seed_*.jpg` adalah gambar ilustrasi untuk data contoh.
- Data contoh bersifat ilustrasi, bukan jadwal resmi. Waktu pada seeder dibuat relatif terhadap tanggal saat `migrate --seed` dijalankan (mulai besok).
- Mengulang dari awal: `php artisan migrate:fresh --seed`.
