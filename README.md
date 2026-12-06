# Tech stack
| Area | Teknologi |
|---|---|
| Backend | PHP `^8.3`, Laravel `^13.17` (versi terkunci saat dokumentasi ini dibuat: `13.35.0`) |
| Database | MySQL/MariaDB melalui PDO MySQL; konfigurasi koneksi dibaca dari `.env` |
| UI | Laravel Blade, HTML, CSS, dan JavaScript |
| CSS/build frontend | Tailwind CSS 4, Vite 8, Laravel Vite Plugin |
| Pengolahan Excel | Laravel Excel 4 dan PhpSpreadsheet 5 |
| Testing | PHPUnit 12 |

## Wajib
- PHP 8.3 atau lebih baru yang kompatibel dengan `composer.json`.
- Composer 2.
- MySQL atau MariaDB yang mendukung skema dan migration Laravel; aktifkan ekstensi PHP `PDO` dan `pdo_mysql`.
- Node.js dan npm untuk membangun aset frontend.
- Web server Apache/Nginx (Laragon dapat digunakan untuk pengembangan lokal).

### Ekstensi PHP

Pastikan ekstensi berikut aktif pada PHP CLI **dan** PHP yang dipakai web server. Daftar ini mencakup kebutuhan dependency Composer yang terkunci serta driver database yang dipilih:

- **Penting untuk aplikasi ini:** `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`, `xml`.
- **Kebutuhan dependency/runtime lainnya:** `ctype`, `dom`, `filter`, `hash`, `iconv`, `json`, `libxml`, `pcre`, `session`, `simplexml`, `tokenizer`, `xmlreader`, `xmlwriter`, dan `zlib`.

Beberapa ekstensi terakhir disertakan atau diaktifkan secara default pada distribusi PHP; pastikan semuanya tersedia dengan memeriksa `php -m` dan `composer check-platform-reqs`. Ekstensi `zip`, `xml` beserta komponennya, dan `gd` diperlukan oleh dependency pengolahan Excel. Untuk upload spreadsheet besar, sesuaikan juga `upload_max_filesize`, `post_max_size`, `memory_limit`, dan `max_execution_time` pada `php.ini` sesuai ukuran file dan kapasitas server.

Untuk menjalankan test yang memakai SQLite in-memory, aktifkan juga `pdo_sqlite` pada lingkungan test.

### Rekomendasi server awal

Untuk pemakaian internal skala kecil, gunakan baseline **2 vCPU, RAM 4 GB, dan ruang disk kosong minimal 10 GB**. Ini rekomendasi awal, bukan batas hasil uji beban; kapasitas perlu ditambah jika jumlah pengguna, ukuran Excel, riwayat WO/CBM, atau retensi backup meningkat. Jika database dan web server berada pada mesin berbeda, sediakan kapasitas secara terpisah.

## Perkiraan ukuran database dan folder

Angka berikut adalah perkiraan berdasarkan isi repository lokal, bukan hasil pengukuran database produksi:

| Komponen | Perkiraan snapshot |
|---|---:|
| Sumber aplikasi dan aset, tanpa `.git`, `vendor`, atau `node_modules` | sekitar **15.4 MB** |
| Folder `vendor` yang sudah terpasang | sekitar **71.6 MB** |
| Sumber aplikasi beserta `vendor` | sekitar **87 MB** |
| Seluruh folder proyek saat snapshot, termasuk `.git` dan file lokal | sekitar **140.6 MB** |
| `public` (terutama gambar PLTA/logo) | sekitar **12.2 MB** |
| `storage` lokal saat snapshot (log dan file sementara/upload) | sekitar **1.3 MB** |

Folder `node_modules` belum ada pada snapshot tersebut; setelah `npm install`, ukurannya akan bertambah. File di `storage`, log, cache, hasil build, dan `.git` berubah dari waktu ke waktu, sehingga ukuran di atas bukan kebutuhan disk maksimum.

Untuk database, migration membentuk tabel pengguna, PLTA, equipment, work order, riwayat upload, dan pengukuran CBM. Seeder mendefinisikan 13 PLTA dan sekitar **4,410 data equipment**. Sebagai anggaran awal, siapkan sekitar **5–15 MB** untuk skema dan dataset seed tersebut setelah seed dijalankan; ini estimasi kasar InnoDB, bukan ukuran database yang sudah diukur. Data WO dan pengukuran CBM bersifat historis dan dapat terus bertambah. Sediakan ruang tambahan untuk indeks, upload Excel, log, serta backup; pantau ukuran aktual database dan tetapkan kebijakan retensi.

## Menjalankan di lingkungan lokal

1. Pasang dependency PHP:

   ```sh
   composer install
   ```

2. Salin `.env.example` menjadi `.env`, lalu isi konfigurasi database lokal. Buat/ganti application key:

   ```sh
   php artisan key:generate
   ```

   Jangan commit `.env` atau kredensial database ke repository.

3. Buat database MySQL/MariaDB, lalu jalankan migration:

   ```sh
   php artisan migrate
   ```

4. Untuk data awal, jalankan seeder sesuai urutan dependency data:

   ```sh
   php artisan db:seed --class=PltaSeeder
   php artisan db:seed --class=EquipmentSeeder
   php artisan db:seed --class=UserSeeder
   ```

5. Pasang dependency frontend dan build aset:

   ```sh
   npm install
   npm run build
   ```

6. Jalankan server pengembangan:

   ```sh
   php artisan serve
   ```

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah. Periksa `php artisan migrate:status` dan konfigurasi `.env` jika koneksi database belum tersedia.

## Menjalankan test

```sh
php artisan test
```

Test suite menggunakan SQLite in-memory sesuai konfigurasi `phpunit.xml`.

## Struktur data inti

- `pltas`: master PLTA dan kode prefix asset.
- `equipments`: master equipment yang berelasi dengan PLTA.
- `equipment_wo`: status dan informasi WO per equipment.
- `cbm_measurements`: hasil ukur per asset, parameter, dan tanggal.
- `upload_histories`: ringkasan hasil import Excel.
- `users`: akun aplikasi dan peran.

Nilai status operasi dihitung dari status WO otomatis, dengan status manual sebagai override. Hasil pengukuran CBM disimpan per parameter dan tanggal pengukuran.
