# AGENTS.md

Laravel 8 app (PHP 7.3|8.0) for managing a school class treasury ("kas kelas" / remind_kas). The entire codebase is in **Bahasa Indonesia** — UI strings, route names, DB columns, flash messages, and comments. Match this convention in all new code.

## Roles & auth (critical quirks)

- `users.role` is an int: **0 = admin**, **1 = bendahara** (treasurer), **2 = siswa** (student). Registration always sets `role = 2`; bendahara/student accounts are created by the admin.
- **Passwords are stored and compared in plaintext.** Login does `User::where('password', $password)` (`AuthController.php:55`); register/profile save the raw input. Do not introduce `Hash::make()`/`bcrypt()` without also updating login — that would break existing users.
- Login is by **NIS** (form field named `username`), not email.
- **No routes use the `auth` middleware** and there is no role middleware. Role is only checked at login redirect. Dashboard URLs are directly accessible when unauthenticated.
- Seeded data: admin NIS `1234567892` / `admin123`. `KelasSeeder` creates 36 kelas (VII/VIII/IX). `UserSeeder` creates 1 admin + 1 siswa + 1 bendahara per kelas. **Password setiap user = NIS-nya** (e.g. siswa NIS `26.0249` → password `26.0249`); bendahara NIS `77.0001`–`77.0036`. Full list in `user.md` (auto-generated from DB).
- The admin role (`role = 0`) manages kelas/bendahara/siswa via `app/Http/Controllers/Admin/AdminController.php` + `resources/views/admin/*`. `users.kelas_id` is nullable (admin has no class). Only bendahara/siswa (roles 1 & 2) get the auto-open "Belum Bayar" popup (`modalCek`) in `components/app.blade.php`; the `ViewServiceProvider` composer skips the BayarKas query for guests/admins.

## Conventions

- Route names are custom and explicit, e.g. `auth.login.page`, `bendahara.bayar-kas.page`, `bendahara.bayar-kas.proses` — never Laravel defaults like `login`/`logout`. All routes live in `routes/web.php`; `routes/api.php` is unused boilerplate.
- Controller methods: GET pages are named `*Page`, POST handlers are named `*Act` (e.g. `dashboardBendaharaPage`, `bayarKasAct`).
- Models use non-standard table names and primary keys, always set explicitly (e.g. `bayar_kas_id`, `pemasukan_kas_id`). Follow `$table`/`$primaryKey`/`$fillable` patterns already present; most are plain, no casts/relations.
- UI: `resources/views/components/app.blade.php` (899 lines) is the master layout and loads **Bootstrap 5.3.2 + Bootstrap Icons + SweetAlert2 via CDN**. Views are mostly large single-file blades; edit them in place.

## Commands

```sh
composer install          # PHP deps
php artisan serve         # dev server
php artisan migrate --seed # creates schema + KelasSeeder/UserSeeder
npm run dev               # laravel-mix asset build (public/js, public/css); run once before serving if public assets are missing
vendor/bin/phpunit        # or php artisan test
```

- Tests are only the default `ExampleTest`s (Unit + Feature). `phpunit.xml` leaves `DB_CONNECTION=sqlite` commented out, so tests use the real MySQL DB from `.env` — no throwaway test database is configured.
- Env: copy `.env.example`, set `DB_DATABASE`, run `php artisan key:generate`. No other setup.

## Docker

- Stack: `docker compose up -d` → http://localhost:8090 (Apache `php:8.0-apache` + MySQL 8). DB port on host is `3307`. There is no nginx; Apache is bundled in the app image.
- First-time init: entrypoint auto-runs `composer install` + `key:generate` + chowns storage. Run `docker compose exec app php artisan migrate --seed` once to create tables and seeded logins (admin `1234567892`/`admin123`, siswa `26.0249`/`26.0249`, bendahara `77.0001`/`77.0001` — full list in `user.md`).
- The app's webroot is the **project root**, not `public/` — `public/index.php` does not exist; `index.php` + `.htaccess` (Laravel rewrite rules) live at the repo root. `docker/apache/default.conf` sets `DocumentRoot /var/www` with `AllowOverride All`, so the root `.htaccess` handles URL rewriting.
- Config lives in `docker/` (Dockerfile, entrypoint.sh, apache conf). If you edit `entrypoint.sh` or `Dockerfile`, rebuild: `docker compose up -d --build app`.
- `.env` is gitignored; the repo's Docker `.env` pins `DB_HOST=db`. Don't commit it.
