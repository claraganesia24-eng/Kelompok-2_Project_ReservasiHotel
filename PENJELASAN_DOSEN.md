# Catatan Perubahan & Penjelasan Aplikasi — StayEase Hotel

> **Identitas Tugas**
> - **Nama Proyek**: StayEase Hotel — Sistem Manajemen Reservasi Hotel
> - **Kelompok**: Kelompok 2
> - **Anggota**: 
*Fadhlulloh Yusron Almanshurin*
*Clara Ganesia*
*Andi Hani Tuzlimatul Izzati*
*Melda Dali*
> - **Mata Kuliah**: *(Perancangan berbasis fremwork)*
> - **Dosen Pengampu**: *()*

---

## Bagian 1: Catatan Perubahan yang Telah Dilakukan

Pada kondisi awal (*initial commit*), aplikasi **StayEase Hotel** baru berupa kerangka tampilan (prototype UI statis) dengan halaman login, dashboard, kamar, tamu, reservasi, dan account manager yang berisi data dummy *hardcoded* serta belum memiliki database, autentikasi, maupun operasi CRUD.

Berikut adalah daftar perubahan dan pengembangan yang telah dilakukan agar aplikasi berjalan penuh (*full-stack*) menggunakan **CodeIgniter 4**:

### 1. Environment, Dependensi, & Standarisasi PSR-4
- **Instalasi Dependensi**: Menjalankan `composer install` untuk memasang framework CodeIgniter `4.7.7` beserta dependensi pendukung dan PHPUnit `10.5`.
- **Konfigurasi Environment (`.env`)**: Membuat file `.env` untuk mode `development`, `app.baseURL = 'http://localhost:8080/'`, dan konfigurasi koneksi database MySQLi (`stayease_hotel`).
- **Perbaikan Nama File Controller (PSR-4)**: Mengubah nama file controller dari huruf kecil menjadi *PascalCase* agar kompatibel di sistem operasi *case-sensitive* (Linux/Server Production):
  - `app/Controllers/account.php` $\rightarrow$ `app/Controllers/Account.php`
  - `app/Controllers/auth.php` $\rightarrow$ `app/Controllers/Auth.php`
  - `app/Controllers/kamar.php` $\rightarrow$ `app/Controllers/Kamar.php`
  - `app/Controllers/reservasi.php` $\rightarrow$ `app/Controllers/Reservasi.php`
  - `app/Controllers/tamu.php` $\rightarrow$ `app/Controllers/Tamu.php`

### 2. Database Migrations, Seeders, & Models
- **Migrations (`app/Database/Migrations/`)**: Membuat 4 file migrasi untuk membentuk skema tabel database secara terstruktur:
  - `2026-01-01-000001_CreateUsersTable.php` (`users`: id, nama, username, password, role, status, timestamps)
  - `2026-01-01-000002_CreateKamarTable.php` (`kamar`: id, nomor_kamar, tipe_kamar, harga, kapasitas, status, timestamps)
  - `2026-01-01-000003_CreateTamuTable.php` (`tamu`: id, nama, no_telepon, email, alamat, timestamps)
  - `2026-01-01-000004_CreateReservasiTable.php` (`reservasi`: id, kode_reservasi, tamu_id, kamar_id, check_in, check_out, total_harga, status, timestamps, beserta *Foreign Key* ke `tamu` dan `kamar`)
- **Seeder (`app/Database/Seeds/InitialDataSeeder.php`)**: Menambahkan seeder awal yang memanggil `UsersSeeder` (akun admin default) sekaligus mengisi data contoh awal untuk tabel `kamar`, `tamu`, dan `reservasi`.
- **Models (`app/Models/`)**:
  - Memperbarui `UserModel.php` (menambahkan kolom `status` ke `$allowedFields`).
  - Membuat `KamarModel.php`, `TamuModel.php`, dan `ReservasiModel.php` (dilengkapi method `getWithDetails()` untuk `JOIN` tabel `reservasi`, `tamu`, dan `kamar`).

### 3. Autentikasi, Otorisasi (RBAC), & Keamanan
- **Auth Filter (`app/Filters/AuthFilter.php`)**: Membuat filter untuk memblokir akses ke halaman internal apabila user belum login (`isLoggedIn`), serta membatasi akses berdasarkan `role` (`auth:admin`).
- **Aktivasi Filter & CSRF (`app/Config/Filters.php`)**: Mendaftarkan alias `auth` dan mengaktifkan proteksi `csrf` secara global pada request `before` untuk mencegah serangan *Cross-Site Request Forgery*.
- **Proses Login & Logout (`app/Controllers/Auth.php` & `app/Views/auth/login.php`)**: Menambahkan method `attemptLogin()` dengan validasi input, verifikasi password menggunakan `password_verify()`, pengecekan status akun aktif, penyimpanan data sesi, dan tampilan pesan error/sukses (*flashdata*).
- **Routing Terproteksi (`app/Config/Routes.php`)**: Menambahkan route `POST /login`, mengelompokkan seluruh route utama ke dalam filter `auth`, serta membatasi grup route `/account` hanya untuk role `admin` (`auth:admin`).

### 4. Dashboard Dinamis & Full CRUD
- **Layout Utama (`app/Views/layouts/main.php`)**:
  - Menambahkan `bootstrap.bundle.min.js` agar komponen interaktif (modal tambah/edit, alert dismissible) berfungsi.
  - Menampilkan penanda menu aktif (`.active`) pada sidebar sesuai halaman yang dibuka.
  - Menyembunyikan menu **Account Manager** jika user bukan `admin`.
  - Menampilkan nama dan role pengguna yang sedang login dari `session()` pada topbar.
- **Dashboard (`app/Controllers/Home.php` & `app/Views/pages/dashboard.php`)**: Menghitung Total Kamar, Total Reservasi, Total Tamu, dan Kamar Tersedia secara *real-time* dari database.
- **CRUD Lengkap**: Mengimplementasikan fungsi `index`, `store`, `update`, dan `delete` beserta modal Bootstrap dan validasi server-side pada:
  - `Kamar` (`Kamar.php` & `pages/kamar.php`)
  - `Tamu` (`Tamu.php` & `pages/tamu.php`)
  - `Reservasi` (`Reservasi.php` & `pages/reservasi.php`) — dilengkapi kalkulasi `total_harga` otomatis di sisi server berdasarkan selisih hari `check_out - check_in` dikali `harga` kamar.
  - `Account` (`Account.php` & `pages/account.php`) — dilengkapi hashing password (`password_hash`) dan proteksi agar admin tidak bisa menghapus akunnya sendiri yang sedang aktif login.

### 5. Pengujian Otomatis (*Automated Testing*)
- Membuat `tests/feature/StayEaseTest.php` menggunakan PHPUnit (`CIUnitTestCase`, `DatabaseTestTrait`, `FeatureTestTrait`) yang menguji proteksi route, login, dashboard dinamis, CRUD kamar, perhitungan harga reservasi otomatis, dan pembatasan akses role `petugas`.

---

## Bagian 2: Materi Penjelasan untuk Dosen

Bagian ini dapat digunakan sebagai bahan penjelasan saat presentasi atau tanya jawab dengan dosen pengampu.

### 1. Arsitektur Aplikasi (MVC — Model-View-Controller)
Aplikasi dibangun di atas framework **CodeIgniter 4** dengan pola **MVC**:
- **Routes (`app/Config/Routes.php`)**: Menerima HTTP request dari browser, memeriksa filter keamanan (`csrf`, `auth`), lalu meneruskannya ke Controller yang sesuai.
- **Controllers (`app/Controllers/`)**: Mengatur alur logika aplikasi, memvalidasi input form, memanggil Model, dan mengirim data ke View.
- **Models (`app/Models/`)**: Menjembatani komunikasi dengan tabel database (`users`, `kamar`, `tamu`, `reservasi`) secara aman menggunakan Query Builder / ORM bawaan CI4 (mencegah *SQL Injection*).
- **Views (`app/Views/`)**: Menyajikan antarmuka HTML/Bootstrap 5 kepada pengguna dengan escaping output `esc()` untuk mencegah serangan *XSS (Cross-Site Scripting)*.

### 2. Desain Basis Data & Relasi (ERD)
Database `stayease_hotel` terdiri dari 4 tabel utama yang saling berelasi:

```mermaid
erDiagram
    USERS {
        int id PK
        varchar nama
        varchar username
        varchar password
        enum role "admin | petugas"
        enum status "aktif | nonaktif"
    }
    KAMAR {
        int id PK
        varchar nomor_kamar
        varchar tipe_kamar
        int harga
        int kapasitas
        enum status "Tersedia | Terisi | Perawatan"
    }
    TAMU {
        int id PK
        varchar nama
        varchar no_telepon
        varchar email
        text alamat
    }
    RESERVASI {
        int id PK
        varchar kode_reservasi
        int tamu_id FK
        int kamar_id FK
        date check_in
        date check_out
        int total_harga
        enum status "Menunggu | Dikonfirmasi | Selesai | Dibatalkan"
    }
    TAMU ||--o{ RESERVASI : "melakukan"
    KAMAR ||--o{ RESERVASI : "dipesan"
```

- **Integritas Referensial**: Tabel `reservasi` memiliki *Foreign Key* `tamu_id` dan `kamar_id` dengan aturan `ON UPDATE CASCADE` dan `ON DELETE RESTRICT`, sehingga data kamar atau tamu yang masih memiliki catatan reservasi tidak dapat terhapus secara tidak sengaja.

### 3. Mekanisme Keamanan yang Diterapkan
1. **Enkripsi Password**: Password tidak pernah disimpan dalam bentuk *plain-text*, melainkan di-hash menggunakan `password_hash(..., PASSWORD_DEFAULT)` (bcrypt) dan diverifikasi dengan `password_verify()`.
2. **Proteksi Halaman (*Authentication Filter*)**: `AuthFilter` memastikan seluruh route dashboard dan CRUD hanya dapat diakses setelah pengguna berhasil login.
3. **Kontrol Akses Berbasis Peran (*Role-Based Access Control*)**: Terdapat dua peran, yaitu `admin` dan `petugas`. Khusus modul **Account Manager** (`/account`) diproteksi oleh filter `auth:admin` sehingga hanya `admin` yang dapat mengelola akun pengguna.
4. **Proteksi CSRF & XSS**: Setiap form `POST` menyertakan token `csrf_field()` yang divalidasi oleh filter global `csrf`, dan seluruh data yang ditampilkan di HTML dibersihkan dengan `esc()`.

### 4. Logika Bisnis Utama (Perhitungan Reservasi)
Pada modul **Reservasi**, pengguna hanya memilih Tamu, Kamar, tanggal Check-in, dan tanggal Check-out. Sistem secara otomatis memvalidasi di sisi server bahwa `check_out > check_in`, lalu menghitung jumlah malam menginap dan mengalikan dengan tarif kamar per malam untuk menghasilkan `total_harga` secara akurat dan tidak dapat dimanipulasi dari sisi klien (*browser*).

### 5. Verifikasi & Pengujian
Untuk membuktikan bahwa seluruh fitur berjalan sesuai spesifikasi tanpa bergantung pada pengujian manual semata, aplikasi dilengkapi dengan *Feature Test* otomatis (`tests/feature/StayEaseTest.php`) yang menguji 5 skenario utama (26 *assertions*) dan seluruhnya berhasil lulus.
