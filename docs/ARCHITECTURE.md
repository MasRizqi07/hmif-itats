# Arsitektur Teknis Portal HMIF ITATS

Dokumen ini memetakan arsitektur aplikasi **Portal HMIF ITATS** berdasarkan kode aktual di repositori (rute, skema basis data, seeder, perintah Artisan, sistem desain, alur e-voting, serta pengujian dan CI). Dokumen ini tidak memuat rahasia maupun nilai `.env`.

---

## 1. Ringkasan Tumpukan & Struktur Modul

| Lapisan | Teknologi & Berkas Utama |
|---|---|
| **Backend & Framework** | PHP `>= 8.2`, Laravel `12.x` (`composer.json`), SSR Blade penuh tanpa SPA/framework JS |
| **Frontend & Aset** | Tailwind CSS `v4` (`@tailwindcss/vite`), Vite `^7`, font lokal `@fontsource-variable` (`Bricolage Grotesque`, `Instrument Sans`, `Fraunces`), dan 1 skrip vanilla ([resources/js/app.js](../resources/js/app.js)) |
| **Basis Data** | Produksi wajib **MySQL/MariaDB (InnoDB)** (mendukung `SELECT ... FOR UPDATE`); pengujian lokal/CI memakai SQLite |
| **Middleware & Routing** | [routes/web.php](../routes/web.php) (`75` rute di `local`, `74` di `production`), alias middleware `role` → [EnsureUserHasRole.php](../app/Http/Middleware/EnsureUserHasRole.php) di [bootstrap/app.php](../bootstrap/app.php), rute kesehatan `/up` |
| **Layanan Domain (`app/Services/`)** | [VoterIdentifier.php](../app/Services/VoterIdentifier.php) (normalisasi, HMAC-SHA256 via `APP_KEY`, masking), [MediaService.php](../app/Services/MediaService.php) (kompresi GD JPEG progresif kualitas 82 ke disk `public`), [AuditLogger.php](../app/Services/AuditLogger.php) (pencatatan mutasi admin ke `activity_logs`) |
| **View Composer Global** | [AppServiceProvider.php](../app/Providers/AppServiceProvider.php) membagikan `$orgSettings`, `$activePeriod`, dan `$openElection` sekali per request (di-cache pada `request()->attributes`) ke `layouts.*`, `partials.*`, `components.*`, dan `pages.*` |
| **Konfigurasi Katalog** | [config/merchandise.php](../config/merchandise.php) dievaluasi menurut tanggal zona `Asia/Jakarta` di [MerchandiseController.php](../app/Http/Controllers/MerchandiseController.php) |

### Gambaran Aliran Permintaan

```mermaid
flowchart LR
    Browser["Pengguna / Pengurus (Browser)"] --> WebServer["Web Server (HTTPS, gzip/Brotli, Security Headers)"]
    WebServer --> Laravel["Laravel 12 Router (routes/web.php)"]
    Laravel --> PublicCtrl["Public Controllers (Home, Division, WorkProgram, Activity, Announcement, Merchandise, Contact, Sitemap)"]
    Laravel --> ElectionCtrl["ElectionController (/pemilu/*)"]
    Laravel --> AuthMW["Middleware auth + EnsureUserHasRole"]
    AuthMW --> AdminCtrl["Admin Controllers (/admin/*)"]
    PublicCtrl --> DB[("MySQL/MariaDB (InnoDB)")]
    ElectionCtrl --> DB
    ElectionCtrl --> Mail["VoteTokenMail (Sinkron SMTP)"]
    AdminCtrl --> DB
    AdminCtrl --> Media["MediaService (storage/app/public)"]
    AdminCtrl --> Audit["AuditLogger (activity_logs)"]
```

---

## 2. Peta Rute Publik dan Admin

Diambil dari [routes/web.php](../routes/web.php) dan terverifikasi lewat `php artisan route:list --except-vendor`.

### 2.1 Rute Publik & SEO

| Metode | URI | Nama Rute | Pengendali / Keterangan |
|---|---|---|---|
| `GET` | `/` | `home` | `HomeController@index` — Beranda, statistik dinamis, kartu `resolveNowCard()`, ticker, divisi, pita `"Gabung HMIF"` / Instagram |
| `ANY` | `/home` | — | Redirect `301` → `/` |
| `GET` | `/_styleguide` | `styleguide` | Hanya terdaftar pada `APP_ENV=local`; otomatis `404` di `production` |
| `GET` | `/about` | `about` | `HomeController@about` — Profil kabinet, pilar, Visi & Misi Prodi, galeri MUSHIM/Sertijab |
| `GET` | `/struktur` | `struktur` | `HomeController@struktur` — Mendukung `?periode=<nama>` untuk arsip periode |
| `GET` | `/divisi` | `divisi.index` | `DivisionController@index` — Mendukung `?periode=<nama>` |
| `GET` | `/divisi/{slug}` | `divisi.show` | `DivisionController@show` — Mendukung `?periode=<nama>` dengan fallback periode terbaru |
| `GET` | `/proker` | `proker.index` | `WorkProgramController@index` — Mendukung `?periode=`, `?divisi=`, `?status=` |
| `ANY` | `/program` | — | Redirect `301` → `/proker` |
| `GET` | `/kegiatan` | `kegiatan.index` | `ActivityController@index` — Mendukung `?periode=`, `?kategori=`, `?q=` (paginasi 9) |
| `GET` | `/kegiatan/{slug}` | `kegiatan.show` | `ActivityController@show` — Detail kegiatan terbit + 3 kegiatan terkait |
| `GET` | `/pengumuman` | `pengumuman.index` | `AnnouncementController@index` — Mendukung `?kategori=` (paginasi 10, tersemat di atas) |
| `GET` | `/pengumuman/{slug}` | `pengumuman.show` | `AnnouncementController@show` — Detail pengumuman terbit + 4 lainnya |
| `GET` | `/merchandise` | `merchandise` | `MerchandiseController@index` — Katalog sadar tanggal `po_start`/`po_end`; `404` bila `items` kosong |
| `GET` | `/kontak` | `kontak` | `ContactController@index` |
| `POST` | `/kontak` | `kontak.store` | `ContactController@store` — `throttle:5,1` + honeypot tersembunyi `website` |
| `GET` | `/sitemap.xml` | `sitemap` | `SitemapController@__invoke` — XML dinamis seluruh rute publik, divisi, kegiatan, pengumuman |
| `GET` | `/robots.txt` | `robots` | `SitemapController@robots` — Melarang indeks `/admin`, `/login`, `/pemilu/ballot`, `/pemilu/receipt` |

### 2.2 Rute E-Voting Publik & Autentikasi

| Metode | URI | Nama Rute | Pengendali & Batas Laju |
|---|---|---|---|
| `GET` | `/pemilu` | `pemilu.index` | `ElectionController@index` — Menampilkan pemilu terbuka atau arsip pemilu tertutup terakhir |
| `POST` | `/pemilu/request-token` | `pemilu.request-token` | `ElectionController@requestToken` (`throttle:6,1`) |
| `GET` | `/pemilu/ballot/{token}` | `pemilu.ballot` | `ElectionController@showBallot` |
| `POST` | `/pemilu/ballot/{token}` | `pemilu.cast` | `ElectionController@castVote` (`throttle:10,1`) |
| `GET` | `/pemilu/receipt` | `pemilu.receipt` | `ElectionController@receipt` |
| `GET` | `/login` | `login` | `Auth\LoginController@show` |
| `ANY` | `/login-guest` | — | Redirect `301` → `/login` |
| `POST` | `/login` | `login.attempt` | `Auth\LoginController@authenticate` (`throttle:6,1`, mewajibkan `is_active = true`) |
| `POST` | `/logout` | `logout` | `Auth\LoginController@destroy` |

### 2.3 Rute Panel Admin (`/admin/*`) & RBAC

Seluruh grup `/admin` dilindungi `middleware(['auth', 'role'])`. Izin lanjutan dikelompokkan sebagai berikut:

| Kelompok Middleware | Rute Admin | Aksi yang Tersedia |
|---|---|---|
| `auth`, `role` (semua peran aktif) | `GET /admin` | Ringkasan statistik & 12 audit log terbaru (`DashboardController`) |
| `role:super_admin,admin_sekretariat` | `/admin/periods*`, `/admin/divisions*`, `/admin/members*`, `/admin/proker*` | CRUD (`index`, `store`, `edit`, `update`, `destroy`; khusus `periods` memakai `activate` tanpa `destroy`) |
| `role:super_admin,admin_sekretariat,admin_kominfo` | `/admin/kegiatan*`, `/admin/pengumuman*`, `/admin/pesan*` | CRUD kegiatan & pengumuman; daftar, `read`, dan `destroy` pesan kontak |
| `role:super_admin,panitia_pemilu` | `/admin/pemilu*` | Daftar, buat draft, detail, ubah status (`PATCH /status`), tambah kandidat (`POST /candidates`), impor DPT CSV (`POST /voters-import`), ekspor CSV audit (`GET /export`) |
| `role:super_admin` | `/admin/users*`, `/admin/settings` | Buat akun, ubah role (`PATCH /role`), ubah kata sandi min 12 karakter (`PATCH /password`), aktif/nonaktifkan (`PATCH /toggle`), sunting pengaturan portal (`GET`/`PUT /settings`) |

---

## 3. Skema Basis Data & Relasi

Terdapat `12` berkas migrasi di `database/migrations/` yang membentuk `7` tabel sistem Laravel (`users` [ditambah `role` & `is_active`], `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) dan `14` tabel domain HMIF:

| Tabel Domain | Kunci Asing & Indeks Unik Utama | Catatan Privasi / Desain |
|---|---|---|
| `periods` | `name` unik (`32`) | Hanya satu baris `is_active = true`; `mission` disimpan sebagai JSON |
| `divisions` | `period_id` → `periods` (cascade); unik `(period_id, slug)` & `(period_id, code)` | Urutan tampil diatur via `sort_order` |
| `board_members` | `period_id` (cascade), `division_id` nullable (nullOnDelete) | **Tidak memiliki kolom NPM/NIP/telepon.** `division_id = NULL` + `is_core = true` adalah BPH Inti; `division_id = NULL` + `is_core = false` adalah Pelindung/Penasihat/Pembina |
| `work_programs` | `period_id`, `division_id` (cascade); unik `(period_id, slug)` | Status: `planned`, `in_progress`, `completed` |
| `activities` | `period_id` (cascade), `work_program_id` nullable (nullOnDelete); `slug` unik | Validasi tanggal `2020-01-01` s.d. `2035-12-31` |
| `announcements` | `period_id` nullable (nullOnDelete); `slug` unik | `attachment_path` untuk flyer unggahan panel admin (`MediaService`, disk `public`) maupun arsip `legacy:import`; `published_at` mendukung penjadwalan terbit |
| `contact_messages` | — | Menyimpan pesan dari `/kontak` (`status`: `unread`/`read`) |
| `organization_settings` | `key` unik (`80`) | Key-value ter-cache (`OrganizationSetting::allCached()`); menyimpan teks portal, tagline divisi, jadwal proker, Visi/Misi Prodi, dan penanda `legacy_import_reboot_completed_at` |
| `activity_logs` | `user_id` → `users` nullable (nullOnDelete) | Jejak audit mutasi admin (login, logout, CRUD, status pemilu, ekspor audit) |
| `elections` | `period_id` (cascade); `slug` unik | Status: `draft`, `open`, `closed` |
| `election_candidates` | `election_id` (cascade); unik `(election_id, candidate_number)` | Paslon pemilu |
| `eligible_voters` | `election_id` (cascade); unik `(election_id, identifier_hash)` & `(election_id, email)` | Menyimpan `identifier_hash` (HMAC-SHA256) dan `identifier_masked`; tidak pernah menyimpan NPM/NIDN mentah |
| `voter_tokens` | `election_id`, `eligible_voter_id` (cascade); `token_hash` unik | Hash SHA-256 token 64 karakter, `expires_at` (+20 menit), `used_at` |
| `votes` | `election_id`, `candidate_id` (cascade); `receipt_hash` unik | **Tabel suara anonim:** sengaja tidak memiliki kolom `eligible_voter_id`, `user_id`, `email`, `npm`, maupun `ip_address` |

### Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    USERS ||--o{ ACTIVITY_LOGS : "records"
    PERIODS ||--o{ DIVISIONS : "has"
    PERIODS ||--o{ BOARD_MEMBERS : "has"
    PERIODS ||--o{ WORK_PROGRAMS : "has"
    PERIODS ||--o{ ACTIVITIES : "has"
    PERIODS ||--o{ ANNOUNCEMENTS : "has"
    PERIODS ||--o{ ELECTIONS : "has"
    DIVISIONS ||--o{ BOARD_MEMBERS : "contains"
    DIVISIONS ||--o{ WORK_PROGRAMS : "owns"
    WORK_PROGRAMS ||--o{ ACTIVITIES : "links"
    ELECTIONS ||--o{ ELECTION_CANDIDATES : "has"
    ELECTIONS ||--o{ ELIGIBLE_VOTERS : "registers"
    ELECTIONS ||--o{ VOTER_TOKENS : "issues"
    ELECTIONS ||--o{ VOTES : "collects"
    ELIGIBLE_VOTERS ||--o{ VOTER_TOKENS : "receives"
    ELECTION_CANDIDATES ||--o{ VOTES : "receives"
```

---

## 4. Seeder & Perintah Artisan

1. **`DatabaseSeeder` ([DatabaseSeeder.php](../database/seeders/DatabaseSeeder.php)):**
   - Membaca `ADMIN_SEED_EMAIL` dan `ADMIN_SEED_PASSWORD` dari lingkungan eksekusi.
   - Menolak kata sandi bawaan lama (dibandingkan lewat hash SHA-256) dan menolak kata sandi `< 12` karakter di semua environment.
   - Pada `APP_ENV=production`, membatalkan eksekusi (`RuntimeException`) bila `ADMIN_SEED_EMAIL` atau `ADMIN_SEED_PASSWORD` kosong. Jika akun `super_admin` sudah ada, kredensial yang ada dipertahankan tanpa ditimpa.
   - Di luar `production`, bila `ADMIN_SEED_PASSWORD` kosong, menghasilkan kata sandi acak 24 karakter sekali pakai dan menampilkannya ke konsol saja.
   - Selalu memanggil `OfficialDataSeeder`; **hanya** memanggil `DemoContentSeeder` ketika `! app()->environment('production')`.
2. **`OfficialDataSeeder` ([OfficialDataSeeder.php](../database/seeders/OfficialDataSeeder.php)) — *Bootstrap-Sekali*:**
   - Berhenti segera (`return`) apabila `Period::query()->exists()` bernilai benar, sehingga eksekusi ulang tidak pernah menimpa suntingan ataupun penghapusan oleh admin.
   - Mengisi konfigurasi awal `organization_settings` serta periode aktif **Kabinet Asakusa `2026/2027`**: `4` divisi (`PSDM`, `LITBANG`, `HUMAS`, `DANUS`), `39` baris `board_members` (`5` Pelindung/Penasihat/Pembina, `4` BPH Inti, `30` pengurus divisi), dan `12` program kerja berstatus awal `planned`.
3. **`DemoContentSeeder` ([DemoContentSeeder.php](../database/seeders/DemoContentSeeder.php)) — Non-Produksi:**
   - Berhenti segera bila `app()->environment('production')`. Menambahkan `5` kegiatan bertanda `[CONTOH]`, `3` pengumuman `[CONTOH]`, dan `1` simulasi pemilu tertutup `[CONTOH]` dengan dua kandidat contoh.
4. **`php artisan legacy:import {--dry-run}` ([LegacyImportCommand.php](../app/Console/Commands/LegacyImportCommand.php)):**
   - Mengimpor paket kurasi bebas PII dari `database/data/legacy/reboot-2025-2026.json` dan `database/data/legacy/prodi-about.json`.
   - Bersifat **idempoten (sekali jalan)**: melewati impor tanpa mengubah basis data bila `organization_settings.legacy_import_reboot_completed_at` sudah ada atau periode `2025/2026` sudah terdaftar.
   - Mengisi periode arsip `2025/2026` (`is_active = false`, tidak mengganggu status aktif Kabinet Asakusa): `6` divisi, `27` pengurus, `10` program kerja (`completed`), `10` kegiatan terbit, `9` pengumuman berflyer, serta pengaturan `prodi_vision`, `prodi_mission`, `about_group_image`, dan `reboot_recap_stats`.

---

## 5. Komponen Blade & Sistem Token Desain

### 5.1 Sistem Token 3 Tingkat

Seluruh warna didefinisikan secara terpusat di [resources/css/tokens.css](../resources/css/tokens.css) dan dipetakan ke utilitas Tailwind CSS v4 melalui `@theme inline` di [resources/css/app.css](../resources/css/app.css):

- **Tingkat 1 (Primitif Daftar Putih `DESIGN_V2`):** monokrom netral (`#0F0F10`, `#1C1C1C`, `#262628`, `#333336`, `#FFFFFF`, `#F6F6F7`, `#ECECEE`, `#B4B4BA`, `#5A5A60`) dan 4 tingkat *Identity Pink* (`#EC50AA`, `#E82C98`, `#D41783`, `#B5126C`). Dijaga otomatis oleh `ThemeTokensV1Test`.
- **Tingkat 2 (Semantik Terang & Gelap):** `--bg`, `--bg-soft`, `--surface`, `--surface-raised`, `--border`, `--border-input`, `--text`, `--text-muted`, `--primary`, `--primary-hover`, `--on-primary`, `--link`, `--accent`, `--focus-ring`, `--band`, `--on-band`, `--band-text`, `--band-muted`, `--border-on-band`, `--plate-bg`, `--plate-text`, `--plate-muted`. Dialihkan via atribut `data-theme="light|dark"` (deteksi sinkron sebelum cat pertama di `layouts/app` mencegah kedipan tema).
- **Tingkat 3 (Komponen & Alias Legacy Admin):** `--nav-bg`, `--card-bg`, `--ticker-bg`, dsb., plus alias `--color-ink-*`, `--color-brand-*`, `--color-cyan-*`, `--color-line` untuk panel admin agar selaras dengan palet identitas tanpa merombak layout admin.

### 5.2 Pustaka Komponen Blade (`resources/views/components/`)

Terdapat `21` komponen Blade anonim:

- **Navigasi & Tata Letak:** `x-navbar`, `x-band-section`, `x-bento-nav`, `x-section-header`, `x-tabs`, `x-ticker`, `x-empty-state`.
- **Kartu & Tampilan Konten:** `x-window-card`, `x-now-card`, `x-portrait-card` (foto WebP atau monogram inisial), `x-member-card`, `x-division-item`, `x-flyer-card`, `x-announcement-row`, `x-product-card`, `x-stat-card`, `x-stat-strip`.
- **Kontrol & Masukan:** `x-button`, `x-form-field`, `x-status-badge`, `x-icon`.
- **Partial Bersama (`resources/views/partials/`):** `responsive-image` (menghasilkan `<picture>` WebP `480w`/`720w`/`960w`/`1400w` dengan fallback JPEG), `footer`, `flash`, `logout-modal`.

---

## 6. Alur E-Voting Tingkat Tinggi

Logika inti berada di [ElectionController.php](../app/Http/Controllers/ElectionController.php), [Admin\ElectionController.php](../app/Http/Controllers/Admin/ElectionController.php), dan [VoterIdentifier.php](../app/Services/VoterIdentifier.php).

```mermaid
sequenceDiagram
    participant Pemilih as Pemilih (Browser)
    participant Web as ElectionController
    participant DB as Database (InnoDB)
    participant SMTP as VoteTokenMail (Sinkron)

    Pemilih->>Web: POST /pemilu/request-token (identifier, email, CSRF)
    Web->>Web: VoterIdentifier::hash(identifier) [HMAC-SHA256]
    Web->>DB: Cek eligible_voters (hash + email, has_voted = false)
    alt Terdaftar & belum memilih
        Web->>DB: Batalkan token lama, simpan SHA-256 token baru (+20 menit)
        Web->>SMTP: Mail::to(email)->send(VoteTokenMail)
    end
    Web-->>Pemilih: Redirect /pemilu (pesan generik anti-enumerasi)

    Pemilih->>Web: GET /pemilu/ballot/{token}
    Web->>DB: Cek voter_tokens (SHA-256, unused, unexpired) & election open
    Web-->>Pemilih: Tampilkan bilik suara + cookie sesi + CSRF _token

    Pemilih->>Web: POST /pemilu/ballot/{token} (candidate_id, CSRF)
    rect rgb(246, 246, 247)
        Note over Web,DB: DB::transaction + lockForUpdate() pada voter_tokens, elections, eligible_voters
        Web->>DB: Validasi ulang token, jadwal pemilu, dan has_voted = false
        Web->>DB: Update voter_tokens.used_at & eligible_voters.has_voted = true
        Web->>DB: Insert votes (election_id, candidate_id, receipt_hash, cast_at) TANPA identitas pemilih
    end
    Web-->>Pemilih: Redirect /pemilu/receipt (flash receipt_hash sekali tampil)
```

*Catatan penting infrastruktur:* Penguncian pesimis `lockForUpdate()` hanya efektif di **MySQL/MariaDB (InnoDB)**. SQLite mengabaikan klausa `FOR UPDATE`, sehingga uji paralel pada staging MySQL/MariaDB wajib dilakukan sebelum pemilu nyata (lihat [PEMILU_RUNBOOK.md](ops/PEMILU_RUNBOOK.md)).

---

## 7. Pengujian Otomatis & Pipeline CI

### 7.1 Suite Pengujian PHPUnit (`tests/`)

Total `20` berkas tes (`19` Feature + `1` Unit, `86` kasus tes):

| Kategori | Berkas Tes |
|---|---|
| **Keamanan, RBAC & Operasional** | `AdminRbacTest`, `DatabaseSeederSecurityTest`, `OperationalReadinessV8Test` (flyer pengumuman `AC-A1`, sandi min 12 karakter `AC-A2`, unggah sampul kegiatan & potret pengurus `AC-A3`), `FinalHandoverV9Test` (hapus foto tanpa mengganti `AC-B5`, menu admin `< 1024 px` `AC-B6`, `<datalist>` kategori & pita Gabung HMIF case-insensitive `AC-B7`) |
| **E-Voting & Alur Panitia** | `EVotingSecurityTest`, `AdminElectionWorkflowTest` |
| **Data Resmi & Arsip Legacy** | `OfficialDataSeederTest`, `LegacyImportV3Test`, `ContentRestorationV4Test` |
| **Desain, Token & Komponen** | `ThemeTokensV1Test`, `ComponentsV2Test`, `StatStripComponentTest`, `StyleguideTest`, `AntiSlopComprehensiveUpgradeTest` |
| **Halaman Publik & Merchandise** | `PublicPortalTest`, `HomeRedesignTest`, `InnerPagesR3Test`, `MerchandiseV6Test` |
| **Kebersihan Konten & Tautan** | `ContentHygieneV0Test` (cek `AC-C9`, bebas URI lokal, dan validasi seluruh tautan relatif Markdown `AC-X1`) |

### 7.2 Alur CI ([.github/workflows/ci.yml](../.github/workflows/ci.yml))

Berjalan otomatis pada setiap `push` dan `pull_request` ke cabang `main` di runner `ubuntu-latest` (PHP `8.4`, Node.js `22`) **tanpa membutuhkan GitHub Secrets**:

1. `composer install --no-interaction --prefer-dist`
2. `composer audit --locked --no-interaction`
3. `npm ci`
4. `npm audit --omit=dev`
5. `./vendor/bin/pint --test`
6. `npm run build`
7. `php artisan test` (dengan `APP_ENV=testing` dan `APP_KEY` uji statis non-rahasia)
