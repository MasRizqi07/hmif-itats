# PHASE REPORT V7 — Dokumen Operasional, Arsitektur, Templat Repo, dan Kesiapan Serah-Terima

## RULE C — Verifikasi Keutuhan Berkas Spesifikasi (Read-Only)

Keluaran mentah `Get-FileHash -Algorithm SHA256` terhadap ketujuh berkas spesifikasi Rule C dibandingkan dengan laporan [V6-report.md](V6-report.md) (`0` perubahan; seluruh berkas spesifikasi tidak disentuh):

```text
5852dae2c2b5eecf8fd707ed1f61c8bddee3a7bd71dbcf1ce73f1bbacca0f252  docs/redesign/PRD.md
4561e18cc38fc5eca900678c44ae046cdef662dd3dc56f8148d9c6fcb3d8c7c4  docs/redesign/PRD_V2.md
c4d177d88b77a5d0a13893ce09391413dddff3ace27bc541d0baed50449830e0  docs/redesign/PRD_V2_ADDENDUM.md
85a7f1c9a70599f647b32e00d263405d53fb01dab590aa2d105f0c72a2bc94c6  docs/redesign/DESIGN.md
522e3a637ad862d6ee7ed1a1120deaaa4349443f9533b86f69341f6769318216  docs/redesign/DESIGN_V2.md
9befcf462e39a9f647079bcab656aa427e90d7c1ee84c1a283b48897b2d637a3  docs/redesign/ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
7f4d66399a98b7ef2ab090cff6f3d0d425a01210b6b03ba07919630de3ade14c  docs/redesign/ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Status Rule C: **VERIFIED** (7/7 hash identik dengan [V6-report.md](V6-report.md)).

---

## CLAIM

Fase **V7** menyelesaikan paket dokumentasi operasional, arsitektur berbasis kode, tangkapan layar panduan admin bebas PII, skrip uji paralel e-voting ad hoc, templat komunitas `.github` & `SECURITY.md`, pembaruan indeks dokumentasi, dry run repositori bersih di luar repo, serta audit QA penuh **tanpa mengubah satu baris pun kode aplikasi, logika e-voting, tampilan, skema basis data, maupun dependensi** (dan tanpa `git push`):

1. **Penempatan & Verifikasi 8 Dokumen Operasional (A.1 & A.2):**
   - Ditempatkan di `docs/ops/` ([PANDUAN_ADMIN.md](../../ops/PANDUAN_ADMIN.md), [SOP_KONTEN_DAN_KEAMANAN.md](../../ops/SOP_KONTEN_DAN_KEAMANAN.md), [PEMILU_RUNBOOK.md](../../ops/PEMILU_RUNBOOK.md), [BACKUP_PEMULIHAN_INSIDEN.md](../../ops/BACKUP_PEMULIHAN_INSIDEN.md), [UJI_PENGGUNA.md](../../ops/UJI_PENGGUNA.md), [SURAT_PERMOHONAN_HOSTING.md](../../ops/SURAT_PERMOHONAN_HOSTING.md)), [CONTRIBUTING.md](../../../CONTRIBUTING.md) di akar, dan [PROJECT_STATUS.md](../../PROJECT_STATUS.md) di `docs/`.
   - Seluruh tanda `[VERIFIKASI AGEN: ...]` (`5` kemunculan awal) telah diverifikasi terhadap kode/UI nyata, diperbaiki pada dokumen (kode tidak diubah), dan dihapus (`0` tersisa).
   - **Koreksi faktual penting yang ditemukan saat memverifikasi draf terhadap kode:**
     - `admin_kominfo` pada [routes/web.php](../../../routes/web.php) **tidak** memiliki izin ke `/admin/proker` (`Program Kerja` hanya dapat diakses `super_admin` dan `admin_sekretariat`); `admin_kominfo` mengelola `/admin`, `/admin/kegiatan`, `/admin/pengumuman`, dan `/admin/pesan`.
     - `Pengaturan Portal` (`/admin/settings`) **tidak** mengatur Visi & Misi organisasi; Visi & Misi dikelola di `Periode & Kabinet` (`/admin/periods`).
     - Form `/admin/pengumuman` ([Admin\AnnouncementController.php](../../../app/Http/Controllers/Admin/AnnouncementController.php)) saat ini **berbasis teks saja** dan belum memiliki input unggah flyer (kolom `attachment_path` hanya terisi oleh arsip `legacy:import`).
     - Pemicu pita & tombol `"Gabung HMIF"` di beranda ([HomeController.php](../../../app/Http/Controllers/HomeController.php)): kegiatan terbit (`is_published = true`) dengan `event_date >= hari ini` dan (`category = 'Rekrutmen'` atau judul mengandung `Open Recruitment` / `Rekrutmen`).
     - Form `/admin/users` memvalidasi kata sandi `min:10` karakter, sedangkan standar SOP dan `DatabaseSeeder` mewajibkan minimal `12` karakter (didokumentasikan jujur di panduan & SOP).
     - Angka statistik Kabinet Asakusa: `/admin` menampilkan `4 / 39` (`34` pengurus aktif + `5` Pelindung/Penasihat/Pembina), sedangkan beranda publik `/` menghitung `4` Divisi dan `34` Pengurus aktif.
2. **Tangkapan Layar Panduan Admin (A.3):** `6` WebP (`34.79–80.36 KB`, semua `<= 200 KB`) disimpan di `docs/ops/img/`, diambil dari data produksi segar & data `[CONTOH]` dengan akun generik `Administrator HMIF ITATS`, diperiksa visual pixel demi pixel (nol NPM, nomor telepon, nama akun asli, maupun kredensial), ditautkan di panduan, dan tercatat di [MANIFEST.md](../evidence/MANIFEST.md).
3. **Dokumen Arsitektur Teknis (A.4):** [ARCHITECTURE.md](../../ARCHITECTURE.md) disusun penuh dari kode aktual (peta 74 rute publik & admin, 12 migrasi / 14 tabel domain + diagram Mermaid ERD, seeder bootstrap-sekali & `legacy:import`, 21 komponen Blade & sistem token 3 tingkat, alur e-voting + diagram Mermaid sequence, suite 78 tes & CI) tanpa rahasia atau nilai `.env`.
4. **Skrip Uji Paralel E-Voting (A.5):** Prosedur rinci ditulis di [PEMILU_RUNBOOK.md](../../ops/PEMILU_RUNBOOK.md) dan skrip ad hoc nol-dependensi [parallel-vote-test.mjs](../../ops/tools/parallel-vote-test.mjs) (Node.js 20+ built-in `fetch`, tidak ditambahkan ke `package.json`) dijalankan terhadap SQLite lokal (`8` pengiriman serentak → `1` diterima, `7` ditolak, `votes` bertambah `+1`). Status produksi MySQL/MariaDB tetap **`UNVERIFIED`** hingga uji staging.
5. **Templat Repo Komunitas & Audit CI (A.6):** Menambahkan [SECURITY.md](../../../SECURITY.md), [.github/pull_request_template.md](../../../.github/pull_request_template.md), [.github/ISSUE_TEMPLATE/bug_report.md](../../../.github/ISSUE_TEMPLATE/bug_report.md), [.github/ISSUE_TEMPLATE/change_request.md](../../../.github/ISSUE_TEMPLATE/change_request.md), [.github/dependabot.yml](../../../.github/dependabot.yml), dan [.github/CODEOWNERS](../../../.github/CODEOWNERS) (`@<org>/maintainers`). Tidak ada berkas `LICENSE`. Audit [.github/workflows/ci.yml](../../../.github/workflows/ci.yml): menjalankan `composer install`, `composer audit --locked`, `npm ci`, `npm audit --omit=dev`, `pint --test`, `npm run build`, `php artisan test`; tidak membutuhkan rahasia GitHub; berjalan utuh tanpa perbaikan.
6. **Dry Run Repo Bersih di Luar Repositori (A.7):** Dijalankan di direktori sementara di luar repo (`git archive HEAD` → hapus `docs/redesign/evidence/**` kecuali `MANIFEST.md` → `479` berkas / `19,14 MB`; 1-commit `git count-objects -vH` `17,50 MiB`; `0` kecocokan PII dari 3 PDF sumber di memori; `0` nama berkas ber-NPM; `composer install`, `npm ci`, `npm run build` lulus). Eksekusi `php artisan test` di pohon bersih menemukan **3 kegagalan nyata** (`75 passed, 3 failed`) yang menjadi catatan pra-migrasi penting (status `PARTIAL`, dirinci di bagian *Evidence* dan *Risks*). Folder sementara telah dihapus bersih.
7. **Indeks Dokumentasi & QA Penuh (A.8 & A.9):** [README.md](../../../README.md) dan [HANDOVER.md](../../HANDOVER.md) diperbarui dengan indeks lengkap; di repositori utama seluruh QA lulus (`pint --test`, `78 passed / 3985 assertions`, `npm run build`, `composer audit`, `npm audit --omit=dev`, PII scan bersih, e-voting diff vs `c77925d` kosong, nol migrasi/dependensi baru, riwayat 5 folder sensitif kosong).

---

## EVIDENCE

### 1. Pemeriksaan Tanda `[VERIFIKASI AGEN]` & Tangkapan Layar `docs/ops/img/`

```text
> Select-String -Path 'docs/ops/*.md','docs/PROJECT_STATUS.md','CONTRIBUTING.md' -Pattern 'VERIFIKASI AGEN'
(kosong — 0 kemunculan tersisa)
```

Enam tangkapan layar WebP panduan admin (semua `1280x960`, `<= 200 KB`, `0` console error, `0` failed asset, tercatat di [MANIFEST.md](../evidence/MANIFEST.md) pada commit `5adc039`):

| Berkas | Sumber Data | Ukuran (KB) | SHA-256 | Bebas PII/NPM/Kredensial |
|---|---|---:|---|---|
| [admin-dashboard.webp](../../ops/img/admin-dashboard.webp) | Produksi segar (`Administrator HMIF ITATS`) | 36.27 | `bc9f0162ef5936e0d6c4147e4e4ff827d8b1ce3d986fdf6ae4b88aaa41399f0e` | Ya (diperiksa visual) |
| [admin-periods.webp](../../ops/img/admin-periods.webp) | Produksi segar (`2026/2027 Kabinet Asakusa`) | 34.79 | `467cd43a78b48df6e24aa76746b91ab044a2591d8d1b1e0609014b2392b5a247` | Ya (diperiksa visual) |
| [admin-proker.webp](../../ops/img/admin-proker.webp) | Produksi segar (12 proker resmi, tanpa RAB) | 72.70 | `9bee83a0a9ed46b341ca7745d8b38ba845e6115a954a0f64cfe056283260a7ec` | Ya (diperiksa visual) |
| [admin-kegiatan.webp](../../ops/img/admin-kegiatan.webp) | `[CONTOH]` lokal (`DemoContentSeeder`) | 80.36 | `d4f1e9a0fbad247e18b119852d76731e1f30a076d78a61b1d56594d233ff60da` | Ya (diperiksa visual) |
| [admin-pengumuman.webp](../../ops/img/admin-pengumuman.webp) | `[CONTOH]` lokal (`DemoContentSeeder`) | 46.84 | `0233af838e1ce92033e1cef2f4d599aff385a37f083c50c1b9bdc211dfc837ea` | Ya (diperiksa visual) |
| [admin-pemilu.webp](../../ops/img/admin-pemilu.webp) | `[CONTOH]` lokal (daftar sesi, tanpa placeholder NPM) | 39.65 | `843b6b5b9a94f566893ce1aecb15cb15b478bf8c1a4fb85308ecd253f1b3947d` | Ya (diperiksa visual) |

### 2. Hasil Eksekusi Lokal `parallel-vote-test.mjs` Terhadap SQLite (A.5)

Dijalankan terhadap basis data SQLite terisolasi dan server lokal `php -S 127.0.0.1:8097` dengan 1 token acak 64 karakter dan `--concurrency=8` (8 sesi terpisah, batas laju rute `throttle:10,1`):

```text
SETUP: election_id=2 candidate_id=3 votes_before=0
{
  "baseUrl": "http://127.0.0.1:8097",
  "mode": "independent-sessions",
  "concurrency": 8,
  "candidateId": "3",
  "totalMs": 949,
  "counts": {
    "accepted": 1,
    "rejected_redirect": 7,
    "rate_limited": 0,
    "csrf_mismatch": 0,
    "server_error": 0,
    "network_error": 0,
    "other": 0
  },
  "passCriterionHttp": true,
  "responses": [
    { "workerId": 1, "status": 302, "location": "http://127.0.0.1:8097/pemilu/receipt", "outcome": "accepted", "durationMs": 373 },
    { "workerId": 2, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 590 },
    { "workerId": 3, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 656 },
    { "workerId": 4, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 713 },
    { "workerId": 5, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 767 },
    { "workerId": 6, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 824 },
    { "workerId": 7, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 879 },
    { "workerId": 8, "status": 302, "location": "http://127.0.0.1:8097/pemilu", "outcome": "rejected_redirect", "durationMs": 939 }
  ]
}
SCRIPT_EXIT=0
---DB_STATE_AFTER---
{
    "election_id": 2,
    "votes_after": 1,
    "voter_has_voted": true,
    "voter_voted_at": "2026-12-09T18:23:00+07:00",
    "token_used_at": "2026-12-09T18:23:00+07:00"
}
```

**Catatan jujur:** Interval respons (~60 ms berurutan) menunjukkan `php -S` pada Windows memproses soket secara berurutan dan SQLite mengabaikan klausa `SELECT ... FOR UPDATE` (`lockForUpdate()`). Pengujian ini memverifikasi skrip, sesi/CSRF, dan penolakan pakai-ulang token di lokal, tetapi **bukan bukti konkurensi MySQL/MariaDB InnoDB**. Status produksi MySQL: **`UNVERIFIED`** hingga diuji pada staging MySQL/MariaDB + PHP-FPM/Apache.

### 3. Dry Run Repositori Bersih di Luar Repositori (A.7)

Dieksekusi dari `git archive HEAD` (`88aa540`) ke folder sementara di luar repositori, lalu menghapus `docs/redesign/evidence/**` kecuali `MANIFEST.md`:

```text
ARCHIVE_HEAD=88aa540
CLEAN_TREE_BEFORE_INSTALL: files=479 bytes=20065457 MB=19.14

---PII SCAN ON CLEAN TREE (nilai referensi dari 3 PDF sumber diekstrak di memori saja)---
PDF_SOURCES_SCANNED: 3
PDF_REF_COUNTS_IN_MEMORY: npm_tokens=68 nip_tokens=1 phone_tokens=40
CLEAN_TREE_TEXT_FILES_SCANNED: 242
PDF_REF_MATCH_COUNTS: npm=0 nip=0 phone=0
REGEX_MATCH_FILE_COUNTS: npm=4 nip=2 phone=0
  REGEX_NPM_FILE: docs/redesign/reports/R5-report.md (count=4)       # kutipan fixture sintetis uji pemilu
  REGEX_NPM_FILE: resources/views/admin/pemilu/show.blade.php (count=1) # placeholder contoh form DPT
  REGEX_NPM_FILE: tests/Feature/AdminElectionWorkflowTest.php (count=2) # fixture sintetis uji pemilu
  REGEX_NPM_FILE: tests/Feature/EVotingSecurityTest.php (count=6)       # fixture sintetis uji pemilu
  REGEX_NIP_FILE: docs/redesign/reports/R5-report.md (count=2)       # kutipan fixture sintetis uji pemilu
  REGEX_NIP_FILE: tests/Feature/EVotingSecurityTest.php (count=2)       # fixture sintetis uji pemilu
CHANGEME_MATCH_FILE_COUNT: 4
  CHANGEME_FILE: docs/redesign/ROADMAP_REKOMENDASI.md (count=2)      # catatan sandi lama hangus
  CHANGEME_FILE: docs/redesign/reports/R0-report.md (count=1)        # laporan audit awal
  CHANGEME_FILE: docs/redesign/reports/R1-report.md (count=3)        # laporan penghapusan sandi lama
  CHANGEME_FILE: tests/Feature/DatabaseSeederSecurityTest.php (count=1) # tes penolakan sandi lama
NPM_FILENAME_COUNT: 0

---BUILD & TEST DI POHON BERSIH---
COMPOSER_INSTALL_EXIT=0 (112 installs)
NPM_CI_EXIT=0
NPM_BUILD_EXIT=0 (app-uxRP4dK-.css 51.18 kB, app-Gqxacy8X.js 6.62 kB, 3 .woff2, 310ms)
ARTISAN_TEST_EXIT=2 (Tests: 3 failed, 75 passed, 3891 assertions, 68.63s)

---CLEAN REPO GIT INIT + SINGLE COMMIT---
[main (root-commit) d852004] chore: initial clean snapshot for organization repository
 479 files changed, 36397 insertions(+)
count: 543
size: 17.50 MiB
in-pack: 0
packs: 0
size-pack: 0 bytes
prune-packable: 0
garbage: 0
size-garbage: 0 bytes
TEMP_CLEANED: exists=False
```

**Analisis jujur 3 kegagalan `php artisan test` di pohon bersih hasil `git archive` (tanpa mengubah kode/tes pada V7):**
1. **`ContentHygieneV0Test > tracked documentation uses relative links without file uri scheme`:** berkas `docs/redesign/CHANGELOG.md` hilang dari hasil `git archive` karena [.gitattributes](../../../.gitattributes) baris 9–10 berisi `/.github export-ignore` dan `CHANGELOG.md export-ignore` (bawaan kerangka Laravel). Akibat yang sama juga **menghilangkan seluruh direktori `.github/`** (CI, Dependabot, CODEOWNERS, templat PR/Issue) dari keluaran `git archive`.
2. **`ContentHygieneV0Test > all tracked markdown relative links resolve to existing files`:** `58` tautan putus — `2` karena `export-ignore` (`README.md -> docs/redesign/CHANGELOG.md` dan `docs/ARCHITECTURE.md -> ../.github/workflows/ci.yml`) serta `56` tautan dari laporan historis `docs/redesign/reports/{R3.1,R4,R5,V0,V4,V5,V6}-report.md` yang menunjuk ke `../evidence/**` yang sengaja dihapus pada dry run.
3. **`OfficialDataSeederTest > rendered public routes never expose npm nip phone or rab patterns`:** *false positive* pada nama bundel CSS acak yang dihasilkan Vite di pohon bersih (`app-uxRP4dK-.css`), karena substring `RP4` pada hash berkas cocok dengan regex tidak peka huruf besar `/Rp\s?\d/i` (tanpa batas kata `\b`) di `OfficialDataSeederTest.php:189`.

### 4. QA Penuh di Repositori Utama (A.9)

```text
> php vendor/bin/pint --test
{"tool":"pint","result":"passed"}  (EXIT=0)

> php artisan test
Tests:    78 passed (3985 assertions)
Duration: 7.12s  (EXIT=0)

> npm run build
public/build/manifest.json                                                 1.18 kB │ gzip:  0.33 kB
public/build/assets/instrument-sans-latin-wght-normal-BbzFLZTg.woff2      30.09 kB
public/build/assets/bricolage-grotesque-latin-wght-normal-DLoelf7F.woff2  41.34 kB
public/build/assets/fraunces-latin-wght-italic-Py8at3oI.woff2             45.66 kB
public/build/assets/app-CG1wUgzK.css                                      52.68 kB │ gzip: 10.27 kB
public/build/assets/app-Gqxacy8X.js                                        6.62 kB │ gzip:  1.86 kB
✓ built in 490ms  (EXIT=0)

> composer audit --locked --no-interaction
No security vulnerability advisories found.  (EXIT=0)

> npm audit --omit=dev
found 0 vulnerabilities  (EXIT=0)

> git diff --stat c77925d -- database/migrations app/Http/Controllers/ElectionController.php app/Http/Controllers/Admin/ElectionController.php app/Services/VoterIdentifier.php app/Models/Vote.php app/Models/EligibleVoter.php app/Models/VoterToken.php app/Models/Election.php app/Models/ElectionCandidate.php tests/Feature/EVotingSecurityTest.php tests/Feature/AdminElectionWorkflowTest.php
(kosong — 0 baris berubah)

> git diff --name-only b88ce11 -- database/migrations composer.json composer.lock package.json package-lock.json
(kosong — 0 migrasi baru, 0 dependensi baru)

> git diff --name-only c16f6b6 -- app bootstrap config database public resources routes tests composer.json composer.lock package.json package-lock.json
(kosong — 0 perubahan kode, tampilan, skema, maupun dependensi di V7)

> git log --all --oneline -- docs/redesign/source docs/redesign/reference docs/redesign/legacy/raw docs/redesign/legacy/intake docs/redesign/legacy/review-sheets
(kosong — 0 commit melacak folder sensitif)

> Test-Path LICENSE; Test-Path LICENSE.md
False
False
```

Pemindaian PII penuh repositori utama (nilai referensi dari 3 PDF sumber di memori saja: `68` NPM, `1` NIP, `40` telepon):

```text
TRACKED_TEXT_FILES_SCANNED: 290
TRACKED_PDF_REF_HITS: npm=0 nip=0 phone=0
TRACKED_REGEX_HITS: npm=4 nip=2 phone=14
  - npm (4) & nip (2): seluruhnya fixture sintetis e-voting (show.blade.php, AdminElectionWorkflowTest, EVotingSecurityTest, R5-report.md); 0 data pribadi nyata.
  - phone (14): 13 angka float/base64 pada JSON audit Lighthouse di docs/redesign/evidence/ + 1 konstanta matriks OKLab (0.0894841775) di contrast-audit.mjs; 0 nomor telepon nyata.
V7_FILE_URI_HITS: 0
V7_LOCAL_WIN_PATH_HITS: 0

HISTORY_COMMITS_SCANNED (b88ce11..HEAD): 21
HISTORY_PDF_REF_HITS: npm=0 nip=0 phone=0
HISTORY_REGEX_HITS: npm=0 nip=0 phone=0

RENDERED_HTML_ROUTES_SCANNED (post legacy:import, 19/19 HTTP 200): 19
RENDERED_HTML_PDF_REF_HITS: npm=0 nip=0 phone=0
RENDERED_HTML_REGEX_HITS: npm=0 nip=0 phone=0
```

Ukuran objek Git repositori utama saat ini (`git count-objects -vH`): `count: 1028`, `size: 73.47 MiB`, `in-pack: 449`, `size-pack: 18.41 MiB`.

---

## LADDER CHECK

Perubahan lokal V7 dibanding `c16f6b6` (sebelum commit laporan ini):

```text
 .github/CODEOWNERS                       |  14 ++
 .github/ISSUE_TEMPLATE/bug_report.md     |  37 +++++
 .github/ISSUE_TEMPLATE/change_request.md |  25 ++++
 .github/dependabot.yml                   |  19 +++
 .github/pull_request_template.md         |  34 +++++
 CONTRIBUTING.md                          |  26 ++++
 README.md                                |  11 +-
 SECURITY.md                              |  37 +++++
 docs/ARCHITECTURE.md                     | 243 +++++++++++++++++++++++++++++++
 docs/HANDOVER.md                         |  16 ++
 docs/PROJECT_STATUS.md                   |  44 ++++++
 docs/ops/BACKUP_PEMULIHAN_INSIDEN.md     |  43 ++++++
 docs/ops/PANDUAN_ADMIN.md                | 169 +++++++++++++++++++++
 docs/ops/PEMILU_RUNBOOK.md               |  93 ++++++++++++
 docs/ops/SOP_KONTEN_DAN_KEAMANAN.md      |  31 ++++
 docs/ops/SURAT_PERMOHONAN_HOSTING.md     |  43 ++++++
 docs/ops/UJI_PENGGUNA.md                 |  32 ++++
 docs/ops/img/admin-dashboard.webp        | Bin 0 -> 37138 bytes
 docs/ops/img/admin-kegiatan.webp         | Bin 0 -> 82284 bytes
 docs/ops/img/admin-pemilu.webp           | Bin 0 -> 40602 bytes
 docs/ops/img/admin-pengumuman.webp       | Bin 0 -> 47964 bytes
 docs/ops/img/admin-periods.webp          | Bin 0 -> 35630 bytes
 docs/ops/img/admin-proker.webp           | Bin 0 -> 74440 bytes
 docs/ops/tools/parallel-vote-test.mjs    | 227 +++++++++++++++++++++++++++++
 docs/redesign/evidence/MANIFEST.md       |   7 +
```

- **Dependensi baru ditambahkan:** `0` (`composer.json`, `composer.lock`, `package.json`, `package-lock.json` tidak disentuh).
- **Migrasi / skema / kode aplikasi / tampilan / tes diubah:** `0`.
- **Alat eksternal:** `parallel-vote-test.mjs` menggunakan `fetch` bawaan Node.js 20+ tanpa paket tambahan.

---

## ACCEPTANCE

| Item V7 | Diverifikasi Oleh | Status |
|---|---|---|
| **Rule C** (7 berkas spesifikasi utuh vs V6) | `Get-FileHash -Algorithm SHA256` (7/7 cocok identik) | **VERIFIED** |
| **A.1** Penempatan 8 dokumen & tautan relatif (`AC-X1`) | `ContentHygieneV0Test` (`3/3 passed`, `0` tautan putus) | **VERIFIED** |
| **A.2** Verifikasi prosedur, peran, kolom, batas, DPT, token, ekspor CSV | Pembacaan kode langsung + pengujian UI live + `0` sisa `[VERIFIKASI AGEN]` | **VERIFIED** |
| **A.3** Maks 6 tangkapan layar WebP `<= 200 KB` di `docs/ops/img/` bebas PII | `6` WebP (`34.79–80.36 KB`), inspeksi visual penuh, tercatat di `MANIFEST.md` | **VERIFIED** |
| **A.4** `docs/ARCHITECTURE.md` dari fakta kode + Mermaid, nol rahasia | Verifikasi rute (`74`), migrasi (`12`), 21 komponen, CI, nol `.env` | **VERIFIED** |
| **A.5** Prosedur + `docs/ops/tools/parallel-vote-test.mjs` (uji lokal SQLite) | Uji lokal SQLite `accepted=1 / rejected=7 / votes +1`; **MySQL produksi belum teruji** | **PARTIAL** *(MySQL produksi: `UNVERIFIED`)* |
| **A.6** Templat repo komunitas (`SECURITY.md`, `.github/*`) & audit `ci.yml`, tanpa `LICENSE` | Seluruh berkas terpasang, `ci.yml` bebas rahasia, `LICENSE` tidak ada | **VERIFIED** |
| **A.7** Dry run repo bersih di luar repo (`git archive` + hapus `evidence/**` + build/test/PII) | Ukuran `19,14 MB` / `17,50 MiB`, `0` PII PDF, build lulus; `php artisan test` `75/78` (3 temuan migrasi tercatat) | **PARTIAL** |
| **A.8** Pembaruan indeks `README.md` & `docs/HANDOVER.md` | Diverifikasi lewat `ContentHygieneV0Test` (`AC-X1`) | **VERIFIED** |
| **A.9** QA penuh (`pint`, `test`, `build`, `audit`, PII, diff e-voting, nol migrasi/deps, log sensitif) | Seluruh perintah lulus `exit 0` di repo utama (`78 passed / 3985 assertions`) | **VERIFIED** |
| **B** Batas V7 (nol kode/tampilan/skema/deps/PII/push) | `git diff --name-only c16f6b6` pada kode/skema/deps kosong; tidak ada `git push` | **VERIFIED** |

---

## NOT VERIFIED

1. **`UNVERIFIED: Penguncian paralel e-voting (lockForUpdate InnoDB) di MySQL/MariaDB produksi`** — SQLite lokal mengabaikan `SELECT ... FOR UPDATE` dan `php -S` di Windows memproses soket secara berurutan; wajib diulang di server staging MySQL/MariaDB menggunakan `docs/ops/tools/parallel-vote-test.mjs` sebelum pemilu nyata.
2. **`UNVERIFIED: Kelulusan php artisan test 100% di repositori bersih pasca pemangkasan docs/redesign/evidence/**`** — pada dry run `git archive HEAD`, `3/78` tes gagal karena aturan `.gitattributes` (`export-ignore` menghilangkan `.github/` dan `CHANGELOG.md`), tautan laporan historis `docs/redesign/reports/*.md` ke `../evidence/**`, dan *false positive* regex `/Rp\s?\d/i` pada hash berkas CSS Vite (`app-uxRP4dK-.css`).
3. **`UNVERIFIED: Performa LCP <= 2,5 s di staging/produksi nyata (gzip/Brotli + OPcache)`** — belum ada server staging/produksi (Gerbang D9).
4. **`UNVERIFIED: Uji pengguna "5 Mahasiswa"`** — dijalankan bersama mahasiswa setelah portal tersedia di staging/produksi ([UJI_PENGGUNA.md](../../ops/UJI_PENGGUNA.md)).

---

## RISKS / QUESTIONS (Hanya Owner yang Dapat Memutuskan)

1. **Nama Organisasi GitHub HMIF ITATS:** Tentukan slug resmi organisasi GitHub untuk mengganti placeholder `@<org>/maintainers` di [.github/CODEOWNERS](../../../.github/CODEOWNERS) dan menyiapkan repositori baru ber-riwayat bersih.
2. **Hosting & Subdomain (Gerbang D9):** Putuskan pengajuan subdomain `hmif.itats.ac.id` & hosting kampus lewat [SURAT_PERMOHONAN_HOSTING.md](../../ops/SURAT_PERMOHONAN_HOSTING.md) atau penyewaan VPS/hosting MySQL/MariaDB atas nama organisasi.
3. **Nama Dua Maintainer Divisi 6 (*Two-Maintainer Rule*):** Tetapkan dua pengurus aktif penanggung jawab utama & cadangan untuk diisi di salinan internal [HANDOVER.md](../../HANDOVER.md) (di luar Git) dan tim `@<org>/maintainers`.
4. **Keputusan Lisensi / Hak Cipta (`LICENSE`):** Tentukan apakah repositori organisasi akan memakai lisensi terbuka (mis. MIT) atau *All Rights Reserved* / hak cipta internal HMIF ITATS sebelum rilis publik.
5. **Tindak Lanjut 3 Temuan Dry Run Repo Bersih Sebelum Migrasi Org Repo:**
   - Karena `.gitattributes` bawaan Laravel memiliki `/.github export-ignore` dan `CHANGELOG.md export-ignore`, saat membuat snapshot repositori organisasi baru sebaiknya gunakan `git checkout-index -a -f --prefix=<tujuan>/` (atau hapus dua baris `export-ignore` di `.gitattributes` pada PR kecil terpisah) agar `.github/` dan `docs/redesign/CHANGELOG.md` tidak terbuang.
   - Putuskan apakah di repo organisasi baru folder `docs/redesign/reports/` ikut dipindahkan ke arsip luar-repo bersamaan dengan `docs/redesign/evidence/**` (atau `ContentHygieneV0Test` dikecualikan untuk tautan `evidence/`) agar CI hijau setelah pemangkasan bukti.
   - Pada PR kode kecil pasca-V7, pertimbangkan memperbaiki regex `OfficialDataSeederTest.php` dari `/Rp\s?\d/i` menjadi `/\bRp\s?\d/i` agar hash aset acak Vite (seperti `uxRP4dK-`) tidak memicu kegagalan tes acak di CI.
6. **Daftar Tunggu Operasional Minor:** Form `/admin/pengumuman` saat ini belum mendukung unggah flyer (hanya teks), dan form `/admin/users` memvalidasi kata sandi `min:10` karakter (SOP mewajibkan `>= 12`). Keduanya telah didokumentasikan akurat di [PANDUAN_ADMIN.md](../../ops/PANDUAN_ADMIN.md) dan [SOP_KONTEN_DAN_KEAMANAN.md](../../ops/SOP_KONTEN_DAN_KEAMANAN.md) tanpa mengubah kode pada V7.
