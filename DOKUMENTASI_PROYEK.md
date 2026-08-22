# Dokumentasi Proyek — Remind Kas (Aplikasi Kas Kelas)

Aplikasi web untuk mengelola kas kelas sekolah: pencatatan pembayaran iuran mingguan oleh siswa, verifikasi oleh bendahara, buku kas (pemasukan/pengeluaran), laporan, notifikasi, dan manajemen data kelas/bendahara/siswa oleh admin.

Seluruh kode (UI, nama route, kolom database, pesan) menggunakan **Bahasa Indonesia**.

---

## 1. Alat dan Bahan

### 1.1 Perangkat Keras (Hardware)

| No | Alat | Spesifikasi Minimal | Keterangan |
|----|------|---------------------|------------|
| 1 | Laptop / PC | RAM 4 GB, prosesor dual-core, storage kosong ±5 GB | Untuk coding & menjalankan Docker |
| 2 | Koneksi internet | — | Mengunduh dependency Composer/npm dan CDN Bootstrap/SweetAlert2 |

### 1.2 Perangkat Lunak (Software)

| No | Alat | Versi | Fungsi |
|----|------|-------|--------|
| 1 | Sistem Operasi | Linux / Windows / macOS | Lingkungan kerja |
| 2 | PHP | ^7.3 \|\| ^8.0 (Docker memakai **PHP 8.0**) | Bahasa pemrograman backend |
| 3 | Laravel | **8.75** | Framework MVC untuk membangun aplikasi |
| 4 | MySQL | 8.x | Database penyimpanan data (users, kelas, bayar_kas, dll) |
| 5 | Composer | 2.x | Manajer dependensi PHP |
| 6 | Node.js + npm | LTS | Menjalankan laravel-mix (`webpack.mix.js`) untuk build aset JS/CSS |
| 7 | Docker + Docker Compose | — | Container Apache (`php:8.0-apache`) + MySQL 8; akses di `http://localhost:8090`, DB di host port `3307` |
| 8 | Visual Studio Code (atau editor lain) | — | Menulis kode |
| 9 | Git | — | Version control |
| 10 | Web browser | Chrome/Firefox | Menguji tampilan aplikasi |

### 1.3 Pustaka / Bahan Pendukung

| No | Bahan | Cara Pakai | Fungsi |
|----|------|-----------|--------|
| 1 | Bootstrap | CDN **5.3.2** | Framework CSS untuk tampilan (dimuat di `resources/views/components/app.blade.php`) |
| 2 | Bootstrap Icons | CDN | Ikon UI |
| 3 | SweetAlert2 | CDN | Popup notifikasi/alert yang interaktif |
| 4 | Laravel Sanctum, Guzzle, Laravel-Cors, Tinker | via `composer.json` | Dependensi bawaan starter kit Laravel |
| 5 | PHPUnit | dev-dependency | Pengujian otomatis |

### 1.4 Struktur Data (Bahan Database)

| Tabel | Kolom Utama | Fungsi |
|-------|-------------|--------|
| `users` | NIS (login), password, role (**0 = admin, 1 = bendahara, 2 = siswa**), kelas_id (nullable) | Akun pengguna |
| `kelas` | data kelas VII/VIII/IX (36 kelas hasil seeder) | Kelompok siswa |
| `bayar_kas` | user_id, jumlah_bayar, tanggal_bayar, minggu | Pembayaran iuran siswa |
| `pemasukan_kas` | jenis_pemasukan, jumlah_pemasukan, tanggal_pemasukan, bayar_kas_id (nullable) | Pemasukan buku kas |
| `pengeluaran_kas` | jenis_pengeluaran, jumlah_pengeluaran, tanggal_pengeluaran | Pengeluaran buku kas |
| `notifikasi` | isi_notif, jenis_notif (bayar/info), tanggal_notif | Pesan dari bendahara |

---

## 2. Flowchart

### 2.1 Flowchart Umum Sistem (Alur Login per Role)

```mermaid
flowchart TD
    A([Mulai]) --> B[User membuka aplikasi<br>halaman login]
    B --> C[Input NIS dan password]
    C --> D{NIS terdaftar?}
    D -- Tidak --> E[Tampilkan pesan error]
    E --> C
    D -- Ya --> F{Password sesuai?}
    F -- Tidak --> E
    F -- Ya --> G{Cek role}
    G -- role 0 --> H[/Dashboard Admin/]
    G -- role 1 --> I[/Dashboard Bendahara/]
    G -- role 2 --> J[/Dashboard Siswa/]
    H --> K([Selesai])
    I --> K
    J --> K
```

### 2.2 Flowchart Alur Pembayaran Kas (Siswa → Bendahara → Buku Kas)

```mermaid
flowchart TD
    A([Mulai]) --> B[Siswa login dan membuka<br>halaman Bayar Kas]
    B --> C[Siswa mengisi nominal,<br>minggu, dan tanggal bayar]
    C --> D[Sistem menyimpan data<br>ke tabel bayar_kas]
    D --> E[Bendahara membuka<br>halaman Daftar Pembayaran]
    E --> F{Verifikasi pembayaran}
    F -- Diterima --> G[Pembayaran dicatat sebagai<br>pemasukan pada buku kas]
    F -- Ditolak --> H[Data pembayaran ditolak]
    G --> I[Siswa dapat melihat status<br>di Laporan Pembayaran Kas]
    H --> I
    I --> J([Selesai])
```

### 2.3 Flowchart Pengelolaan Kas Kelas oleh Bendahara

```mermaid
flowchart TD
    A([Mulai]) --> B[Bendahara login]
    B --> C{Pilih menu}
    C -- Buku Kas --> D[Tambah transaksi]
    D --> D1{Jenis transaksi}
    D1 -- Pemasukan --> D2[Simpan ke tabel pemasukan_kas]
    D1 -- Pengeluaran --> D3[Simpan ke tabel pengeluaran_kas]
    C -- Notifikasi --> E[Buat/hapus notifikasi<br>tipe: bayar atau info]
    C -- Laporan --> F[Lihat laporan pemasukan,<br>pengeluaran, dan pembayaran kas]
    C -- Anggota --> G[Lihat daftar anggota kelas<br>dengan status bayar]
    D2 --> H([Selesai])
    D3 --> H
    E --> H
    F --> H
    G --> H
```

### 2.4 Flowchart Manajemen Data oleh Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin login]
    B --> C{Kelola apa?}
    C -- Kelas --> D[Tambah / hapus data kelas]
    C -- Bendahara --> E[Tambah / update / hapus<br>akun bendahara per kelas]
    C -- Siswa --> F[Tambah / update / hapus<br>data siswa]
    C -- Profile --> G[Update profile admin]
    D --> H([Selesai])
    E --> H
    F --> H
    G --> H
```

---

## 3. Prosedur Kerja Pembuatan Proyek

### Tahap 1 — Persiapan Environment

1. Install Docker, Docker Compose, VS Code, dan Git.
2. Clone repositori proyek:
   ```sh
   git clone <url-repo> remind_kas
   cd remind_kas
   ```
3. Jalankan seluruh stack (Apache PHP 8.0 + MySQL 8):
   ```sh
   docker compose up -d
   ```
   Saat pertama kali berjalan, entrypoint container otomatis menjalankan `composer install`, `php artisan key:generate`, dan set izin folder `storage`.
4. Aplikasi dapat diakses di **http://localhost:8090** (DocumentRoot = root proyek, rewrite ditangani `.htaccess` di root).

### Tahap 2 — Konfigurasi dan Inisialisasi Database

1. Salin `.env.example` menjadi `.env`, atur koneksi database (`DB_HOST=db` saat memakai Docker).
2. Buat skema tabel beserta data awal:
   ```sh
   docker compose exec app php artisan migrate --seed
   ```
3. Seeder yang dijalankan:
   - `KelasSeeder` — membuat 36 kelas (tingkat VII, VIII, IX).
   - `UserSeeder` — membuat 1 admin, 1 siswa, dan 1 bendahara per kelas. Password setiap user = NIS-nya.
4. Akun contoh:
   - Admin: NIS `1234567892` / password `admin123`
   - Bendahara: NIS `77.0001`–`77.0036` / password = NIS
   - Siswa: NIS `26.0249` / password `26.0249`

### Tahap 3 — Perancangan

1. Menentukan aktor sistem dan hak aksesnya:
   - **Admin** (role 0): kelola kelas, bendahara, siswa, profile.
   - **Bendahara** (role 1): kelola bayar kas, verifikasi pembayaran, buku kas, laporan, notifikasi, anggota.
   - **Siswa** (role 2): bayar kas, lihat laporan pembayaran, edit profile.
2. Merancang struktur tabel (lihat bagian 1.4).
3. Menggambar flowchart alur tiap fitur (bagian 2).

### Tahap 4 — Implementasi Backend

1. Membuat model dengan konvensi tabel/PK eksplisit, mis. `BayarKas` dengan `$table = 'bayar_kas'`, `$primaryKey = 'bayar_kas_id'`.
2. Membuat controller per role dengan penamaan konsisten:
   - Halaman GET diberi akhiran `*Page` (contoh: `dashboardBendaharaPage`).
   - Aksi POST diberi akhiran `*Act` (contoh: `bayarKasAct`, `tambahKelasAct`).
3. Mendaftarkan seluruh rute di `routes/web.php` dengan nama eksplisit seperti `auth.login.page`, `bendahara.bayar-kas.proses`.
4. Logika autentikasi ada di `app/Http/Controllers/Auth/AuthController.php`: login menggunakan **NIS** (field form bernama `username`), redirect berdasarkan kolom `users.role`.

### Tahap 5 — Implementasi Frontend

1. Membuat layout induk `resources/views/components/app.blade.php` yang memuat Bootstrap 5.3.2, Bootstrap Icons, dan SweetAlert2 lewat CDN.
2. Membangun halaman blade per modul: `auth/*`, `admin/*`, `bendahara/*`, `siswa/*`.
3. Menampilkan popup "Belum Bayar" (modalCek) hanya untuk bendahara/siswa; composer `ViewServiceProvider` melewati query BayarKas untuk guest/admin.
4. Build aset statis bila diperlukan:
   ```sh
   npm install && npm run dev
   ```

### Tahap 6 — Pengujian

1. Uji manual tiap alur: login ketiga role, tambah/hapus data, bayar kas, verifikasi bendahara, buku kas, laporan.
2. Jalankan pengujian otomatis bila tersedia:
   ```sh
   vendor/bin/phpunit     # atau: php artisan test
   ```

### Tahap 7 — Pemeliharaan

1. Commit perubahan secara berkala dengan Git.
2. Bila mengubah `docker/entrypoint.sh` atau `Dockerfile`, rebuild image:
   ```sh
   docker compose up -d --build app
   ```

---

## 4. Prosedur Penggunaan Aplikasi (Ringkas)

1. Buka **http://localhost:8090**, login dengan NIS dan password.
2. **Admin** → kelola master data (kelas/bendahara/siswa) melalui menu di dashboard.
3. **Siswa** → menu *Bayar Kas*, isi nominal + minggu + tanggal, simpan.
4. **Bendahara** → menu *Daftar Pembayaran*, terima/tolak pengajuan siswa; pembayaran yang diterima masuk ke *Buku Kas* sebagai pemasukan; pantau laporan dan kirim notifikasi bila perlu.
5. Logout melalui tombol keluar setelah selesai.
