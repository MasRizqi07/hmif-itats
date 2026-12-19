# Paket Konfigurasi Server Contoh (`docs/ops/server/`)

> **Status verifikasi: `UNVERIFIED (butuh server)`** — seluruh berkas konfigurasi Nginx, skrip Bash `mysqldump`, dan entri cron pada folder ini disusun sesuai praktik produksi Laravel 12, tetapi **belum pernah dijalankan pada server Linux/MySQL nyata** (lingkungan pengembangan menggunakan Windows). Wajib diuji pada server staging mengikuti [STAGING_TEST.md](../STAGING_TEST.md) sebelum tayang.

## Daftar Berkas

| Berkas | Fungsi | Status |
|---|---|---|
| [nginx.example.conf](nginx.example.conf) | Contoh virtual host Nginx: redirect HTTP -> HTTPS, web root ke `public/`, `try_files`, header keamanan, gzip, cache immutable aset `public/build/`, dan blokir berkas tersembunyi | `UNVERIFIED (butuh server)` |
| [backup-db.sh](backup-db.sh) | Skrip cadangan `mysqldump` terkompresi gzip dengan retensi `14` harian dan `8` mingguan; membaca kredensial dari berkas opsi MySQL (`chmod 600`), tanpa sandi di skrip | `UNVERIFIED (butuh server)` |
| [cron.example](cron.example) | Contoh entri crontab untuk `php artisan schedule:run` (per menit) dan `backup-db.sh` (02:15 WIB) | `UNVERIFIED (butuh server)` |

## Catatan Hosting Apache (`.htaccess`)

Bila server kampus atau shared hosting menggunakan **Apache** alih-alih Nginx:
1. Berkas `public/.htaccess` bawaan Laravel **sudah tersedia** di repositori dan menangani routing front controller ke `index.php` serta penerusan header `Authorization`.
2. Pastikan DocumentRoot domain/subdomain diarahkan langsung ke folder `public/` (bukan akar repositori) agar `.env` dan `vendor/` tidak dapat diakses publik.
3. Aktifkan modul Apache `mod_rewrite`, `mod_headers`, `mod_deflate` (gzip), dan `mod_expires` (cache aset `build/`), serta tambahkan header keamanan yang setara dengan [nginx.example.conf](nginx.example.conf) melalui vhost Apache atau panel hosting (`Strict-Transport-Security`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`).

## Menyiapkan Berkas Opsi MySQL untuk `backup-db.sh`

Buat berkas kredensial di luar repositori dan kunci izinnya hanya untuk pemilik:

```bash
sudo install -d -m 700 /etc/hmif-itats
sudo tee /etc/hmif-itats/my-backup.cnf > /dev/null <<'EOF'
[client]
host=127.0.0.1
user=<USER_BACKUP>
password=<SANDI_USER_BACKUP>
EOF
sudo chmod 600 /etc/hmif-itats/my-backup.cnf
```

Uji skrip secara manual di staging (`bash docs/ops/server/backup-db.sh`) dan uji pemulihannya sesuai [BACKUP_PEMULIHAN_INSIDEN.md](../BACKUP_PEMULIHAN_INSIDEN.md) sebelum memasang [cron.example](cron.example).
