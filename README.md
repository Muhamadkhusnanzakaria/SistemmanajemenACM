# SABP — Sistem Administrasi & Birokrasi Perusahaan
### PT. Algoritma Cipta Media — Paket Gabungan Lengkap (Phase 1-6)

Ini adalah **gabungan semua 6 phase** jadi satu paket — kamu tidak perlu lagi
install & timpa berlapis-lapis seperti sebelumnya. Cukup ikuti panduan ini
dari awal untuk instalasi baru.

⚠️ **Kalau kamu sudah pernah install Phase 1-6 secara terpisah sebelumnya**
dan sudah ada data di dalamnya (karyawan, surat, dsb), **JANGAN pakai paket
ini untuk menimpa project lama** — project lama kamu sudah lengkap dan
sama persis isinya dengan paket ini. Paket gabungan ini untuk kamu yang mau
**instalasi baru dari nol** (misalnya di komputer lain, atau untuk di-publish
ke server).

---

## 1. Prasyarat

- PHP ≥ 8.2
- Composer
- MySQL / MariaDB (atau tetap pakai SQLite seperti sebelumnya untuk lokal)
- Web server (Apache/Nginx) — kalau mau publish online

## 2. Instalasi dari Nol

```powershell
# 1) Buat project Laravel baru
composer create-project laravel/laravel sabp-acm
cd sabp-acm

# 2) Timpa dengan isi paket gabungan ini (sesuaikan path sumbernya)
$src = "D:\Download1\SABP_ACM_Full_Gabungan_Phase1-6\sabp-acm-full"
Copy-Item "$src\app\*"       -Destination "app"       -Recurse -Force
Copy-Item "$src\database\*"  -Destination "database"  -Recurse -Force
Copy-Item "$src\resources\*" -Destination "resources" -Recurse -Force
Copy-Item "$src\routes\web.php" -Destination "routes\web.php" -Force

# 3) Daftarkan middleware 'permission' — WAJIB, edit bootstrap/app.php:
```

Buka `bootstrap/app.php`, ganti isinya jadi:

```php
<?php

use App\Http\Middleware\CheckPermission;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'permission' => CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

```powershell
# 4) Setup .env — untuk SQLite (paling gampang, cukup untuk uji coba lokal):
php artisan key:generate
New-Item -Path "database\database.sqlite" -ItemType File
```

Edit `.env`, pastikan baris ini:
```
DB_CONNECTION=sqlite
```
(baris DB_HOST/DB_DATABASE/dst lainnya boleh tetap di-comment)

**Kalau mau pakai MySQL** (lebih cocok untuk publish/produksi), edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sabp_acm
DB_USERNAME=root
DB_PASSWORD=
```
(buat database `sabp_acm` kosong di MySQL dulu sebelum lanjut)

```powershell
# 5) Buat folder storage untuk upload file
php artisan storage:link

# 6) Migrate + seed (bikin semua tabel + akun admin awal)
php artisan migrate --seed

# 7) Jalankan
php artisan serve
```

Login: `admin` / `admin123` — **segera ganti password ini.**

---

## 3. Soal "Mau Publish" — Ini yang Perlu Kamu Tahu

Aplikasi ini sekarang jalan di komputer kamu sendiri (`php artisan serve`
cuma untuk development, bukan untuk diakses orang lain lewat internet).
Supaya bisa **beneran online** dan diakses siapa saja, kamu butuh **hosting**.

Ada beberapa opsi, saya jelaskan trade-off-nya:

### Opsi A — Shared Hosting (paling murah, paling gampang untuk pemula)
Cari hosting yang support **PHP 8.2+, MySQL, dan Composer** (biasanya
disebut "hosting Laravel" atau cPanel hosting kelas menengah ke atas).
Provider lokal populer: Niagahoster, Rumahweb, Domainesia, dsb — cari paket
yang eksplisit sebutkan "support Laravel".
- ✅ Murah, tidak perlu paham server
- ❌ Kadang keterbatasan versi PHP/akses terminal, perlu baca panduan spesifik provider

### Opsi B — VPS (Virtual Private Server)
Server pribadi (DigitalOcean, Vultr, AWS Lightsail, Biznet Gio, dsb) yang
kamu setup sendiri dari nol (install PHP, MySQL, Nginx, dst).
- ✅ Kontrol penuh, lebih murah untuk kebutuhan besar
- ❌ Butuh kemampuan sysadmin dasar (setup server dari command line)

### Opsi C — Platform modern (Railway, Render, Laravel Forge + DO)
Platform yang mempermudah deploy Laravel tanpa setup server manual.
- ✅ Lebih mudah dari VPS murni, ada auto-deploy dari Git
- ❌ Biasanya berbayar (walau ada free tier terbatas)

### Yang WAJIB diubah sebelum publish (di manapun hostingnya):
1. `.env`: `APP_ENV=production`, `APP_DEBUG=false` (supaya error detail
   tidak kelihatan publik — penting untuk keamanan)
2. Ganti `DB_CONNECTION=sqlite` jadi MySQL (SQLite tidak cocok untuk
   produksi dengan banyak pengguna sekaligus)
3. `APP_URL` di `.env` diisi domain asli kamu (misal `https://sabp.algoritmaciptamedia.com`)
4. Jalankan `php artisan config:cache` dan `php artisan route:cache`
   supaya lebih cepat
5. **Ganti password akun `admin` default** sebelum online
6. Set folder `storage/` dan `bootstrap/cache/` writable oleh web server

### Saran saya

Karena proses deploy ini butuh banyak percobaan-dan-perbaikan yang
tergantung provider hosting spesifik kamu (tiap provider beda caranya),
dan saya tidak bisa mengakses server hosting kamu langsung dari sini —
untuk tahap publish ini, cara paling efektif adalah pakai **Claude Code**
di komputer kamu. Di sana saya bisa bantu:
- Setup konfigurasi produksi yang benar
- Debug error deploy secara langsung (bisa lihat log server)
- Setup CI/CD kalau kamu mau auto-deploy dari GitHub

Kalau kamu sudah punya hosting/VPS tertentu dan mau saya bantu dari chat
biasa ini, saya bisa kasih instruksi step-by-step yang lebih spesifik —
tinggal kasih tahu saya pakai layanan hosting apa.

---

## 4. Isi Paket Ini

- **28 Controllers**, **30 Models**, **5 Services**, **33 Migration**, **12 Seeders**
- **75 Blade views** — semua modul dari Auth sampai Laporan
- Sudah diaudit menyeluruh: sintaks PHP valid, tag Blade seimbang, semua
  `route()` yang dipanggil di view terdaftar, semua `view()` yang dipanggil
  controller filenya ada

Rekap modul lengkap:

| Phase | Modul |
|---|---|
| 1 | Auth, Role & Permission, Karyawan, Departemen, Jabatan |
| 2 | Surat Masuk/Keluar, Disposisi, Dokumen |
| 3 | Pengajuan, Approval Engine, Notifikasi, Audit Log |
| 4 | Client, Project, Task |
| 5 | Invoice, Pemasukan/Pengeluaran, Procurement, Aset |
| 6 | Dashboard Director, Laporan (+ export CSV), sidebar collapsible |
