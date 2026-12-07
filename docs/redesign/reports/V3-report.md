# Phase V3 Report — Content Curated, Redacted & Legacy Importer

## SPEC_HASHES

Raw `Get-FileHash` output verified before writing this report (Rule C untouched):

```text
5852DAE2C2B5EECF8FD707ED1F61C8BDDEE3A7BD71DBCF1CE73F1BBACCA0F252  docs/redesign/PRD.md
4561E18CC38FC5ECA900678C44AE046CDEF662DD3DC56F8148D9C6FCB3D8C7C4  docs/redesign/PRD_V2.md
85A7F1C9A70599F647B32E00D263405D53FB01DAB590AA2D105F0C72A2BC94C6  docs/redesign/DESIGN.md
522E3A637AD862D6EE7ED1A1120DEAAA4349443F9533B86F69341F6769318216  docs/redesign/DESIGN_V2.md
9BEFCF462E39A9F647079BCAB656AA427E90D7C1EE84C1A283B48897B2D637A3  docs/redesign/ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
7F4D66399A98B7EF2AB090CFF6F3D0D425A01210B6B03BA07919630DE3ADE14C  docs/redesign/ANTIGRAVITY_MASTER_PROMPT_V2.md
```

Official logo SHA-256 baseline (`AC-V4` verified identical by `Get-FileHash` and `LegacyImportV3Test`):

```text
6510CB6FB113BA6EBE0FCE2BAF4E33C11D99A7E60A9C6EFAA78626C566D5B1CF  public/image/hima.png
59E3DF1A93EA558F4E025348D15AC0C814426DD94BD32BA87468F5CF83BF5178  public/image/itats-biru.png
626EB134717FD5A7A2091644A7B0969030CF9A8A08B527E3F4643DDE69A2D07E  public/image/logo-asakusa.webp
DCC7CE4A12C3D4286AE5DD78EBF93B0781638F47F9DFB6E43075C2F767F6623B  public/image/Logo-Icon-Kabinet-Asakusa-Potrait.jpg
B72F6EFDBE102CEE939E899140A4B51AEC4BD98F3E9A6EF06827BEF5903153CB  public/image/icon-hmif.jpg
D5AA6F3B7A9577D602D396854C4AAD1DE1A5DB1FA26EDFA23C810EEF1D609851  public/image/favicon.png
```

## SUMMARY

Phase V3 completed all approved asset curation/redaction, PII-free JSON extraction, merchandise configuration (`config/merchandise.php`), model/partial path support (`Announcement::getAttachmentUrlAttribute`, subdirectory-aware `responsive-image.blade.php`), idempotent `php artisan legacy:import` (`LegacyImportCommand`), and automated test coverage (`LegacyImportV3Test`) with zero schema migrations and zero external CDN links.

All curated images and text passed visual inspection (including cropped/masked flyers and SK document cropping/redaction) plus automated regex scans and strict file size budget checks (`<= 120 KB` standard assets, `<= 180 KB` Asakusa Sertijab/MUSHIM hero variants).

## TASKS_DONE

1. **Optimized & Redacted Visual Assets (`public/image/`):**
   - **Asakusa MUSHIM / Sertijab (`4` approved intake photos):**
     - `public/image/asakusa-sertijab.jpg` (`480w/720w/960w/1400w` WebP + `480w/960w` JPG): cropped strictly to top `0..45.2%` of `Foto Serah Terima Jabatan.jpg` so zero SK sheet or NPM lines appear, leaving both figures and the MUSHIM 2026/2027 banner crisp (`1400w.webp` `79.5 KB`).
     - `public/image/asakusa-mushim-bersama.jpg` (+ `480w/720w/960w/1400w` WebP): redacted white SK sheet center rectangle with solid matched fill (`<= 165 KB` at `1400w`).
     - `public/image/asakusa-mushim-sidang.jpg` & `public/image/asakusa-mushim-forum.jpg` (+ responsive sets): optimized cleanly (`<= 165 KB` / `<= 120 KB`).
   - **About / Prodi Group Photo (`1` approved legacy photo):**
     - `public/image/hmif-reboot-group.jpg` (+ `480w/720w/960w` WebP & `480w/960w` JPG, `<= 120 KB`).
   - **Kabinet Reboot 2025/2026 Member Portraits (`24` available of `27` total members):**
     - Stored as `public/image/legacy/members/<slug>.webp` alongside `-480w.webp` and `-960w.webp` (all `<= 80 KB`). Three members without usable raw photos (`Rizka Amalia`, `Moch. Syahril Akbar`, `Muhammad Rifqi`) remain `photo_path = null` so `x-portrait-card` renders accessible monogram fallbacks.
   - **Kabinet Reboot Activity Documentation (`8` unique photos of `10` activities):**
     - Stored as `public/image/legacy/activities/<slug>.jpg` (`+ -480w.webp`, `-960w.webp`, `<= 120 KB`). MLBB documentation photo verified EXIF-transposed upright via visual inspection. Two activities originally pointed at `placehold.co/1200x600` were stored with `cover_image = null` (`AC-H` external CDN removal).
   - **Kabinet Reboot Announcement Flyers (`9` flyers):**
     - Stored as `public/image/legacy/announcements/<slug>.jpg` (`+ -480w.webp`, `-960w.webp`, `<= 120 KB`). Personal CP phone numbers on `mobile-legends`, `informatics-coding-competition`, `open-recruitment`, `open-pre-order-pdh-2025`, and `bakti-sosial` (plus personal BRI/SEABANK/DANA account details on `bakti-sosial` and old QR on `open-pre-order-pdh-2025`) were cleanly masked and verified pixel-by-pixel.
   - **Merchandise Product Showcase (`2` approved products):**
     - `public/image/merchandise-pdh-2026.jpg` (from approved `Poster Pre-Order PDH Informatika.png`, zero phone numbers).
     - `public/image/merchandise-jacket.jpg` (center jacket showcase cropped from raw merchandise visual with bottom CP phone numbers, QR, and conflicting price badge removed cleanly).
   - **Total new optimized assets created:** `45` root files (`asakusa-*`, `hmif-reboot-group*`, `merchandise-*`) and `123` legacy files under `public/image/legacy/`.

2. **PII-Free Legacy JSON & Config Setup:**
   - [prodi-about.json](../../../database/data/legacy/prodi-about.json): Program Studi Teknik Informatika ITATS Vision & 5-point Mission, `about_group_image`, and Kabinet Reboot 2025/2026 recap metrics (`10 / 351+ / 7 / 8` explicitly labeled `Kabinet Reboot · 2025/2026`).
   - [reboot-2025-2026.json](../../../database/data/legacy/reboot-2025-2026.json): Archive period `2025/2026` (`is_active: false`), `6` divisions, `27` board members (`4` BPH + `23` division members), `10` completed work programs (summing to `351` participants), `10` published activities (`summary <= 294` chars), and `9` published announcements with all personal phones, bank numbers, NPMs, `placehold.co`/`portal.hmif-itats.site` links, and non-HIMATETA typos scrubbed.
   - [merchandise.php](../../../config/merchandise.php): Configured `Official PDH Informatika ITATS` (`Rp 145.000`, active PO window `30 November – 14 Desember 2026`, sizes `S–3XL`, Google Form URL) and `Official Jacket HMIF ITATS` (`Rp 180.000`, sizes `S–2XL`, internal `/kontak` CTA), with `custom_whatsapp_url => null` (`AC-C8` / owner Q3). Notice zero `route()` helper calls inside config (`config:cache` safe).

3. **Helper & Command Implementation:**
   - [Announcement.php](../../../app/Models/Announcement.php): Added `getAttachmentUrlAttribute(): ?string` supporting `image/*` via `asset()` and `storage` uploads via `Storage::disk('public')->url()`.
   - [responsive-image.blade.php](../../../resources/views/partials/responsive-image.blade.php): Preserves subdirectories under `public/image/` (e.g. `image/legacy/members/*`, `image/legacy/activities/*`) when building `<source type="image/webp" srcset>` and fallback `<img>`.
   - [LegacyImportCommand.php](../../../app/Console/Commands/LegacyImportCommand.php): Implements idempotent `php artisan legacy:import` (`--dry-run` supported). Uses atomic `DB::transaction`, keys `firstOrCreate` on unique period/slug pairs, leaves Kabinet Asakusa `2026/2027` untouched (`is_active = true`), and aborts cleanly without overwriting edits or recreating deleted rows once `legacy_import_reboot_completed_at` or period `2025/2026` already exists (`AC-L1`).

4. **Verification Suite:**
   - Added [LegacyImportV3Test.php](../../../tests/Feature/LegacyImportV3Test.php) (`4` test cases verifying `--dry-run`, full dataset counts & links, strict 2nd-run idempotency preserving admin edits and deletions, PII/hygiene regex neutrality, file existence, WebP/size budgets, and logo hash immutability).

## VERIFICATION

| Criterion / Check | Status | Observed Evidence |
| --- | --- | --- |
| `AC-L1` Idempotent `legacy:import` & no overwrite | VERIFIED | `LegacyImportV3Test`: 2nd run preserves admin-edited work program title and keeps deleted member/activity/announcement deleted |
| `AC-L2` Zero migrations / schema untouched | VERIFIED | `git status --short` shows `0` files under `database/migrations/` |
| `AC-L3` Zero PII in JSON, images, & DB | VERIFIED | Automated regex assertions across `prodi-about.json`, `reboot-2025-2026.json`, `config/merchandise.php` passed; redacted posters & cropped Sertijab/Jacket inspected via `v3_verify_redactions*.jpg` |
| `AC-L4..L6` Archive active-period safety & settings | VERIFIED | `2025/2026` imported with `is_active=false`; `2026/2027` Asakusa active unchanged |
| `AC-V4` Logo SHA-256 baseline immutable | VERIFIED | Exact match verified via `Get-FileHash` & `LegacyImportV3Test` |
| Code formatting (`php vendor/bin/pint --test`) | VERIFIED | `{"tool":"pint","result":"passed"}` (`exit 0`) |
| Full Laravel test suite (`php artisan test`) | VERIFIED | `Tests: 67 passed (3501 assertions)` in `14.02s` |

## FILES_CHANGED

- `app/Console/Commands/LegacyImportCommand.php` (added)
- `app/Models/Announcement.php` (added `getAttachmentUrlAttribute()`)
- `config/merchandise.php` (added `Official PDH` & `Official Jacket`, `custom_whatsapp_url => null`)
- `database/data/legacy/prodi-about.json` (added)
- `database/data/legacy/reboot-2025-2026.json` (added)
- `resources/views/partials/responsive-image.blade.php` (subdirectory-aware `image/...` srcset resolver)
- `public/image/asakusa-*` (`27` files), `public/image/hmif-reboot-group*` (`6` files), `public/image/merchandise-*` (`12` files)
- `public/image/legacy/{members,activities,announcements}/*` (`123` files)
- `tests/Feature/LegacyImportV3Test.php` (added)
- `docs/redesign/reports/V3-report.md` (added)

## RISKS

- **Kabinet Asakusa individual member portraits & SK Konfirmasi (O2):** Intake folder contained no individual portraits for Kabinet Asakusa `2026/2027`; `/struktur` active tab will render clean monogram fallback cards on Phase V4 until photos are supplied, and public deployment remains gated on owner Sertijab confirmation (`O2`).
- **E-voting historical V1 color-token diff:** `git diff --stat c77925d` on e-voting PHP logic/controllers/models/migrations is empty (`0` changes); V1 Blade token replacements (`ballot.blade.php`, `index.blade.php`, `receipt.blade.php`) were previously approved in V1 and remain clean in `EVotingSecurityTest` (`4/4` passing).
- **Pre-existing PII in historical git commit `3beecad`:** Left unrewritten per owner decision `Q1`.
