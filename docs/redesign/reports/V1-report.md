# PHASE REPORT V1 — Re-skin Identitas Hitam, Pink, Putih (Token, Komponen Status, Email, Error, OG)

## RULE C — Hash SHA-256 Dokumen Spesifikasi (Read-Only)

Perintah:
```powershell
Get-FileHash docs/redesign/PRD.md, docs/redesign/PRD_V2.md, docs/redesign/DESIGN.md, docs/redesign/DESIGN_V2.md, docs/redesign/ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md, docs/redesign/ANTIGRAVITY_MASTER_PROMPT_V2.md -Algorithm SHA256 | Select-Object Algorithm, Hash, @{N='Path';E={(Resolve-Path -Relative $_.Path).TrimStart('.\')}} | Format-Table -AutoSize | Out-String -Width 4096
```

Keluaran mentah:
```
Algorithm Hash                                                             Path
--------- ----                                                             ----
SHA256    5852DAE2C2B5EECF8FD707ED1F61C8BDDEE3A7BD71DBCF1CE73F1BBACCA0F252 docs\redesign\PRD.md
SHA256    4561E18CC38FC5ECA900678C44AE046CDEF662DD3DC56F8148D9C6FCB3D8C7C4 docs\redesign\PRD_V2.md
SHA256    85A7F1C9A70599F647B32E00D263405D53FB01DAB590AA2D105F0C72A2BC94C6 docs\redesign\DESIGN.md
SHA256    522E3A637AD862D6EE7ED1A1120DEAAA4349443F9533B86F69341F6769318216 docs\redesign\DESIGN_V2.md
SHA256    9BEFCF462E39A9F647079BCAB656AA427E90D7C1EE84C1A283B48897B2D637A3 docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
SHA256    7F4D66399A98B7EF2AB090CFF6F3D0D425A01210B6B03BA07919630DE3ADE14C docs\redesign\ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Keenam berkas spesifikasi identik per bit terhadap hash dasar (tanpa suntingan).

---

## CLAIM

Seluruh antarmuka portal publik, panel admin (melalui alias token), templat email surat suara (`emails/vote-token`), halaman galat (`404` & `500`), gambar OG (`1200×630`), styleguide lokal (`/_styleguide`), serta seluruh lencana status dan pesan galat formulir telah beralih ke palet identitas resmi HMIF ITATS (**Hitam, Pink `#E82C98` beserta turunan tingkat pink yang aman kontras, Putih**) sesuai [DESIGN_V2.md](../DESIGN_V2.md) bagian 2–3:

1. **Token daftar putih (AC-V1):** [`resources/css/tokens.css`](../../../resources/css/tokens.css) hanya mendefinisikan 13 primitif hex daftar putih (`#0F0F10`, `#1C1C1C`, `#262628`, `#333336`, `#FFFFFF`, `#F6F6F7`, `#ECECEE`, `#B4B4BA`, `#5A5A60`, `#EC50AA`, `#E82C98`, `#D41783`, `#B5126C`), memetakan ulang token semantik tema terang/gelap serta alias panel admin, dan menghapus seluruh primitif/token `--success`, `--danger`, maupun `--warning-surface`. Penambahan `--plate-text` (`#1C1C1C`) dan `--plate-muted` (`#5A5A60`) memastikan teks di dalam `bg-plate` putih (`#FFFFFF`) pada banner `/struktur` selalu kontras di kedua tema.
2. **Bebas warna non-identitas (AC-V2, AC-V3):** Pemindaian otomatis (`ThemeTokensV1Test` dan skrip PowerShell) pada seluruh berkas teks di `resources/` serta `public/` non-build menemukan hanya ke-13 hex daftar putih, zero `hsl()`, zero `rgb()` non-putih/hitam, 14 SVG memakai `currentColor`, dan zero utilitas hijau/merah/biru/emas/navy.
3. **Integritas aset logo (AC-V4):** Ketujuh berkas logo resmi di `public/image/` tidak dimodifikasi sama sekali (SHA-256 sebelum dan sesudah identik), sementara `public/image/og-hmif-itats.jpg` dibuat ulang berukuran `1200×630` dalam palet Hitam-Pink-Putih dengan logo resmi di atas pelat putih.
4. **Status & galat tanpa hijau/merah (AC-V6):** `x-status-badge`, `x-form-field`, `partials/flash`, `partials/logout-modal`, `pages/pemilu/{index,receipt}`, `errors/500`, serta tombol aksi/status admin memakai variasi bentuk, border 2px/1px, ikon SVG/titik berisi, dan teks.
5. **Audit kontras DOM & tangkapan layar (AC-V5, AC-10.6):** `contrast-audit.mjs` diperluas ke `/login` serta penegakan eksplisit larangan `pink di atas gray-100 (#ECECEE)` dan `pink-500 (#E82C98) sebagai teks isi`. Hasil di server produksi segar (`APP_ENV=production`) menunjukkan `0` pelanggaran di ke-12 rute × 2 viewport × 2 tema = 48 kombinasi, serta seluruh 20 tangkapan layar WebP (`<= 250 KB`) lolos verifikasi visual dan tercatat di [`MANIFEST.md`](../evidence/MANIFEST.md).

---

## EVIDENCE

### 1. Commit Implementasi V1 & V0 Q4 Test Diff

- `fd5373d`: `test(v0): update InnerPagesR3Test per approved Q4 diff for AC-C4/AC-C9` (menutup prasyarat V0 yang disetujui).
- `915e8a4`: `feat(v1): re-skin portal, email, errors, OG, and statuses to black-pink-white palette`.

### 2. Build Produksi Vite (`npm run build`)

```text
> build
> vite build

vite v7.3.8 building client environment for production...
transforming...
✓ 2 modules transformed.
rendering chunks...
computing gzip size...
public/build/manifest.json                                                 1.18 kB │ gzip: 0.33 kB
public/build/assets/instrument-sans-latin-wght-normal-BbzFLZTg.woff2      30.09 kB
public/build/assets/bricolage-grotesque-latin-wght-normal-DLoelf7F.woff2  41.34 kB
public/build/assets/fraunces-latin-wght-italic-Py8at3oI.woff2             45.66 kB
public/build/assets/app-DspB6ngs.css                                      48.95 kB │ gzip: 9.65 kB
public/build/assets/app-DOn9qLDV.js                                        4.27 kB │ gzip: 1.26 kB
✓ built in 858ms
```

### 3. Laravel Pint & PHPUnit (`php artisan test`)

```text
{"tool":"pint","result":"passed"}

   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AdminElectionWorkflowTest
  ✓ panitia can create election import voters open and export audit csv

   PASS  Tests\Feature\AdminRbacTest (5 tests)
   PASS  Tests\Feature\ContentHygieneV0Test (2 tests)
   PASS  Tests\Feature\DatabaseSeederSecurityTest (6 tests)
   PASS  Tests\Feature\EVotingSecurityTest (4 tests)
   PASS  Tests\Feature\HomeRedesignTest (8 tests)
   PASS  Tests\Feature\InnerPagesR3Test (7 tests)
   PASS  Tests\Feature\OfficialDataSeederTest (9 tests)
   PASS  Tests\Feature\PublicPortalTest (5 tests)
   PASS  Tests\Feature\StatStripComponentTest (2 tests)
   PASS  Tests\Feature\StyleguideTest (2 tests)

   PASS  Tests\Feature\ThemeTokensV1Test
  ✓ tokens css contains only whitelisted hex colors
  ✓ resources and svgs contain no non whitelist colors or status utilities
  ✓ official logo files remain byte identical
  ✓ email error pages and badges render design v2 palette and shapes

  Tests:    56 passed (2824 assertions)
  Duration: 19.24s
```

### 4. Pemindaian Hex, RGB/HSL, dan SVG (AC-V2 & AC-V3)

Pemindaian seluruh `.css`, `.js`, `.php`, `.svg`, `.html` pada `resources/` dan `public/` (di luar `public/build/`):

```text
Hex     Count Files
---     ----- -----
#0F0F10     1 resources\css\tokens.css
#1C1C1C     5 resources\css\tokens.css, resources\views\emails\vote-token.blade.php
#262628     1 resources\css\tokens.css
#333336     1 resources\css\tokens.css
#FFFFFF     4 resources\css\tokens.css, resources\views\emails\vote-token.blade.php
#F6F6F7     3 resources\css\tokens.css, resources\views\emails\vote-token.blade.php
#ECECEE     1 resources\css\tokens.css
#B4B4BA     1 resources\css\tokens.css
#5A5A60     4 resources\css\tokens.css, resources\views\emails\vote-token.blade.php
#EC50AA     1 resources\css\tokens.css
#E82C98     1 resources\css\tokens.css
#D41783     4 resources\css\tokens.css, resources\views\emails\vote-token.blade.php
#B5126C     1 resources\css\tokens.css
```

Justifikasi setiap hit: seluruh 13 nilai hex berada persis di daftar putih `DESIGN_V2.md` bagian 2 (`#0F0F10`..`#B5126C`); 5 di antaranya juga dipakai inline pada `resources/views/emails/vote-token.blade.php` dengan komentar pemetaan token sesuai mandat.

Pemindaian `rgb()`/`rgba()`/`hsl()`:
```text
Match                     File
-----                     ----
rgba(28, 28, 28, 0.12)    resources\css\tokens.css
rgba(255, 255, 255, 0.45) resources\css\tokens.css
rgba(15, 15, 16, 0.55)    resources\css\tokens.css
rgba(15, 15, 16, 0.22)    resources\css\tokens.css
rgba(255, 255, 255, 0.12) resources\css\tokens.css
rgba(255, 255, 255, 0.45) resources\css\tokens.css
rgba(0, 0, 0, 0.6)        resources\css\tokens.css
```

Seluruh 14 berkas ikon `.svg` di `resources/svg/` (`alert-circle.svg`..`x.svg`) memiliki `HasHardcodedColor = False` (semua memakai `currentColor`).

### 5. Integritas Berkas Logo Resmi (AC-V4)

```text
Algorithm Hash                                                             Path
--------- ----                                                             ----
SHA256    6510CB6FB113BA6EBE0FCE2BAF4E33C11D99A7E60A9C6EFAA78626C566D5B1CF public\image\hima.png
SHA256    59E3DF1A93EA558F4E025348D15AC0C814426DD94BD32BA87468F5CF83BF5178 public\image\itats-biru.png
SHA256    626EB134717FD5A7A2091644A7B0969030CF9A8A08B527E3F4643DDE69A2D07E public\image\logo-asakusa.webp
SHA256    DCC7CE4A12C3D4286AE5DD78EBF93B0781638F47F9DFB6E43075C2F767F6623B public\image\Logo-Icon-Kabinet-Asakusa-Potrait.jpg
SHA256    B72F6EFDBE102CEE939E899140A4B51AEC4BD98F3E9A6EF06827BEF5903153CB public\image\icon-hmif.jpg
SHA256    C6CDE6238F73A9534F8047EB9FC40B3831C3CAA1ACE68F20AFB6DE718001B141 public\image\icon-hmif-96w.webp
SHA256    D5AA6F3B7A9577D602D396854C4AAD1DE1A5DB1FA26EDFA23C810EEF1D609851 public\image\favicon.png
```

Seluruh 7 hash identik dengan baseline pra-V1. `public/image/og-hmif-itats.jpg` dibuat ulang (`1200×630`) menggunakan Pillow lokal dengan latar `#0F0F10`/`#1C1C1C`, aksen `#E82C98`/`#EC50AA`/`#D41783`, dan pelat `#FFFFFF` untuk menempatkan logo asli.

### 6. Audit Kontras DOM (`contrast-audit.mjs` — Produksi Segar, 48 Kombinasi)

Catatan penemuan: audit awal mendeteksi 8 pelanggaran kontras pada `/struktur` (`text-on-primary` putih di atas pelat logo `bg-plate` putih). Token `--plate-text` (`#1C1C1C`) dan `--plate-muted` (`#5A5A60`) ditambahkan pada `tokens.css`/`app.css` dan diterapkan ke `pages/struktur.blade.php`; audit ulang setelah perbaikan mencapai **0 pelanggaran**:

- Tema terverifikasi: `body.backgroundColor` `360px/1280px light = rgb(255, 255, 255)`, `360px/1280px dark = rgb(15, 15, 16)`.
- Aturan tambahan AC-V5 aktif: `pink-on-gray-100-banned` dan `pink-500-body-text-banned`.

| Rute | 360 Light (Nodes / Viol / Unk) | 360 Dark (Nodes / Viol / Unk) | 1280 Light (Nodes / Viol / Unk) | 1280 Dark (Nodes / Viol / Unk) |
|---|---|---|---|---|
| `/` | 100 / 0 / 5 | 100 / 0 / 5 | 109 / 0 / 6 | 109 / 0 / 6 |
| `/about` | 59 / 0 / 0 | 59 / 0 / 0 | 66 / 0 / 0 | 66 / 0 / 0 |
| `/struktur` | 163 / 0 / 0 | 163 / 0 / 0 | 171 / 0 / 0 | 171 / 0 / 0 |
| `/divisi` | 48 / 0 / 0 | 48 / 0 / 0 | 55 / 0 / 0 | 55 / 0 / 0 |
| `/divisi/psdm` | 74 / 0 / 0 | 74 / 0 / 0 | 81 / 0 / 0 | 81 / 0 / 0 |
| `/proker` | 99 / 0 / 0 | 99 / 0 / 0 | 106 / 0 / 0 | 106 / 0 / 0 |
| `/kegiatan` | 31 / 0 / 0 | 31 / 0 / 0 | 38 / 0 / 0 | 38 / 0 / 0 |
| `/pengumuman` | 29 / 0 / 0 | 29 / 0 / 0 | 36 / 0 / 0 | 36 / 0 / 0 |
| `/kontak` | 47 / 0 / 0 | 47 / 0 / 0 | 54 / 0 / 0 | 54 / 0 / 0 |
| `/pemilu` | 29 / 0 / 0 | 29 / 0 / 0 | 36 / 0 / 0 | 36 / 0 / 0 |
| `/login` | 34 / 0 / 0 | 34 / 0 / 0 | 41 / 0 / 0 | 41 / 0 / 0 |
| `/halaman-tidak-ditemukan-404` | 33 / 0 / 0 | 33 / 0 / 0 | 40 / 0 / 0 | 40 / 0 / 0 |

`TOTAL VIOLATIONS: 0` (termasuk setelah penghapusan path hardcoded pada `contrast-audit.mjs`: `FINAL_CONTRAST_AUDIT_EXIT=0`).

Daftar `UNIQUE UNKNOWN (8 item)` — semuanya berasal dari gradien latar hero `/` (`section.bg-gradient-to-b.from-bg.to-bg-soft`):
1. Terang `from #FFFFFF to #F6F6F7`: `rgb(90, 90, 96)` (`--text-muted`, rasio minimum pada `#F6F6F7` = `6.34:1`) untuk `Kabinet Asakusa · 2026/2027`, subjudul hero, dan label vertikal `Teknik Informatika`; `rgb(28, 28, 28)` (`--text`, rasio minimum `15.78:1`) untuk judul `Empower.`.
2. Gelap `from #0F0F10 to #1C1C1C`: `rgb(180, 180, 186)` (`--text-muted`, rasio minimum pada `#1C1C1C` = `8.26:1`) dan `rgb(255, 255, 255)` (`--text`, rasio minimum `17.04:1`).

### 7. Tangkapan Layar Verifikasi (`docs/redesign/evidence/V1/*.webp`)

Seluruh 20 tangkapan layar ditangkap oleh [`verify-v1.mjs`](../evidence/tools/verify-v1.mjs) dengan `CONSOLE ERRORS: []`, `FAILED ASSETS (>=400): []`, `overflow: false`, `_styleguide` status `404` pada `APP_ENV=production`, seluruh ukuran `<= 250 KB`, dan seluruh path serta SHA-256 terdaftar pada [`MANIFEST.md`](../evidence/MANIFEST.md):
- `home-360-light.webp` (152.66 KB), `home-360-dark.webp` (154.78 KB), `home-1280-light.webp` (178.67 KB), `home-1280-dark.webp` (181.28 KB)
- `struktur-360-light.webp` (182.44 KB), `struktur-360-dark.webp` (187.34 KB), `struktur-1280-light.webp` (220.81 KB), `struktur-1280-dark.webp` (222.73 KB)
- `kontak-360-light.webp` (66.42 KB), `kontak-360-dark.webp` (66.82 KB), `kontak-1280-light.webp` (73.01 KB), `kontak-1280-dark.webp` (72.99 KB)
- `login-360-light.webp` (39.03 KB), `login-360-dark.webp` (39.00 KB), `login-1280-light.webp` (43.42 KB), `login-1280-dark.webp` (43.28 KB)
- `admin-360-light.webp` (33.90 KB), `admin-360-dark.webp` (36.16 KB), `admin-1280-light.webp` (43.31 KB), `admin-1280-dark.webp` (46.89 KB)

---

## LADDER CHECK

- **Statistik diff kode & bukti (`fd5373d..915e8a4`):**
  `46 files changed, 562 insertions(+), 143 deletions(-)` (terdiri atas 22 berkas view/CSS, 1 tes baru `ThemeTokensV1Test`, 1 OG JPG, 2 skrip verifikasi `.mjs`, 20 screenshot `.webp`).
- **Dependensi baru:** `0` (`git diff HEAD -- composer.json package.json package-lock.json composer.lock` kosong).
- **Perbedaan modul E-Voting vs `c77925d`:** kosong (`EVOTING_DIFF_EXIT=0`).
- **Di luar rincian harfiah `PRD_V2`:** penambahan dua token pelat putih `--plate-text` dan `--plate-muted` di `tokens.css`/`app.css` agar teks di pelat logo putih `/struktur` lolos kontras 4.5:1 di kedua tema setelah `--on-primary` menjadi `#FFFFFF`. Tata letak tidak diubah (tetap menunggu V4).

---

## ACCEPTANCE

| Kriteria | Diverifikasi oleh | Status |
|---|---|---|
| AC-V1 (tokens.css 13-hex whitelist) | `ThemeTokensV1Test::test_tokens_css_contains_only_whitelisted_hex_colors` | VERIFIED |
| AC-V2 (scan hex/rgb/hsl resources & public/svg) | `ThemeTokensV1Test::test_resources_and_svgs...` + skrip PowerShell | VERIFIED |
| AC-V3 (nol navy/gold/blue/green/red/amber/orange/purple) | `ThemeTokensV1Test` + inspeksi visual OG & 20 screenshot WebP | VERIFIED |
| AC-V4 (logo resmi SHA-256 identik) | `ThemeTokensV1Test::test_official_logo_files_remain_byte_identical` + `Get-FileHash` | VERIFIED |
| AC-V5 (kontras DOM + larangan pink-on-gray-100 & pink-500 body text) | `contrast-audit.mjs` (48 kombinasi: 0 pelanggaran) | VERIFIED |
| AC-V6 (status & galat pakai bentuk + ikon + teks) | `ThemeTokensV1Test::test_email_error_pages_and_badges...` + inspeksi visual | VERIFIED |
| AC-10.6 (audit DOM terang/gelap 360 & 1280) | `contrast-audit.mjs` + `verify-v1.mjs` (`CONSOLE ERRORS: []`, `overflow: false`) | VERIFIED |
| AC-H1 (tautan relatif, bebas URI file lokal atau path drive di dokumen) | `ContentHygieneV0Test` + pemindaian `rg` pada `README.md`, `docs/`, `V1-report.md` | VERIFIED |

---

## NOT VERIFIED

1. Rendering email HTML di klien webmail eksternal (Gmail/Outlook Desktop) diverifikasi pada keluaran HTML view Laravel (`ThemeTokensV1Test`), belum dikirim melalui SMTP ke klien email fisik.
2. Halaman panel admin (`layouts/admin.blade.php`) mengunci `<html lang="id" data-theme="light">` sehingga tampilan `/admin` dengan skema warna OS gelap tetap merender tema terang yang konsisten (redesain admin di luar cakupan `PRD_V2` bagian 4).
3. Halaman `/_styleguide` terverifikasi kembali ke `404` pada `APP_ENV=production` dan merender di `APP_ENV=local` via `StyleguideTest`, tidak ditangkap gambarnya ke folder V1 produksi-segar.

---

## RISKS / QUESTIONS

- **Tidak ada pertanyaan baru untuk owner.** Seluruh keputusan prasyarat Q1–Q4 telah disetujui sebelumnya.
- **Fase berikutnya:** Siap memulai **Phase V2 (Komponen Baru DESIGN_V2 Bagian 6 & Styleguide)** segera setelah **`APPROVE V1`** (atau perintah lanjutan V2–V5 dari owner).
