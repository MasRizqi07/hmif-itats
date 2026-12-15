# Laporan V8 — Penutup, Kelayakan Operasional, dan Repo Organisasi

> Tanggal: 16 Desember 2026
> Baseline V7: `2641190` (`docs(v7): add V7-report.md and record clean-repo dry run findings`)
> Commit V8 (lokal, belum `git push`): `9b338de`, `66dec16`, `010f5c1`, ditambah commit laporan ini
> Spesifikasi acuan: [PRD_V2_ADDENDUM_2.md](../PRD_V2_ADDENDUM_2.md) > [PRD_V2_ADDENDUM.md](../PRD_V2_ADDENDUM.md) > [PRD_V2.md](../PRD_V2.md) > [PRD.md](../PRD.md)
> Aturan pelaporan: Rule A, B, C dari [ANTIGRAVITY_MASTER_PROMPT_V2.md](../ANTIGRAVITY_MASTER_PROMPT_V2.md) (status ketat: `VERIFIED` / `PARTIAL` / `UNVERIFIED` / `FAILED`)

---

## 0. Rule C — Verifikasi Hash 8 Berkas Spesifikasi

Seluruh delapan berkas spesifikasi dibaca apa adanya dan tidak dimodifikasi sedikit pun. Keluaran mentah `Get-FileHash -Algorithm SHA256` (huruf kecil, jalur direlatifkan ke nama berkas) cocok 100% bit-identik dengan daftar hash pada prompt V8:

```text
5852dae2c2b5eecf8fd707ed1f61c8bddee3a7bd71dbcf1ce73f1bbacca0f252  PRD.md
4561e18cc38fc5eca900678c44ae046cdef662dd3dc56f8148d9c6fcb3d8c7c4  PRD_V2.md
c4d177d88b77a5d0a13893ce09391413dddff3ace27bc541d0baed50449830e0  PRD_V2_ADDENDUM.md
b510b1a6b35dd79ef489c8fa8eddbf714cd8d11a13154569194a665a7806a87c  PRD_V2_ADDENDUM_2.md
85a7f1c9a70599f647b32e00d263405d53fb01dab590aa2d105f0c72a2bc94c6  DESIGN.md
522e3a637ad862d6ee7ed1a1120deaaa4349443f9533b86f69341f6769318216  DESIGN_V2.md
9befcf462e39a9f647079bcab656aa427e90d7c1ee84c1a283b48897b2d637a3  ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
7f4d66399a98b7ef2ab090cff6f3d0d425a01210b6b03ba07919630de3ade14c  ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Status Rule C: **`VERIFIED`** (`8/8` cocok persis tanpa perubahan).

### Ringkasan Keputusan Owner (Bagian A)

| # | Hal | Keputusan diterapkan |
|---|---|---|
| 1 | Penyesuaian tes AC-A5 | Disetujui (`Ya`) — diterapkan + bukti tidak melemah |
| 2 | Unggah flyer pengumuman (AC-A1) & batas sandi 12 karakter (AC-A2), tanpa migrasi | Disetujui (`Ya`) — diterapkan dengan `0` migrasi baru |
| 3 | Nama organisasi GitHub | Kosong — placeholder `@<org>/maintainers`, `<ORG>`, dan `[OWNER: nama organisasi]` dipertahankan |
| 4 | Dua maintainer Divisi 6 | Kosong — placeholder `[OWNER: nama]` dipertahankan |
| 5 | `LICENSE` | Ditunda — berkas `LICENSE` tidak dibuat (`LICENSE_EXISTS: False`) |

---

## 1. AC-A1 — Unggah Flyer Pengumuman (Tanpa Migrasi)

### Perubahan Kode Terbatas
- [AnnouncementController.php](../../../app/Http/Controllers/Admin/AnnouncementController.php):
  - Menginjeksi `App\Services\MediaService` ke `store()`, `update()`, dan `destroy()`.
  - Menambahkan validasi `'flyer' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']` dan `'remove_flyer' => ['nullable', 'boolean']` dengan pesan galat Bahasa Indonesia yang jelas.
  - Menyimpan flyer via `$mediaService->storeImage($request->file('flyer'), 'announcements', 1200)` pada disk `public` ke kolom `attachment_path` yang sudah ada (**tanpa migrasi**).
  - Menghapus berkas lama via `$mediaService->deleteIfManaged(...)` saat flyer diganti, dicentang hapus (`remove_flyer`), atau pengumuman dihapus.
  - Mencatat status flyer pada audit log (`announcement.created`, `announcement.updated`, `announcement.deleted` dengan metadata `flyer: uploaded|replaced|removed|unchanged` dan `had_flyer`).
- [resources/views/admin/pengumuman/index.blade.php](../../../resources/views/admin/pengumuman/index.blade.php) & [edit.blade.php](../../../resources/views/admin/pengumuman/edit.blade.php):
  - Menambahkan `enctype="multipart/form-data"`, input unggah `name="flyer"` (`accept="image/jpeg,image/png,image/webp"`), pesan galat `@error('flyer')`, pratinjau thumbnail pada daftar & halaman edit, serta kotak centang `Hapus flyer saat ini` di halaman edit.
  - Menampilkan catatan privasi persis sesuai spesifikasi: `"Pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar."`
- Rute `/admin/pengumuman*` tetap di bawah middleware `role:super_admin,admin_kominfo` (`panitia_pemilu` mendapat `403`).
- Komponen publik (`x-flyer-card`, `x-announcement-row`, dan `pages/pengumuman/show.blade.php`) otomatis merender flyer unggahan melalui accessor `$announcement->attachment_url` (`/storage/announcements/...`).

### Bukti Pengujian Otomatis (`OperationalReadinessV8Test`)
- `test_ac_a1_kominfo_and_super_admin_can_upload_replace_remove_and_render_announcement_flyer`: memverifikasi unggah oleh `admin_kominfo`, penolakan `403` untuk `panitia_pemilu`, tampilnya gambar `/storage/announcements/...` pada `/`, `/pengumuman`, dan `/pengumuman/{slug}`, audit log, penggantian flyer oleh `super_admin` (berkas lama hilang dari disk), penghapusan flyer via `remove_flyer` (berkas hilang & `attachment_path` menjadi `null`), serta penghapusan berkas saat pengumuman dihapus.
- `test_ac_a1_rejects_invalid_file_types_and_files_over_4mb`: memverifikasi penolakan berkas `.pdf` dan gambar `> 4 MB` (`4100 KB`) dengan validasi `flyer` gagal dan `0` berkas tersimpan.

### Bukti Verifikasi Browser Langsung (Chrome / Playwright, Data `[CONTOH]` + Produksi Segar)
Unggah flyer sintetis `[CONTOH]` (rasio `4:5`, `0` PII) dilakukan langsung lewat formulir `/admin/pengumuman` di browser nyata, lalu diperiksa pada `/`, `/pengumuman`, dan `/pengumuman/contoh-pengumuman-flyer-resmi-v8` untuk dua tema (`light`, `dark`) dan dua lebar (`360 px`, `1280 px`):

```json
{
  "adminListCheck": { "loadedFlyerImgs": 1, "editHref": "http://127.0.0.1:8096/admin/pengumuman/1/edit" },
  "publicChecks": "12/12 kombinasi (/, /pengumuman, /pengumuman/contoh-pengumuman-flyer-resmi-v8 x 360/1280 x light/dark): status=200, overflow=false, brokenImgs=0, loadedUploadedFlyers=1",
  "consoleErrors": [],
  "failedAssets": []
}
```

Delapan tangkapan layar WebP (`<= 250 KB`) diverifikasi visual piksel-demi-piksel dan dicatat pada [MANIFEST.md](../evidence/MANIFEST.md) (beserta pembaruan `docs/ops/img/admin-pengumuman.webp` untuk panduan admin):

| Berkas bukti | Dimensi | Ukuran (KB) | SHA-256 |
|---|---|---:|---|
| [V8/admin-pengumuman-1280-light.webp](../evidence/V8/admin-pengumuman-1280-light.webp) | `1280x960` | `47.52` | `26bf6f6889c908390f920cb00f3a58c8a68157b44b1e4cab12d00584514fd874` |
| [V8/admin-pengumuman-edit-1280-light.webp](../evidence/V8/admin-pengumuman-edit-1280-light.webp) | `1280x1043` | `46.83` | `1704d37e3174559431acb76f17123c566806a97970b287b6e469b3ff60d552d4` |
| [V8/pengumuman-flyer-1280-light.webp](../evidence/V8/pengumuman-flyer-1280-light.webp) | `1280x1424` | `57.17` | `dea1379ffd646859d6ade8f0f843fbd1e2432ab54393a2ad2997451f66556db1` |
| [V8/pengumuman-flyer-1280-dark.webp](../evidence/V8/pengumuman-flyer-1280-dark.webp) | `1280x1424` | `56.71` | `791992561c7730ff8061ebea115086a291081faff92ea168291fa6ce6fd0c6f7` |
| [V8/pengumuman-flyer-360-light.webp](../evidence/V8/pengumuman-flyer-360-light.webp) | `360x2096` | `48.90` | `eccf7260a4d0dadbb22aef53be14f707cdf665bcc1ab29d6071ae1be057a347c` |
| [V8/pengumuman-flyer-360-dark.webp](../evidence/V8/pengumuman-flyer-360-dark.webp) | `360x2096` | `48.64` | `11f64b074216d3149a811d9d0ad85d9f42ae77518b929b32df4c671ec4e11d70` |
| [V8/pengumuman-detail-flyer-1280-light.webp](../evidence/V8/pengumuman-detail-flyer-1280-light.webp) | `1280x1804` | `62.49` | `cb446d2c73cc59c2e46620eb35e95a2bfcde92b8dd1aad84c2c3b4aa6e674070` |
| [V8/pengumuman-detail-flyer-360-dark.webp](../evidence/V8/pengumuman-detail-flyer-360-dark.webp) | `360x2199` | `50.79` | `8b50953c14340513235a3455f1b3cfa977a4451c215be1e9b981dc579b99c7d7` |
| [docs/ops/img/admin-pengumuman.webp](../../ops/img/admin-pengumuman.webp) (diperbarui) | `1280x960` | `47.52` | `26bf6f6889c908390f920cb00f3a58c8a68157b44b1e4cab12d00584514fd874` |

Status AC-A1: **`VERIFIED`**.

---

## 2. AC-A2 — Kata Sandi Admin Minimal 12 Karakter

- [UserController.php](../../../app/Http/Controllers/Admin/UserController.php):
  - `store()` memperketat validasi kata sandi dari `min:10` menjadi `min:12` dengan pesan galat eksplisit: `"Kata sandi minimal harus 12 karakter."`
  - Menambahkan `updatePassword(Request $request, User $user)` pada rute baru `PATCH /admin/users/{user}/password` (`admin.users.password`, khusus `role:super_admin` di [routes/web.php](../../../routes/web.php)) dengan aturan `required|string|min:12|confirmed`, mencatat audit log `user.password_updated` tanpa menyimpan teks sandi.
- [resources/views/admin/users/index.blade.php](../../../resources/views/admin/users/index.blade.php):
  - Label form tambah akun diperbarui menjadi `Kata sandi (minimal 12 karakter)` dengan `minlength="12"` dan `@error('password')`.
  - Setiap baris pengguna memiliki panel lipat `<details>` `"Ubah sandi"` (konfirmasi + `minlength="12"`).
  - Akun yang sudah ada sebelum V8 tidak dipaksa reset; aturan `>= 12` karakter berlaku pada setiap pembuatan akun baru dan perubahan kata sandi berikutnya.
- Bukti pengujian (`OperationalReadinessV8Test::test_ac_a2_admin_users_enforces_minimum_12_character_password_on_create_and_update`): menolak sandi 11 karakter saat buat maupun ubah akun, menerima sandi 12 karakter, memverifikasi `Hash::check`, mencatat audit log, dan memastikan akun lama bersandi `< 12` tetap dapat login sampai sandinya diubah.

Status AC-A2: **`VERIFIED`**.

---

## 3. AC-A3 — Laporan Fakta Unggah Foto Kegiatan & Foto Potret Pengurus

Verifikasi kode dan uji integrasi ([OperationalReadinessV8Test.php](../../../tests/Feature/OperationalReadinessV8Test.php)) membuktikan **keduanya berfungsi** tanpa perlu fitur baru di V8:

| Modul | Controller & View | Aturan & Penyimpanan | Tampilan Publik | Status & Catatan Faktual |
|---|---|---|---|---|
| **Foto sampul Kegiatan** | [ActivityController.php](../../../app/Http/Controllers/Admin/ActivityController.php) (`store`, `update`, `destroy`), `admin/kegiatan/{index,edit}.blade.php` | Input `cover` (`enctype="multipart/form-data"`), `image\|mimes:jpg,jpeg,png,webp\|max:3072` (maks `3 MB`), diproses `MediaService::storeImage(..., 'activities', 1400)` ke `storage/app/public/activities/`. Saat ganti/hapus data, berkas lama dihapus lewat `deleteIfManaged()`. | Tampil di `/kegiatan`, `/kegiatan/{slug}`, dan seksi **"Kegiatan terbaru"** di beranda `/` via `$activity->cover_url`. *(Catatan: kartu jendela hero `/` memang hanya memakai aset `public/image/*` teroptimasi sesuai `HomeController::buildHeroCards`.)* | **BERFUNGSI.** Catatan minor: form edit belum menyediakan tombol "hapus foto tanpa mengganti" (hanya ganti foto atau hapus kegiatan); tidak dibangun di V8 sesuai batas AC-A3. |
| **Foto potret Pengurus** | [BoardMemberController.php](../../../app/Http/Controllers/Admin/BoardMemberController.php) (`store`, `update`, `destroy`), `admin/pengurus/{index,edit}.blade.php` | Input `photo` (`enctype="multipart/form-data"`), `image\|mimes:jpg,jpeg,png,webp\|max:2048` (maks `2 MB`), diproses `MediaService::storeImage(..., 'members', 600)` ke `storage/app/public/members/`. Saat ganti/hapus data, berkas lama dihapus lewat `deleteIfManaged()`. | Tampil di `/struktur` dan `/divisi/{slug}` melalui komponen `x-portrait-card` via `$member->photo_url`. | **BERFUNGSI.** Catatan minor: form edit belum menyediakan tombol "hapus foto tanpa mengganti"; tidak dibangun di V8 sesuai batas AC-A3. |

Bukti uji otomatis: `OperationalReadinessV8Test::test_ac_a3_activity_cover_and_board_member_portrait_uploads_store_and_render` **PASS** (mengunggah gambar nyata ke kedua endpoint, memverifikasi berkas di disk `public`, memverifikasi tampilan HTTP `200` pada `/kegiatan`, `/kegiatan/{slug}`, `/struktur`, dan `/divisi/{slug}`, serta memverifikasi penghapusan berkas lama saat penggantian).

Status AC-A3: **`VERIFIED`**.

---

## 4. AC-A4 — Perbaikan `.gitattributes`

Diff mentah `git diff 2641190..HEAD -- .gitattributes`:

```diff
diff --git a/.gitattributes b/.gitattributes
index fcb21d3..a40ccb4 100644
--- a/.gitattributes
+++ b/.gitattributes
@@ -6,6 +6,4 @@
 *.md diff=markdown
 *.php diff=php
 
-/.github export-ignore
-CHANGELOG.md export-ignore
 .styleci.yml export-ignore
```

Verifikasi `git archive --format=zip HEAD` pasca-perubahan:

```text
ARCHIVE_HAS_.github/workflows/ci.yml: True
ARCHIVE_HAS_.github/CODEOWNERS: True
ARCHIVE_HAS_docs/redesign/CHANGELOG.md: True
```

Status AC-A4: **`VERIFIED`**.

---

## 5. AC-A5 — Penyesuaian Tes & Bukti Pemeriksaan Tidak Melemah

### Diff Mentah Kedua Berkas Tes

```diff
diff --git a/tests/Feature/ContentHygieneV0Test.php b/tests/Feature/ContentHygieneV0Test.php
index fcc5b9f..6280023 100644
--- a/tests/Feature/ContentHygieneV0Test.php
+++ b/tests/Feature/ContentHygieneV0Test.php
@@ -138,6 +138,10 @@ public function test_all_tracked_markdown_relative_links_resolve_to_existing_fil
                     }
                     $resolved = dirname($doc).DIRECTORY_SEPARATOR.$relPath;
                     if (! file_exists($resolved)) {
+                        if ($this->isPrunableEvidenceTarget($resolved)) {
+                            continue;
+                        }
+
                         $broken[] = "{$doc} -> {$target}";
                     }
                 }
@@ -146,4 +150,41 @@ public function test_all_tracked_markdown_relative_links_resolve_to_existing_fil
 
         $this->assertSame([], $broken, 'Broken relative Markdown links found: '.implode(', ', $broken));
     }
+
+    private function isPrunableEvidenceTarget(string $path): bool
+    {
+        $normalized = $this->normalizePath($path);
+        $evidenceDir = $this->normalizePath(base_path('docs/redesign/evidence'));
+
+        if ($normalized === $evidenceDir.'/MANIFEST.md') {
+            return false;
+        }
+
+        return $normalized === $evidenceDir || str_starts_with($normalized, $evidenceDir.'/');
+    }
+
+    private function normalizePath(string $path): string
+    {
+        $path = str_replace('\\', '/', $path);
+        $prefix = '';
+        if (preg_match('/^[A-Za-z]:/', $path, $matches) === 1) {
+            $prefix = strtolower($matches[0]);
+            $path = substr($path, 2);
+        }
+
+        $leadingSlash = str_starts_with($path, '/') ? '/' : '';
+        $segments = [];
+        foreach (explode('/', $path) as $segment) {
+            if ($segment === '' || $segment === '.') {
+                continue;
+            }
+            if ($segment === '..') {
+                array_pop($segments);
+            } else {
+                $segments[] = $segment;
+            }
+        }
+
+        return $prefix.$leadingSlash.implode('/', $segments);
+    }
 }
```

```diff
diff --git a/tests/Feature/OfficialDataSeederTest.php b/tests/Feature/OfficialDataSeederTest.php
index 4f65567..4e847b0 100644
--- a/tests/Feature/OfficialDataSeederTest.php
+++ b/tests/Feature/OfficialDataSeederTest.php
@@ -177,7 +177,7 @@ public function test_rendered_public_routes_never_expose_npm_nip_phone_or_rab_pa
             'NPM' => '/06\.20\d{2}\.1\.\d{5}/',
             'NIP' => '/\b\d{18}\b/',
             'Phone/WA' => '/(\+62|\b08)[0-9\s-]{8,15}/',
-            'RAB' => '/Rp\s?\d/i',
+            'RAB' => '/\bRp\s?\d/',
         ];
 
         foreach ($routes as $url) {
```

### Bukti 1: Tautan Sengaja Rusak & Path Traversal di Luar `evidence/` Tetap Gagal
Sebuah berkas uji sementara `docs/ops/_tmp_broken_probe.md` dibuat dengan dua tautan rusak (`tidak-ada.md` dan `../redesign/evidence/../../tidak-ada.md`), lalu `ContentHygieneV0Test` dijalankan (jalur akar lokal dipotong ke `<repo>/`):

```text
   FAIL  Tests\Feature\ContentHygieneV0Test
  ⨯ all tracked markdown relative links resolve to existing files                                                1.39s
  Broken relative Markdown links found: <repo>/docs/ops/_tmp_broken_probe.md -> tidak-ada.md, <repo>/docs/ops/_tmp_broken_probe.md -> ../redesign/evidence/../../tidak-ada.md
  Tests:    1 failed (2 assertions)
BROKEN_PROBE_EXIT=1

(setelah _tmp_broken_probe.md dihapus)
   PASS  Tests\Feature\ContentHygieneV0Test
  ✓ all tracked markdown relative links resolve to existing files                                                1.69s
  Tests:    1 passed (2 assertions)
RESTORED_EXIT=0
```

### Bukti 2: Regex `/\bRp\s?\d/` Menangkap `Rp 14.150.000` dan Mengabaikan Hash Aset Vite
Keluaran langsung skrip pembuktian PHP (`EXIT=0`):

```text
input=Rp 14.150.000                                    matched=1 expected=1 ok=YES
input=Rp145.000                                        matched=1 expected=1 ok=YES
input=Total anggaran: Rp 2.500.000                     matched=1 expected=1 ok=YES
input=http://localhost/build/assets/app-uxRP4dK-.css   matched=0 expected=0 ok=YES
input=http://localhost/build/assets/app-abRp9xyz.js    matched=0 expected=0 ok=YES
EXIT=0
```

Status AC-A5: **`VERIFIED`**.

---

## 6. AC-A6 & AC-A7 — Dry Run Pohon Bersih & Verifikasi `docs/ops/REPO_ORGANISASI.md`

### Temuan Nyata Saat Dry Run Pertama
Menjalankan persis draf awal langkah 4 `docs/ops/REPO_ORGANISASI.md` (`composer install; npm ci; npm run build; php artisan test`) pada pohon bersih hasil `git checkout-index` gagal (`48 failed, 33 warnings, 1 passed`) karena salinan baru belum memiliki berkas `.env` maupun `APP_KEY` (`MissingAppKeyException`). Temuan ini langsung diperbaiki di [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) dengan menambahkan `Copy-Item .env.example .env` dan `php artisan key:generate` sebelum `php artisan test` (dengan catatan `.env` masuk `.gitignore` sehingga tidak ter-stage pada `git add .`), serta pembersihan subdirektori kosong di `docs/redesign/evidence/`.

### Keluaran Mentah Dry Run Pohon Bersih (Folder Sementara di Luar Repositori)

```text
=== 0. Verify git archive HEAD includes .github and CHANGELOG.md (AC-A4) ===
ARCHIVE_HAS_.github/workflows/ci.yml: True
ARCHIVE_HAS_.github/CODEOWNERS: True
ARCHIVE_HAS_docs/redesign/CHANGELOG.md: True

=== 1-3. Export via git checkout-index + Prune docs/redesign/evidence/** except MANIFEST.md ===
CLEAN_TREE_FILES_BEFORE_INSTALL: 490
CLEAN_TREE_BYTES_BEFORE_INSTALL: 20144492 (19.21 MiB)
EXISTS[.github\workflows\ci.yml]: True
EXISTS[.github\CODEOWNERS]: True
EXISTS[.github\dependabot.yml]: True
EXISTS[.github\pull_request_template.md]: True
EXISTS[.github\ISSUE_TEMPLATE\bug_report.md]: True
EXISTS[.github\ISSUE_TEMPLATE\change_request.md]: True
EXISTS[docs\redesign\CHANGELOG.md]: True
EXISTS[docs\redesign\evidence\MANIFEST.md]: True
EXISTS[docs\ops\REPO_ORGANISASI.md]: True
EVIDENCE_REMAINING: MANIFEST.md
ABSENT[docs\redesign\source]: True
ABSENT[docs\redesign\reference]: True
ABSENT[docs\redesign\legacy\raw]: True
ABSENT[docs\redesign\legacy\intake]: True
ABSENT[docs\redesign\legacy\review-sheets]: True
ABSENT[LICENSE]: True

=== 4. Build & Test on Clean Tree ===
COMPOSER_EXIT: 0
NPM_CI_EXIT: 0 (found 0 vulnerabilities)
NPM_BUILD_EXIT: 0 (public/build/assets/app-BvuuB1cQ.css 51.32 kB | app-Gqxacy8X.js 6.62 kB)
KEY_GEN_EXIT: 0 (Application key set successfully.)
Tests:    82 passed (4067 assertions)
Duration: 85.27s
ARTISAN_TEST_EXIT: 0

=== 5. In-Memory PDF PII Scan on Clean Tree ===
PDF_SOURCES_SCANNED: 3
PDF_REF_COUNTS_IN_MEMORY: npm_tokens=68 nip_tokens=1 phone_tokens=40
CLEAN_TREE_TEXT_FILES_SCANNED: 259
PDF_REF_MATCH_COUNTS: npm=0 nip=0 phone=0
REGEX_MATCH_FILE_COUNTS: npm=4 nip=2 phone=1
  - npm (4) & nip (2): seluruhnya fixture sintetis e-voting (show.blade.php, AdminElectionWorkflowTest, EVotingSecurityTest, R5-report.md).
  - phone (1): konstanta matriks OKLab 0.0894841775 yang dikutip pada V7-report.md (0 nomor pribadi).
CHANGEME_MATCH_FILE_COUNT: 5 (seluruhnya catatan historis & tes negatif DatabaseSeederSecurityTest)
NPM_FILENAME_COUNT: 0
PII_SCAN_EXIT: 0

=== 6. git init -b main, initial commit, git count-objects -vH ===
STAGED_FILES_COUNT: 490
STAGED_IGNORED_LEAKS: 0
GIT_COMMIT_EXIT: 0
--- git count-objects -vH (initial loose) ---
count: 557
size: 17.53 MiB
in-pack: 0
packs: 0
size-pack: 0 bytes
prune-packable: 0
garbage: 0
size-garbage: 0 bytes
--- git count-objects -vH (after gc) ---
count: 0
size: 0 bytes
in-pack: 557
packs: 1
size-pack: 17.46 MiB
prune-packable: 0
garbage: 0
size-garbage: 0 bytes

CLEANUP_DEST_EXISTS: False
CLEANUP_ARCHIVE_EXISTS: False
CLEANUP_ARCHIVE_ZIP_EXISTS: False
```

Verifikasi [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md): tanda `[VERIFIKASI AGEN]` sudah diganti seluruhnya dengan angka dan perintah terverifikasi (`0` tersisa di seluruh `docs/ops/`), seluruh tautan relatif valid, tanpa jalur lokal, dan placeholder `[OWNER: nama organisasi]` serta `[OWNER: nama]` dipertahankan karena owner mengosongkan Bagian A.3–A.4.

Status AC-A6 & AC-A7: **`VERIFIED`**.

---

## 7. Pembaruan Dokumen

- [docs/ops/REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md): diverifikasi lewat dry run PowerShell 5.1, ditambahkan langkah `.env` + `key:generate`, pembersihan subdirektori kosong `evidence/`, angka berkas & `git count-objects -vH`, serta tautan relatif.
- [docs/ops/PANDUAN_ADMIN.md](../../ops/PANDUAN_ADMIN.md): alur unggah/ganti/hapus flyer pengumuman (`JPG/PNG/WebP`, maks `4 MB`, catatan privasi) dan aturan sandi admin minimal `12` karakter + fitur ubah sandi.
- [docs/ops/SOP_KONTEN_DAN_KEAMANAN.md](../../ops/SOP_KONTEN_DAN_KEAMANAN.md): sinkronisasi status validasi sandi `min:12`.
- [docs/HANDOVER.md](../../HANDOVER.md) & [README.md](../../../README.md): penambahan tautan ke [REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md) dan penyelarasan panduan.
- [docs/ARCHITECTURE.md](../../ARCHITECTURE.md): pembaruan rute `PATCH /admin/users/{user}/password` (`75` lokal / `74` produksi), unggah flyer pengumuman via `MediaService`, dan jumlah tes `82`.
- [docs/PROJECT_STATUS.md](../../PROJECT_STATUS.md): pembaruan capaian V8, dry run repo bersih lulus 100%, penghapusan risiko lama flyer pengumuman, serta pencatatan jujur temuan `composer audit` Des 2026.
- [docs/redesign/CHANGELOG.md](../CHANGELOG.md) & [docs/redesign/evidence/MANIFEST.md](../evidence/MANIFEST.md): penambahan entri V8 lengkap beserta hash SHA-256 delapan WebP V8 dan `admin-pengumuman.webp` terbaru.

---

## 8. QA Penuh (Repositori Utama)

### 8.1 Kualitas Kode, Tes, Build, dan Audit Dependensi

```text
=== php vendor/bin/pint --test ===
{"tool":"pint","result":"passed"}
PINT_EXIT: 0

=== npm run build ===
public/build/manifest.json                                                 1.18 kB │ gzip:  0.33 kB
public/build/assets/instrument-sans-latin-wght-normal-BbzFLZTg.woff2      30.09 kB
public/build/assets/bricolage-grotesque-latin-wght-normal-DLoelf7F.woff2  41.34 kB
public/build/assets/fraunces-latin-wght-italic-Py8at3oI.woff2             45.66 kB
public/build/assets/app-B--_mvSC.css                                      53.78 kB │ gzip: 10.43 kB
public/build/assets/app-Gqxacy8X.js                                        6.62 kB │ gzip:  1.86 kB
✓ built in 1.30s
NPM_BUILD_EXIT: 0

=== php artisan test ===
Tests:    82 passed (4067 assertions)
Duration: 36.89s
TEST_EXIT: 0

=== npm audit --omit=dev ===
found 0 vulnerabilities
NPM_AUDIT_EXIT: 0
```

#### Keluaran `composer audit --locked --no-interaction` (Dilaporkan Apa Adanya — `FAILED`)

```text
Found 13 security vulnerability advisories affecting 3 packages:
- guzzlehttp/guzzle (2 low):
  - PKSA-3vmw-783p-b41f (GHSA-q8xj-qg45-4pvq, reported 2026-12-07)
  - PKSA-qbjw-g7cw-56zd (GHSA-fhrc-5gm6-wm85, reported 2026-12-01)
- laravel/framework (9 medium):
  - PKSA-t3j2-z489-s8s7 (GHSA-4829-mfp9-g3rr, reported 2026-12-09, <12.77.0)
  - PKSA-3hwq-8887-7jyg (GHSA-mgcq-m6gm-6rf9, reported 2026-12-09, <12.76.0)
  - PKSA-5dj2-fd25-jhbd (GHSA-95r9-r7qm-3h5q, reported 2026-12-09, <12.76.0)
  - PKSA-wc5q-4dzj-9kcd (GHSA-584h-q53v-xhgf, reported 2026-12-09, <12.76.0)
  - PKSA-xdzw-wz88-g4fr (GHSA-ghf7-h74p-xxrm, reported 2026-12-09, <12.76.0)
  - PKSA-h3t8-9js4-fnmt (GHSA-fm9p-5jp3-v552, reported 2026-12-09, <12.76.0)
  - PKSA-8xww-thk8-8pd2 (GHSA-c7rh-m4h3-jw44, reported 2026-12-02, <12.75.0)
  - PKSA-72qz-99bg-gc1h (GHSA-jrc9-gpx2-4p3r, reported 2026-12-02, <12.75.0)
  - PKSA-9k58-88tz-n56v (GHSA-w89r-9vfr-qfrm, reported 2026-12-02, <12.75.0)
- nesbot/carbon (2 medium):
  - PKSA-f7y1-63y2-26n7 (CVE-2026-141398 / GHSA-2v85-79j8-g549, reported 2026-12-02)
  - PKSA-4m8w-st5d-6d84 (CVE-2026-140253 / GHSA-5m4p-gmwq-gpww, reported 2026-12-02)
COMPOSER_AUDIT_EXIT: 1
```

> **Penjelasan:** Ketiga belas advisory (`11` medium, `2` low, `0` high/critical) terbit di hulu pada 1–9 Desember 2026 terhadap `composer.lock` yang dibekukan sejak `b88ce11`. Sesuai batas tegas V8 ("nol dependensi baru / tanpa perubahan dependensi"), `composer.lock` **tidak diubah** pada V8. Dampak langsung: langkah `composer audit --locked` pada `.github/workflows/ci.yml` akan merah saat push ke repo organisasi sampai owner menjalankan pembaruan terkunci (`composer update laravel/framework guzzlehttp/guzzle nesbot/carbon`) pasca-V8 (dicatat di Bagian 11).

### 8.2 Audit Kontras DOM (Dua Tema, 360 & 1280 px, Dua Keadaan Data + Admin)

| Cakupan | Kombinasi | Pelanggaran WCAG AA | Unknown (latar gradien/foto) |
|---|---|---:|---:|
| Publik — Produksi segar (`13` rute termasuk `/merchandise`) | `52` (`13 x 2 x 2`) | **`0`** | `8` |
| Publik — Pasca `legacy:import` (`16` rute termasuk arsip & detail) | `64` (`16 x 2 x 2`) | **`0`** | `104` |
| Admin (`/admin/pengumuman` `39` simpul, `/admin/pengumuman/1/edit` `37` simpul, `/admin/users` `34` simpul) | `12` (`3 x 2 x 2`) | **`0`** | `0` |

### 8.3 Pemindaian PII (Berkas Terlacak, Riwayat `b88ce11..HEAD`, HTML Ter-render)

```text
PDF_REF_IN_MEMORY: npm=68 nip=1 phone=40
TRACKED_TEXT_FILES_SCANNED: 294
TRACKED_PDF_REF_HITS: npm=0 nip=0 phone=0
TRACKED_REGEX_HITS: npm=4 nip=2 phone=15
  - npm (4) & nip (2): fixture sintetis e-voting (show.blade.php, AdminElectionWorkflowTest, EVotingSecurityTest, R5-report.md).
  - phone (15): 13 angka float/base64 pada JSON Lighthouse (docs/redesign/evidence/), 1 konstanta OKLab (contrast-audit.mjs), 1 kutipan konstanta OKLab (V7-report.md); 0 nomor telepon pribadi.
V7_FILE_URI_HITS: 0 []
V7_LOCAL_WIN_PATH_HITS: 0 []

HISTORY_COMMITS_SCANNED (b88ce11..HEAD): 25
HISTORY_PDF_REF_HITS: npm=0 nip=0 phone=0
HISTORY_REGEX_HITS: npm=0 nip=0 phone=1 (commit 2641190: kutipan konstanta OKLab di V7-report.md; 0 PII)

RENDERED_HTML_ROUTES_SCANNED: 19 (pasca legacy:import; 18 rute 200 OK, /divisi/psdm 404 karena slug aktif Asakusa divisi-1..4)
RENDERED_HTML_PDF_REF_HITS: {'npm': 0, 'nip': 0, 'phone': 0}
RENDERED_HTML_REGEX_HITS: {'npm': 0, 'nip': 0, 'phone': 0}
PII_AUDIT_EXIT: 0
```

### 8.4 Invarian Git & Ladder Check (`2641190..HEAD`)

```text
EVOTING_DIFF_LINES (vs c77925d): 0
MIG_DEP_DIFF_COUNT (database/migrations, composer.{json,lock}, package.{json,lock} vs b88ce11): 0
SENSITIVE_GIT_LOG_COUNT (git log --all pada 5 folder sensitif): 0
LICENSE_EXISTS: False
VERIFIKASI_AGEN_REMAINING di docs/ops/: 0 (1 hit non-placeholder di DESIGN.md:174 "referensi untuk verifikasi agent")
```

Ringkasan perubahan V8 (`git diff --stat 2641190..HEAD` sebelum commit laporan ini): `29 files changed, 715 insertions(+), 99 deletions(-)`.

---

## 9. Matriks `ACCEPTANCE`

| Kriteria | Status | Ringkasan Bukti |
|---|---|---|
| **Rule C** (8 berkas spesifikasi) | `VERIFIED` | `8/8` SHA-256 cocok persis; 0 suntingan |
| **AC-A1** Unggah flyer pengumuman | `VERIFIED` | `MediaService` disk `public`, kolom `attachment_path`, `0` migrasi, catatan privasi persis, audit log, hapus berkas lama, `OperationalReadinessV8Test` lulus, browser 12/12 + 8 WebP `<= 250 KB` di `MANIFEST.md` |
| **AC-A2** Kata sandi admin `>= 12` karakter | `VERIFIED` | Validasi `min:12` di buat & ubah (`/admin/users/{user}/password`), akun lama tetap bisa login, tes lulus |
| **AC-A3** Laporan fakta unggah Kegiatan & Pengurus | `VERIFIED` | Keduanya berfungsi (`ActivityController`, `BoardMemberController`, `MediaService`), teruji di `OperationalReadinessV8Test`; catatan minor tanpa tombol hapus-tanpa-ganti dilaporkan tanpa dibangun |
| **AC-A4** `.gitattributes` | `VERIFIED` | Baris `export-ignore` untuk `/.github` dan `CHANGELOG.md` dihapus; `git archive` menyertakan keduanya |
| **AC-A5** Dua penyesuaian tes + bukti tidak melemah | `VERIFIED` | Diff tertempel; probe tautan rusak/traversal di luar `evidence/` gagal (`exit 1`); `/\bRp\s?\d/` menangkap `Rp 14.150.000` dan mengabaikan `app-uxRP4dK-.css` |
| **AC-A6** Dry run pohon bersih lulus 100% | `VERIFIED` | `490` berkas (`19,21 MiB`), `82 passed (4067 assertions)`, `0` PII PDF, `17,53 MiB` loose / `17,46 MiB` packed, folder sementara dihapus |
| **AC-A7** `docs/ops/REPO_ORGANISASI.md` terverifikasi | `VERIFIED` | Seluruh perintah teruji di PowerShell 5.1 (termasuk penambahan `.env` + `key:generate`), `0` tanda `[VERIFIKASI AGEN]`, tautan relatif valid, tanpa jalur lokal |
| **QA — Pint, PHPUnit, Build, `npm audit`, Kontras, PII, Git Invariants** | `VERIFIED` | Pint `passed`, `82 passed`, Vite `1.30s`, `npm audit` `0`, kontras `0` pelanggaran (`128` kombinasi), PII `0`, e-voting diff `0`, migrasi/deps diff `0`, 5 folder sensitif `0` |
| **QA — `composer audit --locked`** | `FAILED` | `13` advisory hulu Des 2026 (`11` medium, `2` low, `0` high/critical) karena `composer.lock` dibekukan oleh batas nol perubahan dependensi V8 |

---

## 10. `NOT VERIFIED`

1. **Uji paralel e-voting (`lockForUpdate()`) pada MySQL/MariaDB InnoDB:** tetap **`UNVERIFIED`** hingga tersedia lingkungan staging/produksi MySQL (pengujian lokal hanya memakai SQLite). Skrip [parallel-vote-test.mjs](../../ops/tools/parallel-vote-test.mjs) siap dijalankan saat staging tersedia.
2. **Performa LCP (`<= 2,5 s`), header keamanan HTTPS, pengiriman email SMTP, dan latihan pemulihan backup:** belum terverifikasi di server staging/produksi nyata.
3. **Uji 5 mahasiswa ([UJI_PENGGUNA.md](../../ops/UJI_PENGGUNA.md)):** belum dijalankan (menunggu staging/konten diisi).
4. **Eksekusi nyata GitHub Actions di repositori organisasi baru:** menunggu owner membuat organisasi/repo, mendorong snapshot bersih, dan memperbarui `composer.lock`.

---

## 11. `RISKS / QUESTIONS` (Keputusan & Tindak Lanjut Owner)

1. **[Tindakan Mendesak untuk CI Hijau] 13 Advisory `composer audit` Desember 2026:** `.github/workflows/ci.yml` menjalankan `composer audit --locked --no-interaction`. Dengan `composer.lock` yang dibekukan sejak `b88ce11`, CI pada commit pertama di repo organisasi akan gagal pada langkah audit tersebut (`11` medium pada `laravel/framework` dan `nesbot/carbon`, `2` low pada `guzzlehttp/guzzle`). **Rekomendasi:** setelah V8 disetujui (atau sebelum push pertama ke repo organisasi), jalankan `composer update laravel/framework guzzlehttp/guzzle nesbot/carbon --with-dependencies`, lalu `composer audit --locked` dan `php artisan test`, dan commit pembaruan `composer.lock` tersebut.
2. **Nama organisasi GitHub:** masih placeholder (`@<org>/maintainers`, `<ORG>`, `[OWNER: nama organisasi]`). Owner menetapkan nama organisasi saat membuat repo privat bersih mengikuti [REPO_ORGANISASI.md](../../ops/REPO_ORGANISASI.md).
3. **Dua nama maintainer Divisi 6:** masih placeholder (`[OWNER: nama]`) untuk `.github/CODEOWNERS` dan `HANDOVER.md`.
4. **Keputusan `LICENSE`:** belum diputuskan; berkas `LICENSE` sengaja belum dibuat.
5. **Hosting, domain, staging, dan pengisian konten awal:** menunggu realisasi [SURAT_PERMOHONAN_HOSTING.md](../../ops/SURAT_PERMOHONAN_HOSTING.md) atau sewa hosting MySQL atas nama organisasi, diikuti uji staging (LCP, email, backup, paralel e-voting MySQL), pengisian konten admin, uji 5 mahasiswa, dan cutover DNS.
6. **Catatan minor panel admin (di luar cakupan V8):** form ubah Kegiatan dan Pengurus belum memiliki kotak centang "hapus foto tanpa mengganti" (penggantian foto dan penghapusan record sudah menghapus berkas lama dari disk).
