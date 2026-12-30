# StayEase Hotel — Sistem Manajemen Reservasi Hotel

**StayEase Hotel** adalah aplikasi web manajemen operasional dan reservasi hotel berbasis **CodeIgniter 4** dan **Bootstrap 5**. Aplikasi ini dirancang untuk membantu staf hotel (`Admin` dan `Petugas`) mengelola data kamar, data tamu, pemesanan kamar (reservasi), serta akun pengguna secara terpusat dan aman.

> **Informasi Kelompok**
> - **Kelompok**: Kelompok 2
> - **Anggota**:
*1. Fadhlulloh Yusron Almanshurin*
*2. Clara Ganesia*
*3. Melda Dali*
*4. Andi Hani Tuzlimatul Izzati*
> - **Mata Kuliah**: *Pemprograman Berbasis Fremwork*
> - **Dosen Pengampu**: *ZELLI GHEA MARDI ANUGRAH, S.Kom*

---

## Fitur Utama

1. **Autentikasi & Hak Akses (RBAC)**
   - Login & Logout berbasis session dengan password hashing (`bcrypt`).
   - Pembatasan akses berdasarkan role (`admin` dan `petugas`) menggunakan `AuthFilter`.
   - Proteksi **CSRF** global pada seluruh form dan **XSS escaping** pada tampilan.
2. **Dashboard Real-Time**
   - Menampilkan ringkasan statistik langsung dari database: **Total Kamar**, **Total Reservasi**, **Total Tamu**, dan **Kamar Tersedia**.
3. **Manajemen Data Kamar (CRUD)**
   - Tambah, ubah, dan hapus data kamar (nomor kamar unik, tipe kamar, harga per malam, kapasitas, dan status: `Tersedia`, `Terisi`, `Perawatan`).
4. **Manajemen Data Tamu (CRUD)**
   - Tambah, ubah, dan hapus data profil tamu (nama, nomor telepon, email, dan alamat).
5. **Manajemen Reservasi (CRUD)**
   - Pembuatan dan pengelolaan reservasi yang terhubung ke data Tamu dan Kamar.
   - Validasi tanggal `check_out > check_in` dan perhitungan **Total Harga** otomatis di sisi server (`jumlah malam × harga kamar`).
   - Dukungan status reservasi: `Menunggu`, `Dikonfirmasi`, `Selesai`, dan `Dibatalkan`.
6. **Account Manager (Khusus Admin)**
   - Pengelolaan akun pengguna sistem (`admin` / `petugas`) beserta status aktif/nonaktif.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.2+ & CodeIgniter `^4.7`
- **Database**: MySQL / MariaDB (serta SQLite3 in-memory untuk pengujian otomatis)
- **Frontend**: Bootstrap `5.3.3` & Bootstrap Icons `1.11.3`
- **Testing**: PHPUnit `^10.5`

---

## Struktur Database

Aplikasi menggunakan 4 tabel utama yang dikelola melalui **CodeIgniter Migrations**:

- `users` — Menyimpan akun pengguna (`nama`, `username`, `password`, `role`, `status`)
- `kamar` — Menyimpan daftar kamar hotel (`nomor_kamar`, `tipe_kamar`, `harga`, `kapasitas`, `status`)
- `tamu` — Menyimpan data tamu (`nama`, `no_telepon`, `email`, `alamat`)
- `reservasi` — Menyimpan transaksi pemesanan (`kode_reservasi`, `tamu_id`, `kamar_id`, `check_in`, `check_out`, `total_harga`, `status`)

---

## Cara Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP >= 8.2 (disarankan melalui XAMPP / Laragon dengan ekstensi `intl`, `mbstring`, `mysqli`)
- Composer
- MySQL / MariaDB

### Langkah-langkah

1. **Clone repository & masuk ke folder proyek**
   ```bash
   git clone <url-repository-anda>
   cd Kelompok-2_Project_ReservasiHotel
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   Pastikan file `.env` sudah dikonfigurasi dengan database lokal Anda:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = stayease_hotel
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Buat Database, Jalankan Migrasi, & Seeder**
   Pastikan service MySQL sudah berjalan, lalu jalankan perintah berikut:
   ```bash
   php spark db:create stayease_hotel
   php spark migrate --all
   php spark db:seed InitialDataSeeder
   ```

5. **Jalankan Server Pengembangan**
   ```bash
   php spark serve
   ```
   Buka browser dan akses `http://localhost:8080`.

---

## Akun Login Default

Setelah menjalankan `InitialDataSeeder` (atau `UsersSeeder`), gunakan akun berikut untuk masuk:
- **Username**: `admin`
- **Password**: `GantiPasswordIni123!`

---

## Menjalankan Pengujian Otomatis (PHPUnit)

Untuk menjalankan *feature test* (menggunakan SQLite3 in-memory sehingga tidak mengganggu database MySQL utama):

```bash
php -d extension=sqlite3 vendor/phpunit/phpunit/phpunit -c phpunit.dist.xml tests/feature/StayEaseTest.php
```

---

## Dokumentasi Tambahan

Penjelasan teknis lengkap mengenai daftar perubahan dan materi presentasi untuk dosen tersedia pada file [PENJELASAN_DOSEN.md](PENJELASAN_DOSEN.md).
