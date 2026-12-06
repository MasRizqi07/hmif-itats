# Panduan Deployment Produksi — Portal HMIF ITATS

Dokumen teknis ini disusun berdasarkan **simulasi produksi (*production-mode dry run*)** yang sudah dijalankan dan diverifikasi di **Phase R4**. Untuk ringkasan langkah operasional non-teknis pemilik, lihat pula [DEPLOY_RUNBOOK.md](redesign/DEPLOY_RUNBOOK.md).

---

## 1. Prasyarat Server & Runtime

- **PHP `>= 8.2`** dengan ekstensi: `pdo_mysql` (atau `pdo_sqlite` untuk staging lokal), `mbstring`, `openssl`, `gd`, `fileinfo`, `curl`, `tokenizer`, `xml`, `ctype`.
- **PHP OPcache aktif** pada mode produksi (kunci utama menurunkan TTFB PHP dan membantu LCP beranda mencapai `<= 2.5 s`).
- **Kompresi HTTP (`gzip` / `Brotli`) aktif** di web server (kompresi mengurangi CSS bundel dari `~50.59 kB` menjadi `~9.88 kB` gzip).
- **Composer `>= 2.x`** dan **Node.js `>= 20` + NPM** (hanya diperlukan di mesin build / server deploy saat menjalankan `npm ci && npm run build`).
- **Database:** Gunakan **database MySQL / MariaDB (InnoDB) baru yang terpisah sepenuhnya dari database portal lama** (`portal.hmif-itats.site`) agar skema dan data lama tidak bentrok dengan tabel portal baru. Jika memakai SQLite untuk staging lokal sementara, simpan berkas `.sqlite` **di luar direktori `public/`**.
- **Izin direktori server (`chmod` Linux):** Web server/PHP-FPM wajib memiliki hak tulis ke direktori cache dan penyimpanan. Setel sebelum rilis:
  ```bash
  chmod -R 775 storage bootstrap/cache
  chown -R www-data:www-data storage bootstrap/cache
  ```
- **Keputusan antrean (`QUEUE_CONNECTION` & `VoteTokenMail`):** Pemeriksaan kode (`app/Mail/VoteTokenMail.php` tidak mengimplementasikan `ShouldQueue`, dan `app/Http/Controllers/ElectionController.php:100` memanggil `Mail::to(...)->send(...)`) membuktikan email token surat suara dikirim **secara sinkron**, sehingga tidak bergantung pada worker antrean. Karena `.env.example` bawaan memakai `QUEUE_CONNECTION=database`, untuk produksi pilih salah satu secara konsisten:
  - Setel `QUEUE_CONNECTION=sync` di `.env` produksi bila belum menjalankan worker latar belakang, **atau**
  - Jalankan `php artisan queue:work --sleep=3 --tries=3` di bawah **Supervisor** apabila mengaktifkan job antrean asinkron.

---

## 2. Konfigurasi Lingkungan (`.env`)

Salin dari [.env.example](../.env.example) langsung di server produksi (**jangan pernah meng-commit `.env` ke Git**). Pastikan kunci wajib berikut terisi sesuai lingkungan target:

- **Aplikasi:** `APP_NAME="HMIF ITATS"`, `APP_ENV=production`, `APP_KEY` (dihasilkan lewat `php artisan key:generate --force` hanya pada deploy awal), `APP_DEBUG=false`, `APP_URL=<url-https-resmi>`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`
- **Database:** `DB_CONNECTION=mysql` (atau `sqlite`), `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- **Session, Cache & Queue:** `SESSION_DRIVER=database`, `SESSION_LIFETIME=120`, `QUEUE_CONNECTION=sync` (atau `database` jika Supervisor `queue:work` aktif), `CACHE_STORE=database`
- **Email (untuk formulir kontak / token e-voting):** `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME="${APP_NAME}"`
- **Bootstrap Super Admin Awal (hanya dipakai saat tabel `users` belum memiliki super admin):** `ADMIN_SEED_EMAIL`, `ADMIN_SEED_PASSWORD` (wajib minimal `12` karakter dan bukan kata sandi lama yang sudah hangus)

---

## 3. Perintah Build & Deploy Terverifikasi

Urutan perintah di bawah telah diuji pada *dry run* R4 terhadap konfigurasi `APP_ENV=production`, `APP_DEBUG=false`:

```powershell
# 1. Pasang dependensi PHP produksi tanpa dev tools + autoload teroptimasi
composer install --no-dev --optimize-autoloader --no-interaction

# 2. Bangun aset Vite (CSS, JS, font lokal .woff2) ke public/build/
npm ci
npm run build

# 3. Jalankan migrasi & bootstrap seeder resmi (aman diulang; bootstrap-sekali)
php artisan migrate --force
php artisan db:seed --force

# 3b. Opsional — impor arsip historis PII-free Kabinet Reboot 2025/2026 & Visi Misi Prodi (aman diulang; idempoten)
php artisan legacy:import --no-interaction

# 4. Pastikan symlink storage aktif
php artisan storage:link

# 5. Cache konfigurasi, rute, view Blade, dan event
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

*Catatan:* Apabila `.env` atau isi `config/merchandise.php` berubah di kemudian hari, jalankan ulang `php artisan optimize:clear` diikuti `config:cache`, `route:cache`, `view:cache`, dan `event:cache`.

---

## 4. Header Keamanan Web Server (Tanpa Middleware PHP Tambahan)

Sesuai arsitektur R4/R5, aplikasi tidak menambahkan middleware PHP baru untuk header respons HTTP; header keamanan diset langsung pada konfigurasi web server yang mengarahkan root dokumen ke direktori `public/`.

### Opsi A — Nginx (`server { ... }`)

```nginx
# Aktifkan kompresi gzip untuk teks, CSS, JS, JSON, SVG
gzip on;
gzip_vary on;
gzip_types text/plain text/css application/javascript application/json image/svg+xml application/xml;

# Header keamanan standar
add_header X-Content-Type-Options "nosniff" always;
add_header X-Frame-Options "SAMEORIGIN" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;

# HSTS HANYA ditambahkan di blok server port 443 HTTPS setelah sertifikat TLS aktif!
# add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
```

### Opsi B — Apache (`public/.htaccess` atau VirtualHost)

Tambahkan blok `<IfModule mod_headers.c>` bersama aturan rewrite yang sudah ada di [public/.htaccess](../public/.htaccess) (serta pastikan `mod_deflate` / `mod_brotli` dan `mod_headers` aktif):

```apache
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"

    # HSTS HANYA aktif saat permintaan masuk melalui HTTPS (%{HTTPS} = on atau proxy SSL):
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains" env=HTTPS
</IfModule>
```

---

## 5. Verifikasi Pasca-Deploy (Wajib di Staging & Produksi)

1. Buka seluruh rute publik utama (`/`, `/about`, `/struktur`, `/divisi`, `/divisi/psdm`, `/proker`, `/kegiatan`, `/pengumuman`, `/merchandise`, `/kontak`, `/pemilu`, `/sitemap.xml`, `/robots.txt`) dan pastikan status `200 OK` (juga `/struktur?periode=2025/2026` & `/proker?periode=2025/2026` setelah menjalankan `legacy:import`).
2. Pastikan **`/_styleguide` mengembalikan `404`** (membuktikan `APP_ENV=production` aktif dan route cache mengecualikannya).
3. Pastikan `/merchandise` menampilkan katalog dari `config/merchandise.php` (atau `404` bila `items` dikosongkan).
4. Periksa header respons HTTP (`X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, dan `Content-Encoding: gzip`/`br` pada `/build/assets/*.css`).
5. Jalankan ulang Lighthouse Mobile pada URL `/` staging/produksi untuk mengonfirmasi `AC-2.5` (`LCP <= 2.5 s`) dengan gzip/Brotli dan OPcache aktif.
6. Sebelum membuka pemilihan nyata di `/pemilu`, uji permintaan suara paralel pada database MySQL/MariaDB staging untuk memverifikasi perilaku `lockForUpdate()` InnoDB pada [ElectionController.php](../app/Http/Controllers/ElectionController.php#L155-L200).

---

## 6. Prosedur Rollback Aman

Jika terjadi kendala kritis pasca-deploy:

```powershell
# 1. Aktifkan mode pemeliharaan sementara
php artisan down

# 2. Kembalikan kode ke tag/commit stabil sebelumnya
git checkout <commit-atau-tag-stabil>

# 3. Pulihkan vendor & aset build yang sesuai dengan commit tersebut
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build

# 4. Bersihkan dan bangun ulang seluruh cache Laravel
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Keluar dari mode pemeliharaan dan verifikasi rute utama
php artisan up
```

*(Catatan: Rilis redesain ini memiliki `0` migrasi database baru dibanding `c77925d`, sehingga rollback tidak memerlukan perubahan skema database. Selalu lakukan backup snapshot database sebelum menjalankan `migrate:rollback` jika ada migrasi baru di rilis mendatang.)*
