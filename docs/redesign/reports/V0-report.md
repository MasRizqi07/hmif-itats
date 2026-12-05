```text
PHASE REPORT V0
```

## RULE C — `Get-FileHash` (Raw, Path Relatif)

```powershell
> Get-FileHash docs\redesign\PRD.md, docs\redesign\PRD_V2.md, docs\redesign\DESIGN.md, docs\redesign\DESIGN_V2.md, docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md, docs\redesign\ANTIGRAVITY_MASTER_PROMPT_V2.md -Algorithm SHA256 | Select-Object Algorithm, Hash, @{N='Path';E={(Resolve-Path -Relative $_.Path).TrimStart('.\')}} | Format-List

Algorithm : SHA256
Hash      : 5852DAE2C2B5EECF8FD707ED1F61C8BDDEE3A7BD71DBCF1CE73F1BBACCA0F252
Path      : docs\redesign\PRD.md

Algorithm : SHA256
Hash      : 4561E18CC38FC5ECA900678C44AE046CDEF662DD3DC56F8148D9C6FCB3D8C7C4
Path      : docs\redesign\PRD_V2.md

Algorithm : SHA256
Hash      : 85A7F1C9A70599F647B32E00D263405D53FB01DAB590AA2D105F0C72A2BC94C6
Path      : docs\redesign\DESIGN.md

Algorithm : SHA256
Hash      : 522E3A637AD862D6EE7ED1A1120DEAAA4349443F9533B86F69341F6769318216
Path      : docs\redesign\DESIGN_V2.md

Algorithm : SHA256
Hash      : 9BEFCF462E39A9F647079BCAB656AA427E90D7C1EE84C1A283B48897B2D637A3
Path      : docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md

Algorithm : SHA256
Hash      : 7F4D66399A98B7EF2AB090CFF6F3D0D425A01210B6B03BA07919630DE3ADE14C
Path      : docs\redesign\ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Seluruh hash SHA-256 berkas spesifikasi v1.4 dan V2 cocok tanpa perubahan (`0` perbedaan).

---

## CLAIM

Pekerjaan **Phase V0 (Housekeeping, Panen Read-Only Situs Lama, Inventaris, & Intake — tanpa pekerjaan desain)** telah dilaksanakan:

1. **Housekeeping 10 Berkas & Tautan (`AC-H1`, commit awal `b88ce11` + perbaikan V0):**
   - Ketiga berkas V2 dipindahkan ke `docs/redesign/`, referensi visual ke `docs/redesign/reference/` (terabaikan Git), dan foto/poster mentah ke `docs/redesign/legacy/intake/` (terabaikan Git).
   - Sebanyak **`179`** tautan berawal skema berkas lokal pada `docs/DEPLOYMENT.md`, `docs/HANDOVER.md`, `docs/redesign/CHANGELOG.md`, serta laporan `R1D-a`, `R2`, `R3.1`, `R4`, `R5` telah dikonversi ke tautan relatif (`0` sisa tautan lokal di seluruh dokumen aktif & laporan).
2. **Pembaruan [docs/DEPLOYMENT.md](../../DEPLOYMENT.md) (`AC-H2`):**
   - Menegaskan penggunaan **database MySQL/MariaDB baru yang terpisah sepenuhnya dari database portal lama** (`portal.hmif-itats.site`).
   - Menambahkan perintah izin direktori Linux (`chmod -R 775 storage bootstrap/cache` & `chown`).
   - Mendokumentasikan fakta kode: `app/Mail/VoteTokenMail.php` **tidak mengimplementasikan `ShouldQueue`** dan dipanggil **sinkron** via `Mail::to(...)->send(...)` di `ElectionController.php:100`, sehingga disarankan menyetel `QUEUE_CONNECTION=sync` (atau mengaktifkan Supervisor `queue:work` jika `.env` memakai `QUEUE_CONNECTION=database`).
3. **Pembersihan Teks & Kode Internal (`AC-C4` / `AC-C9`):**
   - [OfficialDataSeeder.php](../../../database/seeders/OfficialDataSeeder.php): menghapus sufiks `"(Pelaksanaan: ...; Lingkup: ...; Penanggung jawab PDF: ...)"` dari 12 program kerja serta mengganti kode internal `'DIV-01'..'DIV-04'` -> `'PSDM'`, `'LITBANG'`, `'HUMAS'`, `'DANUS'`.
   - [proker.blade.php](../../../resources/views/pages/proker.blade.php): menghapus pencocokan regex `'Penanggung jawab PDF:'`.
   - [404.blade.php](../../../resources/views/errors/404.blade.php) & [500.blade.php](../../../resources/views/errors/500.blade.php): mengganti caption `404-not-found.blade.php` -> `halaman-tidak-ditemukan` dan `500-server-error.blade.php` -> `gangguan-sistem`.
   - Menambahkan [ContentHygieneV0Test.php](../../../tests/Feature/ContentHygieneV0Test.php) (`2` tes lulus: `AC-C9` & `AC-H1`). Sesuai aturan master prompt (`"If an existing test must change, stop and show the diff"`), [InnerPagesR3Test.php](../../../tests/Feature/InnerPagesR3Test.php#L205-L216) sengaja **belum diubah** dan diff usulannya dicantumkan di bawah.
4. **Panen Read-Only Situs Lama & Penyusunan [INVENTORY.md](../legacy/INVENTORY.md) (`AC-L4`, `AC-L6`):**
   - Memanen secara *read-only* `42` berkas HTML dan `50` berkas citra (`~85.8 MB` sebelum optimasi) dari `https://portal.hmif-itats.site` ke `docs/redesign/legacy/raw/` (diabaikan `.gitignore`, `0` modifikasi ke situs live). Dua URL aset mengembalikan `HTTP 403 Forbidden` dan ditandai jujur sebagai `UNVERIFIED`.
   - Menulis [INVENTORY.md](../legacy/INVENTORY.md) berisi seksi tiap halaman, ukuran blok teks & gambar, **jumlah** pola PII (tanpa satu pun nilai PII), pemetaan skema `DESIGN_V2` §5.x ke tabel/pengaturan yang ada (`0` kolom/migrasi baru), dan daftar instruksi *intake*.

---

## EVIDENCE

### 1. Output `.gitignore` & `git diff --stat`

```text
> git check-ignore -v docs/redesign/reference/ docs/redesign/legacy/raw/ docs/redesign/legacy/intake/
.gitignore:26:docs/redesign/reference/	docs/redesign/reference/
.gitignore:27:docs/redesign/legacy/raw/	docs/redesign/legacy/raw/
.gitignore:28:docs/redesign/legacy/intake/	docs/redesign/legacy/intake/

> git diff --stat
 database/seeders/OfficialDataSeeder.php |  32 +++----
 docs/DEPLOYMENT.md                      |  20 +++--
 docs/HANDOVER.md                        |   2 +-
 docs/redesign/CHANGELOG.md              |  28 +++----
 docs/redesign/reports/R1D-a-report.md   |   4 +-
 docs/redesign/reports/R2-report.md      |   6 +-
 docs/redesign/reports/R3.1-report.md    |  28 +++----
 docs/redesign/reports/R4-report.md      |  18 ++--
 docs/redesign/reports/R5-report.md      | 144 ++++++++++++++++----------------
 resources/views/errors/404.blade.php    |   2 +-
 resources/views/errors/500.blade.php    |   2 +-
 resources/views/pages/proker.blade.php  |  10 ---
 12 files changed, 147 insertions(+), 149 deletions(-)

> git diff --stat c77925d -- database/migrations app/Http/Controllers/ElectionController.php app/Http/Controllers/Admin/ElectionController.php app/Services/VoterIdentifier.php app/Models/Vote.php app/Models/EligibleVoter.php app/Models/VoterToken.php app/Models/Election.php app/Models/ElectionCandidate.php tests/Feature/EVotingSecurityTest.php tests/Feature/AdminElectionWorkflowTest.php
(kosong)
```

### 2. Output Pemindaian Tautan (`AC-H1`)

```text
file-URI hits across README + DEPLOYMENT + HANDOVER + CHANGELOG + INVENTORY + R*-reports: 0
drive-path hits across living docs (README, DEPLOYMENT, HANDOVER, CHANGELOG, INVENTORY): 0
```

*(Catatan transparan: baris stdout `Path : ...` berjalur absolut lama dari output mentah `Get-FileHash` di dalam laporan R1.1–R5 dibiarkan utuh mengikuti Rule B agar tidak menyunting output perintah masa lalu.)*

### 3. Output Pengujian & Pint (`AC-C9`, `ContentHygieneV0Test`, & Status Rangkaian Lengkap)

```text
> php vendor/bin/pint --test
{"tool":"pint","result":"passed"}

> php artisan test --filter=ContentHygieneV0Test
   PASS  Tests\Feature\ContentHygieneV0Test
  ✓ public views seeder and rendered routes have no forbidden ac c9 strings                                      1.22s  
  ✓ tracked documentation uses relative links without file uri scheme                                            0.03s  

  Tests:    2 passed (221 assertions)
  Duration: 1.57s
```

Pada eksekusi penuh `php artisan test` sebelum menulis laporan ini (`task-1897`): **`51 passed (961 assertions), 1 failed`**. Satu-satunya kegagalan adalah [`InnerPagesR3Test.php:211`](../../../tests/Feature/InnerPagesR3Test.php#L211) yang masih menguji teks sufiks lama `'Penanggung jawab &amp; kolaborator:'` / `'BPH Inti &amp; PSDM'`:

**Usulan Diff untuk `tests/Feature/InnerPagesR3Test.php` (Menunggu Persetujuan Owner di `APPROVE V0`):**

```diff
-    public function test_proker_shows_primary_division_collaborator_note_and_status_badge(): void
+    public function test_proker_shows_primary_division_clean_description_and_status_badge(): void
     {
         $this->seed(OfficialDataSeeder::class);
 
         $response = $this->get(route('proker.index'))->assertOk();
         $response->assertSee('Pengembangan Sumber Daya Mahasiswa (PSDM)')
-            ->assertSee('Penanggung jawab &amp; kolaborator:', false)
-            ->assertSee('BPH Inti &amp; PSDM', false)
             ->assertSee('Direncanakan')
+            ->assertDontSee('Penanggung jawab PDF:')
+            ->assertDontSee('PDF')
             ->assertDontSee('DIV-')
             ->assertDontSee('01 //');
```

### 4. Ringkasan Panen `https://portal.hmif-itats.site` & Hasil [INVENTORY.md](../legacy/INVENTORY.md)

- **Berhasil (`HTTP 200`):** `/` (`32,790 B`), `/tentang` (`40,793 B`), `/struktur-organisasi` (`63,006 B`), `/program-kerja` (`79,501 B`), `/kegiatan` (`58,946 B`) + `10` halaman detail, `/pengumuman` (`72,662 B`) + `9` halaman detail, `/merchandise` (`36,675 B`) + `2` produk + `12` rute ukuran/order, `/pemilu` (`45,473 B`), serta `50` berkas gambar (`~85.8 MB` total di `raw/assets/`).
- **Gagal (`403` / `404` -> `UNVERIFIED`):** `storage/about_pages/kRbZq5aBN5qianChK1WnnMxMbPiLrcekqE5Bgm10.jpg` (`403`), `storage/members/dNjjMiigFLhyJs8NFYE8CMJYuncVIU9P7G6smseq.jpg` (`403`), serta rute v1/v2 baru (`/about`, `/struktur`, `/proker`, `/berita`, `/kontak`, `/program`) yang memang `404` di situs asli.
- **Pola PII terdeteksi di HTML situs lama (nilai tidak dicatat, hanya hitungan):** `struktur-organisasi.html` (`27` pola NPM), `pemilu.html` (`4` pola NPM, `1` contoh email non-org), `3` detail pengumuman (`7` pola nomor narahubung), `merchandise.html` + `12` rute order (`1` pola WhatsApp `wa.me`), serta `2` `href="#"` (`LinkedIn`, `YouTube` di footer). Semua pola sensitif akan disaring bersih saat kurasi JSON di **V3** (`AC-L3`).

---

## LADDER CHECK

- **Perubahan di V0:** [.gitignore](../../../.gitignore) (menambah `raw/` dan `intake/`), [OfficialDataSeeder.php](../../../database/seeders/OfficialDataSeeder.php), [DEPLOYMENT.md](../../DEPLOYMENT.md), [HANDOVER.md](../../HANDOVER.md), [CHANGELOG.md](../CHANGELOG.md), laporan `R1D-a`/`R2`/`R3.1`/`R4`/`R5` (konversi URI berkas lokal ke relatif), [proker.blade.php](../../../resources/views/pages/proker.blade.php), [404.blade.php](../../../resources/views/errors/404.blade.php), [500.blade.php](../../../resources/views/errors/500.blade.php), [INVENTORY.md](../legacy/INVENTORY.md), [ContentHygieneV0Test.php](../../../tests/Feature/ContentHygieneV0Test.php), dan [V0-report.md](V0-report.md).
- **Dependensi baru:** `0`.
- **Migrasi / tabel / kolom baru:** `0`.
- **Di luar `PRD_V2`:** `0`.

---

## ACCEPTANCE

| AC ID | Verified by | Status |
|---|---|---|
| `AC-H1` | `ContentHygieneV0Test::test_tracked_documentation_uses_relative_links_without_file_uri_scheme` & scan Python (`0` skema berkas lokal, `0` jalur lokal di dokumen aktif) | **VERIFIED** |
| `AC-H2` | [DEPLOYMENT.md](../../DEPLOYMENT.md) memuat database baru terpisah, `chmod`, & keputusan antrean berbasis fakta sinkron `VoteTokenMail` | **VERIFIED** |
| `AC-C9` | `ContentHygieneV0Test::test_public_views_seeder_and_rendered_routes_have_no_forbidden_ac_c9_strings` (`0` `"PDF"`, `".blade.php"`, `"DIV-0"`, `"Penanggung jawab PDF"` di seeder/view/rute publik) | **VERIFIED** |
| `AC-L2` | Tabel kesenjangan di [INVENTORY.md](../legacy/INVENTORY.md) membuktikan seluruh data V2–V4 muat di kolom/tabel & `organization_settings` + `config/merchandise.php` tanpa migrasi | **VERIFIED** |
| `AC-L4` | `git check-ignore -v docs/redesign/reference/ docs/redesign/legacy/raw/ docs/redesign/legacy/intake/` | **VERIFIED** |
| `AC-L6` | [INVENTORY.md](../legacy/INVENTORY.md) memetakan seluruh `42` berkas HTML & `50` gambar situs asli ke tujuan `DESIGN_V2` §5.x | **VERIFIED** |
| `AC-C4` (seeder bersih) | [OfficialDataSeeder.php](../../../database/seeders/OfficialDataSeeder.php) bersih; rangkaian tes lengkap menunggu persetujuan diff `InnerPagesR3Test.php` | **PARTIAL** (menunggu diff `InnerPagesR3Test`) |

---

## NOT VERIFIED

- `UNVERIFIED: Dua aset HTTP 403 dari situs asli` (`storage/about_pages/kRbZq5...jpg` dan `storage/members/dNjjMi...jpg` foto `Rizka Amalia`).
- `UNVERIFIED: Rangkaian penuh 52 tes PHPUnit tanpa kegagalan` — `InnerPagesR3Test::test_proker_shows_primary_division_collaborator_note_and_status_badge` sengaja belum diubah menunggu persetujuan diff di atas.
- `UNVERIFIED: Pekerjaan desain V1 (tokens.css Hitam-Pink-Putih), V2 (komponen), V3 (legacy:import & optimasi gambar), V4 (pemulihan halaman), dan V5 (QA)` — belum dikerjakan di Phase V0 sesuai instruksi.

---

## RISKS / QUESTIONS (Menunggu Keputusan Owner Sebelum `APPROVE V0` & Phase V1+)

1. **Q1 — Riwayat Commit `3beecad` di `origin/main` (Temuan PII):** Commit `3beecad` yang sudah ter-push sebelum V0 masih memuat `UI_UX Design HMIF ITATS.png` dan `Foto Serah Terima Jabatan.jpg` beserta NPM di dalam histori Git. Commit `b88ce11` sudah mengeluarkannya dari `HEAD`, tetapi riwayat `3beecad` masih ada di remote. Bagaimana Anda ingin menanganinya?
2. **Q2 — Persetujuan Foto Arsip `2025/2026` (`PRD_V2` V4) & Foto MUSHIM Asakusa:**
   - Apakah seluruh `24` foto pengurus Kabinet Reboot `2025/2026` di situs asli (`raw/assets/storage/members/`) disetujui tayang di tab arsip `/struktur`? (Untuk `Rizka Amalia` yang fotonya `HTTP 403`, apakah Anda akan mengunggah fotonya ke `docs/redesign/legacy/intake/` atau cukup fallback monogram?)
   - Apakah 4 foto MUSHIM/Sertijab Asakusa di `intake/` disetujui untuk dioptimasi ke `public/image/` (dengan area SK ber-NPM pada `Foto Serah Terima Jabatan.jpg` dipotong/dikaburkan)?
   - Apakah foto pengurus **Kabinet Asakusa `2026/2027`** akan ditambahkan ke `docs/redesign/legacy/intake/` atau sementara memakai monogram inisial?
3. **Q3 — Konfirmasi Visi & Misi Prodi + Statistik Arsip Reboot + Merchandise & WA Resmi (`PRD_V2` V5):**
   - Apakah teks **Visi & Misi Program Studi Teknik Informatika ITATS** serta angka rekap **`10 / 351+ / 7 / 8`** (diberi label `Kabinet Reboot · 2025/2026`) disetujui apa adanya sesuai situs asli?
   - Apakah `Official PDH` (`Rp 135.000`, `Poster Pre-Order PDH Informatika.png` / foto produk) dan `Official Jacket` (`Rp 180.000`) disetujui masuk `config/merchandise.php` beserta **URL pemesanan resmi** (`order_url`), dan apakah tersedia **nomor WhatsApp resmi organisasi** (bukan nomor pribadi) untuk tombol *Pemesanan Custom*?
   - Apakah ada URL resmi `LinkedIn` / `YouTube` HMIF ITATS? (Bila belum ada, tetap tidak ditampilkan sesuai `AC-C8`.)
4. **Q4 — Persetujuan Diff [InnerPagesR3Test.php](../../../tests/Feature/InnerPagesR3Test.php#L205-L216):** Apakah Anda menyetujui pembaruan asersi tes usang pada `InnerPagesR3Test` sesuai diff terlampir agar selaras dengan `AC-C4`/`AC-C9`?

*Berhenti di sini sesuai protokol V0. Balas **`APPROVE V0`** (beserta jawaban Q1–Q4) untuk melanjutkan ke **Phase V1 — Re-skin Hitam, Pink, Putih**.*
