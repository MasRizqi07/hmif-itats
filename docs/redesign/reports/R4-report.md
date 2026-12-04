```text
PHASE REPORT R4
```

## Rule C — Verifikasi Keutuhan Berkas Spesifikasi (Read-Only v1.4)

```powershell
> Get-FileHash docs\redesign\PRD.md, docs\redesign\DESIGN.md, docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md -Algorithm SHA256 | Format-List

Algorithm : SHA256
Hash      : 5852DAE2C2B5EECF8FD707ED1F61C8BDDEE3A7BD71DBCF1CE73F1BBACCA0F252
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\PRD.md

Algorithm : SHA256
Hash      : 85A7F1C9A70599F647B32E00D263405D53FB01DAB590AA2D105F0C72A2BC94C6
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\DESIGN.md

Algorithm : SHA256
Hash      : 9BEFCF462E39A9F647079BCAB656AA427E90D7C1EE84C1A283B48897B2D637A3
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
```

Seluruh hash SHA-256 cocok persis dengan versi **1.4** (`0` perbedaan).

---

## CLAIM

Seluruh audit performa, aksesibilitas keyboard, anggaran bundel, integritas gambar/aset, pembersihan sisa teks usang, keamanan dependensi, dan **simulasi produksi penuh (*production-mode dry run*)** pada **Phase R4** selesai dijalankan terhadap keadaan **produksi segar** (`APP_ENV=production`, `APP_DEBUG=false`, `_styleguide` -> `404`):

1. **Mobile Lighthouse (5 rute utama, JSON tersimpan di `docs/redesign/evidence/R4/`):**
   - `/`: Perf **`92`**, A11y **`100`**, Best Practices **`100`**, SEO **`100`** (`FCP 1.2 s`, `LCP 2.6 s`, `CLS 0`, `TBT 250 ms`).
   - `/struktur`: Perf **`99`**, A11y **`100`**, Best Practices **`100`**, SEO **`100`** (`FCP 1.4 s`, `LCP 1.4 s`, `CLS 0`, `TBT 110 ms`).
   - `/kegiatan`: Perf **`96`**, A11y **`100`**, Best Practices **`100`**, SEO **`100`** (`FCP 0.8 s`, `LCP 0.8 s`, `CLS 0.001`, `TBT 230 ms`).
   - `/pengumuman`: Perf **`94`**, A11y **`100`**, Best Practices **`100`**, SEO **`100`** (`FCP 0.9 s`, `LCP 0.9 s`, `CLS 0`, `TBT 280 ms`).
   - `/kontak`: Perf **`91`**, A11y **`100`**, Best Practices **`100`**, SEO **`100`** (`FCP 0.8 s`, `LCP 0.8 s`, `CLS 0`, `TBT 370 ms`).
2. **Analisis Akar Penyebab LCP Beranda (`AC-2.5` tetap `PARTIAL` di lokal):** Elemen LCP `/` adalah `<img src="/image/hmif-wisuda72-720w.webp" fetchpriority="high" decoding="sync" loading="eager">`. Pada server CLI PHP lokal tanpa kompresi HTTP maupun OPcache, `lcp-breakdown-insight` mencatat `timeToFirstByte = 201.0 ms`, `resourceLoadDelay = 42.2 ms`, `resourceLoadDuration = 43.7 ms`, dan `elementRenderDelay = 506.4 ms`, sedangkan `render-blocking-insight` mencatat berkas CSS belum terkompresi (`50,570 B` mentah / `wastedMs = 303`). Pembuktian final `LCP <= 2.5 s` ditangguhkan ke staging ber-gzip/Brotli dan OPcache.
3. **Audit Navigasi Keyboard (`verify-r4-keyboard.mjs`):** Teruji pada `/`, `/struktur`, `/kontak`, dan `/pemilu` — tautan lompat `#main-content` selalu menjadi pemberhentian `Tab` pertama serta terlihat saat fokus, seluruh pemberhentian `Tab` sampel memiliki cincin fokus `3px` terlihat (`rgb(21, 123, 253)`), laci menu mobile memerangkap `Tab` di dalam panel dan menutup lewat `Esc` sambil mengembalikan fokus ke tombol pemicu, tombol ticker berganti `Jeda`/`Putar` via `Enter` dan `Space`, dan galat validasi `/kontak` memindahkan fokus otomatis ke `#kontak-subject` (`aria-invalid="true"`).
4. **Anggaran Bundel & Audit Gambar (`verify-r4-assets.mjs`):** `npm run build` menghasilkan CSS `49.56 kB` (`9.78 kB` gzip) dan JS `4.27 kB` (`1.26 kB` gzip), jauh di bawah batas praktis, plus 3 font `.woff2` swahosting (`117.09 kB` total). Pemindaian gambar pada seluruh 11 rute publik menghasilkan `0` masalah (`alt`, atribut eksplisit `width`/`height`, tidak ada pembesaran buram, `0` HTTP `>= 400`, `0` error konsol).
5. **Pemindaian Sisa Kode & `env()`:** `0` kemunculan `HMTI`, `HMTIF`, `Bootstrap`, `href="#"`, `lorem ipsum`, `TODO:`, maupun `FIXME:` pada `app/`, `config/`, `database/seeders/` (selain `DemoContentSeeder`), `resources/js/`, dan `resources/views/`; `0` angka statistik keras pada view publik; `0` pemanggilan `env()` PHP di luar `config/` (hanya CSS `env(safe-area-inset-top, 0px)` di [navbar.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/components/navbar.blade.php#L22)).
6. **Simulasi Produksi (*Production-Mode Dry Run*) & Audit Keamanan:** `composer install --no-dev --optimize-autoloader` + `config:cache` + `route:cache` + `view:cache` + `event:cache` berhasil penuh; seluruh `19` rute diuji dalam mode ter-cache menghasilkan HTTP `200`/`404` yang tepat (`/_styleguide` dan `/merchandise` -> `404`), lalu dibersihkan via `optimize:clear` dan dependensi dev dipulihkan kembali. `composer audit` (`0` advisori kerentanan), `npm audit --omit=dev` (`0` kerentanan), `pint --test`, dan seluruh `50` tes PHPUnit (`752` asersi) lulus pascapemulihan.

---

## EVIDENCE

### 1. Mobile Lighthouse (Raw JSON di `docs/redesign/evidence/R4/`)

| Rute | JSON | Perf | A11y | BP | SEO | FCP | LCP | CLS | TBT |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | [lighthouse-home-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-home-mobile.json) | `92` | `100` | `100` | `100` | `1.2 s` | `2.6 s` | `0` | `250 ms` |
| `/struktur` | [lighthouse-struktur-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-struktur-mobile.json) | `99` | `100` | `100` | `100` | `1.4 s` | `1.4 s` | `0` | `110 ms` |
| `/kegiatan` | [lighthouse-kegiatan-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-kegiatan-mobile.json) | `96` | `100` | `100` | `100` | `0.8 s` | `0.8 s` | `0.001` | `230 ms` |
| `/pengumuman` | [lighthouse-pengumuman-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-pengumuman-mobile.json) | `94` | `100` | `100` | `100` | `0.9 s` | `0.9 s` | `0` | `280 ms` |
| `/kontak` | [lighthouse-kontak-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-kontak-mobile.json) | `91` | `100` | `100` | `100` | `0.8 s` | `0.8 s` | `0` | `370 ms` |

Rincian `lcp-breakdown-insight` dan `render-blocking-insight` pada [lighthouse-home-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-home-mobile.json):
- `timeToFirstByte`: `201.0 ms` (`server-response-time`: `188 ms`, root document `190 ms`)
- `resourceLoadDelay`: `42.2 ms`
- `resourceLoadDuration`: `43.7 ms`
- `elementRenderDelay`: `506.4 ms`
- `render-blocking-insight`: stylesheet CSS `50,570` B belum ter-gzip -> `wastedMs: 303`
- `mainthread-work-breakdown`: `1.5 s` total (`Style & Layout`: `888.4 ms`, `Other`: `488.2 ms`, `Rendering`: `67.9 ms`, `Script Evaluation`: `49.8 ms`)

### 2. Verifikasi Keyboard (`verify-r4-keyboard.mjs`) & Gambar (`verify-r4-assets.mjs`)

- [verify-r4-keyboard.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-keyboard.mjs): `failures: []`.
  - `/`, `/struktur`, `/kontak`, `/pemilu`: `skipLinkFirstAndVisible: true`, `sampledStops: 12`, `allSampledHaveFocusRing: true`, `outlineWidths: ["3px"]`.
  - `/kontak` (kirim subjek `Hi`): `activeElement.id === "kontak-subject"`, `ariaInvalid: "true"`, error text `"Subjek pesan minimal 4 karakter."`, `outlineWidth: "3px"`.
  - Mobile `360px` `/`: `drawerStateOpen.expanded === "true"`, `drawerTabLoopsInside: true` (`12` Tab), `drawerAfterEsc.focusReturnedToToggle: true`; ticker `Jeda` (`pressed: "false"`) -> `Enter` -> `Putar` (`pressed: "true"`) -> `Space` -> `Jeda` (`pressed: "false"`).
- [verify-r4-assets.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-assets.mjs): `11` rute (`/`, `/about`, `/struktur`, `/divisi`, `/divisi/psdm`, `/proker`, `/kegiatan`, `/pengumuman`, `/kontak`, `/pemilu`, `/halaman-tidak-ditemukan-404`), `imageIssues: []`, `consoleErrors: []`, `failedAssets: []`.

### 3. Anggaran Bundel & Pemindaian Sisa Kode

Output akhir `npm run build` (`vite v7.3.8`):

```text
public/build/manifest.json                                                 1.18 kB │ gzip: 0.33 kB
public/build/assets/instrument-sans-latin-wght-normal-BbzFLZTg.woff2      30.09 kB
public/build/assets/bricolage-grotesque-latin-wght-normal-DLoelf7F.woff2  41.34 kB
public/build/assets/fraunces-latin-wght-italic-Py8at3oI.woff2             45.66 kB
public/build/assets/app-DxoWSqiZ.css                                      49.56 kB │ gzip: 9.78 kB
public/build/assets/app-DOn9qLDV.js                                        4.27 kB │ gzip: 1.26 kB
```

Pemindaian teks usang (`HMTI`, `HMTIF`, `bootstrap`, `href="#"`, `lorem ipsum`, `TODO`, `FIXME`) pada `app/`, `config/`, `database/seeders/` (kecuali `DemoContentSeeder`), `resources/js/`, dan `resources/views/`: `0` temuan. Pemindaian `env()` di luar `config/`: `0` panggilan PHP.

### 4. Production-Mode Dry Run

1. `composer install --no-dev --optimize-autoloader --no-interaction`: selesai (`35 removals`, autoload optimal).
2. `php artisan config:cache`, `route:cache`, `view:cache`, `event:cache`: seluruhnya sukses tanpa penutupan (*closure*) maupun kesalahan kompilasi.
3. Uji `19` rute terhadap server produksi ter-cache (`php -S 127.0.0.1:8099 -t public`):
   - `200`: `/`, `/about`, `/struktur`, `/divisi`, `/divisi/psdm`, `/divisi/litbang`, `/divisi/media-humas`, `/divisi/danus`, `/proker`, `/kegiatan`, `/pengumuman`, `/kontak`, `/pemilu`, `/sitemap.xml`, `/robots.txt`, `/login`.
   - `404`: `/_styleguide`, `/merchandise`, `/halaman-tidak-ditemukan-404`.
4. `php artisan optimize:clear` & `composer install --no-interaction`: selesai bersih.

### 5. Audit Dependensi & Pengujian Pascapemulihan

- `composer audit`: `No security vulnerability advisories found.` (`exit 0`)
- `npm audit --omit=dev`: `found 0 vulnerabilities` (`exit 0`)
- `php vendor/bin/pint --test`: `{"tool":"pint","result":"passed"}`
- `php artisan test`: `50 passed (752 assertions)` (Duration: `16.68s`)

---

## TESTS

| Kriteria | Bukti Verifikasi | Status |
|---|---|---|
| AC-2.5 | `lighthouse-home-mobile.json` (`Perf 92`, `FCP 1.2 s`, `LCP 2.6 s`, `CLS 0`, `TBT 250 ms`) + analisis akar penyebab (HTTP lokal tanpa gzip/OPcache; CSS mentah `50,570` B -> `9.78 kB` gzip) | **PARTIAL** (menunggu staging gzip + OPcache) |
| AC-10.1 / AC-10.2 / AC-10.3 | `verify-r4-keyboard.mjs` (skip link `#main-content`, focus ring `3px`, trap laci mobile + `Esc`, ticker `Enter`/`Space`, fokus error `/kontak`) + Lighthouse Accessibility **`100`** di 5 rute | **VERIFIED** |
| AC-10.4 | `npm run build` (`app.css` `9.78 kB` gzip, `app.js` `1.26 kB` gzip, 3 font `.woff2`), `verify-r4-assets.mjs` (`0` isu di 11 rute) | **VERIFIED** |
| AC-10.5 | 5 audit mobile Lighthouse di `docs/redesign/evidence/R4/` (`Perf 91–99`, `A11y/BP/SEO 100` di seluruh rute) | **VERIFIED** (beranda `92`, inner `91–99`) |
| R4 Step 6–7 (Sisa kode, `dry run`, keamanan) | Pemindaian `0` sisa teks, `composer install --no-dev` + 4 cache Artisan + `19` rute ter-cache OK, `composer audit` & `npm audit --omit=dev` bersih, `50` tes PHPUnit lulus | **VERIFIED** |

---

## NOT VERIFIED

- `UNVERIFIED: Pengukuran LCP <= 2.5 s pada server produksi/staging dengan gzip/Brotli dan PHP OPcache aktif` — server pengujian lokal memakai `php -S` tanpa kompresi maupun OPcache sehingga `AC-2.5` dicatat jujur sebagai `PARTIAL` sesuai PRD v1.4 & Master Prompt v1.4.

---

## RISKS / QUESTIONS

1. **Lingkungan Hosting & Domain (`PRD D9`):** Konfigurasi kompresi gzip/Brotli dan PHP OPcache pada server staging/produksi belum dapat diuji hingga target hosting (`Nginx` vs `Apache`) ditetapkan oleh pemilik.
2. **Gerbang Deploy Pemilik:** Konfirmasi sahih Sertijab (`O2`), target domain/hosting (`D9`), serta data resmi merchandise (`D3`, jika dipakai) tetap menjadi prasyarat sebelum deploy publik.
