# Portal Web HMIF ITATS

Portal informasi resmi, manajemen organisasi, dan sistem E-Voting terverifikasi **Himpunan Mahasiswa Teknik Informatika (HMIF)** — Institut Teknologi Adhi Tama Surabaya (ITATS).

## Arsitektur & Fitur Utama

- **Portal Publik Dinamis:** Beranda (statistik terhitung langsung dari database), Tentang (termasuk Visi & Misi Program Studi Teknik Informatika ITATS dan pilar `CONNECT · INNOVATE · EMPOWER`), Struktur Kepengurusan per periode dengan pemilih arsip (`2025/2026` & `2026/2027`, tanpa NPM/NIP publik), Profil Divisi, Program Kerja, Kegiatan beserta Rekap Kabinet Reboot `2025/2026`, Pengumuman ber-flyer, Merchandise berbasis konfigurasi, dan Kontak.
- **Panel Admin CMS & RBAC:** Manajemen Periode/Kabinet, Divisi, Pengurus, Program Kerja, Kegiatan, Pengumuman, Pesan Masuk, dan Audit Log untuk pengurus inti & pengelola portal.
- **Sistem E-Voting Pemilu Terverifikasi:**
  - Daftar Pemilih Tetap (DPT) dengan penyimpanan identifier ter-hash (HMAC-SHA256) & email wajib terverifikasi.
  - Token surat suara sekali pakai (*single-use hashed token*) dengan masa berlaku terbatas.
  - Pemisahan identitas pemilih (*eligible_voters*) dan suara anonim (*votes*) dalam transaksi database atomik (*pessimistic lock*) guna menjaga kerahasiaan suara dan mencegah *double voting*.
- **SEO & Performa:** Meta title & description dinamis per halaman, Open Graph, canonical URL, `sitemap.xml` otomatis, Tailwind CSS v4 + Vite bundling, dan aset gambar teroptimasi.

## Prasyarat Sistem

- PHP `>= 8.2` (ekstensi: `pdo_sqlite`/`pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`, `curl`)
- Composer `>= 2.x`
- Node.js `>= 20` & NPM

## Instalasi Lokal

```powershell
git clone <url-repositori-organisasi> hmif-itats
cd hmif-itats

composer install
npm install

copy .env.example .env
php artisan key:generate
```

### Kredensial Seeder Admin (`ADMIN_SEED_EMAIL` & `ADMIN_SEED_PASSWORD`)

`DatabaseSeeder` membaca dua variabel lingkungan dari `.env`:

- `ADMIN_SEED_EMAIL`: alamat email akun `super_admin` awal.
- `ADMIN_SEED_PASSWORD`: kata sandi akun `super_admin` awal (**minimal 12 karakter** di semua environment).

Perilaku `php artisan db:seed`:
- Di **`local` / `testing`**: bila `ADMIN_SEED_PASSWORD` dikosongkan, seeder menghasilkan kata sandi acak dan menampilkannya satu kali pada output konsol (tidak ditulis ke log). Seeder juga memanggil `DemoContentSeeder` untuk mengisi data contoh lokal.
- Di **`production`**: seeder **membatalkan proses (`abort`)** bila `ADMIN_SEED_EMAIL` atau `ADMIN_SEED_PASSWORD` kosong, kurang dari 12 karakter, atau masih memakai kata sandi bawaan lama. Di `production`, `DatabaseSeeder` **hanya** membuat/memperbarui akun `super_admin` pada tabel `users` dan **tidak** menyeed data demo (`DemoContentSeeder` tidak dijalankan).

Jika menggunakan SQLite untuk pengembangan lokal:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate --seed
php artisan storage:link
```

Jalankan server pengembangan & Vite:

```powershell
composer dev
```

Atau secara terpisah:

```powershell
npm run build
php artisan serve
```

## Pengujian & Audit Keamanan

```powershell
composer audit
npm audit --omit=dev
php vendor/bin/pint --test
php artisan test
php artisan route:list --except-vendor
```

## Design system

Antarmuka publik HMIF ITATS dibangun di atas sistem token CSS tiga tingkat yang dipetakan ke Tailwind CSS v4:

1. **Tiga tingkat token (`resources/css/tokens.css` & `resources/css/app.css`):**
   - **Tingkat 1 (Palet daftar putih `DESIGN_V2`):** Skala netral monokrom (surface `#FFFFFF` & `#F6F6F7` terang / `#0F0F10` & `#1C1C1C` gelap, `#1C1C1C` pita gelap) dan aksen tunggal *Identity Pink* (`#E82C98` merek, `#D41783` tautan terang & tombol primer, `#EC50AA` tautan gelap, `#B5126C` hover) serta warna status netral berbasis ikon & bentuk pill.
   - **Tingkat 2 (Token semantik terang & gelap):** `--bg`, `--bg-soft`, `--surface`, `--surface-raised`, `--plate`, `--band`, `--text`, `--text-muted`, `--link`, `--primary`, `--on-primary`, dialihkan otomatis via `data-theme="light|dark"` atau `prefers-color-scheme: dark`.
   - **Tingkat 3 (`@theme` Tailwind v4):** Pemetaan ke utilitas seperti `bg-surface`, `bg-surface-raised`, `text-text`, `text-text-muted`, `bg-band`, `text-band-text`, `bg-primary`, `text-on-primary`, `border-border`. Seluruh view publik dilarang memakai hex mentah maupun kelas warna bawaan Tailwind.
2. **Komponen Blade (`resources/views/components/`):** Termasuk kartu potret (`x-portrait-card` berfallback monogram inisial), `x-stat-card`, `x-flyer-card`, `x-announcement-row`, `x-product-card`, `x-band-section`, dan `x-tabs` tanpa skrip inline serta target sentuh minimal `min-h-11` (`44px`).
3. **Impor Arsip Kabinet Terkurasi (`legacy:import`):** Jalankan `php artisan legacy:import` (atau `--dry-run`) pasca `OfficialDataSeeder` untuk mengisi arsip PII-free `Kabinet Reboot 2025/2026` serta Visi & Misi Program Studi dari `database/data/legacy/` secara idempoten (sekali jalan, tidak menimpa suntingan admin).
4. **Katalog Merchandise (`config/merchandise.php`):** Daftar produk resmi (`Official PDH` & `Official Jacket`); rute `/merchandise` otomatis mengembalikan `404` bila array `items` dikosongkan.
5. **Inspeksi komponen lokal (`/_styleguide`):** Jalankan server lokal (`APP_ENV=local`) lalu buka `/_styleguide` untuk memeriksa komponen & kontras terang/gelap (otomatis `404` pada `APP_ENV=production`).
6. **Validasi build & kode:** Jalankan `npm run build`, `php vendor/bin/pint --test`, dan `php artisan test` sebelum membuat commit.

## Tata Kelola Pengembangan & Dokumentasi

1. Gunakan branch `fitur/<nama>` atau `perbaikan/<nama>` dari `main` dan ikuti panduan di [CONTRIBUTING.md](CONTRIBUTING.md).
2. Jangan pernah meng-commit `.env`, kredensial database, dump data pemilih produksi, maupun berkas sumber/referensi di `docs/redesign/source/` dan `docs/redesign/reference/`.
3. Pastikan seluruh test dan CI checks lulus melalui Pull Request sebelum merge ke `main`. Pelaporan kerentanan keamanan atau kebocoran data dilakukan secara privat sesuai [SECURITY.md](SECURITY.md).
4. **Indeks Dokumentasi Proyek & Operasional:**
   - **Ringkasan & Arsitektur:** [Status Proyek](docs/PROJECT_STATUS.md) · [Arsitektur Teknis](docs/ARCHITECTURE.md) · [Changelog Redesain](docs/redesign/CHANGELOG.md)
   - **Deployment & Serah Terima:** [Panduan Deployment](docs/DEPLOYMENT.md) · [Handover Pengurus](docs/HANDOVER.md) · [Checklist Go-Live](docs/redesign/GO_LIVE_CHECKLIST.md)
   - **Operasional (`docs/ops/`):** [Panduan Admin](docs/ops/PANDUAN_ADMIN.md) · [SOP Konten & Keamanan](docs/ops/SOP_KONTEN_DAN_KEAMANAN.md) · [Runbook Pemilu Raya](docs/ops/PEMILU_RUNBOOK.md) · [Backup, Pemulihan & Insiden](docs/ops/BACKUP_PEMULIHAN_INSIDEN.md) · [Uji Pengguna (5 Mahasiswa)](docs/ops/UJI_PENGGUNA.md) · [Templat Surat Hosting](docs/ops/SURAT_PERMOHONAN_HOSTING.md) · [Panduan Repo Organisasi](docs/ops/REPO_ORGANISASI.md) · [Checklist Uji Staging](docs/ops/STAGING_TEST.md) · [Konfigurasi Server Contoh](docs/ops/server/README.md)
