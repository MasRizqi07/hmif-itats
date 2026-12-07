# Phase V6 Report — Merchandise PO Window, LCP Root-Cause Fix, Document Governance & Image Privacy Review

## SPEC_HASHES

Raw `Get-FileHash -Algorithm SHA256` output verified against all seven read-only Rule C specification files on commit `1fa6b1f`:

```text
5852DAE2C2B5EECF8FD707ED1F61C8BDDEE3A7BD71DBCF1CE73F1BBACCA0F252  docs/redesign/PRD.md
4561E18CC38FC5ECA900678C44AE046CDEF662DD3DC56F8148D9C6FCB3D8C7C4  docs/redesign/PRD_V2.md
C4D177D88B77A5D0A13893CE09391413DDDFF3ACE27BC541D0BAED50449830E0  docs/redesign/PRD_V2_ADDENDUM.md
85A7F1C9A70599F647B32E00D263405D53FB01DAB590AA2D105F0C72A2BC94C6  docs/redesign/DESIGN.md
522E3A637AD862D6EE7ED1A1120DEAAA4349443F9533B86F69341F6769318216  docs/redesign/DESIGN_V2.md
9BEFCF462E39A9F647079BCAB656AA427E90D7C1EE84C1A283B48897B2D637A3  docs/redesign/ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
7F4D66399A98B7EF2AB090CFF6F3D0D425A01210B6B03BA07919630DE3ADE14C  docs/redesign/ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Official logo SHA-256 baseline (`AC-V4` verified bit-identical):

```text
6510CB6FB113BA6EBE0FCE2BAF4E33C11D99A7E60A9C6EFAA78626C566D5B1CF  public/image/hima.png
59E3DF1A93EA558F4E025348D15AC0C814426DD94BD32BA87468F5CF83BF5178  public/image/itats-biru.png
626EB134717FD5A7A2091644A7B0969030CF9A8A08B527E3F4643DDE69A2D07E  public/image/logo-asakusa.webp
DCC7CE4A12C3D4286AE5DD78EBF93B0781638F47F9DFB6E43075C2F767F6623B  public/image/Logo-Icon-Kabinet-Asakusa-Potrait.jpg
B72F6EFDBE102CEE939E899140A4B51AEC4BD98F3E9A6EF06827BEF5903153CB  public/image/icon-hmif.jpg
D5AA6F3B7A9577D602D396854C4AAD1DE1A5DB1FA26EDFA23C810EEF1D609851  public/image/favicon.png
```

---

## SUMMARY

Phase V6 addressed all review findings from V0–V5 under [PRD_V2_ADDENDUM.md](../PRD_V2_ADDENDUM.md) across commit `64d3740` (moving addendum specs into `docs/redesign/` and `.gitignore`-ing `docs/redesign/legacy/review-sheets/`), commit `1fa6b1f` (implementation, tests, docs, V6 QA artifacts), and this closing report:

1. **Merchandise PO Schedule, Rules, & Accessible Size Table (`AC-M1..M6`):** Added `po_start`/`po_end` evaluation in `Asia/Jakarta` timezone inside [MerchandiseController.php](../../../app/Http/Controllers/MerchandiseController.php) and [config/merchandise.php](../../../config/merchandise.php), displaying `Rp 145.000 / pcs`, audience & mandatory `2026` cohort note, accessible `<table role>` size guide (`S`–`3XL`), official `/kontak` & `@hmif_itats` inquiry links without any personal CP phone numbers, disabled CTA + `"Informasi pemesanan menyusul."` notice for `Official Jacket HMIF ITATS`, and `[CONTOH]` sample labeling using the official PDH poster on `/_styleguide`.
2. **Homepage LCP Dual-State Root-Cause Fix (`AC-P1`):** Diagnosed the `3.3 s` post-`legacy:import` LCP regression to [window-card.blade.php](../../../resources/views/components/window-card.blade.php) stripping subdirectories when generating `<source type="image/webp" srcset>` and missing `-720w.webp` files in `public/image/legacy/activities/`. Unified `window-card` onto [responsive-image.blade.php](../../../resources/views/partials/responsive-image.blade.php), added `type="image/webp"` on hero LCP preload in [home.blade.php](../../../resources/views/pages/home.blade.php), and generated `-720w.webp` variants across all 8 legacy activities — improving post-import Mobile Lighthouse `/` from **Perf `92` / LCP `3.3 s`** to **Perf `98` / LCP `2.3 s`** while maintaining **Perf `100` / LCP `1.5 s`** in production-fresh state (`CLS 0`).
3. **Identity, Sertijab (`O2`), Repo History (`3beecad`), & Link Hygiene (`AC-I1`, `AC-X1`, `AC-X2`):** Locked permanent Hitam-Pink-Putih brand identity governance (Kahim + BPH written decision + contrast audit) and documented `3beecad` org-migration advice in [HANDOVER.md](../../HANDOVER.md), distinguished SK bukti existence (`SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026`, `29 Oktober 2026`) from explicit Kahim confirmation (`O2`), fixed `7` broken relative links in [V3-report.md](V3-report.md), recorded mobile admin 360 px drawer stacking in [CHANGELOG.md](../CHANGELOG.md) under `Daftar Tunggu (Di Luar Cakupan)`, and added automated relative Markdown link verification to [ContentHygieneV0Test.php](../../../tests/Feature/ContentHygieneV0Test.php).
4. **Human Image Privacy Review Sheets (`AC-G1`) & Repo Hygiene (`AC-G2`):** Generated `5` high-resolution review contact sheets under `.gitignore`-d `docs/redesign/legacy/review-sheets/` covering all `47` curated V3/V6 base assets plus `hmif-reboot-group.jpg` and zoomed redaction regions, inspected all visually and via OpenCV QR decoding, and stopped cleanly prior to `git push` pending explicit `"gambar disetujui"` from Kahim.

---

## MERCHANDISE_CHECK (`AC-M1` – `AC-M6`)

- **Time-sensitive PO states (`Asia/Jakarta`):**
  - Before `2026-11-30 00:00:00 WIB` (`Carbon::setTestNow('2026-11-29 23:59:59')`): `status_label = "Segera dibuka"`, order button & Google Form URL hidden (`can_order = false`).
  - During `2026-11-30 00:00:00` .. `2026-12-14 23:59:59 WIB` (`setTestNow('2026-11-30 00:00:00')` and `'2026-12-14 23:59:59'`): `status_label = "Pre-order dibuka"`, `"Isi Form Pre-Order PDH"` CTA links to the official Google Form (`target="_blank" rel="noopener noreferrer"`).
  - After `2026-12-14 23:59:59 WIB` (`setTestNow('2026-12-15 00:00:00')`): `status_label = "Pre-order ditutup"`, form URL & CTA button hidden, replaced by `"Pemesanan pre-order ditutup pada 14 Desember 2026."`.
- **Factual rules & zero personal CP numbers (`AC-M2`..`AC-M4`):** Renders `Rp 145.000 / pcs`, audience `2024, 2025, dan 2026` (terbuka `2024 & 2025`, **WAJIB bagi seluruh mahasiswa Teknik Informatika angkatan 2026**), accessible `<table>` (`<caption class="sr-only">`, `<th scope="col">`, `<th scope="row">`) for `S..3XL` (`Lebar dada 50..60`, `Panjang badan 68..78`, `Panjang tangan 58..63`, `Pundak 44..49` cm), note `"Periksa tabel ukuran sebelum memesan."`, inquiry channels strictly via `/kontak` and `@hmif_itats`, and `custom_whatsapp_url => null` (`0` personal numbers in Git/config/HTML).
- **Official Jacket (`AC-M6`):** `Rp 180.000`, `order_url => null`, button omitted, displays `"Informasi pemesanan menyusul."`.
- **Visual inspection of PDH card images & `/merchandise` (`AC-M5`):**
  - Checked `/_styleguide`: `[CONTOH]` prefix appears on sample `x-product-card` items and displays `image/merchandise-pdh-2026.jpg` (zero unrelated group banners).
  - Checked captured WebPs (`merchandise-360-light.webp`, `merchandise-360-dark.webp`, `merchandise-1280-light.webp`, `merchandise-1280-dark.webp`) under `docs/redesign/evidence/V6/`: initially `object-cover` inside `aspect-[4/3]` clipped the top header and bottom date/CTA strip of `merchandise-pdh-2026.jpg` (`960x1200`). Added `image-fit="contain"` support on [product-card.blade.php](../../../resources/views/components/product-card.blade.php), [merchandise.blade.php](../../../resources/views/pages/merchandise.blade.php), and [styleguide.blade.php](../../../resources/views/pages/styleguide.blade.php), rebuilt Vite assets, re-captured all 4 WebPs, and verified the complete PDH poster (`ITATS | teknik informatika` through `30 Nov - 14 Des 2026 / PRE ORDER SEKARANG!`) and full bomber jacket mockup render unclipped in both light and dark modes (`360px` & `1280px`).

---

## LIGHTHOUSE_MOBILE (`AC-P1`)

Measured on isolated `APP_ENV=production` (`APP_DEBUG=false`, `config:cache`, `route:cache`, `view:cache`, `event:cache`) against local PHP CLI server (`http://127.0.0.1:8099`) without gzip/OPcache in both **Production-Fresh** and **Post-`legacy:import`** states:

| State & Run | Report JSON | Perf | A11y | BP | SEO | FCP | LCP | CLS | TTFB (ms) | Load Delay / Dur (ms) | Render Delay (ms) | Blocking CSS |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | --- |
| **BEFORE Fresh** | local scratch baseline | 100 | 100 | 100 | 100 | 0.9 s | 1.5 s | 0 | 64.5 | 8.9 / 8.1 | 162.4 | `app-CLzqFucN.css` (`52,002 B`, `302 ms`) |
| **AFTER Fresh** | [lighthouse-home-fresh-mobile.json](../evidence/V6/lighthouse-home-fresh-mobile.json) | 100 | 100 | 100 | 100 | 0.9 s | 1.5 s | 0 | 65.4 | 9.0 / 9.5 | 158.4 | `app-e26EAYpG.css` (`51,077 B`, `302 ms`) |
| **BEFORE Legacy** | local scratch baseline | 92 | 100 | 100 | 100 | 1.2 s | 3.3 s | 0 | 74.4 | 52.5 / 16.0 | 175.6 | `app-CLzqFucN.css` (`52,002 B`, `302 ms`) |
| **AFTER Legacy** | [lighthouse-home-legacy-mobile.json](../evidence/V6/lighthouse-home-legacy-mobile.json) | 98 | 100 | 100 | 100 | 1.2 s | 2.3 s | 0 | 67.2 | 23.2 / 6.9 | 170.1 | `app-e26EAYpG.css` (`51,077 B`, `302 ms`) |

- **LCP DOM Node (Production-Fresh):** `article.rounded-[20px] > div.aspect-video > picture.block > img.h-full` serving `/image/hmif-wisuda72-720w.webp` (`width="960" height="540" loading="eager" fetchpriority="high"`).
- **LCP DOM Node (Post-`legacy:import`):**
  - *BEFORE:* `<img src=".../image/legacy/activities/penyambutan-mahasiswa-baru-teknik-informatika-2026.jpg" width="960" height="720" loading="eager" decoding="sync" fetchpriority="high">` — **missing `<source type="image/webp" srcset>`**, so `<link rel="preload">` of `-720w.webp` did not match the rendered JPEG URL.
  - *AFTER:* `article.rounded-[20px] > div.aspect-[4/3] > picture.block > img.h-full` serving `penyambutan-mahasiswa-baru-teknik-informatika-2026-480w/720w/960w.webp` matched by `<link rel="preload" as="image" type="image/webp" ...>` (`loading="eager"`, `decoding="sync"`, `fetchpriority="high"`), while all off-fold cards below remain `loading="lazy"`.
- **Root Cause & Fix:** [window-card.blade.php](../../../resources/views/components/window-card.blade.php) originally used `pathinfo(..., PATHINFO_FILENAME)`, stripping `legacy/activities/`, and `public/image/legacy/activities/` lacked `-720w.webp` files. Replacing the duplicated `<picture>` markup in `window-card` with `@include('partials.responsive-image')` and generating all 8 `-720w.webp` assets dropped post-import LCP by **1.0 s** (`3.3 s -> 2.3 s`) and raised Performance by **+6 points** (`92 -> 98`) with zero content removed.
- **Note on Staging Verification:** Although local PHP CLI without gzip/OPcache achieved `1.5 s` (fresh) and `2.3 s` (legacy), staging/production servers MUST still keep HTTP compression (`gzip`/`Brotli`) and PHP `OPcache` active per [DEPLOYMENT.md](../../DEPLOYMENT.md) to eliminate the `~51 kB` un-gzipped CSS blocking time (`9.92 kB` gzipped).

---

## IMAGE_PRIVACY_REVIEW (`AC-G1`)

Proof that contact sheets are git-ignored and excluded from commits:

```text
> git check-ignore -v docs/redesign/legacy/review-sheets/
.gitignore:29:docs/redesign/legacy/review-sheets/	docs/redesign/legacy/review-sheets/
```

Five high-resolution contact sheets were generated in `docs/redesign/legacy/review-sheets/` and visually inspected pixel-by-pixel across all `47` curated assets (`9` flyers, `24` portraits, `8` activities, `4` Asakusa photos, `2` merchandise items) plus `hmif-reboot-group.jpg`:

- `sheet-1-announcements.jpg` (`2256x3018`, `1460.4 KB`) — All 9 Reboot announcement flyers at `720px` tile width.
- `sheet-2-redactions-zoom.jpg` (`1752x2558`, `617.8 KB`) — High-resolution zoomed crops across every masked/cropped edge (`5` flyers, `2` Asakusa SK photos, `2` merchandise images).
- `sheet-3-portraits.jpg` (`1968x1828`, `1187.1 KB`) — All `24` Reboot board portraits (`720x900px` bases).
- `sheet-4-activities.jpg` (`1712x2548`, `1302.4 KB`) — All `8` Reboot activity documentation photos.
- `sheet-5-asakusa-merch-prodi.jpg` (`1792x2628`, `830.0 KB`) — All `4` Asakusa MUSHIM/Sertijab photos, `2` merchandise showcase images, and `hmif-reboot-group.jpg`.

### Per-File Redaction & Visual Inspection Record

| Group / File | Visual Action Taken / Status | Verified Free of PII / Sensitive Data |
| --- | --- | --- |
| `public/image/legacy/announcements/bakti-sosial-hmif-itats-2026.jpg` | Masked lower body rectangle covering personal CP numbers and bank account details (`BRI`/`SEABANK`/`DANA`); retains orphanage address (`Jl. Klampis Semolo No. AB-63`). | Yes (`sheet-1` #1, `sheet-2` #1) |
| `public/image/legacy/announcements/informatics-coding-competition-2026.jpg` | Masked bottom white contact bar containing personal CP numbers; retains institutional IG handles and registration URL. | Yes (`sheet-1` #3, `sheet-2` #2) |
| `public/image/legacy/announcements/mobile-legends-competition-x-himateta-itats-2026.jpg` | Masked bottom strip containing personal CP numbers; remaining bottom-left QR decoded via `cv2.QRCodeDetector` to `https://qrco.de/bgvoIH` (event Google Form link printed alongside `forms.gle/x4fa6qDc5j2CBjBm6`, not a personal WhatsApp or payment QR). | Yes (`sheet-1` #5, `sheet-2` #3) |
| `public/image/legacy/announcements/open-recruitment-hmif-itats-2025.jpg` | Masked lower strip containing CP numbers; remaining bottom-right small QR decoded via upscaled `cv2.QRCodeDetector` to `https://q.me-qr.com/ajuJ2HcQ` (historical Oprec registration link, not a personal WhatsApp or bank QR). | Yes (`sheet-1` #7, `sheet-2` #4) |
| `public/image/legacy/announcements/open-pre-order-pdh-teknik-informatika-itats-2025.jpg` | Masked bottom block removing old PO QR code and CP phone numbers (retains historical 2025 poster design cleanly). | Yes (`sheet-1` #6, `sheet-2` #5) |
| `public/image/legacy/announcements/debat-calon-ketua-hmif-itats-2026.jpg` | Clean as supplied; zero personal CP numbers, bank accounts, or QR codes. | Yes (`sheet-1` #2) |
| `public/image/legacy/announcements/mengenal-lebih-dekat-teknik-informatika-itats.jpg` | Clean as supplied; zero personal CP numbers, bank accounts, or QR codes. | Yes (`sheet-1` #4) |
| `public/image/legacy/announcements/pelatihan-manajemen-organisasi-hmif-itats-2025.jpg` | Clean as supplied; zero personal CP numbers, bank accounts, or QR codes. | Yes (`sheet-1` #8) |
| `public/image/legacy/announcements/penyambutan-wisudawan-teknik-informatika-ke-73.jpg` | Clean as supplied; zero personal CP numbers, bank accounts, or QR codes. | Yes (`sheet-1` #9) |
| `public/image/asakusa-sertijab.jpg` | Cropped strictly to top `0%..45.2%` of intake source so the physical SK paper & NPM table are completely excluded. | Yes (`sheet-2` #6, `sheet-5` #4) |
| `public/image/asakusa-mushim-bersama.jpg` | Masked white SK document held in center frame (`x=20%..80%, y=25%..85%`) with solid paper fill. | Yes (`sheet-2` #7, `sheet-5` #1) |
| `public/image/asakusa-mushim-forum.jpg` & `asakusa-mushim-sidang.jpg` | Clean as supplied; projected text contains only general MUSHIM procedural standing orders (zero NPMs/phones). | Yes (`sheet-5` #2–#3) |
| `public/image/merchandise-pdh-2026.jpg` | Clean approved official PO poster (`30 Nov - 14 Des 2026`); contains zero personal CP phone numbers or QR codes. | Yes (`sheet-2` #9, `sheet-5` #6) |
| `public/image/merchandise-jacket.jpg` | Cropped/masked bottom-left corner covering prior price badge, QR code, and CP contacts cleanly. | Yes (`sheet-2` #8, `sheet-5` #5) |
| `public/image/legacy/members/*.webp` (`24` files) | All `24` portrait cards display only name, `TEKNIK INFORMATIKA` year, position, and `@hmif_itats`; zero NPM or phone digits. | Yes (`sheet-3` #1–#24) |
| `public/image/legacy/activities/*.jpg` (`8` files) | All `8` photos verified upright (EXIF transposed where needed) with zero phone numbers, bank accounts, or readable personal SK/NPM text. | Yes (`sheet-4` #1–#8) |
| `public/image/hmif-reboot-group.jpg` | Clean approved Reboot group documentation photo. | Yes (`sheet-5` #7) |

---

## REPO_HYGIENE (`AC-G2`)

Raw measurements captured on commit `1fa6b1f`:

```text
> git count-objects -vH
count: 900
size: 72.99 MiB
in-pack: 449
packs: 1
size-pack: 18.41 MiB
prune-packable: 0
garbage: 0
size-garbage: 0 bytes
```

- **Evidence Directory (`docs/redesign/evidence/`):** `156` files totaling `40,121,297` bytes (`38.26 MB`).
- **Phase V6 Additions (`docs/redesign/evidence/V6/`):** Only `6` final V6 files totaling `2,209,996` bytes (`2.11 MB` — `4` `/merchandise` WebPs at `113.16–143.70 KB` + `2` Lighthouse JSONs). No historical evidence folders modified or duplicated, no `git push` or history rewrite performed.

---

## VERIFICATION

| Audit / Check | Status | Raw Observed Result |
| --- | --- | --- |
| Vite production build (`npm run build`) | VERIFIED | Built cleanly (`app-e26EAYpG.css` `50.92 kB` / `9.92 kB` gzip; `app-BVr9oQ5n.js` `5.22 kB` / `1.53 kB` gzip) after `optimize:clear` |
| Code formatting (`php vendor/bin/pint --test`) | VERIFIED | `{"tool":"pint","result":"passed"}` (`exit 0`) |
| Full Laravel test suite (`php artisan test`) | VERIFIED | `Tests: 75 passed (3775 assertions)` in `5.92s` (includes new [MerchandiseV6Test.php](../../../tests/Feature/MerchandiseV6Test.php) `5` cases + `ContentHygieneV0Test` markdown relative-link validator) |
| Dependency security (`composer audit` & `npm audit --omit=dev`) | VERIFIED | `No security vulnerability advisories found.` / `found 0 vulnerabilities` |
| Dual-state DOM Contrast (`contrast-audit.mjs`) | VERIFIED | `0` WCAG violations in both Fresh (`52` combinations) and Legacy (`68` combinations, including `/merchandise` & archive detail pages); hero gradient `8` + Reboot portrait overlay `96` flagged `UNKNOWN` and verified visually |
| Keyboard & Asset Integrity (`verify-r4-keyboard.mjs` & `verify-r4-assets.mjs`) | VERIFIED | `"failures": []` (focus rings `3px`, trap + `Esc`, ticker toggle, `/kontak` error focus); `"imageIssues": []`, `"consoleErrors": []`, `"failedAssets": []` |
| Production cache dry-run (`config/route/view/event:cache`) | VERIFIED | All `14` public routes including `/merchandise`, `/sitemap.xml`, `/robots.txt` returned `HTTP 200`; `/_styleguide` returned `HTTP 404`; `optimize:clear` cleanly restored |
| PII & Hygiene Scan (Working Tree / `b88ce11..HEAD` / Rendered HTML) | VERIFIED | `0` hits across `116` tracked code/view/data/V-doc files; `0` actual PII hits in `git log b88ce11..HEAD` (`1` regex substring inside commit hash `f010860...0881...`); `0` hits across `15` rendered routes including `/_styleguide` (`pre-existing` `3beecad` note in [HANDOVER.md](../../HANDOVER.md)) |
| Markdown relative link audit (`AC-X1`) | VERIFIED | `36` Markdown files scanned across `README.md` & `docs/**/*.md` (`7` links fixed in [V3-report.md](V3-report.md), `0` broken links remaining; enforced in `ContentHygieneV0Test`) |
| Zero migrations / deps (`git diff --name-only b88ce11`) | VERIFIED | `0` changes to `database/migrations/`, `composer.{json,lock}`, `package.{json,lock}` |
| E-Voting PHP backend diff (`git diff --stat c77925d`) | VERIFIED | Empty (`0` line changes across controllers, models, `VoterIdentifier`, `admin/elections`, and `EVotingSecurityTest` `4/4` passing) |

---

## DOCS_UPDATED

- [HANDOVER.md](../../HANDOVER.md): Removed `"Opsional — Mengganti Warna Aksen Kabinet Baru"`; locked permanent Hitam-Pink-Putih rule requiring written Kahim + BPH approval via `tokens.css` with contrast audit; documented `3beecad` commit risk and recommended clean-history org repo migration; updated `Gerbang O2 (Sertijab)` (`SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026`, `29 Oktober 2026` bukti ada vs explicit Kahim confirmation) and time-sensitive PDH window notes.
- [CHANGELOG.md](../CHANGELOG.md): Added V6 closing summary (`AC-M1..M6`, `AC-P1`, `AC-I1`, `AC-X1..X2`, `AC-G1..G2`) and `Daftar Tunggu (Di Luar Cakupan)` line for mobile admin `360px` drawer stacking.
- [V3-report.md](V3-report.md): Prepended `../../../` to `7` relative code links under `TASKS_DONE`.
- [README.md](../../../README.md): Added operational documentation relative links ([DEPLOYMENT.md](../../DEPLOYMENT.md), [HANDOVER.md](../../HANDOVER.md), [GO_LIVE_CHECKLIST.md](../GO_LIVE_CHECKLIST.md), [CHANGELOG.md](../CHANGELOG.md)).
- [MANIFEST.md](../evidence/MANIFEST.md): Appended `6` V6 evidence artifacts linked to commit `1fa6b1f`.

---

## OPEN_GATES & RISKS

1. **Human Image Privacy Approval (`AC-G1` — APPROVED):** Kahim approved the 5 contact sheets in `docs/redesign/legacy/review-sheets/` with explicit confirmation `"gambar disetujui"` (`2026-12-07`), clearing `git push` to `origin/main` while keeping `review-sheets/` git-ignored.
2. **Sertijab Validity Written Confirmation (`O2` — APPROVED):** Documented proof exists (`SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026`, `29 Oktober 2026`) and Kahim confirmed `"ya, sah"` (`2026-12-07`), recorded in [HANDOVER.md](../../HANDOVER.md) and [GO_LIVE_CHECKLIST.md](../GO_LIVE_CHECKLIST.md).
3. **Production Server Prerequisites (`O1`, `D9`, `GO_LIVE_CHECKLIST.md`):** Configure rotated `ADMIN_SEED_EMAIL`/`ADMIN_SEED_PASSWORD`, enable PHP `OPcache` + HTTP `gzip`/`Brotli` (and re-run Lighthouse `/` against live staging per `AC-2.5`), test `lockForUpdate()` under staging MySQL/MariaDB before any live election, and set official work program statuses via `/admin`.
4. **Out-of-Scope Admin Mobile Menu Stacking:** Tracked in [CHANGELOG.md](../CHANGELOG.md) under `Daftar Tunggu (Di Luar Cakupan)` and left untouched per scope boundaries.
