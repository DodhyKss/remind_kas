# Remind Kas

Aplikasi pengelolaan kas kelas untuk sekolah. Dibangun dengan Laravel 8 (PHP 7.3/8.0) dan MySQL 8. Aplikasi ini memungkinkan admin, bendahara, dan siswa untuk mengelola pembayaran kas, pencatatan pemasukan/pengeluaran, serta notifikasi pengingat pembayaran.

## Fitur

- **Autentikasi** berbasis NIS (Nomor Induk Siswa)
- **3 Role:** Admin, Bendahara, Siswa
- **Manajemen Kelas** - CRUD kelas oleh admin
- **Manajemen User** - admin dapat menambah/mengubah/menghapus bendahara dan siswa
- **Pembayaran Kas** - siswa dapat membayar kas, bendahara dapat menyetujui/menolak pembayaran
- **Buku Kas** - pencatatan pemasukan dan pengeluaran oleh bendahara
- **Laporan** - laporan pembayaran kas, pemasukan, dan pengeluaran
- **Notifikasi** - pengingat pembayaran kas untuk siswa
- **Popup "Belum Bayar"** - otomatis muncul untuk siswa/bendahara yang belum membayar

## Role & Hak Akses

| Role | Keterangan |
|------|-----------|
| Admin (`role = 0`) | Mengelola kelas, bendahara, siswa, dan profil sendiri |
| Bendahara (`role = 1`) | Mengelola kas kelas, pembayaran, buku kas, laporan, notifikasi |
| Siswa (`role = 2`) | Membayar kas, melihat laporan pembayaran, profil |

## Akun Seeder

| Role | NIS | Password |
|------|-----|----------|
| Admin | `1234567892` | `admin123` |
| Bendahara | `77.0001` - `77.0036` | Sama dengan NIS |
| Siswa | Lihat [user.md](user.md) | Sama dengan NIS |

> **Catatan:** Password disimpan dalam plaintext. Login dilakukan dengan NIS di kolom username.

## Struktur Database

| Tabel | Keterangan |
|-------|-----------|
| `users` | Data admin, bendahara, siswa (termasuk `role` dan `kelas_id`) |
| `kelas` | Daftar kelas (VII, VIII, IX dengan berbagai program) |
| `bayar_kas` | Transaksi pembayaran kas siswa |
| `pemasukan_kas` | Catatan pemasukan kas (termasuk dari pembayaran siswa) |
| `pengeluaran_kas` | Catatan pengeluaran kas |
| `notifikasi` | Notifikasi pengingat pembayaran |

## Instalasi

### Lingkungan Development (Lokal)

```sh
# 1. Clone repository
git clone <url-repo>
cd remind_kas

# 2. Install dependencies PHP
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Edit .env - set database credentials sesuai MySQL Anda

# 5. Jalankan migrasi dan seeder
php artisan migrate --seed

# 6. Build asset (jika file publik belum ada)
npm install && npm run dev

# 7. Jalankan server
php artisan serve
```

Aplikasi tersedia di `http://localhost:8000`.

### Docker

```sh
# Jalankan seluruh stack
docker compose up -d

# Akses aplikasi
open http://localhost:8090
```

Port:
- **Aplikasi:** `localhost:8090`
- **MySQL:** `localhost:3307` (root password: `root`)

Inisialisasi pertama kali (setelah container berjalan):

```sh
docker compose exec app php artisan migrate --seed
```

Jika mengedit `entrypoint.sh` atau `Dockerfile`:

```sh
docker compose up -d --build app
```

## Tech Stack

- **Backend:** Laravel 8.75, PHP 7.3/8.0
- **Database:** MySQL 8.0
- **Frontend:** Blade Templates, Bootstrap 5.3.2, Bootstrap Icons
- **JS Libraries:** SweetAlert2 (via CDN)
- **Container:** Docker (Apache php:8.0-apache)

## Testing

```sh
vendor/bin/phpunit
```

> **Catatan:** Test menggunakan MySQL dari `.env` (bukan database terpisah). Belum ada konfigurasi database test SQLite yang aktif.

## Lisensi

MIT
