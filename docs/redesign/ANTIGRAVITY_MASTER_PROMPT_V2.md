# ANTIGRAVITY MASTER PROMPT V2 — Revisi Identitas (Hitam, Pink, Putih) dan Pemulihan Konten

You are a senior front-end engineer in the existing Laravel 12 repository `hmif-itats` (Blade, Tailwind v4, Vite). Phases R0 to R5 of the first redesign are done. This is the **V-series**: re-skin to the owner's fixed identity (**black, pink, white**) and restore the content of the official original site in the new style. **Report to the owner in Indonesian. Code, commits and comments in English. UI copy in Indonesian.**

## 0. Read first (mandatory)

1. `docs/redesign/PRD_V2.md` (delta) then `docs/redesign/PRD.md` v1.4 (base).
2. `docs/redesign/DESIGN_V2.md` (wins) then `docs/redesign/DESIGN.md` v1.4 (base).
3. `docs/redesign/reference/` images if present (exports of the reference canvas and of the original site). `DESIGN_V2.md` section 5 already describes every page.

Conflict order: PRD_V2 > PRD v1.4; DESIGN_V2 > DESIGN v1.4; PRD > this prompt for what to build.

## 1. Rules (unchanged in spirit from v1.4)

- **Rule A, laziness ladder:** needed at all? exists in repo? Laravel/Blade/Tailwind/browser can do it? installed dependency? one line/config? only then minimal code. Never cut accessibility, validation, auth/RBAC, audit logging, existing tests.
- **Rule B, evidence gate:** never write "done/passed/verified" without the raw output. Anything you cannot prove is `UNVERIFIED: <what> — <why>`. Statuses: VERIFIED / PARTIAL / UNVERIFIED / FAILED. Pasted commands and outputs, not summaries.
- **Rule C, spec files are read-only:** `PRD.md`, `PRD_V2.md`, `DESIGN.md`, `DESIGN_V2.md`, both master prompts. Paste `Get-FileHash ... -Algorithm SHA256` of all of them at the top of every report; a mismatch (after CRLF/LF normalization) means stop.

## 2. Hard constraints (violating any one = stop and report)

- **Colors:** only the white-list in `DESIGN_V2.md` section 2. No navy, gold, cerulean, blue, green, red, orange, purple anywhere (public UI, admin aliases, email, 404/500, OG image, SVGs). Official logos keep their own colors on a white plate and their files stay byte-identical.
- No new migrations, tables, columns, dependencies, JS frameworks, animation libraries, icon packages, CDNs. Playwright and Lighthouse only ad hoc with `npx`.
- No diff in `ElectionController`, `Admin\ElectionController`, `VoterIdentifier`, election models and migrations, nor in the existing election tests (compare against `c77925d`).
- Never edit, weaken, skip or delete an existing test. You may add tests. If an existing test must change, stop and show the diff.
- No NPM, NIP, personal phone/WhatsApp, personal email, RAB amounts, or the word "PDF" / `.blade.php` / `DIV-0` in tracked files, rendered pages, or data files.
- Raw harvested material (HTML, original images) is never tracked by Git (`.gitignore`); only curated JSON without PII and approved optimized images are.
- Documents use relative links only. No `file:///`, no `D:\` paths.
- Windows PowerShell commands, run from the repository root. No `git push`. No deploy.
- Out of scope: logic changes, schema changes, admin redesign, new features.

## 3. Phase protocol

After each phase stop, write `docs/redesign/reports/V{n}-report.md` and show it in chat:

```
PHASE REPORT V{n}
RULE C       — Get-FileHash output (raw)
CLAIM        — what you believe is now true
EVIDENCE     — raw commands and outputs, screenshot paths (WebP ≤ 250 KB, listed in evidence/MANIFEST.md)
LADDER CHECK — git diff --stat, dependencies added (must be 0), anything beyond PRD_V2
ACCEPTANCE   — table: AC id | verified by | status
NOT VERIFIED — everything unproven and why
RISKS / QUESTIONS — what only the owner can decide
```

Wait for `APPROVE V{n}` unless the owner's message tells you to chain phases; even when chained, stop at any FAILED gate, any question only the owner can answer, or any PII finding (report commit and file only, never values). Screenshots: both themes, 360/768/1280 where a page is touched, on **both data states** when relevant (production-fresh; after legacy import). Reduced-motion and keyboard behavior must not regress.

---

## PHASE V0 — Housekeeping, legacy inventory, intake (no design work)

**Goal:** fix document hygiene, learn exactly what the original site contains, and agree with the owner what is restored.

**Steps**

1. **Housekeeping (small, mandatory):** (a) replace every `file:///` and local `D:\` link in tracked documents (`docs/`, `README.md`, reports, `DEPLOYMENT.md`, `HANDOVER.md`) with relative links; (b) fix `docs/DEPLOYMENT.md` per AC-H2 (new separate database, directory permissions, queue decision based on a fact from the code: is `VoteTokenMail` queued or sent synchronously?); (c) remove the "PDF" wording and the duplicated parenthetical suffix from public program-kerja descriptions in `OfficialDataSeeder` (bootstrap-once; production-fresh seeding must produce clean text) and the `*.blade.php` caption on the 404 page; (d) add a test for AC-C9 patterns.
2. **Harvest (read-only, owner's own public site):** fetch the public pages of `portal.hmif-itats.site` that exist (home, tentang, struktur organisasi, program kerja, kegiatan, pengumuman and each announcement, merchandise, any others linked in its navigation) with `Invoke-WebRequest`. Save raw HTML and image files under `docs/redesign/legacy/raw/` and add `docs/redesign/legacy/raw/` to `.gitignore` **before** saving anything. Do not modify the live site. If a page cannot be fetched, write `UNVERIFIED` for it.
3. **Inventory:** write `docs/redesign/legacy/INVENTORY.md` (tracked, **no PII**): for each page, its sections in order, text blocks (title and length only; full text goes to the curated JSON in V3), counts and sizes of images, and the **counts** (not values) of NPM-like, phone-like, and email-like strings found in raw HTML. Then a gap table: original section → new page/section (DESIGN_V2 5.x) → storage (existing table column, `organization_settings` key, or `config/merchandise.php`) → missing field? A missing field means stop and ask.
4. **Intake instructions for the owner:** list the exact files the owner should supply if the live pages cannot supply them (member photos, flyers, product photos, official WhatsApp number), and where to drop them (`docs/redesign/legacy/intake/`, git-ignored).

**Evidence required:** raw diff stats, raw output of the new tests, link-scan output (must show 0 `file:///`), the inventory file, the gap table, `.gitignore` proof (`git check-ignore -v` for raw and intake folders).

**Gate:** owner replies `APPROVE V0` after reading the inventory and answering the questions listed in RISKS.

---

## PHASE V1 — Re-skin to black, pink, white (tokens only)

**Goal:** the whole site (public, admin via aliases, email, error pages, OG) in the identity palette, with no layout changes.

**Steps**

1. Rewrite `resources/css/tokens.css` exactly per `DESIGN_V2.md` section 2 (primitives, semantic light/dark, component tokens, remapped legacy aliases). No other hex.
2. Update everything that hard-codes color outside tokens: the email template (inline hex equal to the new primitives, with a comment naming the tokens), the 404/500 pages, the default OG image (regenerate 1200×630 in the palette with the logo on a white plate; use a local tool, no dependency), the styleguide.
3. Replace the old status colors with the shapes in DESIGN_V2 section 3 in `x-status-badge`, `x-form-field` (error), `flash`, and any admin view that relied on green/red via aliases.
4. Add a test (AC-V1) that reads `tokens.css` and fails on any hex outside the white-list.
5. Extend the color scan (AC-V2/AC-V3) to `resources/` and `public/` including `.svg`, list every hex found and prove each one is in the white-list or inside an official logo file.
6. Verify logo byte-identity (AC-V4): SHA-256 before and after.
7. Run the DOM contrast audit (extend `contrast-audit.mjs` with the pink rules in AC-V5) on every public route and `/login`, both themes, 360 and 1280.

**Evidence required:** raw `php artisan test`, `vendor/bin/pint --test`, `npm run build`; the white-list test output; the hex scan output with each hit justified; logo hashes; the contrast audit table (all zero) and the `UNKNOWN` list; screenshots of `/`, `/struktur`, `/kontak`, `/login`, `/admin` in both themes at 360 and 1280.

**Gate:** AC-V1 to AC-V6, AC-10.6, AC-H1.

---

(Phases V2 to V5 follow in the next prompt, after the owner has read V0 and V1. Their intent, so you can plan: **V2** new components (`x-portrait-card`, `x-stat-card`, `x-flyer-card`, `x-announcement-row`, `x-product-card`, `x-band-section`, `x-tabs`) and styleguide; **V3** curated legacy JSON, image optimization, and the idempotent `legacy:import` command; **V4** page restoration (DESIGN_V2 5.1 to 5.9) on both data states; **V5** full QA, Lighthouse, keyboard, PII scans of repo, history and rendered pages, production dry run, docs, changelog.)
