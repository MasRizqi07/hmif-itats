# Changelog Redesain Portal HMIF ITATS

Ringkasan perubahan dari baseline `c77925d` melalui fase **R0 -> R5** sesuai spesifikasi `PRD.md` v1.4 dan `DESIGN.md` v1.4.

---

## Ringkasan Perubahan Per Lapisan

### 1. Sistem Desain & Tema (`R1`, `R1.1`)
- Menambahkan sistem token CSS tiga tingkat di [tokens.css](../../resources/css/tokens.css) dan pemetaan `@theme` Tailwind v4 di [app.css](../../resources/css/app.css) untuk mode terang dan gelap *(catatan historis: palet awal R1 memakai `#0A1429` navy, aksen biru, dan aksen emas; **digantikan oleh V1** dengan identitas aktif saat ini: Hitam `#0F0F10` / `#1C1C1C`, Pink `#E82C98` dengan teks tautan `#D41783` di terang, `#EC50AA` di gelap, hover `#B5126C`, dan Putih `#FFFFFF`)*.
- Menghilangkan kedipan tema saat muat awal (FOUC) dengan deteksi sinkron `localStorage.theme` + `prefers-color-scheme` di [layouts/app.blade.php](../../resources/views/layouts/app.blade.php).
- Mengganti logo dan font lokal (`Instrument Sans`, `Bricolage Grotesque`, `Fraunces` italic) melalui Vite bundle tanpa CDN font eksternal.
- Membangun pustaka komponen Blade terpakai ulang di [resources/views/components/](../../resources/views/components) (`navbar`, `window-card`, `now-card`, `bento-nav`, `stat-strip`, `ticker`, `member-card`, `division-item`, `status-badge`, `section-header`, `empty-state`, `form-field`, `button`, `icon`, `modal`) beserta `/_styleguide` khusus lingkungan `local`.

### 2. Kebersihan Data Resmi & Seeder (`R1D-a`, `R1D-b`, `R2.1`)
- Mengekstrak dan memverifikasi data resmi `Kabinet Asakusa · 2026/2027` ke [kabinet-asakusa-2026-2027.md](data/kabinet-asakusa-2026-2027.md) tanpa menyertakan NPM mahasiswa, NIP dosen, nomor WhatsApp pribadi, maupun nominal RAB per kegiatan.
- Memisahkan [OfficialDataSeeder.php](../../database/seeders/OfficialDataSeeder.php) (bootstrap sekali jika tabel periode masih kosong, memuat `1` periode aktif, `4` divisi, `39` pengurus/pembina, `12` program kerja, `division_taglines`, `hero_headline`, `hero_subtitle`, dan kontak resmi) dari [DemoContentSeeder.php](../../database/seeders/DemoContentSeeder.php) (hanya `local`/`testing` dengan awalan judul `[CONTOH]`).
- Memperkeras [DatabaseSeeder.php](../../database/seeders/DatabaseSeeder.php): wajib `ADMIN_SEED_EMAIL` dan `ADMIN_SEED_PASSWORD` (`>= 12` karakter, menolak sandi lama) di `production`, serta tidak menimpa akun `super_admin` yang sudah ada.
- Memastikan seluruh berkas PDF sumber berada di `.gitignore` (`docs/redesign/source/`, `docs/redesign/reference/`) dan tidak terlacak di Git.

### 3. Beranda `/` & Halaman Publik (`R2`, `R2.1`, `R3`, `R3.1`)
- Merombak beranda [home.blade.php](../../resources/views/pages/home.blade.php) dan [HomeController.php](../../app/Http/Controllers/HomeController.php): `resolveNowCard()` (prioritas pemilu -> kegiatan terdekat -> pengumuman tersemat -> kegiatan terakhir -> kartu perkenalan kabinet), ticker pengumuman dengan kontrol keyboard `Jeda`/`Putar`, statistik dinamis (menyembunyikan angka nol), CTA Hero & urutan Bento adaptif saat produksi segar (`Kenali kabinet` -> `/struktur`), 3 proker dari 3 divisi berbeda, serta foto dokumentasi WebP responsif dengan `<link rel="preload">` dan CLS `0`.
- Meredesain seluruh halaman dalam (`pages/about.blade.php`, `pages/struktur.blade.php`, `pages/divisi/*`, `pages/proker.blade.php`, `pages/kegiatan/*`, `pages/pengumuman/*`, `pages/kontak.blade.php`, `pages/pemilu/*`, `errors/404.blade.php`, `errors/500.blade.php`) menggunakan token semantik tanpa warna literal Tailwind/hex dan tanpa label kode internal `DIV-*` maupun eyebrow ber nomor.
- Mengganti avatar siluet seragam di `x-member-card` dengan monogram inisial `1–2` huruf deterministik tanpa gelar dengan tiga variasi nada permukaan bertoken aksesibel.
- Menambahkan [MerchandiseController.php](../../app/Http/Controllers/MerchandiseController.php) berbasis [config/merchandise.php](../../config/merchandise.php) (otomatis `404` dan tersembunyi dari navbar serta `/sitemap.xml` saat konfigurasi kosong).
- Melengkapi SEO teknis: judul dan meta description unik di seluruh rute publik, [og-hmif-itats.jpg](../../public/image/og-hmif-itats.jpg) (`1200x630`), `/sitemap.xml`, dan `/robots.txt` dinamis.

### 4. Audit Keamanan, Kontras, Aksesibilitas & Dry Run (`R3.1`, `R4`)
- Audit kontras DOM otomatis melalui [contrast-audit.mjs](evidence/tools/contrast-audit.mjs) pada `11` rute x `360/1280px` x `light/dark`: `0` pelanggaran WCAG AA (`8` simpul di atas gradien hero ditandai `UNKNOWN` dan diverifikasi visual).
- Audit keyboard penuh melalui [verify-r4-keyboard.mjs](evidence/tools/verify-r4-keyboard.mjs) (`skip link #main-content`, focus ring `3px`, trap drawer mobile + `Esc`, ticker `Enter`/`Space`, fokus otomatis galat `/kontak`) dan audit gambar melalui [verify-r4-assets.mjs](evidence/tools/verify-r4-assets.mjs) (`0` isu).
- 5 audit mobile Lighthouse di [docs/redesign/evidence/R4/](evidence/R4): Performance `91–99`, Accessibility `100`, Best Practices `100`, SEO `100`.
- Dry-run produksi (`composer install --no-dev --optimize-autoloader`, `config:cache`, `route:cache`, `view:cache`, `event:cache`) lulus penuh di `19` rute.

---

## Cakupan yang Sengaja Tidak Diubah (`PRD §6 Out-of-Scope`)

1. **Panel Admin CMS & RBAC:** Rute `/admin/*`, [admin.blade.php](../../resources/views/layouts/admin.blade.php), dan seluruh Blade di `resources/views/admin/` (yang masih memakai alias kompatibilitas warna di `tokens.css`) serta logika autentikasi tidak didesain ulang.
2. **Sistem E-Voting Pemilu:** [ElectionController.php](../../app/Http/Controllers/ElectionController.php), `Admin\ElectionController`, `VoterIdentifier`, model `Vote`/`EligibleVoter`/`VoterToken`/`Election`/`ElectionCandidate`, serta tes pemilu memiliki `0` baris perubahan dibanding `c77925d` (hanya lapisan tampilan `pages/pemilu/*.blade.php` yang diperbarui).
3. **Skema Database & Paket:** `0` migrasi/tabel/kolom baru dan `0` paket Composer/NPM baru ditambahkan.
4. **Template Email:** `resources/views/emails/` tidak disentuh.

---

## Celah & Prasyarat Terbuka Pasca-R5

1. **`AC-2.5` (LCP beranda `<= 2.5 s`):** Di server PHP CLI lokal tanpa gzip maupun OPcache tercatat `2.6 s`; perlu diverifikasi ulang di server staging dengan gzip/Brotli dan PHP OPcache aktif.
2. **Kunci Penggantian Konkuren E-Voting (`lockForUpdate()`):** Pengujian lokal berjalan di SQLite (yang mengabaikan klausa `SELECT ... FOR UPDATE`); sebelum pemilu langsung di produksi, jalankan uji kirim bersamaan terhadap database MySQL/MariaDB staging.
3. **Gerbang Pemilik Sebelum Deploy:** Konfirmasi keabsahan Sertijab (`O2`), domain/hosting (`PRD D9`), data merchandise (`PRD D3`), rotasi kredensial (`O1`), serta pembaruan status proker aktif melalui panel admin.


---

## Redesain Design V2 & Kurasi Konten Legacy (`V0 -> V5`)

Ringkasan pembaruan terstruktur mengikuti `PRD_V2.md` dan `DESIGN_V2.md` pada basis V1.4:

1. **Pembersihan Repositori & Kurasi Awal (`V0`):** Pemindaian ketat tanpa PII/token internal (`ContentHygieneV0Test`), dokumentasi relatif tanpa URI lokal (`file://`), serta panen arsip lokal ke direktori `.gitignore` (`docs/redesign/legacy/raw/`) beserta inventaris [INVENTORY.md](legacy/INVENTORY.md).
2. **Token Palet Monokrom + *Identity Pink* (`V1`):** Pembaharuan [tokens.css](../../resources/css/tokens.css) ke daftar putih 13 hex monokrom (`#0F0F10`, `#1C1C1C`, `#262628`, `#333336`, `#FFFFFF`, `#F6F6F7`, `#ECECEE`, `#B4B4BA`, `#5A5A60`) + *Identity Pink* tunggal (`#E82C98` aksen merek, `#D41783` teks tautan di terang & tombol primer, `#EC50AA` teks tautan di gelap, `#B5126C` hover), pembaruan badge/error berbasis bentuk tanpa kelas hijau/merah (`ThemeTokensV1Test`), serta regenerasi [og-hmif-itats.jpg](../../public/image/og-hmif-itats.jpg).
3. **Pustaka 7 Komponen V2 (`V2`):** Penambahan `x-portrait-card`, `x-stat-card`, `x-flyer-card`, `x-announcement-row`, `x-product-card`, `x-band-section`, dan `x-tabs` (beserta keyboard navigation & `responsive-image.blade.php` bersama), terdokumentasi di `/_styleguide` (`ComponentsV2Test`).
4. **Kurasi Gambar, Redaksi PII & Impor Idempoten (`V3`):** Optimasi 4 foto MUSHIM/Sertijab Asakusa (termasuk pemotongan bagian SK pada foto Sertijab), foto grup Prodi, 24 potret pengurus & 8 foto kegiatan Reboot (`public/image/legacy/`), 9 poster pengumuman bebas nomor WA/rekening pribadi, katalog `Official PDH` & `Official Jacket` pada [merchandise.php](../../config/merchandise.php), serta perintah `php artisan legacy:import` ([LegacyImportCommand.php](../../app/Console/Commands/LegacyImportCommand.php), `LegacyImportV3Test`).
5. **Pemulihan Halaman Publik & Uji Ganda (`V4`):** Pembaruan halaman `/`, `/about` (Visi & Misi Prodi + pilar `CONNECT / INNOVATE / EMPOWER`), `/struktur`, `/divisi/{slug}`, `/proker`, `/kegiatan` (Rekap `Kabinet Reboot · 2025/2026`), `/pengumuman`, dan `/merchandise` beserta paginasi bertoken tema di [tailwind.blade.php](../../resources/views/vendor/pagination/tailwind.blade.php) (`ContentRestorationV4Test`), terverifikasi pada dua kondisi (produksi segar & pasca `legacy:import`).
6. **QA Akhir & Pelaporan (`V5`):** Verifikasi Lighthouse Mobile pada 6 rute utama, uji keyboard & integritas gambar, dry-run cache produksi (`config:cache`, `route:cache`, `view:cache`, `event:cache`), audit PII working tree/Git HEAD, dan pembaruan dokumentasi operasional.

---

## Penyesuaian Pasca-Review & Penutupan (`V6`)

Mengikuti temuan audit V0–V5 pada [PRD_V2_ADDENDUM.md](PRD_V2_ADDENDUM.md):

1. **Performa LCP Beranda Pasca `legacy:import` (`AC-P1`):** Menyatukan `window-card` untuk memakai partial [responsive-image.blade.php](../../resources/views/partials/responsive-image.blade.php) berdukungan subdirektori, menambahkan varian `-720w.webp` ke seluruh foto `legacy/activities/*`, dan menyertakan `type="image/webp"` pada `<link rel="preload">` elemen hero LCP sehingga LCP turun dari `3.3 s` menjadi `2.3 s` (skor Performance naik dari `92` menjadi `98`).
2. **Merchandise Berjangka & Panduan Ukuran (`AC-M1..M6`):** Penjadwalan otomatis jendela pre-order PDH (`2026-11-30` s.d. `2026-12-14` `Asia/Jakarta`), label harga `Rp 145.000 / pcs`, keterangan wajib angkatan 2026, tabel ukuran `S–3XL`, penonaktifan CTA `Official Jacket` dengan keterangan `"Informasi pemesanan menyusul."`, serta label `[CONTOH]` dan poster resmi pada `/_styleguide`.
3. **Tata Kelola Identitas, Sertijab, & Kebersihan Dokumen (`AC-I1`, `AC-X1`, `AC-X2`, `AC-G1`, `AC-G2`):** Menghapus opsi ganti warna kabinet di [HANDOVER.md](../HANDOVER.md) menjadi aturan permanen Hitam-Pink-Putih, memperjelas status bukti Sertijab `O2` dan risiko riwayat `3beecad`, menambahkan uji otomatis seluruh tautan relatif Markdown pada [ContentHygieneV0Test.php](../../tests/Feature/ContentHygieneV0Test.php), membekukan bukti `V6` ([MANIFEST.md](evidence/MANIFEST.md)), dan menghasilkan lembar tinjauan privasi gambar resolusi tinggi di area `.gitignore`.

---

## Dokumen Operasional & Kesiapan Serah-Terima (`V7` – `V9`)

Mengikuti laporan [V7-report.md](reports/V7-report.md), [V8-report.md](reports/V8-report.md), [V9-report.md](reports/V9-report.md), [PRD_V2_ADDENDUM_2.md](PRD_V2_ADDENDUM_2.md), dan [PRD_V2_ADDENDUM_3.md](PRD_V2_ADDENDUM_3.md):

1. **Paket Operasional & Arsitektur (`V7`):** Menempatkan dan memverifikasi seluruh panduan di `docs/ops/` (`PANDUAN_ADMIN.md`, `SOP_KONTEN_DAN_KEAMANAN.md`, `PEMILU_RUNBOOK.md`, `BACKUP_PEMULIHAN_INSIDEN.md`, `UJI_PENGGUNA.md`, `SURAT_PERMOHONAN_HOSTING.md`), [ARCHITECTURE.md](../ARCHITECTURE.md), [PROJECT_STATUS.md](../PROJECT_STATUS.md), [CONTRIBUTING.md](../../CONTRIBUTING.md), [SECURITY.md](../../SECURITY.md), templat `.github/*`, `6` tangkapan layar admin bebas PII (`docs/ops/img/`), serta skrip ad hoc uji paralel e-voting [parallel-vote-test.mjs](../ops/tools/parallel-vote-test.mjs).
2. **Unggah Flyer Pengumuman (`V8`, `AC-A1`, tanpa migrasi):** Menambahkan unggah, pratinjau, ganti, dan hapus flyer (`JPG/PNG/WebP`, maks `4 MB`) di [Admin\AnnouncementController.php](../../app/Http/Controllers/Admin/AnnouncementController.php) dan form `/admin/pengumuman` melalui `MediaService` ke disk `public` (`attachment_path`), menghapus berkas lama saat diganti/dibuang/dihapus, menampilkan catatan privasi pada form, mencatat audit log, dan menampilkannya pada `x-flyer-card`, `x-announcement-row`, dan detail publik (`OperationalReadinessV8Test`).
3. **Sandi Admin Minimal 12 Karakter (`V8`, `AC-A2`):** Memperketat batas kata sandi minimum menjadi `12` karakter pada pembuatan akun dan menambahkan rute ubah kata sandi `PATCH /admin/users/{user}/password` di [Admin\UserController.php](../../app/Http/Controllers/Admin/UserController.php) tanpa memaksa akun lama berganti sandi.
4. **Kesiapan Repositori Organisasi (`V8`, `AC-A4` – `AC-A7`):** Menghapus `export-ignore` untuk `/.github` dan `CHANGELOG.md` di [.gitattributes](../../.gitattributes), menyesuaikan [ContentHygieneV0Test.php](../../tests/Feature/ContentHygieneV0Test.php) agar tahan pemangkasan `docs/redesign/evidence/`, memperketat regex RAB di [OfficialDataSeederTest.php](../../tests/Feature/OfficialDataSeederTest.php) menjadi `/\bRp\s?\d/`, dan memfinalisasi [REPO_ORGANISASI.md](../ops/REPO_ORGANISASI.md).
5. **Penutup Agen (`V9`, `AC-B1` – `AC-B11`):**
   - Pembaruan keamanan Composer terkunci pada mayor yang sama (`laravel/framework v12.74.0 -> v12.77.0`, `guzzlehttp/guzzle 7.17.0 -> 7.19.1`, `nesbot/carbon 3.15.1 -> 3.16.0` + 25 turunan wajib, `0` paket baru, `composer.json` tetap) menutup seluruh `13` advisori (`composer audit --locked` exit `0`) dengan CI lokal 7/7 hijau.
   - Koreksi palet warna dokumen aktif ke daftar putih 13 hex `tokens.css` (Hitam, Pink `#E82C98` / `#D41783` / `#EC50AA` / `#B5126C`, Putih).
   - Penambahan kotak `"Hapus foto saat ini"` pada form ubah Kegiatan dan Pengurus (`remove_cover`/`remove_photo`, hapus berkas lama, fallback publik, audit log), menu admin responsif `< 1024 px` dengan tombol `"Menu"` aksesibel (`aria-expanded`, `Esc`, fokus kembali), serta saran kategori `<datalist>` dan pemicu pita `"Gabung HMIF"` tidak peka huruf & spasi tepi (`FinalHandoverV9Test`, total `86` tes / `4138` assertion).
   - Penambahan paket server [STAGING_TEST.md](../ops/STAGING_TEST.md) dan [docs/ops/server/](../ops/server/README.md) (`nginx.example.conf`, `backup-db.sh`, `cron.example`, catatan Apache `.htaccess`, berstatus `UNVERIFIED (butuh server)`), dry run pohon bersih ulang lulus 100%, serta checklist `"SIAP DIEKSEKUSI OWNER"` di [V9-report.md](reports/V9-report.md).

## Daftar Tunggu (Di Luar Cakupan)

- Redesain menyeluruh panel admin (di luar perbaikan ergonomis V8–V9) dijadwalkan sebagai inisiatif terpisah pasca go-live.
