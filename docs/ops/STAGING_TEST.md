# Daftar Uji Server Staging (Pra-Tayang)

> Dokumen siap cetak untuk Divisi 6 / Kahim saat men-deploy portal HMIF ITATS ke server staging Linux (MySQL/MariaDB + HTTPS) sebelum cutover DNS produksi.
> Jangan mengisi nilai rahasia (kata sandi DB, SMTP, `APP_KEY`, token) ke dalam tabel ini bila hasil akan dibagikan.

- **Tanggal uji:** _______________________
- **URL staging:** `https://_______________________`
- **Pelaksana (Divisi 6 / Kahim):** _______________________
- **Commit Git yang diuji:** `_______________________`

---

## A. Tabel Checklist Siap Cetak

| # | Langkah & Perintah | Hasil Diharapkan | Lulus / Gagal | Catatan |
|---|---|---|---|---|
| 1 | **Cek PHP & ekstensi:** jalankan `php -v` dan `php -m` | PHP `>= 8.2` (disarankan `8.4`); ekstensi aktif: `mbstring`, `xml`, `ctype`, `iconv`, `intl`, `pdo_mysql`, `gd` (dengan dukungan JPEG, PNG, WebP), `fileinfo`, `openssl`, `curl`, `Zend OPcache` | [ ] Lulus / [ ] Gagal | |
| 2 | **Siapkan `.env` produksi minimal** (lihat Bagian B di bawah; tanpa kredensial di Git) | `.env` berada di luar web root publik (`chmod 640`/`600`), `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`, `SESSION_SECURE_COOKIE=true`, `ADMIN_SEED_EMAIL` & `ADMIN_SEED_PASSWORD` (`>= 12` karakter) terisi | [ ] Lulus / [ ] Gagal | |
| 3 | **Dependensi & build produksi:** `composer install --no-dev --optimize-autoloader --no-interaction` lalu `npm ci && npm run build` (atau unggah artefak `public/build/`) | `exit 0`; `vendor/` terpasang tanpa paket dev; `public/build/manifest.json` dan berkas `.css`/`.js`/`.woff2` tersedia | [ ] Lulus / [ ] Gagal | |
| 4 | **Kunci, migrasi & seeder bootstrap:** `php artisan key:generate --force` (jika `APP_KEY` kosong), `php artisan migrate --force`, `php artisan db:seed --force` | Seluruh 12 migrasi selesai tanpa galat; `OfficialDataSeeder` bootstrap-sekali membuat periode aktif Kabinet Asakusa (`4` divisi, `39` personil, `12` proker) dan `1` akun `super_admin`; `0` data `[CONTOH]` | [ ] Lulus / [ ] Gagal | |
| 5 | **Impor arsip Kabinet Reboot:** `php artisan legacy:import --dry-run` lalu `php artisan legacy:import` | Output akhir: `6 divisi, 27 pengurus, 10 program kerja, 10 kegiatan, 9 pengumuman`; Kabinet Asakusa tetap aktif; jalankan ulang `legacy:import` tidak menggandakan data | [ ] Lulus / [ ] Gagal | |
| 6 | **Cache produksi:** `php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan event:cache` | Semua 4 perintah exit `0`; `/_styleguide` mengembalikan HTTP `404` | [ ] Lulus / [ ] Gagal | |
| 7 | **Izin direktori & proteksi berkas sensitif:** periksa kepemilikan `storage/` dan `bootstrap/cache/`; uji `curl -I https://<domain>/.env` dan `curl -I https://<domain>/.git/HEAD` | Web server dapat menulis ke `storage/` dan `bootstrap/cache/`; akses publik ke `/.env` dan `/.git/HEAD` mengembalikan `403` atau `404` | [ ] Lulus / [ ] Gagal | |
| 8 | **Tautan penyimpanan publik:** `php artisan storage:link` lalu `ls -la public/storage` | Symlink `public/storage -> ../storage/app/public` valid dan dapat diakses web server | [ ] Lulus / [ ] Gagal | |
| 9 | **Header keamanan HTTP:** `curl -sI https://<domain>/` | Header `Strict-Transport-Security`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` hadir; tidak ada `X-Powered-By` | [ ] Lulus / [ ] Gagal | |
| 10 | **HTTPS & pengalihan HTTP:** `curl -sI http://<domain>/` | HTTP `301` atau `308` menuju `https://<domain>/`; sertifikat TLS valid dan belum kedaluwarsa | [ ] Lulus / [ ] Gagal | |
| 11 | **Kompresi respons:** `curl -sI -H "Accept-Encoding: gzip, br" https://<domain>/` dan salah satu aset `public/build/assets/*.css` | Header `Content-Encoding: gzip` atau `br` aktif; aset `build/assets/*` memiliki `Cache-Control: public, max-age=31536000, immutable` | [ ] Lulus / [ ] Gagal | |
| 12 | **OPcache PHP aktif:** `php -i \| grep -E "opcache.enable\|opcache.validate_timestamps"` (cek juga pada konfigurasi `php-fpm` / Apache) | `opcache.enable => On`; memori OPcache memadai (`>= 128 MB`) | [ ] Lulus / [ ] Gagal | |
| 13 | **Lighthouse Mobile pada server nyata:** uji `/`, `/struktur`, dan `/pengumuman` (profil Mobile) | LCP `<= 2,5 s`, CLS `< 0,1`, Accessibility `>= 95`, Best Practices `>= 95`, SEO `>= 95`; simpan laporan JSON/screenshot | [ ] Lulus / [ ] Gagal | |
| 14 | **Uji kirim 1 email token e-voting:** buat pemilu uji tertutup dengan 1 pemilih uji di `/admin/pemilu`, minta token dari `/pemilu` | Email sampai ke kotak masuk (bukan spam), alamat pengirim sesuai domain, tautan `/pemilu/ballot/{token}` membuka surat suara dengan benar | [ ] Lulus / [ ] Gagal | |
| 15 | **Uji paralel e-voting di MySQL/MariaDB InnoDB:** jalankan `node docs/ops/tools/parallel-vote-test.mjs --base-url=https://<domain> --token=<TOKEN_UJI> --candidate-id=<ID> --concurrency=8` (ikuti [PEMILU_RUNBOOK.md](PEMILU_RUNBOOK.md)) | Output skrip: `accepted: 1`, `rejected_redirect: 7`, `server_error: 0`; verifikasi langsung di MySQL: `votes` bertambah tepat `+1`, `eligible_voters.has_voted = 1`, `voter_tokens.used_at IS NOT NULL`, tabel memakai engine `InnoDB` | [ ] Lulus / [ ] Gagal | |
| 16 | **Uji cadangan & latihan pemulihan:** jalankan [server/backup-db.sh](server/backup-db.sh) lalu pulihkan ke database staging uji (ikuti [BACKUP_PEMULIHAN_INSIDEN.md](BACKUP_PEMULIHAN_INSIDEN.md)) | Berkas `.sql.gz` terbentuk (`> 0` byte), tidak ada sandi di skrip/log, hasil restore memuat jumlah baris sama persis dan aplikasi berjalan normal | [ ] Lulus / [ ] Gagal | |
| 17 | **Uji unggah & hapus media lewat `/admin`:** unggah lalu hapus (a) flyer pengumuman, (b) foto sampul kegiatan, (c) foto potret pengurus | Gambar tampil di halaman publik setelah unggah; saat dicentang `"Hapus flyer/foto saat ini"`, berkas lama terhapus dari `storage/app/public/` dan halaman publik kembali ke fallback (tanpa gambar rusak / monogram) | [ ] Lulus / [ ] Gagal | |
| 18 | **Uji 5 mahasiswa nyata:** jalankan skenario di [UJI_PENGGUNA.md](UJI_PENGGUNA.md) setelah konten awal diisi | Seluruh 5 peserta menyelesaikan tugas inti tanpa hambatan kritis; temuan dicatat dan ditindaklanjuti sebelum cutover | [ ] Lulus / [ ] Gagal | |

---

## B. Templat `.env` Produksi Minimal (Tanpa Rahasia)

```dotenv
APP_NAME="HMIF ITATS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_URL=https://<DOMAIN_STAGING_ATAU_PRODUKSI>

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<NAMA_DATABASE>
DB_USERNAME=<USER_DATABASE>
DB_PASSWORD=<SANDI_UNIK_DATABASE>

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=sync

MAIL_MAILER=smtp
MAIL_HOST=<SMTP_HOST>
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=<SMTP_USER>
MAIL_PASSWORD=<SMTP_PASSWORD>
MAIL_FROM_ADDRESS=no-reply@<DOMAIN>
MAIL_FROM_NAME="HMIF ITATS"

# Hanya dibutuhkan sekali saat bootstrap db:seed pertama; hapus setelah selesai
ADMIN_SEED_EMAIL=<EMAIL_SUPER_ADMIN>
ADMIN_SEED_PASSWORD=<SANDI_MIN_12_KARAKTER>
```

> Setelah seluruh langkah di atas lulus, lanjutkan dengan [GO_LIVE_CHECKLIST.md](../redesign/GO_LIVE_CHECKLIST.md) dan hapus data pemilu/kegiatan `[CONTOH]` uji dari staging sebelum tayang.
