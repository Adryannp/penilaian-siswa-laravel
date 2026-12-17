# Penilaian Siswa

Sistem Informasi Penilaian Hasil Belajar. Proyek UAS Bahasa Pemrograman III (PHP/MySQL), dibangun dengan **Laravel 13**, **PHP 8.3**, dan **MySQL**.

Guru menginput nilai tugas, UTS, dan UAS. Nilai akhir, predikat, status KKM, dan peringkat dihitung otomatis, lalu bisa diunduh sebagai rapor dan rekap kelas dalam PDF.

## Kebutuhan

- PHP 8.3 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, `gd`, `fileinfo`
- Composer 2
- MySQL / MariaDB (XAMPP atau Laragon sudah cukup)

## Menjalankan di komputer sendiri

```bash
# 1. Buat database kosong di MySQL
#    CREATE DATABASE penilaian_siswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 2. Pasang dependensi dan siapkan konfigurasi
composer install
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan DB_USERNAME dan DB_PASSWORD di file .env, lalu:
php artisan migrate --seed
php artisan storage:link

# 4. Jalankan
php artisan serve
```

Buka http://localhost:8000. Jika `composer install` tidak memasang `barryvdh/laravel-dompdf`, jalankan `composer require barryvdh/laravel-dompdf chillerlan/php-qrcode:^5.0`.

### Akun contoh

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@sekolah.test | password |
| Guru | guru@sekolah.test | password |
Ganti kedua kata sandi ini sebelum aplikasi dipublikasikan.

Seeder juga membuat 3 kelas, 6 mata pelajaran, 24 siswa, dan nilai untuk dua periode (Genap 2025/2026 dan Ganjil 2026/2027) agar dashboard dan grafik langsung terisi.

## Hak akses

| Halaman | Admin | Guru |
|---|---|---|
| Dashboard, Siswa, Nilai, Peringkat, Laporan PDF | ya | ya |
| Kelas dan Mata pelajaran (data master) | ya | tidak (403) |

Semua halaman kecuali login dan verifikasi QR dilindungi middleware `auth`. Pembatasan peran memakai middleware `role` (`app/Http/Middleware/EnsureRole.php`).

## Pemenuhan syarat UAS

| Syarat | Implementasi |
|---|---|
| Database minimal 4 tabel berelasi | 5 tabel: `users`, `kelas`, `siswa`, `mata_pelajaran`, `nilai` |
| 2 modul CRUD | Siswa, Nilai, Kelas, Mata pelajaran |
| Login dan logout | `AuthController` |
| Autentikasi dan middleware | `auth` dan `role:admin` di `routes/web.php` |
| Upload file | Foto siswa dan lampiran nilai (PDF/JPG/PNG), dihapus otomatis saat data diganti atau dihapus |
| Laporan PDF | Rapor per siswa dan rekap per kelas (`LaporanController`, `resources/views/pdf`) |
| Pencarian, filter, pagination | Di daftar Siswa, Nilai, Kelas, Mapel, dan halaman Peringkat |
| Hosting | Lihat bagian Hosting di bawah |

### Fitur inovasi

- Dashboard dengan grafik (Chart.js): rata-rata per mapel, per kelas, dan sebaran predikat
- Nilai akhir dan predikat dihitung otomatis, dengan pratinjau langsung saat mengetik di form
- Penanda remedial berdasarkan KKM tiap mata pelajaran
- Peringkat kelas (rata-rata sama berbagi peringkat)
- Grafik nilai dibanding KKM dan grafik perkembangan antar semester di halaman detail siswa
- QR Code pada rapor PDF yang mengarah ke halaman verifikasi keaslian (tautan bertanda tangan)

## Struktur database

```mermaid
erDiagram
    kelas ||--o{ siswa : "memiliki"
    siswa ||--o{ nilai : "memiliki"
    mata_pelajaran ||--o{ nilai : "dinilai"
    users {
        bigint id PK
        string name
        string email
        string password
        string role
    }
    kelas {
        bigint id PK
        string nama
        string tingkat
        string wali_kelas
    }
    siswa {
        bigint id PK
        bigint kelas_id FK
        string nis
        string nama
        enum jenis_kelamin
        date tanggal_lahir
        string alamat
        string foto
    }
    mata_pelajaran {
        bigint id PK
        string kode
        string nama
        tinyint kkm
    }
    nilai {
        bigint id PK
        bigint siswa_id FK
        bigint mata_pelajaran_id FK
        enum semester
        string tahun_ajaran
        decimal tugas
        decimal uts
        decimal uas
        decimal nilai_akhir
        char predikat
        string lampiran
    }
```

Satu siswa hanya boleh punya satu nilai per mata pelajaran, semester, dan tahun ajaran (indeks unik `nilai_unik_per_periode`).

## Pengaturan

Bobot nilai, batas predikat, KKM bawaan, nama sekolah, dan periode aktif ada di `config/sekolah.php` dan `.env`:

```env
SEKOLAH_NAMA="SMA Negeri 1 Contoh"
TAHUN_AJARAN=2026/2027
SEMESTER=Ganjil
```

Periode aktif menentukan data yang tampil di dashboard dan nilai awal form.

## Hosting

GitHub tidak bisa menjalankan Laravel, jadi gunakan hosting PHP + MySQL (shared hosting cPanel, VPS, atau layanan sejenis). Hal yang perlu diperhatikan:

1. Pilih PHP 8.3 atau lebih baru dan aktifkan ekstensi `gd`, `mbstring`, `pdo_mysql`, `fileinfo`.
2. **Document root harus mengarah ke folder `public/`.** Jika hosting tidak mengizinkan, letakkan isi `public/` di `public_html` dan ubah path `vendor/autoload.php` serta `bootstrap/app.php` di `index.php` sesuai lokasi folder proyek.
3. Di `.env` server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, serta kredensial database hosting.
4. Jalankan `composer install --no-dev --optimize-autoloader`, `php artisan migrate --seed --force`, dan `php artisan storage:link`. Jika tidak ada akses SSH, jalankan di komputer sendiri lalu unggah folder `vendor/`, dan impor database lewat phpMyAdmin.
5. Jika symlink `storage` tidak didukung hosting, foto dan lampiran tidak tampil. Tanyakan ke penyedia hosting atau salin isi `storage/app/public` ke `public/storage`.
6. Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis.

## INFO GRAFIS PROJECT
![Infografis SIPENAS](./INFOGRAFIS%20PROJECT.png)
   

## Tes

```bash
php artisan test
```
