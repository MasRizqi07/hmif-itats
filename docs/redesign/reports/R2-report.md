```text
PHASE REPORT R2
```

## Rule C — Verifikasi Keutuhan Berkas Spesifikasi (Read-Only)

```powershell
> Get-FileHash docs/redesign/PRD.md, docs/redesign/DESIGN.md, docs/redesign/ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md -Algorithm SHA256 | Format-List

Algorithm : SHA256
Hash      : B3C62559105F450AA709DB24AE34CCDB4A0013F08C51B360972AE7BA8796163D
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\PRD.md

Algorithm : SHA256
Hash      : 1C0D693A8838621FB88CA9C4CFCA4637DB1550EE3F754CAF92554FE726F6DF59
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\DESIGN.md

Algorithm : SHA256
Hash      : E8E6AD47FB0BACF8EADA28748F2E5BC310041C00EF1F4F45A39968670206C94B
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
```

---

## CLAIM

Halaman beranda (`/`) pada **Phase R2** telah diredesain sesuai wireframe desktop dan mobile di [DESIGN.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/DESIGN.md) Bagian 8.1–8.2 dan dibangun utuh dari 13 komponen Blade di `resources/views/components/` dengan token semantik penuh: (1) **Hero**: judul 3 baris beranimasi sekali saat muat (`.hero-line` clip-path + delay 0/80/160ms) dari `organization_settings['hero_headline']`, nama kabinet + periode dalam `Fraunces` italic (`font-editorial`) yang dibaca dinamis dari `Period::current()`, dua tombol CTA (<x-button>), 1–2 `x-window-card` berisi foto dokumentasi asli dengan varian WebP responsif (`480w`/`960w`/`1400w` `<source type="image/webp">` + fallback JPEG) serta teks vertikal `"Teknik Informatika"` pada layar ≥1280px (`aria-hidden="true"`); (2) **`x-stat-strip`** yang menghitung angka langsung dari database (`4 Divisi`, `34 Pengurus`, `12 Program kerja`) dan otomatis menyembunyikan statistik bernilai `0` (`0 Proker terlaksana`); (3) **`x-ticker`** menampilkan slogan kabinet (`CONNECT. INNOVATE. EMPOWER.`) + 5 pengumuman terbit terbaru dengan tombol jeda yang dapat dioperasikan dari keyboard; (4) **Baris aksi asimetris**: `x-now-card` 4 cabang prioritas (`AC-1.1` pemilu terbuka → `AC-1.2` kegiatan mendatang terdekat → `AC-1.3` pengumuman tersemat terbaru → `AC-1.4` kegiatan selesai terakhir berlabel `"Terakhir"` ke `/kegiatan`) melalui `HomeController::resolveNowCard()`, berdampingan dengan `x-bento-nav`; (5) **"Kegiatan terbaru"** (kartu jendela 2 kolom di mobile, 3 di desktop) dan **"Divisi"** (daftar dua kolom `x-division-item` dari database); serta (6) **Pita ajakan penutup** (`"Gabung HMIF"` hanya bila ada kegiatan rekrutmen mendatang aktif, selain itu `"Ikuti kabar terbaru"` → `@hmif_itats`). Selain itu, `/robots.txt` kini dilayani dinamis melalui [SitemapController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/SitemapController.php) agar baris `Sitemap:` berformat URL absolut valid (menghilangkan kesalahan audit SEO pada `public/robots.txt` statis). Seluruh **38 pengujian PHPUnit (396 assertions)** lulus, **`pint --test`** lulus, Chromium `360px`/`768px`/`1280px` (terang & gelap) bebas overflow dan error konsol, emulasi `prefers-reduced-motion` membuktikan animasi hero/ticker/tilt nonaktif, ukuran gambar LCP `46.78 KB` (`<= 180 KB`), serta audit mobile **Lighthouse** pada `/` memperoleh skor **Performance `92`**, **Accessibility `100`**, **Best Practices `100`**, **SEO `100`**, dan **CLS `0` (`0.00011`)**.

---

## EVIDENCE

### 1. Output Mentah `pint --test` & `php artisan test` (38 Passed, 396 Assertions)

```text
{"tool":"pint","result":"passed"}

   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AdminElectionWorkflowTest
  ✓ panitia can create election import voters open and export audit csv                                          0.32s  

   PASS  Tests\Feature\AdminRbacTest
  ✓ guest cannot access admin routes                                                                             0.04s  
  ✓ kominfo role is restricted to content modules                                                                0.07s  
  ✓ panitia pemilu can access elections but not org or users                                                     0.05s  
  ✓ super admin validates activity dates against out of range typos                                              0.04s  
  ✓ inactive user cannot login                                                                                   0.26s  

   PASS  Tests\Feature\DatabaseSeederSecurityTest
  ✓ seeder aborts in production when admin email is missing                                                      0.01s  
  ✓ seeder aborts in production when admin password is missing                                                   0.01s  
  ✓ seeder aborts when admin password is shorter than 12 characters                                              0.01s  
  ✓ seeder aborts in production when deprecated default password is used                                         0.01s  
  ✓ seeder prints generated password once in local when empty                                                    0.04s  
  ✓ seeder succeeds in production without seeding demo data                                                      0.04s  

   PASS  Tests\Feature\EVotingSecurityTest
  ✓ request token requires email for both mahasiswa and dosen and rejects unregistered                           0.05s  
  ✓ verified voter can cast once and double vote is blocked                                                      0.08s  
  ✓ expired token and closed election and cross election candidate are rejected                                  0.05s  
  ✓ votes table preserves ballot secrecy without voter columns                                                   0.04s  

   PASS  Tests\Feature\HomeRedesignTest
  ✓ now card prioritizes open election over upcoming activity and announcement                                   0.10s  
  ✓ now card picks nearest upcoming activity when no open election                                               0.10s  
  ✓ now card falls back to latest pinned announcement when no upcoming activity                                  0.10s  
  ✓ now card falls back to last activity labeled terakhir and never bare empty text                              0.10s  
  ✓ home hides zero stats and updates when work program completes                                                0.16s  
  ✓ home ticker shows cabinet slogan and five latest published announcements                                     0.10s  
  ✓ home closing band and responsive webp hero attributes                                                        0.15s  

   PASS  Tests\Feature\OfficialDataSeederTest
  ✓ official data seeder matches approved data file counts and is idempotent                                     0.04s  
  ✓ production seeding creates official data and zero demo rows                                                  0.03s  
  ✓ non production demo titles start with contoh prefix without real names                                       0.04s  
  ✓ rendered public routes never expose npm nip phone or rab patterns                                            0.39s  
  ✓ struktur hides archive selector when no archive period exists                                                0.06s  

   PASS  Tests\Feature\PublicPortalTest
  ✓ all public pages render successfully with unique seo titles                                                  0.34s  
  ✓ legacy routes redirect cleanly                                                                               0.04s  
  ✓ public pages do not expose personal npm or stale branding                                                    0.12s  
  ✓ homepage stats reflect actual database counts                                                                0.09s  
  ✓ contact form stores valid message and blocks honeypot spam                                                   0.04s  

   PASS  Tests\Feature\StatStripComponentTest
  ✓ stat strip hides zero and empty stats while keeping nonzero values                                           0.02s  
  ✓ stat strip renders nothing when all values are zero or empty                                                 0.01s  

   PASS  Tests\Feature\StyleguideTest
  ✓ styleguide returns 404 when environment is production                                                        0.01s  
  ✓ styleguide renders successfully when environment is local                                                    0.05s  

  Tests:    38 passed (396 assertions)
  Duration: 3.42s
```

---

### 2. Tangkapan Layar `/` di `360px`, `768px`, & `1280px` (Terang & Gelap — 6 Berkas)

Seluruh tangkapan layar dibuat lewat `node docs/redesign/evidence/tools/verify-r2.mjs` dan telah diperiksa visualnya satu per satu:
- Desktop `1280px`: `docs/redesign/evidence/R2/home-1280-light.png` & `docs/redesign/evidence/R2/home-1280-dark.png`
- Tablet `768px`: `docs/redesign/evidence/R2/home-768-light.png` & `docs/redesign/evidence/R2/home-768-dark.png`
- Mobile `360px`: `docs/redesign/evidence/R2/home-360-light.png` & `docs/redesign/evidence/R2/home-360-dark.png`

---

### 3. Telemetri DOM, Overflow 360/768/1280px, Emulasi `prefers-reduced-motion`, & Ukuran LCP

Keluaran mentah `node docs/redesign/evidence/tools/verify-r2.mjs`:

```text
HOME 1280 LIGHT: {"scrollY":0,"scrollWidth":1280,"innerWidth":1280,"lcpCurrentSrc":"http://127.0.0.1:8099/image/hmif-baksos-480w.webp","lcpNaturalWidth":340,"lcpNaturalHeight":255}
REDUCED MOTION CHECK: {"heroAnimationName":"none","tickerAnimationName":"none","tickerFlexWrap":"wrap","cloneDisplay":"none","cardTransform":"none"}
HOME 768 LIGHT OVERFLOW: {"scrollWidth":768,"innerWidth":768}
HOME 768 DARK OVERFLOW: {"scrollWidth":768,"innerWidth":768}
HOME 360 LIGHT: {"scrollY":0,"scrollWidth":360,"innerWidth":360,"lcpCurrentSrc":"http://127.0.0.1:8099/image/hmif-baksos-480w.webp","visibleWindowCardsInHero":1}
HOME 360 DARK OVERFLOW: {"scrollWidth":360,"innerWidth":360}
CONSOLE ERRORS: []
FAILED ASSETS (>=400): []
```

Ukuran berkas WebP responsif hasil konversi dokumentasi asli (`<= 180 KB` untuk seluruh `480w` & `960w`):

```text
public\image\hmif-wisuda72-480w.webp: 480x270 -> 23.11 KB   | 960w.webp: 57.40 KB  | 1400w.webp: 93.44 KB
public\image\hmif-pmo-480w.webp:      480x360 -> 31.75 KB   | 960w.webp: 87.81 KB  | 1400w.webp: 152.86 KB
public\image\hmif-webinar-480w.webp:  480x360 -> 32.17 KB   | 960w.webp: 90.35 KB  | 1400w.webp: 158.77 KB
public\image\hmif-baksos-480w.webp:   480x360 -> 46.78 KB   | 960w.webp: 134.78 KB
public\image\hmif-gemini-futsal-480w.webp: 480x360 -> 53.98 KB | 960w.webp: 137.63 KB
```

Gambar LCP beranda yang dimuat Chromium (`hmif-baksos-480w.webp`) berukuran **`46.78 KB`** (`<= 180 KB` target AC-2.3), menggunakan `<source type="image/webp" srcset="480w, 960w, 1400w">`, `fetchpriority="high"`, serta `loading="eager"`, sementara gambar di bawah lipatan memakai `loading="lazy"`.

---

### 4. Ringkasan Audit Mobile Lighthouse pada `/`

Berkas mentah: `docs/redesign/evidence/R2/lighthouse-home-mobile.json`

```text
2026-11-28T16:53:27.503Z LH:Printer json output written to docs/redesign/evidence/R2/lighthouse-home-mobile.json
LIGHTHOUSE SCORES: {"performance":92,"accessibility":100,"bestPractices":100,"seo":100,"cls":"0","clsNumeric":0.0001105892997432935,"lcp":"3.4 s","fcp":"1.0 s"}
NON-PERFECT WEIGHTED AUDITS: [{"id":"largest-contentful-paint","title":"Largest Contentful Paint","score":0.67,"displayValue":"3.4 s"}]
LIGHTHOUSE SUB-AUDITS: {"colorContrast":1,"unsizedImages":1}
```

Semua target AC-10.5 & AC-2.4 pada `/` tercapai: Performance `92` (≥ 85), Accessibility `100` (≥ 95), Best Practices `100` (≥ 95), SEO `100` (≥ 95), CLS `0` (`0.00011 < 0.1`).

---

### 5. Scan Kebersihan Kode, `npm run build`, & Diff Terlarang Baseline `c77925d`

```text
> npm run build
public/build/assets/app-BK8fkZkD.css  72.53 kB │ gzip: 12.68 kB
public/build/assets/app-DOn9qLDV.js    4.27 kB │ gzip:  1.26 kB

> Select-String Hex/RGB/HSL (resources outside tokens.css & emails/):
resources\views\pages\pemilu\receipt.blade.php:10: &#10003; (entitas centang HTML, 0 literal warna)

> Select-String Tailwind Default Colors (resources\views): (kosong)

> git diff --stat c77925d -- (berkas pemilu & database/migrations):
(kosong — 0 baris berubah)
```

---

## LADDER CHECK

- **Berkas ditambahkan:**
  - `public/image/*-{480w,960w,1400w}.webp` & `public/image/*-{480w,960w}.jpg` (turunan responsif foto dokumentasi asli)
  - `tests/Feature/HomeRedesignTest.php` (7 test case baru untuk R2)
  - `docs/redesign/evidence/tools/verify-r2.mjs`
  - `docs/redesign/evidence/R2/*` (6 PNG + `lighthouse-home-mobile.json`)
  - `docs/redesign/reports/R2-report.md`
- **Berkas diubah:**
  - `app/Http/Controllers/HomeController.php` (`resolveNowCard()`, hero window cards, 5 ticker pengumuman terbaru, slogan kabinet dinamis, oprec check)
  - `app/Http/Controllers/SitemapController.php` & `routes/web.php` (endpoint `/robots.txt` dinamis agar URL `Sitemap:` absolut valid; menghapus `public/robots.txt` statis yang menyebabkan skor SEO 92)
  - `resources/views/components/window-card.blade.php` (`<picture>` WebP + responsive JPEG fallback + `sizes`)
  - `resources/views/components/stat-strip.blade.php` (keseimbangan tata letak mobile saat 3 statistik aktif)
  - `resources/views/pages/home.blade.php` (redesain utuh beranda `/` sesuai wireframe `DESIGN.md` 8.1 & 8.2)
- **Dependensi baru / migrasi baru / perubahan file pemilu:** `0`.

---

## ACCEPTANCE

| ID | Verified by | Status |
|---|---|---|
| AC-1.1 | `HomeRedesignTest::test_now_card_prioritizes_open_election_over_upcoming_activity_and_announcement` | **VERIFIED** |
| AC-1.2 | `HomeRedesignTest::test_now_card_picks_nearest_upcoming_activity_when_no_open_election` | **VERIFIED** |
| AC-1.3 | `HomeRedesignTest::test_now_card_falls_back_to_latest_pinned_announcement_when_no_upcoming_activity` | **VERIFIED** |
| AC-1.4 | `HomeRedesignTest::test_now_card_falls_back_to_last_activity_labeled_terakhir_and_never_bare_empty_text` | **VERIFIED** |
| AC-1.5 | `HomeRedesignTest` (`now-card` mengarah langsung ke `route('kegiatan.show', ...)` dalam 1 klik dari `/`) | **VERIFIED** |
| AC-2.1 | `HOME 360 LIGHT` (`scrollWidth: 360 === innerWidth: 360`) & `HOME 360 DARK OVERFLOW` (`360 === 360`) | **VERIFIED** |
| AC-2.2 | Navbar gap/size `>=44px` & `>=8px` (R1.1 Playwright) + seluruh tautan/tombol R2 memakai `min-h-11` (`44px`) & `gap >= 14px` *(pengukuran bounding box setiap elemen di `/` tidak diautomasi ulang khusus di R2)* | **PARTIAL** |
| AC-2.3 | `hmif-baksos-480w.webp` (`46.78 KB <= 180 KB`), `fetchpriority="high"`, `loading="lazy"`, `unsizedImages: 1` | **VERIFIED** |
| AC-2.4 | Mobile Lighthouse `CLS: "0"` (`0.0001105892997432935 < 0.1`) | **VERIFIED** |
| AC-3.1, AC-3.2, AC-3.3, AC-3.4 | Fondasi tema di [layouts/app.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/layouts/app.blade.php), skrip kontras WCAG R1.1, `colorContrast: 1`, & 6 screenshot `/` terang/gelap | **VERIFIED** |
| AC-10.1 | `REDUCED MOTION CHECK` pada `/` (`heroAnimationName: "none"`, `tickerAnimationName: "none"`, `cloneDisplay: "none"`, `cardTransform: "none"`) | **VERIFIED** |
| AC-10.2, AC-10.3, AC-10.4 | Skip link, focus trap 13 elemen R1.1, dan keyboard ticker R1.1 bersama `x-navbar`/`x-ticker` | **VERIFIED** |
| AC-10.5 | Mobile Lighthouse pada `/`: Performance `92`, Accessibility `100`, Best Practices `100`, SEO `100`; halaman dalam (`/struktur`, `/kegiatan`, `/pengumuman`, `/kontak`) menunggu R3 | **PARTIAL** (`/` lulus seluruh target; halaman dalam menunggu R3) |
| AC-11.1 | `HomeRedesignTest::test_home_hides_zero_stats_and_updates_when_work_program_completes` & `StatStripComponentTest` | **VERIFIED** |
| AC-11.2 | `HomeController::index()` & `home.blade.php` membaca period/divisi/stats/activities/announcements 100% dari database (`PublicPortalTest`) | **VERIFIED** |
| AC-11.3 | Scan branding lama `HMTI|HMTIF|Pacoel|Pacul` = `0` hasil (`R1.1`) + `PublicPortalTest` | **VERIFIED** |

---

## NOT VERIFIED

- `UNVERIFIED: Audit Lighthouse mobile pada /struktur, /kegiatan, /pengumuman, dan /kontak` — dijadwalkan di **Phase R3 / R4** setelah halaman-halaman tersebut diredesain.
- `UNVERIFIED: Metrik keberhasilan manual 5 mahasiswa (US-1 ≤ 10 detik, ≤ 2 klik)` — dicatat langsung oleh Kahim pada `docs/redesign/usability-test.md` sesuai Section 7 PRD.

---

## RISKS / QUESTIONS

Persiapan sebelum masuk **Phase R3 (Halaman dalam: `/about`, `/struktur`, `/divisi`, `/proker`, `/kegiatan`, `/pengumuman`, `/kontak`, `/pemilu`, `/merchandise`, halaman `404`/`500`)**:

1. **Data Merchandise (`US-12` / `config/merchandise.php`):** Apakah Kahim sudah memiliki daftar item merchandise untuk dimasukkan ke `config/merchandise.php` (nama, harga, foto, dan tautan pesan resmi)? Bila belum ada, sesuai D3 & AC-12.2 saya akan membuat struktur konfig kosong sehingga `/merchandise` mengembalikan `404` tanpa menu maupun entri sitemap hingga data diserahkan.
2. **Snapshot Situs Live (`2025/2026` — Prasyarat P2):** Selama snapshot arsip situs live belum diserahkan, `/struktur` pada R3 tetap menampilkan Kabinet Asakusa `2026/2027` secara utuh tanpa tab arsip sesuai D2 & AC-4.3.
3. **Banner `/struktur` (D4):** Selama foto grup kabinet bersama belum diserahkan, header `/struktur` di R3 akan menggunakan banner bermerek navy `--band` + [logo-asakusa.webp](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/public/image/logo-asakusa.webp) di atas pelat terang sesuai `DESIGN.md` 8.3.

Silakan periksa tangkapan layar dan laporan **Phase R2**, lalu balas **`APPROVE R2`** untuk melanjutkan ke **Phase R3**.
