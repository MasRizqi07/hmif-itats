# Laporan V9 — Penutup Agen & Paket Siap Dieksekusi Owner

> Tanggal: 20 Desember 2026
> Baseline V8: `12252e2` (`docs(v8): add V8-report.md and record composer audit advisories`)
> Spesifikasi acuan: [PRD_V2_ADDENDUM_3.md](../PRD_V2_ADDENDUM_3.md) > [PRD_V2_ADDENDUM_2.md](../PRD_V2_ADDENDUM_2.md) > [PRD_V2_ADDENDUM.md](../PRD_V2_ADDENDUM.md) > [PRD_V2.md](../PRD_V2.md) > [PRD.md](../PRD.md)
> Aturan pelaporan: Rule A, B, C dari [ANTIGRAVITY_MASTER_PROMPT_V2.md](../ANTIGRAVITY_MASTER_PROMPT_V2.md) (status ketat: `VERIFIED` / `PARTIAL` / `UNVERIFIED` / `FAILED`)
> **Catatan fase:** V9 adalah fase agen terakhir. Sisa pekerjaan (organisasi GitHub, hosting, staging, pengisian konten, uji 5 mahasiswa, cutover DNS) sepenuhnya berada di tangan owner dan terangkum pada Bagian 12 (**SIAP DIEKSEKUSI OWNER**).

---

## 0. Rule C — Verifikasi Hash 9 Berkas Spesifikasi

Seluruh sembilan berkas spesifikasi diverifikasi dengan `Get-FileHash -Algorithm SHA256` (huruf kecil) dan tidak diedit. *(Catatan penempatan: isi `PRD_V2_ADDENDUM_3.md` yang dilampirkan owner pada prompt V9 disimpan byte-identik dengan LF + newline akhir ke `docs/redesign/PRD_V2_ADDENDUM_3.md` dan menghasilkan hash SHA-256 persis sesuai daftar.)*

```text
5852dae2c2b5eecf8fd707ed1f61c8bddee3a7bd71dbcf1ce73f1bbacca0f252  PRD.md
4561e18cc38fc5eca900678c44ae046cdef662dd3dc56f8148d9c6fcb3d8c7c4  PRD_V2.md
c4d177d88b77a5d0a13893ce09391413dddff3ace27bc541d0baed50449830e0  PRD_V2_ADDENDUM.md
b510b1a6b35dd79ef489c8fa8eddbf714cd8d11a13154569194a665a7806a87c  PRD_V2_ADDENDUM_2.md
c667449145801e1a038c50b03f9538e7296672450bf090d937e9975c72e4b050  PRD_V2_ADDENDUM_3.md
85a7f1c9a70599f647b32e00d263405d53fb01dab590aa2d105f0c72a2bc94c6  DESIGN.md
522e3a637ad862d6ee7ed1a1120deaaa4349443f9533b86f69341f6769318216  DESIGN_V2.md
9befcf462e39a9f647079bcab656aa427e90d7c1ee84c1a283b48897b2d637a3  ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
7f4d66399a98b7ef2ab090cff6f3d0d425a01210b6b03ba07919630de3ade14c  ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Status Rule C: **`VERIFIED`** (`9/9` bit-identik).

### Keputusan Owner (Bagian A)

| # | Hal | Keputusan diterapkan |
|---|---|---|
| 1 | Pembaruan keamanan Composer (AC-B1) | Disetujui (`Ya`) — hanya `laravel/framework`, `guzzlehttp/guzzle`, `nesbot/carbon` + 25 turunan wajib, `0` paket baru, `0` mayor baru, `composer.json` tak berubah |
| 2 | Perubahan admin terbatas AC-B5, AC-B6, AC-B7 | Disetujui (`Ya`) — diterapkan dengan `0` migrasi |
| 3 | Nama organisasi GitHub | Kosong — placeholder `@<org>/maintainers`, `<ORG>`, `[OWNER: nama organisasi]` dipertahankan |
| 4 | Dua maintainer Divisi 6 | Kosong — placeholder `[OWNER: nama]` dipertahankan |
| 5 | `LICENSE` | Tetap ditunda (`LICENSE_EXISTS: False`) |

---

## 1. AC-B1 — Pembaruan Keamanan Dependensi Composer (Dikerjakan Pertama)

Perintah yang dijalankan: `composer update laravel/framework guzzlehttp/guzzle nesbot/carbon --with-dependencies --no-interaction`.
Seluruh gerbang AC-B1 diselesaikan dan diverifikasi lulus **sebelum** memulai pekerjaan lain (`commit cd6ebed`).

### 1.1 Perubahan Versi Paket (`0` Paket Baru, `0` Dihapus, `0` Perubahan Mayor, `composer.json` Diff = `0`)

```text
COMPOSER_JSON_DIFF_LINES: 0
ADDED_PACKAGES: []
REMOVED_PACKAGES: []
MAJOR_CHANGES: []
CHANGED_PACKAGES_COUNT: 28
  guzzlehttp/guzzle: 7.17.0 -> 7.19.1
  guzzlehttp/psr7: 2.13.6 -> 2.13.8
  laravel/framework: v12.74.0 -> v12.77.0
  laravel/prompts: v0.3.28 -> v0.3.29
  league/commonmark: 2.10.10 -> 2.10.15
  league/uri: 7.10.0 -> 7.10.1
  league/uri-interfaces: 7.10.0 -> 7.10.1
  monolog/monolog: 3.13.0 -> 3.14.0
  nesbot/carbon: 3.15.1 -> 3.16.0
  symfony/clock: v8.1.9 -> v8.2.0
  symfony/console: v7.4.24 -> v7.4.27
  symfony/css-selector: v8.1.10 -> v8.2.1
  symfony/error-handler: v7.4.22 -> v7.4.27
  symfony/event-dispatcher: v8.1.5 -> v8.2.1
  symfony/finder: v7.4.25 -> v7.4.27
  symfony/http-foundation: v7.4.25 -> v7.4.27
  symfony/http-kernel: v7.4.25 -> v7.4.27
  symfony/mailer: v7.4.24 -> v7.4.27
  symfony/mime: v7.4.24 -> v7.4.27
  symfony/polyfill-intl-grapheme: v1.43.3 -> v1.44.1
  symfony/polyfill-mbstring: v1.43.3 -> v1.44.1
  symfony/polyfill-php83: v1.43.0 -> v1.44.1
  symfony/process: v7.4.24 -> v7.4.27
  symfony/routing: v7.4.24 -> v7.4.27
  symfony/string: v8.1.13 -> v8.2.2
  symfony/translation: v8.1.12 -> v8.1.15
  symfony/uid: v7.4.21 -> v7.4.26
  symfony/var-dumper: v7.4.24 -> v7.4.26
```

### 1.2 Audit, Pint, Build, Tes, Cache Produksi 19 Rute, dan Uji Paralel E-Voting

```text
=== composer audit --locked --no-interaction ===
No security vulnerability advisories found.
COMPOSER_AUDIT_EXIT: 0

=== php vendor/bin/pint --test ===
{"tool":"pint","result":"passed"}
PINT_EXIT: 0

=== npm run build ===
public/build/assets/app-B--_mvSC.css   53.78 kB │ gzip: 10.43 kB
public/build/assets/app-Gqxacy8X.js     6.62 kB │ gzip:  1.86 kB
✓ built in 296ms
NPM_BUILD_EXIT: 0

=== php artisan test (tanpa menyentuh tes sedikit pun) ===
Tests:    82 passed (4068 assertions)
Duration: 7.95s
TEST_EXIT: 0

=== Production Cache Dry Run (config:cache, route:cache, view:cache, event:cache) ===
CONFIG_CACHE_EXIT: 0 | ROUTE_CACHE_EXIT: 0 | VIEW_CACHE_EXIT: 0 | EVENT_CACHE_EXIT: 0
{
  "/": 200, "/about": 200, "/struktur": 200, "/struktur?periode=2025/2026": 200,
  "/divisi": 200, "/divisi/psdm": 200, "/divisi?periode=2025/2026": 200,
  "/proker": 200, "/proker?periode=2025/2026": 200,
  "/kegiatan": 200, "/kegiatan/terbang-tinggi-bersama-teknik-informatika-itats-semangat-mahasiswa-baru-2026-dalam-balutan-kepak-sayap": 200,
  "/pengumuman": 200, "/pengumuman/debat-calon-ketua-hmif-itats-2026": 200,
  "/merchandise": 200, "/kontak": 200, "/pemilu": 200, "/login": 200,
  "/sitemap.xml": 200, "/_styleguide": 404
}
PROD_19ROUTES_EXIT: 0

=== parallel-vote-test.mjs (SQLite lokal, concurrency=8) ===
counts: { "accepted": 1, "rejected_redirect": 7, "rate_limited": 0, "csrf_mismatch": 0, "server_error": 0, "network_error": 0, "other": 0 }
passCriterionHttp: true
PARALLEL_VOTE_EXIT: 0
(Catatan: SQLite mengabaikan lockForUpdate(); status produksi MySQL tetap UNVERIFIED hingga staging.)

=== E-Voting diff vs c77925d ===
EVOTING_DIFF_LINES: 0
```

Status AC-B1: **`VERIFIED`**.

---

## 2. AC-B2 — CI Lokal Berurutan Persis `.github/workflows/ci.yml`

| Urutan | Perintah `.github/workflows/ci.yml` | Keluaran Ringkas | Exit Code |
|---:|---|---|---:|
| 1 | `composer install --no-interaction --prefer-dist` | `82 packages`, package discovery `DONE` | `0` |
| 2 | `composer audit --locked --no-interaction` | `No security vulnerability advisories found.` | `0` |
| 3 | `npm ci` | `found 0 vulnerabilities` | `0` |
| 4 | `npm audit --omit=dev` | `found 0 vulnerabilities` | `0` |
| 5 | `php vendor/bin/pint --test` | `{"tool":"pint","result":"passed"}` | `0` |
| 6 | `npm run build` | `built in 225ms` (`app-CftFwMnS.css`, `app-Gqxacy8X.js`) | `0` |
| 7 | `php artisan test` (`APP_ENV=testing`, `APP_KEY` uji) | `Tests: 82 passed (4068 assertions)`, `7.31s` | `0` |

Status AC-B2: **`VERIFIED`** (`7/7` langkah lulus).

---

## 3. AC-B3 & AC-B4 — Kebenaran Palet Warna Dokumen Aktif & Konsistensi Angka

### Perbaikan Dokumen (AC-B3)
- [docs/redesign/CHANGELOG.md](../CHANGELOG.md):
  - Bagian R1 menandai `#0A1429` navy/biru/emas secara eksplisit sebagai **historis, digantikan oleh V1**, dan menyatakan identitas aktif saat ini: Hitam (`#0F0F10` / `#1C1C1C`), Pink `#E82C98` (`#D41783` teks tautan di terang, `#EC50AA` di gelap, `#B5126C` hover), Putih (`#FFFFFF`).
  - Baris V1 yang sebelumnya menulis `#FF1F9D` dikoreksi ke seluruh daftar putih 13 hex sebenarnya dari [tokens.css](../../../resources/css/tokens.css).
- [README.md](../../../README.md): turut dikoreksi dari `#F5F5F7` / `#0A0B0D` / `#FF1F9D` ke nilai aktual `tokens.css` (`#FFFFFF`, `#F6F6F7`, `#0F0F10`, `#1C1C1C`, `#E82C98`, `#D41783`, `#EC50AA`, `#B5126C`).

### Keluaran Mentah Pemindaian Hex Dokumen Aktif

```text
TOKENS_WHITELIST: 13 ['#0F0F10', '#1C1C1C', '#262628', '#333336', '#5A5A60', '#B4B4BA', '#B5126C', '#D41783', '#E82C98', '#EC50AA', '#ECECEE', '#F6F6F7', '#FFFFFF']
WHITELIST_OK : README.md:81 ['#FFFFFF', '#F6F6F7', '#0F0F10', '#1C1C1C', '#1C1C1C', '#E82C98', '#D41783', '#EC50AA', '#B5126C']
WHITELIST_OK : docs/ARCHITECTURE.md:165 ['#0F0F10', '#1C1C1C', '#262628', '#333336', '#FFFFFF', '#F6F6F7', '#ECECEE', '#B4B4BA', '#5A5A60', '#EC50AA', '#E82C98', '#D41783', '#B5126C']
WHITELIST_OK : docs/PROJECT_STATUS.md:36 ['#E82C98']
HISTORICAL_OK: docs/redesign/CHANGELOG.md:10 ['#0A1429']
WHITELIST_OK : docs/redesign/CHANGELOG.md:59 ['#0F0F10', '#1C1C1C', '#262628', '#333336', '#FFFFFF', '#F6F6F7', '#ECECEE', '#B4B4BA', '#5A5A60', '#E82C98', '#D41783', '#EC50AA', '#B5126C']
WHITELIST_OK : docs/redesign/CHANGELOG.md:87 ['#E82C98', '#D41783', '#EC50AA', '#B5126C']
SUMMARY: files=20 whitelist_ok=40 historical_marked=1 unmarked_non_whitelist=0
```

Status AC-B3: **`VERIFIED`**. Status AC-B4: **`VERIFIED`** (seluruh angka tes `86` / assertion / berkas / ukuran pada [PROJECT_STATUS.md](../../PROJECT_STATUS.md), [CHANGELOG.md](../CHANGELOG.md), [ARCHITECTURE.md](../../ARCHITECTURE.md), dan [REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) diselaraskan dengan hasil akhir V9).

---

## 4. AC-B5, AC-B6, AC-B7 — Peningkatan Kenyamanan Admin (Tanpa Migrasi)

### 4.1 Ringkasan Perubahan Kode
- **AC-B5 (Hapus foto tanpa mengganti):**
  - [Admin\ActivityController.php](../../../app/Http/Controllers/Admin/ActivityController.php) & [admin/kegiatan/edit.blade.php](../../../resources/views/admin/kegiatan/edit.blade.php): pratinjau foto sampul saat ini + kotak centang `Hapus foto saat ini` (`remove_cover`), menghapus berkas lama via `MediaService::deleteIfManaged()`, mengosongkan `cover_image`, mencatat audit log `activity.updated` (`metadata.cover = 'removed'`), dan halaman publik kembali ke fallback bawaan (`image/hmif-pmo.jpg`).
  - [Admin\BoardMemberController.php](../../../app/Http/Controllers/Admin/BoardMemberController.php) & [admin/members/edit.blade.php](../../../resources/views/admin/members/edit.blade.php): pratinjau foto potret saat ini + kotak centang `Hapus foto saat ini` (`remove_photo`), menghapus berkas lama, mengosongkan `photo_path`, mencatat audit log `member.updated` (`metadata.photo = 'removed'`), dan halaman publik `/struktur` otomatis kembali ke fallback monogram inisial (`x-portrait-card`).
- **AC-B6 (Menu admin di layar `< 1024 px`):**
  - [layouts/admin.blade.php](../../../resources/views/layouts/admin.blade.php) & [resources/js/app.js](../../../resources/js/app.js): di bawah `1024 px` (`lg:hidden`), sidebar diringkas menjadi tombol **Menu** (`aria-controls="admin-sidebar-panel"`, `aria-expanded="false"`) dengan panel tersembunyi secara bawaan (`hidden lg:flex lg:flex-col lg:flex-1`) sehingga tidak menutupi konten utama. Menekan `Enter`/`Space` membuka panel dan memindahkan fokus ke tautan pertama; menekan `Escape` menutup panel dan mengembalikan fokus ke tombol **Menu**. Pada `>= 1024 px` tampilan desktop tidak berubah.
  - **Batas baris diff AC-B6:** `resources/views/layouts/admin.blade.php` (`34` baris berubah) + `resources/js/app.js` (`52` baris ditambah) = **`76 insertions(+), 10 deletions(-)`** (jauh di bawah batas `±150` baris).
  - *Perbaikan kontras admin sekalian:* mengganti kelas `bg-white` & `text-brand-700` pada rute admin yang disentuh (`dashboard.blade.php`, `kegiatan/{index,edit}`, `members/edit`, `pengumuman/{index,edit}`) ke token semantik (`bg-surface`, `text-link`, `bg-primary text-on-primary`) sehingga kontras DOM `0` pelanggaran pada mode terang **dan** mode gelap.
- **AC-B7 (Kategori tidak rapuh):**
  - Input kategori di form tambah/ubah Kegiatan dan Pengumuman dilengkapi `<datalist>` dari kategori yang dipakai kode/data (`Rekrutmen`, `Akademik`, `Kaderisasi`, `Kompetisi`, `Sosial`, `Minat & Bakat`, `Kemahasiswaan`, `Kegiatan` untuk Kegiatan; `Rekrutmen`, `Tata Kelola`, `Akademik`, `Kompetisi`, `Pelatihan`, `Organisasi`, `Sosial`, `Pemilu`, `Merchandise`, `Kegiatan` untuk Pengumuman) ditambah kategori eksisting dari DB.
  - [HomeController.php](../../../app/Http/Controllers/HomeController.php) memperbarui pemicu pita `"Gabung HMIF"` menjadi `whereRaw('LOWER(TRIM(category)) = ?', ['rekrutmen'])` dan `orWhereRaw('LOWER(title) LIKE ?', ...)` sehingga `"rekrutmen"`, `" Rekrutmen "`, dan `"REKRUTMEN"` semuanya menyalakan pita dengan andal.
- **Tes baru:** [FinalHandoverV9Test.php](../../../tests/Feature/FinalHandoverV9Test.php) (`4` kasus tes untuk AC-B5, AC-B6, dan AC-B7 — lulus 4/4).

### 4.2 Bukti Browser Langsung, Uji Keyboard, Kontras DOM, & Tangkapan Layar WebP

Keluaran mentah verifikasi Chrome (Playwright) terhadap rute admin & publik:

```json
{
  "acB6Keyboard": {
    "beforeOpen": { "btnVisible": true, "ariaExpanded": "false", "panelHidden": true, "mainTop": 197, "overflow": false },
    "afterOpen": { "ariaExpanded": "true", "panelHidden": false, "activeInsidePanel": true, "activeTag": "A", "activeText": "Ringkasan Sistem" },
    "afterEscape": { "ariaExpanded": "false", "panelHidden": true, "focusReturnedToButton": true },
    "desktopCheck": { "btnHiddenOnDesktop": true, "panelVisibleOnDesktop": true, "overflow": false }
  },
  "acB7Datalist": { "actDatalistCount": 8, "annDatalistCount": 10, "homeHasGabung": true },
  "acB5BrowserRemoval": {
    "actFallbackCheck": { "hasStorageCover": false, "hasDefaultFallback": true },
    "memFallbackCheck": { "hasStorageMember": false, "monogramCount": 34 }
  },
  "adminContrastSummary": { "runs": 24, "totalViolations": 0, "failedRuns": [] },
  "consoleErrors": [],
  "failedAssets": []
}
```

Enam tangkapan layar WebP (`<= 250 KB`) diperiksa langsung piksel-demi-piksel dan dicatat di [MANIFEST.md](../evidence/MANIFEST.md) (commit `a164cd9`):

| Berkas bukti | Dimensi | Ukuran (KB) | SHA-256 |
|---|---|---:|---|
| [V9/admin-menu-closed-360-light.webp](../evidence/V9/admin-menu-closed-360-light.webp) | `360x800` | `20.57` | `2b7ec11d4a51c6880b6cbc4fbb16b313262a5478c6c0c4d6d8298002c0a78de5` |
| [V9/admin-menu-open-360-dark.webp](../evidence/V9/admin-menu-open-360-dark.webp) | `360x1538` | `35.83` | `b8dfb57ec1ab3faebec4664d2cec692e24649cd392c4d414b0c2d03c7f0d5af9` |
| [V9/admin-menu-desktop-1280-light.webp](../evidence/V9/admin-menu-desktop-1280-light.webp) | `1280x900` | `36.41` | `1135fc3c998a1d5afcb1e0e17e48b5c00ae973d1af625e702d4087f3443851b7` |
| [V9/admin-kegiatan-edit-1280-light.webp](../evidence/V9/admin-kegiatan-edit-1280-light.webp) | `1280x1103` | `42.55` | `af04e5f113a5ce251bf069ba364d73f04825859762e92fa6654dbd41920bbabb` |
| [V9/admin-members-edit-360-dark.webp](../evidence/V9/admin-members-edit-360-dark.webp) | `360x965` | `21.88` | `8413da89c96f7c6056bc07d9916439dc09e598cafc98a57f92c024cb2968f52b` |
| [V9/home-gabung-hmif-1280-light.webp](../evidence/V9/home-gabung-hmif-1280-light.webp) | `1280x4380` | `186.14` | `05fe8dae7d5a4af9cbdce365171a0f027ba1ab0efc82ba2dbf7ebedf965f7360` |

Status AC-B5, AC-B6, AC-B7: **`VERIFIED`**.

---

## 5. AC-B8 & AC-B9 — Paket Uji Staging & Konfigurasi Server Contoh

- **AC-B8:** [docs/ops/STAGING_TEST.md](../../ops/STAGING_TEST.md) selesai dibuat dengan `18` langkah berurutan siap cetak (kolom `[ ] Lulus / [ ] Gagal` & `Catatan`) mencakup seluruh persyaratan (PHP & ekstensi, `.env` produksi minimal tanpa rahasia, `composer install --no-dev -o`, migrasi & seeder bootstrap, `legacy:import`, cache produksi, izin direktori & proteksi `.env`/`.git`, `storage:link`, header keamanan `curl -I`, HTTPS & redirect, kompresi `Content-Encoding`, OPcache, Lighthouse mobile `/`, `/struktur`, `/pengumuman`, uji email token, uji paralel e-voting MySQL, uji backup & restore, uji unggah/hapus flyer & foto, dan uji 5 mahasiswa).
- **AC-B9:** Folder `docs/ops/server/` berisi:
  - [nginx.example.conf](../../ops/server/nginx.example.conf) — **`UNVERIFIED (butuh server)`**
  - [backup-db.sh](../../ops/server/backup-db.sh) (retensi 14 harian + 8 mingguan, tanpa sandi di skrip, baca `--defaults-extra-file`) — **`UNVERIFIED (butuh server)`**
  - [cron.example](../../ops/server/cron.example) — **`UNVERIFIED (butuh server)`**
  - [README.md](../../ops/server/README.md) (catatan Apache `public/.htaccess`, cara menyiapkan berkas opsi MySQL `chmod 600`, serta status tegas `UNVERIFIED (butuh server)`).

Status AC-B8: **`VERIFIED`** (dokumen siap pakai). Status AC-B9: **`PARTIAL` — berkas & penandaan lengkap, sintaks server `UNVERIFIED (butuh server)`** (tidak dapat diuji di Windows).

---

## 6. AC-B10 — Dry Run Pohon Bersih Ulang (Di Luar Repositori)

Dry run dijalankan di folder sementara di luar repositori menggunakan perintah persis [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) dengan `composer.lock` terbaru (pasca AC-B1), `docs/redesign/evidence/**` dipangkas kecuali `MANIFEST.md`, termasuk `Copy-Item .env.example .env` + `php artisan key:generate`, lalu folder sementara dihapus bersih:

```text
CLEAN_TREE_FILES_BEFORE_INSTALL: 499
CLEAN_TREE_BYTES_BEFORE_INSTALL: 20252752 (19.31 MiB)
EXISTS[.github\workflows\ci.yml]: True | EXISTS[.github\CODEOWNERS]: True
EXISTS[docs\redesign\CHANGELOG.md]: True | EXISTS[docs\redesign\PRD_V2_ADDENDUM_3.md]: True
EXISTS[docs\redesign\evidence\MANIFEST.md]: True | EXISTS[docs\ops\REPO_ORGANISASI.md]: True
EXISTS[docs\ops\STAGING_TEST.md]: True | EXISTS[docs\ops\server\* (4 berkas)]: True
ABSENT[docs\redesign\source, reference, legacy/raw, legacy/intake, legacy/review-sheets, LICENSE]: True

COMPOSER_INSTALL_EXIT: 0
COMPOSER_AUDIT_EXIT: 0 (No security vulnerability advisories found.)
NPM_CI_EXIT: 0
NPM_AUDIT_EXIT: 0 (found 0 vulnerabilities)
NPM_BUILD_EXIT: 0 (built in 256ms)
KEY_GEN_EXIT: 0 (Application key set successfully.)
PINT_EXIT: 0 ({"tool":"pint","result":"passed"})
Tests:    86 passed (4138 assertions)
Duration: 47.30s
ARTISAN_TEST_EXIT: 0

PDF_SOURCES_SCANNED: 3 (PDF_REF_COUNTS_IN_MEMORY: npm_tokens=68 nip_tokens=1 phone_tokens=40)
CLEAN_TREE_TEXT_FILES_SCANNED: 266
PDF_REF_MATCH_COUNTS: npm=0 nip=0 phone=0
NPM_FILENAME_COUNT: 0
PII_SCAN_EXIT: 0

STAGED_FILES_COUNT: 499 | STAGED_IGNORED_LEAKS: 0 | GIT_COMMIT_EXIT: 0
--- git count-objects -vH (initial loose) ---
count: 567 | size: 17.57 MiB
--- git count-objects -vH (after gc) ---
in-pack: 567 | packs: 1 | size-pack: 17.50 MiB
V9_DRY_RUN_STATUS: ALL_PASSED
CLEANUP_DEST_EXISTS: False
```

Status AC-B10: **`VERIFIED`**.

---

## 7. QA Penuh (Repositori Utama)

### 7.1 Pint, Build, Tes, dan Audit Dependensi

```text
php vendor/bin/pint --test                  -> {"tool":"pint","result":"passed"} (exit 0)
npm run build                               -> built in 245ms (app-D6lYB_fN.css 54.00 kB, app-CNELFNJG.js 7.50 kB) (exit 0)
composer audit --locked --no-interaction    -> No security vulnerability advisories found. (exit 0)
npm audit --omit=dev                        -> found 0 vulnerabilities (exit 0)
php artisan test                            -> 86 passed (4138 assertions) (exit 0)
```

### 7.2 Audit Kontras DOM (`0` Pelanggaran pada 140 Kombinasi)

| Cakupan | Kombinasi | Pelanggaran WCAG AA | Unknown (gradien/foto) |
|---|---|---:|---:|
| Publik — Produksi segar (`13` rute termasuk `/merchandise`) | `52` | **`0`** | `8` |
| Publik — Pasca `legacy:import` (`16` rute termasuk arsip & detail) | `64` | **`0`** | `104` |
| Admin (`/admin`, `/admin/kegiatan`, `/admin/kegiatan/{id}/edit`, `/admin/members/{id}/edit`, `/admin/pengumuman`, `/admin/pengumuman/{id}/edit`) | `24` | **`0`** | `0` |

### 7.3 Pemindaian PII (Berkas Terlacak, Riwayat `b88ce11..HEAD`, 19 Rute HTML Ter-render)

```text
PDF_REF_IN_MEMORY: npm=68 nip=1 phone=40
TRACKED_TEXT_FILES_SCANNED: 300
TRACKED_PDF_REF_HITS: npm=0 nip=0 phone=0
TRACKED_REGEX_HITS: npm=4 nip=2 phone=16
  - npm (4) & nip (2): fixture sintetis e-voting (show.blade.php, AdminElectionWorkflowTest, EVotingSecurityTest, R5-report.md).
  - phone (16): 13 angka float/base64 JSON Lighthouse, 1 konstanta matriks OKLab di contrast-audit.mjs, 2 kutipan konstanta tersebut di V7/V8-report.md; 0 nomor telepon pribadi.
V7_FILE_URI_HITS: 0 []
V7_LOCAL_WIN_PATH_HITS: 0 []

HISTORY_COMMITS_SCANNED (b88ce11..HEAD): 29
HISTORY_PDF_REF_HITS: npm=0 nip=0 phone=0

RENDERED_HTML_ROUTES_SCANNED: 19 (19/19 HTTP 200 OK termasuk /divisi/psdm pasca legacy:import)
RENDERED_HTML_PDF_REF_HITS: {'npm': 0, 'nip': 0, 'phone': 0}
RENDERED_HTML_REGEX_HITS: {'npm': 0, 'nip': 0, 'phone': 0}
PII_AUDIT_EXIT: 0
```

### 7.4 Invarian Git

```text
EVOTING_DIFF_LINES (vs c77925d): 0
MIGRATIONS_DIFF_COUNT (vs b88ce11): 0
DEPS_DIFF_FILES (vs b88ce11): composer.lock (hanya pembaruan AC-B1 pada 3 paket + 25 turunan; 0 paket baru, 0 perubahan mayor, composer.json/package.json/package-lock.json tidak berubah)
SENSITIVE_GIT_LOG_COUNT (git log --all pada 5 folder sensitif): 0
LICENSE_EXISTS: False
```

---

## 8. Matriks `ACCEPTANCE`

| Kriteria | Status | Ringkasan Bukti |
|---|---|---|
| **Rule C** (9 berkas spesifikasi) | `VERIFIED` | `9/9` SHA-256 bit-identik |
| **AC-B1** Pembaruan keamanan Composer | `VERIFIED` | `28` paket diperbarui (`laravel/framework v12.77.0`, `guzzlehttp/guzzle 7.19.1`, `nesbot/carbon 3.16.0`), `0` paket baru, `0` mayor baru, `composer.json` tetap, `composer audit --locked` exit `0`, Pint/tes/build/19 rute cache/parallel-vote lulus, diff e-voting `0` |
| **AC-B2** CI lokal paralel | `VERIFIED` | `7/7` langkah `.github/workflows/ci.yml` lulus berurutan (`exit 0`) |
| **AC-B3** Kebenaran warna dokumen aktif | `VERIFIED` | `CHANGELOG.md` & `README.md` dikoreksi; pemindaian 20 dokumen aktif: `40` whitelist OK, `1` historis tertanda (`#0A1429` R1), `0` non-whitelist tak bertanda |
| **AC-B4** Konsistensi angka dokumen | `VERIFIED` | `PROJECT_STATUS.md`, `CHANGELOG.md`, `ARCHITECTURE.md`, `REPO_ORGANISASI.md` diselaraskan ke angka akhir V9 |
| **AC-B5** Hapus foto Kegiatan & Pengurus | `VERIFIED` | Kotak `"Hapus foto saat ini"` + hapus disk + fallback publik + audit log + `FinalHandoverV9Test` + browser |
| **AC-B6** Menu admin `< 1024 px` | `VERIFIED` | Tombol `"Menu"` aksesibel (`aria-expanded`, `Esc`, fokus kembali), desktop `>= 1024 px` tak berubah, diff `76+/10-` (`< 150` baris), kontras `0` pelanggaran, 3 WebP |
| **AC-B7** Kategori `<datalist>` & pita Gabung HMIF | `VERIFIED` | `<datalist>` di Kegiatan & Pengumuman, `LOWER(TRIM(category)) = 'rekrutmen'`, tes 3 varian (`rekrutmen`, ` Rekrutmen `, `REKRUTMEN`) + browser |
| **AC-B8** `docs/ops/STAGING_TEST.md` | `VERIFIED` | 18 langkah urut siap cetak (Lulus/Gagal) + templat `.env` produksi tanpa rahasia |
| **AC-B9** `docs/ops/server/` | `PARTIAL` | 4 berkas lengkap tanpa rahasia/jalur pribadi; sintaks server `UNVERIFIED (butuh server)` |
| **AC-B10** Dry run pohon bersih ulang | `VERIFIED` | Lihat Bagian 6 (lulus 100% di luar repo termasuk `.env` + `key:generate`, folder sementara dihapus) |
| **AC-B11** Bagian `SIAP DIEKSEKUSI OWNER` | `VERIFIED` | Tersedia lengkap pada Bagian 12 di bawah |

---

## 9. `NOT VERIFIED`

1. **Sintaks & eksekusi paket server (`docs/ops/server/`):** `nginx.example.conf`, `backup-db.sh`, dan `cron.example` berstatus **`UNVERIFIED (butuh server)`** karena belum diuji di server Linux/MySQL nyata.
2. **Uji paralel e-voting (`lockForUpdate()`) pada MySQL/MariaDB InnoDB:** tetap **`UNVERIFIED`** sampai staging MySQL tersedia (pengujian lokal memakai SQLite).
3. **Performa Lighthouse nyata (LCP `<= 2,5 s`), header keamanan HTTPS, SMTP email nyata, serta backup/restore di server:** belum diuji sampai server staging tersedia.
4. **Uji 5 mahasiswa ([UJI_PENGGUNA.md](../../ops/UJI_PENGGUNA.md)):** belum dijalankan sampai konten awal di staging terisi.
5. **Eksekusi GitHub Actions & branch protection di organisasi baru:** menunggu owner membuat organisasi dan melakukan `git push`.

---

## 10. `RISKS / QUESTIONS` (Keputusan Owner)

1. **Nama organisasi GitHub** (saat ini placeholder `@<org>/maintainers`, `<ORG>`, `[OWNER: nama organisasi]`).
2. **Dua nama maintainer Divisi 6** untuk tim `maintainers` di `.github/CODEOWNERS` dan `HANDOVER.md`.
3. **Keputusan `LICENSE` (hak cipta):** berkas `LICENSE` sengaja belum dibuat hingga diputuskan Kahim/BPH.
4. **Pengadaan hosting/subdomain `itats.ac.id` atau hosting MySQL atas nama organisasi** beserta jadwal cutover DNS.
5. **Pencadangan portal lama & penutupan fork lama (`MasRizqi07/hmif-itats`)** setelah repo organisasi bersih aktif dan terverifikasi.

---

## 11. Catatan Diff V9

Seluruh perubahan V9 tercatat lokal pada cabang `main` (tanpa `git push`), tanpa perubahan logika e-voting (`0` diff vs `c77925d`), tanpa migrasi baru (`0` diff vs `b88ce11`), tanpa paket baru, dan tanpa `LICENSE`.

---

## 12. SIAP DIEKSEKUSI OWNER

Pekerjaan agen selesai di titik ini. Ikuti tahapan berikut **secara berurutan** hingga portal resmi tayang:

| Tahap | Tindakan Owner | Dokumen Acuan | Bukti yang Harus Dikirim Balik ke Claude |
|---:|---|---|---|
| **1. Buat Organisasi GitHub & Tim** | Buat organisasi GitHub resmi HMIF ITATS (minimal 2 owner, wajib 2FA untuk semua anggota), buat tim `maintainers` berisi 2 pengurus Divisi 6, dan buat repositori **privat** `hmif-itats` (kosong, tanpa README/LICENSE). | [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) (Bagian 2 & 6) | Nama organisasi GitHub, 2 nama/username maintainer Divisi 6, dan tangkapan layar pengaturan 2FA + tim `maintainers`. |
| **2. Dorong Snapshot Bersih (`git push`)** | Jalankan langkah 3–5 [REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) di luar folder repo pengembangan (`git checkout-index`, pangkas `evidence/` kecuali `MANIFEST.md`, uji build + tes, `git init -b main`, commit awal, `git push -u origin main`). Aktifkan branch protection `main`, Dependabot alerts, secret scanning, dan ganti placeholder `@<org>/maintainers` di `.github/CODEOWNERS`. | [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) (Bagian 3–6), [.github/CODEOWNERS](../../../.github/CODEOWNERS) | Keluaran `git count-objects -vH`, tangkapan layar tab **Actions** hijau (7/7 langkah CI lulus) pada commit pertama, dan tangkapan layar branch protection `main`. |
| **3. Ajukan / Siapkan Hosting & Database MySQL** | Kirim surat permohonan subdomain & hosting ke UPT/Pusba melalui dosen pembina, **atau** sewa VPS/hosting MySQL 8/MariaDB (InnoDB) + PHP `>= 8.2` + HTTPS atas nama organisasi. Simpan snapshot/backup portal lama dan ekspor log e-voting lama di luar Git. | [docs/ops/SURAT_PERMOHONAN_HOSTING.md](../../ops/SURAT_PERMOHONAN_HOSTING.md), [docs/DEPLOYMENT.md](../../DEPLOYMENT.md) | Konfirmasi spesifikasi server (versi PHP, MySQL/MariaDB, Nginx/Apache, domain staging & produksi) dan konfirmasi backup portal lama tersimpan. |
| **4. Deploy Staging & Jalankan Seluruh Uji Staging** | Deploy dari repo organisasi ke staging, sesuaikan konfigurasi web server & backup, lalu jalankan seluruh `18` langkah checklist termasuk **uji kirim 1 email token**, **uji paralel e-voting di MySQL (`parallel-vote-test.mjs`)**, **Lighthouse Mobile**, dan **latihan restore backup**. | [docs/ops/STAGING_TEST.md](../../ops/STAGING_TEST.md), [docs/ops/server/README.md](../../ops/server/README.md), [docs/ops/PEMILU_RUNBOOK.md](../../ops/PEMILU_RUNBOOK.md), [docs/ops/BACKUP_PEMULIHAN_INSIDEN.md](../../ops/BACKUP_PEMULIHAN_INSIDEN.md) | Tabel checklist [STAGING_TEST.md](../../ops/STAGING_TEST.md) terisi Lulus/Gagal, keluaran `curl -sI` header keamanan, skor & LCP Lighthouse Mobile (`/`, `/struktur`, `/pengumuman`), serta keluaran mentah `parallel-vote-test.mjs` + hasil query MySQL (`votes` = `+1`). |
| **5. Isi Konten Resmi via Panel Admin** | Login ke `/admin` (ganti sandi bila masih sandi sementara), perbarui status proker Kabinet Asakusa (mis. MUSHIM & Open Recruitment), lengkapi deskripsi divisi, unggah foto pengurus Asakusa (tanpa NPM/telepon), dan terbitkan `3–5` kegiatan/pengumuman resmi (dengan flyer bebas PII). | [docs/ops/PANDUAN_ADMIN.md](../../ops/PANDUAN_ADMIN.md), [docs/ops/SOP_KONTEN_DAN_KEAMANAN.md](../../ops/SOP_KONTEN_DAN_KEAMANAN.md) | Daftar URL 3–5 kegiatan/pengumuman yang diterbitkan dan tangkapan layar `/`, `/struktur`, `/proker`, `/pengumuman` di staging. |
| **6. Uji Pengguna "5 Mahasiswa"** | Undang 5 mahasiswa Teknik Informatika ITATS (bukan pengembang) menyelesaikan skenario tugas di staging (termasuk HP 360 px) dan catat hambatan. | [docs/ops/UJI_PENGGUNA.md](../../ops/UJI_PENGGUNA.md) | Ringkasan hasil uji 5 mahasiswa (tingkat keberhasilan per tugas dan daftar perbaikan minor bila ada). |
| **7. Cutover DNS, Serah Terima Internal & Tutup Fork Lama** | Arahkan DNS ke server produksi HTTPS, verifikasi seluruh item [GO_LIVE_CHECKLIST.md](../GO_LIVE_CHECKLIST.md), lengkapi [HANDOVER.md](../../HANDOVER.md) versi internal (disimpan aman di luar Git), lalu arsipkan/hapus fork publik lama (`MasRizqi07/hmif-itats`) agar riwayat `3beecad` tidak tinggal publik. | [docs/redesign/GO_LIVE_CHECKLIST.md](../GO_LIVE_CHECKLIST.md), [docs/HANDOVER.md](../../HANDOVER.md), [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) (Bagian 7) | Hasil `curl -sI https://<domain-produksi>/`, konfirmasi `GO_LIVE_CHECKLIST.md` selesai, dan konfirmasi penutupan fork lama + keputusan `LICENSE`. |
