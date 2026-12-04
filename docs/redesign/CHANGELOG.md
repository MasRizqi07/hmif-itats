# Changelog Redesain Portal HMIF ITATS

Ringkasan perubahan dari baseline `c77925d` melalui fase **R0 -> R5** sesuai spesifikasi `PRD.md` v1.4 dan `DESIGN.md` v1.4.

---

## Ringkasan Perubahan Per Lapisan

### 1. Sistem Desain & Tema (`R1`, `R1.1`)
- Menambahkan sistem token CSS tiga tingkat di [tokens.css](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/css/tokens.css) dan pemetaan `@theme` Tailwind v4 di [app.css](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/css/app.css) untuk mode terang dan gelap (`#0A1429` navy, aksen biru, dan aksen emas Asakusa).
- Menghilangkan kedipan tema saat muat awal (FOUC) dengan deteksi sinkron `localStorage.theme` + `prefers-color-scheme` di [layouts/app.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/layouts/app.blade.php).
- Mengganti logo dan font lokal (`Instrument Sans`, `Bricolage Grotesque`, `Fraunces` italic) melalui Vite bundle tanpa CDN font eksternal.
- Membangun pustaka komponen Blade terpakai ulang di [resources/views/components/](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/components) (`navbar`, `window-card`, `now-card`, `bento-nav`, `stat-strip`, `ticker`, `member-card`, `division-item`, `status-badge`, `section-header`, `empty-state`, `form-field`, `button`, `icon`, `modal`) beserta `/_styleguide` khusus lingkungan `local`.

### 2. Kebersihan Data Resmi & Seeder (`R1D-a`, `R1D-b`, `R2.1`)
- Mengekstrak dan memverifikasi data resmi `Kabinet Asakusa · 2026/2027` ke [kabinet-asakusa-2026-2027.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/data/kabinet-asakusa-2026-2027.md) tanpa menyertakan NPM mahasiswa, NIP dosen, nomor WhatsApp pribadi, maupun nominal RAB per kegiatan.
- Memisahkan [OfficialDataSeeder.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/database/seeders/OfficialDataSeeder.php) (bootstrap sekali jika tabel periode masih kosong, memuat `1` periode aktif, `4` divisi, `39` pengurus/pembina, `12` program kerja, `division_taglines`, `hero_headline`, `hero_subtitle`, dan kontak resmi) dari [DemoContentSeeder.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/database/seeders/DemoContentSeeder.php) (hanya `local`/`testing` dengan awalan judul `[CONTOH]`).
- Memperkeras [DatabaseSeeder.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/database/seeders/DatabaseSeeder.php): wajib `ADMIN_SEED_EMAIL` dan `ADMIN_SEED_PASSWORD` (`>= 12` karakter, menolak sandi lama) di `production`, serta tidak menimpa akun `super_admin` yang sudah ada.
- Memastikan seluruh berkas PDF sumber berada di `.gitignore` (`docs/redesign/source/`, `docs/redesign/reference/`) dan tidak terlacak di Git.

### 3. Beranda `/` & Halaman Publik (`R2`, `R2.1`, `R3`, `R3.1`)
- Merombak beranda [home.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/pages/home.blade.php) dan [HomeController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/HomeController.php): `resolveNowCard()` (prioritas pemilu -> kegiatan terdekat -> pengumuman tersemat -> kegiatan terakhir -> kartu perkenalan kabinet), ticker pengumuman dengan kontrol keyboard `Jeda`/`Putar`, statistik dinamis (menyembunyikan angka nol), CTA Hero & urutan Bento adaptif saat produksi segar (`Kenali kabinet` -> `/struktur`), 3 proker dari 3 divisi berbeda, serta foto dokumentasi WebP responsif dengan `<link rel="preload">` dan CLS `0`.
- Meredesain seluruh halaman dalam (`pages/about.blade.php`, `pages/struktur.blade.php`, `pages/divisi/*`, `pages/proker.blade.php`, `pages/kegiatan/*`, `pages/pengumuman/*`, `pages/kontak.blade.php`, `pages/pemilu/*`, `errors/404.blade.php`, `errors/500.blade.php`) menggunakan token semantik tanpa warna literal Tailwind/hex dan tanpa label kode internal `DIV-*` maupun eyebrow ber nomor.
- Mengganti avatar siluet seragam di `x-member-card` dengan monogram inisial `1–2` huruf deterministik tanpa gelar dengan tiga variasi nada permukaan bertoken aksesibel.
- Menambahkan [MerchandiseController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/MerchandiseController.php) berbasis [config/merchandise.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/config/merchandise.php) (otomatis `404` dan tersembunyi dari navbar serta `/sitemap.xml` saat konfigurasi kosong).
- Melengkapi SEO teknis: judul dan meta description unik di seluruh rute publik, [og-hmif-itats.jpg](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/public/image/og-hmif-itats.jpg) (`1200x630`), `/sitemap.xml`, dan `/robots.txt` dinamis.

### 4. Audit Keamanan, Kontras, Aksesibilitas & Dry Run (`R3.1`, `R4`)
- Audit kontras DOM otomatis melalui [contrast-audit.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/contrast-audit.mjs) pada `11` rute x `360/1280px` x `light/dark`: `0` pelanggaran WCAG AA (`8` simpul di atas gradien hero ditandai `UNKNOWN` dan diverifikasi visual).
- Audit keyboard penuh melalui [verify-r4-keyboard.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-keyboard.mjs) (`skip link #main-content`, focus ring `3px`, trap drawer mobile + `Esc`, ticker `Enter`/`Space`, fokus otomatis galat `/kontak`) dan audit gambar melalui [verify-r4-assets.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-assets.mjs) (`0` isu).
- 5 audit mobile Lighthouse di [docs/redesign/evidence/R4/](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4): Performance `91–99`, Accessibility `100`, Best Practices `100`, SEO `100`.
- Dry-run produksi (`composer install --no-dev --optimize-autoloader`, `config:cache`, `route:cache`, `view:cache`, `event:cache`) lulus penuh di `19` rute.

---

## Cakupan yang Sengaja Tidak Diubah (`PRD §6 Out-of-Scope`)

1. **Panel Admin CMS & RBAC:** Rute `/admin/*`, [admin.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/layouts/admin.blade.php), dan seluruh Blade di `resources/views/admin/` (yang masih memakai alias kompatibilitas warna di `tokens.css`) serta logika autentikasi tidak didesain ulang.
2. **Sistem E-Voting Pemilu:** [ElectionController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/ElectionController.php), `Admin\ElectionController`, `VoterIdentifier`, model `Vote`/`EligibleVoter`/`VoterToken`/`Election`/`ElectionCandidate`, serta tes pemilu memiliki `0` baris perubahan dibanding `c77925d` (hanya lapisan tampilan `pages/pemilu/*.blade.php` yang diperbarui).
3. **Skema Database & Paket:** `0` migrasi/tabel/kolom baru dan `0` paket Composer/NPM baru ditambahkan.
4. **Template Email:** `resources/views/emails/` tidak disentuh.

---

## Celah & Prasyarat Terbuka Pasca-R5

1. **`AC-2.5` (LCP beranda `<= 2.5 s`):** Di server PHP CLI lokal tanpa gzip maupun OPcache tercatat `2.6 s`; perlu diverifikasi ulang di server staging dengan gzip/Brotli dan PHP OPcache aktif.
2. **Kunci Penggantian Konkuren E-Voting (`lockForUpdate()`):** Pengujian lokal berjalan di SQLite (yang mengabaikan klausa `SELECT ... FOR UPDATE`); sebelum pemilu langsung di produksi, jalankan uji kirim bersamaan terhadap database MySQL/MariaDB staging.
3. **Gerbang Pemilik Sebelum Deploy:** Konfirmasi keabsahan Sertijab (`O2`), domain/hosting (`PRD D9`), data merchandise (`PRD D3`), rotasi kredensial (`O1`), serta pembaruan status proker aktif melalui panel admin.
