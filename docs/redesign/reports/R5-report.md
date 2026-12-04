```text
PHASE REPORT R5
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

Seluruh dokumentasi serah terima, verifikasi keamanan riwayat Git, audit mekanisme anti-ganda E-Voting (tanpa mengubah satu baris pun kode maupun tes pemilu), serta verifikasi akhir **Phase R5** telah diselesaikan tanpa menjalankan `git push` atau deploy:

1. **Dokumentasi Serah Terima Lengkap:**
   - [README.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/README.md): Ditambahkan seksi **Design system** (tiga tingkat token, penambahan komponen Blade, cara mengganti aksen warna antar-kabinet via token, `/_styleguide` lokal, dan perintah validasi).
   - [CHANGELOG.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/CHANGELOG.md): Ringkasan perubahan R0->R5, daftar cakupan di luar PRD §6, dan celah terbuka pasca-R5.
   - [DEPLOYMENT.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/DEPLOYMENT.md): Langkah build/deploy yang persis teruji pada *dry run* R4 (`composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `migrate`, `db:seed`, `storage:link`, 4 perintah cache Artisan), kunci `.env` tanpa rahasia nyata, header keamanan web server Nginx & Apache [public/.htaccess](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/public/.htaccess) (tanpa middleware PHP tambahan; `Strict-Transport-Security` hanya untuk HTTPS), verifikasi pasca-deploy, serta prosedur rollback.
   - [HANDOVER.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/HANDOVER.md): Template inventaris pemilik akses (tanpa rahasia), aturan pengelola kata sandi tim, aturan dua pengelola (*two-maintainer rule*), rotasi kredensial saat pergantian kabinet, dan checklist go-live Asakusa.
2. **Audit Mekanisme Anti-Double-Vote E-Voting (Read-Only):** Diverifikasi langsung pada [ElectionController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/ElectionController.php#L155-L200) dan [2026_11_28_000009_create_elections_tables.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/database/migrations/2026_11_28_000009_create_elections_tables.php) dengan **catatan kritis SQLite vs MySQL staging** di bawah. Diff seluruh berkas e-voting & migrasi vs `c77925d` tetap **kosong (`0` baris)**.
3. **Verifikasi Akhir Lengkap (R0 Step 2 + G4 PII Scan):** `composer audit` bersih, `npm audit --omit=dev` bersih, `pint --test` lulus, `npm run build` sukses, **`50` pengujian PHPUnit (`752` asersi)** lulus setelah seluruh penyuntingan akhir, `route:list --except-vendor` menampilkan `74` rute bersih, basis data sementara `prod-fresh.sqlite` dihapus, serta pemindaian PII G4 (`0` NPM mahasiswa nyata, `0` NIP dosen nyata, `0` nomor WA perorangan, `0` berkas PDF sumber terlacak di Git).

---

## EVIDENCE

### 1. Audit Mekanisme Anti-Ganda E-Voting (Tanpa Modifikasi)

Pada `ElectionController::castVote` ([ElectionController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/ElectionController.php#L155-L200)), pencegahan suara ganda dilaksanakan secara berlapis:
- **Transaksi Atomik & Kunci Pesimistis:** Seluruh proses pembuktian token dan pencatatan suara dibungkus dalam `DB::transaction(...)`:
  1. Mengunci baris `voter_tokens` (`->where('token_hash', $tokenHash)->lockForUpdate()->first()`) lalu memeriksa `$lockedToken->isUsable()` (`used_at === null` dan `expires_at->isFuture()`, [VoterToken.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Models/VoterToken.php#L36-L41)).
  2. Mengunci baris `elections` (`->lockForUpdate()->first()`) dan memastikan `$election->isCurrentlyOpen()`.
  3. Mengunci baris `eligible_voters` (`->lockForUpdate()->first()`) dan memeriksa `! $lockedVoter || $lockedVoter->has_voted`.
  4. Menandai `$lockedToken->update(['used_at' => now()])` dan `$lockedVoter->update(['has_voted' => true, 'voted_at' => now()])` sebelum membuat baris `Vote` anonim (`receipt_hash` unik tanpa kolom `voter_id`/email/NPM/IP).
- **Kendala Indeks Unik Skema ([2026_11_28_000009_create_elections_tables.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/database/migrations/2026_11_28_000009_create_elections_tables.php)):** `eligible_voters` menegakkan keunikan `['election_id', 'identifier_hash']` dan `['election_id', 'email']`; `voter_tokens` menegakkan keunikan `token_hash`; `votes` menegakkan keunikan `receipt_hash`.
- **Peringatan Kritis SQLite vs MySQL Staging:** Mesin SQLite mengabaikan klausa `SELECT ... FOR UPDATE` (`lockForUpdate()` menjadi *no-op* di SQLite dan hanya bergantung pada kunci tingkat berkas), sedangkan rangkaian tes lokal `EVotingSecurityTest` memverifikasi pengiriman beruntun (*sequential*), bukan persaingan serentak. Oleh karena itu, **wajib dilakukan uji kirim paralel (*concurrent requests*) di staging MySQL/MariaDB (InnoDB)** agar mekanisme kunci tingkat baris `lockForUpdate()` terverifikasi nyata sebelum pemungutan suara live dibuka.

### 2. Hasil Verifikasi R0 Step 2 & Kebersihan Riwayat Git (G4)

- `git diff --stat c77925d -- database/migrations app/Http/Controllers/ElectionController.php app/Http/Controllers/Admin/ElectionController.php app/Services/VoterIdentifier.php app/Models/Vote.php app/Models/EligibleVoter.php app/Models/VoterToken.php app/Models/Election.php app/Models/ElectionCandidate.php tests/Feature/EVotingSecurityTest.php tests/Feature/AdminElectionWorkflowTest.php`: **(kosong / `0` perubahan)**.
- `git ls-files docs/redesign/source docs/redesign/reference` & `git log --oneline -n 5 -- docs/redesign/source docs/redesign/reference`: **(kosong)**.
- `composer audit`: `No security vulnerability advisories found.`
- `npm audit --omit=dev`: `found 0 vulnerabilities`
- `php vendor/bin/pint --test`: `{"tool":"pint","result":"passed"}`
- `npm run build`: `app-DpWSzowf.css` (`50.53 kB` / `9.92 kB` gzip), `app-DOn9qLDV.js` (`4.27 kB` / `1.26 kB` gzip), 3 berkas `.woff2`.
- `php artisan test`: **`50 passed (752 assertions)`** (Duration: `16.84s`).
- `php artisan route:list --except-vendor`: `Showing [74] routes`.
- **Pemindaian PII G4 (seluruh berkas terlacak Git & `git log -p c77925d..HEAD`):**
  - NPM format penuh `06.20xx.1.xxxxx`: hanya placeholder contoh `admin/pemilu/show.blade.php:74` (`06.2024.1.07801`) dan fixture tes sintetis (`06.2024.1.07888`, `06.2024.1.07901`, `06.2024.1.00001`); **`0`** NPM mahasiswa nyata.
  - NIP 18 digit: hanya fixture tes sintetis (`198001012010011002`, `198501012015011001`) di tes pemilu; **`0`** NIP dosen nyata.
  - Nomor WA pribadi: **`0`** temuan di seluruh berkas terlacak dan riwayat `c77925d..HEAD`.
  - Nominal RAB jutaan: hanya ringkasan total `Rp 14.150.000` di laporan audit awal [R0-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R0-report.md#L333); **`0`** rincian RAB di seeder maupun halaman publik.

---

## ACCEPTANCE CRITERIA MATRIX (SEMUA 63 KRITERIA `PRD.md`)

| ID | Status | Bukti Utama |
|---|---|---|
| `AC-1.1` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2-report.md) |
| `AC-1.2` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2-report.md) |
| `AC-1.3` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2-report.md) |
| `AC-1.4` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2-report.md) |
| `AC-1.5` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2-report.md) |
| `AC-1.6` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2.1-report.md) |
| `AC-1.7` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [R2.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2.1-report.md) |
| `AC-1.8` | **VERIFIED** | [HomeController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/HomeController.php), [home-1280-dark.webp](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3.1/home-1280-dark.webp) |
| `AC-1.9` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), bukti [R2/](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R2) & [R3.1/](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3.1) |
| `AC-1.10` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [home-360-light.webp](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3.1/home-360-light.webp), [R3.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R3.1-report.md) |
| `AC-1.11` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php), [R3.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R3.1-report.md) |
| `AC-2.1` | **VERIFIED** | [verify-r2-1.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r2-1.mjs), [verify-r3.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r3.mjs), [verify-r3-1.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r3-1.mjs) |
| `AC-2.2` | **VERIFIED** | [verify-r2-1.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r2-1.mjs) (`34` target `>=44px`, `0` pelanggaran) |
| `AC-2.3` | **VERIFIED** | [verify-r4-assets.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-assets.mjs), [R2.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R2.1-report.md) |
| `AC-2.4` | **VERIFIED** | [lighthouse-home-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-home-mobile.json) (`CLS = 0`) |
| `AC-2.5` | **PARTIAL** | [lighthouse-home-mobile.json](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4/lighthouse-home-mobile.json) (Perf `92`, LCP `2.6 s` di PHP CLI lokal; verifikasi final `<=2.5 s` di staging gzip+OPcache — [R4-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R4-report.md)) |
| `AC-3.1` | **VERIFIED** | [R1.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R1.1-report.md), [layouts/app.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/layouts/app.blade.php) |
| `AC-3.2` | **VERIFIED** | [R1.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R1.1-report.md) (`localStorage.theme` bertahan reload) |
| `AC-3.3` | **VERIFIED** | [contrast-audit.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/contrast-audit.mjs), [R1.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R1.1-report.md) |
| `AC-3.4` | **VERIFIED** | [navbar.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/components/navbar.blade.php), [StyleguideTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/StyleguideTest.php) |
| `AC-3.5` | **VERIFIED** | Pemindaian warna diperluas `0` temuan di tampilan publik ([R3.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R3.1-report.md)) |
| `AC-4.1` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [struktur-1280-dark.webp](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3.1/struktur-1280-dark.webp) |
| `AC-4.2` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) (`0` NPM/NIP/WA/RAB publik) |
| `AC-4.3` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-4.4` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-4.5` | **VERIFIED** | [member-card.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/components/member-card.blade.php), [verify-r3.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r3.mjs) |
| `AC-4.6` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php), [struktur-360-light.webp](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3.1/struktur-360-light.webp) |
| `AC-4.7` | **VERIFIED** | [member-card.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/components/member-card.blade.php), [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php), [R3.1-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R3.1-report.md) |
| `AC-5.1` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-5.2` | **VERIFIED** | [pages/kegiatan/index.blade.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/resources/views/pages/kegiatan/index.blade.php), [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-5.3` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-5.4` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-6.1` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-6.2` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-6.3` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-7.1` | **VERIFIED** | [PublicPortalTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/PublicPortalTest.php), [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-7.2` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php), [verify-r4-keyboard.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-keyboard.mjs) |
| `AC-7.3` | **VERIFIED** | [routes/web.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/routes/web.php#L49-L52) (`throttle:5,1`) |
| `AC-8.1` | **VERIFIED** | [EVotingSecurityTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/EVotingSecurityTest.php), [AdminElectionWorkflowTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/AdminElectionWorkflowTest.php) |
| `AC-8.2` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-8.3` | **VERIFIED** | `git diff --stat c77925d` pada seluruh berkas pemilu & migrasi = kosong |
| `AC-9.1` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) (`15` rute unik `<title>` & `meta description`) |
| `AC-9.2` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php), [og-hmif-itats.jpg](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/public/image/og-hmif-itats.jpg) |
| `AC-9.3` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php), [SitemapController.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/app/Http/Controllers/SitemapController.php) |
| `AC-10.1` | **VERIFIED** | [verify-r2-1.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r2-1.mjs), [R4-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R4-report.md) |
| `AC-10.2` | **VERIFIED** | [verify-r4-keyboard.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-keyboard.mjs) (skip link, fokus `3px` di 4 rute) |
| `AC-10.3` | **VERIFIED** | [verify-r4-keyboard.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-keyboard.mjs) (`drawerTabLoopsInside`, `Esc`) |
| `AC-10.4` | **VERIFIED** | [verify-r4-keyboard.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-keyboard.mjs) (ticker `Enter`/`Space`), [verify-r4-assets.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/verify-r4-assets.mjs) |
| `AC-10.5` | **VERIFIED** | 5 JSON mobile Lighthouse [docs/redesign/evidence/R4/](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R4) (`Perf 91–99`, `A11y/BP/SEO 100`) |
| `AC-10.6` | **VERIFIED** | [contrast-audit.mjs](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/tools/contrast-audit.mjs) (`0` pelanggaran di `11` rute, `8` gradien `UNKNOWN` terlist) |
| `AC-11.1` | **VERIFIED** | [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php), [StatStripComponentTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/StatStripComponentTest.php) |
| `AC-11.2` | **VERIFIED** | [PublicPortalTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/PublicPortalTest.php), [HomeRedesignTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/HomeRedesignTest.php) |
| `AC-11.3` | **VERIFIED** | Pemindaian sisa kode R4 = `0`, [PublicPortalTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/PublicPortalTest.php) |
| `AC-12.1` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-12.2` | **VERIFIED** | [InnerPagesR3Test.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/InnerPagesR3Test.php) |
| `AC-12.3` | **VERIFIED** | `0` keranjang/pembayaran, `0` migrasi |
| `AC-13.1` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [R1D-b-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R1D-b-report.md) |
| `AC-13.2` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [R1D-b-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R1D-b-report.md) |
| `AC-13.3` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), pemindaian PII G4 R5 = `0` data nyata |
| `AC-13.4` | **VERIFIED** | `git ls-files` & `git log` atas `docs/redesign/source` serta `reference` = kosong |
| `AC-13.5` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [R1D-b-report.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/redesign/reports/R1D-b-report.md) |
| `AC-13.6` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php), [DatabaseSeederSecurityTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/DatabaseSeederSecurityTest.php) |
| `AC-13.7` | **VERIFIED** | [OfficialDataSeederTest.php](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/tests/Feature/OfficialDataSeederTest.php) (`3` tes bootstrap-once lulus) |

---

## NOT VERIFIED (Menunggu Lingkungan Staging / Konfirmasi Pemilik)

- `AC-2.5` (LCP `<= 2.5 s` pada `/`): Saat ini **PARTIAL** (`2.6 s` di PHP CLI lokal tanpa gzip & OPcache) -> diverifikasi di staging/produksi setelah gzip/Brotli dan OPcache aktif sesuai [DEPLOYMENT.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/DEPLOYMENT.md).
- Uji konkurensi E-Voting (`lockForUpdate()` InnoDB): Belum teruji secara paralel karena lingkungan uji lokal memakai SQLite -> jalankan uji serentak di staging MySQL/MariaDB sebelum membuka pemilihan live.
- Uji kegunaan manual `5` mahasiswa (`PRD §7` -> `docs/redesign/usability-test.md`): Dilakukan oleh Kahim.

---

## DAFTAR PENGHALANG PRA-DEPLOY UNTUK PEMILIK

Seluruh pekerjaan kode dan dokumentasi **R0–R5** telah selesai secara lokal (**tanpa `git push` dan tanpa deploy**). Sebelum menayangkan ke server publik, pemilik perlu menyelesaikan:

1. **Konfirmasi O2 (Keabsahan Sertijab):** Memastikan Sertijab Kabinet Asakusa `2026/2027` sudah sah sebelum daftar 34 pengurus dan 5 pembina ditayangkan publik.
2. **Keputusan PRD D9 (Hosting & Domain):** Menetapkan domain, server/panel hosting, database MySQL/MariaDB, dan sertifikat HTTPS sesuai [DEPLOYMENT.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/DEPLOYMENT.md).
3. **Keputusan O1 (Rotasi Kredensial Preventif):** Memastikan kredensial akun portal live, SSH, database, dan SMTP tidak memakai nilai baseline lama serta tersimpan mengikuti [HANDOVER.md](file:///d:/MY%20CODE/website-hmif-itats/hmif-itats/docs/HANDOVER.md).
4. **Input Opsional PRD D3 & P1/P2:** Memberikan data item merchandise resmi bila ingin membuka `/merchandise`, foto grup kabinet Asakusa (`D4`), serta snapshot periode `2025/2026` bila ingin mengaktifkan tab arsip di `/struktur`.
5. **Pembaruan Status Proker & Deskripsi Divisi (`O3`):** Setelah login admin di staging/produksi, perbarui status program kerja yang sudah berjalan/selesai (seperti *MUSHIM 2026* & *Open Recruitment 2026*), variasikan kalimat pembuka empat divisi, dan terbitkan minimal satu kegiatan/pengumuman resmi.
6. **Peninjauan Lokal Sebelum `git push`:** Tinjau seluruh commit lokal sejak `c77925d` lalu dorong secara eksplisit hanya ketika siap (`git push`).
