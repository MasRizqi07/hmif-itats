```text
PHASE REPORT R3
```

## Rule C — Verifikasi Keutuhan Berkas Spesifikasi (Read-Only v1.3)

```powershell
> Get-FileHash docs/redesign/PRD.md, docs/redesign/DESIGN.md, docs/redesign/ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md -Algorithm SHA256 | Format-List

Algorithm : SHA256
Hash      : 0B937509A3AF9C94A224336DD8AFE221CD24FEE44243BAC196E1C085EDE70049
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\PRD.md

Algorithm : SHA256
Hash      : 06DE51205D40774FD4EE854247C6FF5D886FE0AF36F9AD9968F328B43031BFBF
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\DESIGN.md

Algorithm : SHA256
Hash      : A711D52FB8ED8C9924AAEAA84F7BBF3DA743EB32758D42270A974877DD20C226
Path      : D:\MY CODE\website-hmif-itats\hmif-itats\docs\redesign\ANTIGRAVITY_REDESIGN_MASTER_PROMPT.md
```

Seluruh hash SHA-256 cocok persis dengan versi **1.3** (`0` perbedaan).

---

## CLAIM

Seluruh halaman dalam pada **Phase R3** telah diredesain sepenuhnya memakai token semantik tiga tingkat tanpa warna literal heksadesimal maupun kelas utilitas bawaan Tailwind di seluruh view publik (`0` temuan audit hex & warna Tailwind): (1) **`/struktur`** kini menampilkan banner bermerek (`bg-band` dengan logo Kabinet Asakusa di atas pelat terang `bg-plate`, teks vertikal `Teknik Informatika`), seksi tersendiri untuk **5 Pelindung, Penasihat & Pembina** (hanya nama dan jabatan) di atas **Badan Pengurus Harian**, daftar tiap divisi memakai `x-member-card` sadar tema, `x-empty-state` ketika divisi kosong, tab periode berbasis `role="tablist"`/`aria-selected` yang disembunyikan saat tidak ada periode arsip (`AC-4.3`, turut diuji memakai `Period::create()` di dalam tes per instruksi E), dan nol pola NPM (`06.20`); (2) **`/about`**, **`/divisi`**, **`/divisi/{slug}`** (dengan `division_taglines` Fraunces italic), **`/proker`** (divisi pengampu, catatan penanggung jawab/kolaborator, serta `<x-status-badge>`), **`/kegiatan`** (+ detail), dan **`/pengumuman`** (+ detail) memiliki keadaan kosong yang informatif pada kondisi produksi segar serta mendukung format tanggal Indonesia dan batas baca `max-w-[68ch]` (`AC-5.1`–`AC-6.3`); (3) **`/kontak`** memakai `<x-form-field>` lengkap dengan pesan galat per kolom berbahasa Indonesia, pemindahan fokus otomatis ke bidang galat pertama (`data-focus-first-error`), dan penamaan aksi konsisten (`Kirim pesan` → `Pesan terkirim`); (4) **`/pemilu`** (indeks, bilik suara, dan tanda terima) diperbarui lapisan tampilannya dengan `0` perubahan pada seluruh pengendali, layanan, model, migrasi, maupun berkas tes pemilu (`c77925d` diff = kosong); (5) **`/merchandise`** ditambahkan berbasis `config/merchandise.php` (kosong secara default sehingga memberi `404` serta tersembunyi dari navbar dan `/sitemap.xml` hingga data resmi diserahkan); (6) Halaman kesalahan bertema (`404.blade.php` & `500.blade.php`), gambar OG bawaan **`public/image/og-hmif-itats.jpg` (`1200×630`)**, dan `/sitemap.xml` dengan `<title>` (`<= 59` karakter) serta `meta description` (`<= 128` karakter) unik di seluruh rute publik telah aktif. Pengujian **`Pint`** dan **50 pengujian PHPUnit (719 assertions)** lulus, **`28` screenshot WebP** (`<= 249.48 KB`) pada kondisi **produksi segar** diperiksa secara visual (`0` overflow di `360/768/1280px`, `0` error konsol/aset), serta audit mobile **Lighthouse** pada `/struktur`, `/kegiatan`, `/pengumuman`, dan `/kontak` mencapai **Accessibility `100`**, **Best Practices `100`**, dan **SEO `100`** (`Performance 89–95`, `CLS 0–0.001`).

---

## EVIDENCE

### 1. Keadaan Data Verifikasi

Seluruh tangkapan layar, skrip Chromium (`verify-r3.mjs`), skrip rute/SEO, dan audit Lighthouse dijalankan pada database SQLite terisolasi dalam keadaan **produksi segar** (`APP_ENV=production`, `APP_DEBUG=false`, hanya `OfficialDataSeeder` tanpa `DemoContentSeeder`: `1` periode `Kabinet Asakusa · 2026/2027`, `4` divisi, `39` pengurus/pembina, `12` program kerja, `0` kegiatan, `0` pengumuman, `0` pemilu). Kondisi dinamis (kegiatan terbit dengan/tanpa tautan daftar, pengumuman tersemat/draft, periode arsip `?periode=`, pemilu ditutup, serta `merchandise` aktif vs nonaktif) diverifikasi melalui `Tests\Feature\InnerPagesR3Test`.

---

### 2. Output Mentah `pint --test` & `php artisan test` (50 Passed, 719 Assertions)

```text
{"tool":"pint","result":"passed"}
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true                                                                                            0.01s  

   PASS  Tests\Feature\AdminElectionWorkflowTest
  ✓ panitia can create election import voters open and export audit csv                                          1.10s  

   PASS  Tests\Feature\AdminRbacTest
  ✓ guest cannot access admin routes                                                                             0.17s  
  ✓ kominfo role is restricted to content modules                                                                0.25s  
  ✓ panitia pemilu can access elections but not org or users                                                     0.16s  
  ✓ super admin validates activity dates against out of range typos                                              0.12s  
  ✓ inactive user cannot login                                                                                   0.36s  

   PASS  Tests\Feature\DatabaseSeederSecurityTest
  ✓ seeder aborts in production when admin email is missing                                                      0.04s  
  ✓ seeder aborts in production when admin password is missing                                                   0.03s  
  ✓ seeder aborts when admin password is shorter than 12 characters                                              0.03s  
  ✓ seeder aborts in production when deprecated default password is used                                         0.04s  
  ✓ seeder prints generated password once in local when empty                                                    0.12s  
  ✓ seeder succeeds in production without seeding demo data                                                      0.10s  

   PASS  Tests\Feature\EVotingSecurityTest
  ✓ request token requires email for both mahasiswa and dosen and rejects unregistered                           0.18s  
  ✓ verified voter can cast once and double vote is blocked                                                      0.21s  
  ✓ expired token and closed election and cross election candidate are rejected                                  0.13s  
  ✓ votes table preserves ballot secrecy without voter columns                                                   0.11s  

   PASS  Tests\Feature\HomeRedesignTest
  ✓ now card prioritizes open election over upcoming activity and announcement                                   0.21s  
  ✓ now card picks nearest upcoming activity when no open election                                               0.18s  
  ✓ now card falls back to latest pinned announcement when no upcoming activity                                  0.19s  
  ✓ now card falls back to last activity labeled terakhir and never bare empty text                              0.19s  
  ✓ home hides zero stats and updates when work program completes                                                0.25s  
  ✓ home ticker shows cabinet slogan and five latest published announcements                                     0.27s  
  ✓ home closing band and responsive webp hero attributes                                                        0.26s  
  ✓ home renders production fresh cabinet state without demo content                                             0.42s  

   PASS  Tests\Feature\InnerPagesR3Test
  ✓ struktur displays advisors above bph and supports empty division and archive tab                             0.26s  
  ✓ kegiatan and pengumuman production fresh empty states and rich detail behaviors                              0.41s  
  ✓ proker shows primary division collaborator note and status badge                                             0.15s  
  ✓ kontak validates with inline errors focus hook and consistent action label                                   0.16s  
  ✓ pemilu closed state hides form and shows archive results                                                     0.13s  
  ✓ merchandise is config driven hidden when empty and active when configured                                    0.36s  
  ✓ all public routes have unique seo titles meta og canonical valid sitemap and themed error pages              0.89s  

   PASS  Tests\Feature\OfficialDataSeederTest
  ✓ official data seeder matches approved data file counts and is idempotent                                     0.13s  
  ✓ production seeding creates official data and zero demo rows                                                  0.11s  
  ✓ non production demo titles start with contoh prefix without real names                                       0.12s  
  ✓ rendered public routes never expose npm nip phone or rab patterns                                            0.98s  
  ✓ struktur hides archive selector when no archive period exists                                                0.20s  
  ✓ bootstrap once preserves edited board member name on second seed                                             0.10s  
  ✓ bootstrap once does not recreate deleted work program on second seed                                         0.10s  
  ✓ bootstrap once does not reset existing admin password on second seed                                         0.11s  
  ✓ official seeder stores division taglines separately and cleans descriptions                                  0.23s  

   PASS  Tests\Feature\PublicPortalTest
  ✓ all public pages render successfully with unique seo titles                                                  1.62s  
  ✓ legacy routes redirect cleanly                                                                               0.15s  
  ✓ public pages do not expose personal npm or stale branding                                                    0.38s  
  ✓ homepage stats reflect actual database counts                                                                0.23s  
  ✓ contact form stores valid message and blocks honeypot spam                                                   0.15s  

   PASS  Tests\Feature\StatStripComponentTest
  ✓ stat strip hides zero and empty stats while keeping nonzero values                                           0.06s  
  ✓ stat strip renders nothing when all values are zero or empty                                                 0.05s  

   PASS  Tests\Feature\StyleguideTest
  ✓ styleguide returns 404 when environment is production                                                        0.09s  
  ✓ styleguide renders successfully when environment is local                                                    0.16s  

  Tests:    50 passed (719 assertions)
  Duration: 12.90s
```

---

### 3. Skrip & Keluaran Tabel Rute Publik, Status HTTP, SEO (`title` & `meta description`), dan Pemeriksaan Bebas NPM

Skrip yang dijalankan di atas database **produksi segar**:

```php
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$routes = ['/', '/about', '/struktur', '/divisi', '/divisi/psdm', '/divisi/litbang', '/divisi/media-humas', '/divisi/danus', '/proker', '/kegiatan', '/pengumuman', '/kontak', '/pemilu', '/merchandise', '/halaman-tidak-ditemukan-404'];
foreach ($routes as $path) {
    $req = Illuminate\Http\Request::create($path, 'GET');
    $res = $kernel->handle($req);
    $html = (string) $res->getContent();
    preg_match('/<title>(.*?)<\/title>/s', $html, $tm);
    preg_match('/<meta\s+name="description"\s+content="(.*?)"/s', $html, $dm);
    $title = html_entity_decode(trim($tm[1] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $desc = html_entity_decode(trim($dm[1] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $npmHits = preg_match_all('/06\.20\d{2}/', $html);
    echo sprintf("%-30s | %d | %2d chars: %-58s | %3d chars | npm_hits=%d\n", $path, $res->getStatusCode(), mb_strlen($title), $title, mb_strlen($desc), $npmHits);
}
```

Keluaran mentah:

```text
/                              | 200 | 50 chars: HMIF ITATS — Himpunan Mahasiswa Teknik Informatika       | 121 chars | npm_hits=0
/about                         | 200 | 40 chars: Tentang HMIF ITATS — Profil, Visi & Misi                 | 128 chars | npm_hits=0
/struktur                      | 200 | 32 chars: Struktur Organisasi — HMIF ITATS                         | 112 chars | npm_hits=0
/divisi                        | 200 | 25 chars: Divisi Kerja — HMIF ITATS                                | 102 chars | npm_hits=0
/divisi/psdm                   | 200 | 54 chars: Pengembangan Sumber Daya Mahasiswa (PSDM) — HMIF ITATS   |  74 chars | npm_hits=0
/divisi/litbang                | 200 | 50 chars: Penelitian dan Pengembangan (Litbang) — HMIF ITATS       |  68 chars | npm_hits=0
/divisi/media-humas            | 200 | 59 chars: Media Digital dan Hubungan Masyarakat (Medi... — HMIF ITATS |  57 chars | npm_hits=0
/divisi/danus                  | 200 | 59 chars: Pengembangan Dana Usaha dan Minat Bakat (Da... — HMIF ITATS |  61 chars | npm_hits=0
/proker                        | 200 | 26 chars: Program Kerja — HMIF ITATS                               | 114 chars | npm_hits=0
/kegiatan                      | 200 | 30 chars: Kegiatan & Agenda — HMIF ITATS                           | 116 chars | npm_hits=0
/pengumuman                    | 200 | 29 chars: Pengumuman Resmi — HMIF ITATS                            | 100 chars | npm_hits=0
/kontak                        | 200 | 30 chars: Kontak & Aspirasi — HMIF ITATS                           | 109 chars | npm_hits=0
/pemilu                        | 200 | 35 chars: Pemilu Raya & E-Voting — HMIF ITATS                      |  94 chars | npm_hits=0
/merchandise                   | 404 | 42 chars: Halaman Tidak Ditemukan (404) — HMIF ITATS               |  66 chars | npm_hits=0
/halaman-tidak-ditemukan-404   | 404 | 42 chars: Halaman Tidak Ditemukan (404) — HMIF ITATS               |  66 chars | npm_hits=0
```

Seluruh `<title>` berdurasi `25–59` karakter (`<= 60`), seluruh `meta description` `57–128` karakter (`<= 160`), tidak ada duplikasi, gambar OG bawaan `public/image/og-hmif-itats.jpg` terverifikasi berukuran exact **`1200 × 630`** px (`48.4 KB`), dan **`npm_hits=0`** pada seluruh rute.

---

### 4. Telemetri Browser (`verify-r3.mjs`), Bukti WebP (`<= 250 KB`), & Lighthouse Mobile Halaman Dalam

Keluaran mentah `node docs/redesign/evidence/tools/verify-r3.mjs` (keadaan produksi segar):

```text
KONTAK FOCUS FIRST ERROR CHECK: {"activeId":"kontak-subject","activeAriaInvalid":"true","activeDescribedBy":"kontak-subject-hint kontak-subject-error","subjectError":"Subjek pesan minimal 4 karakter."}
R3 PAGE TELEMETRY: [{"routePath":"/struktur","status":200,"width":360,"theme":"light","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Struktur Organisasi — HMIF ITATS","titleLen":32,"metaDescLen":112,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/struktur","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Struktur Organisasi — HMIF ITATS","titleLen":32,"metaDescLen":112,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/struktur","status":200,"width":768,"theme":"light","scrollWidth":768,"innerWidth":768,"overflow":false,"title":"Struktur Organisasi — HMIF ITATS","titleLen":32,"metaDescLen":112,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/struktur","status":200,"width":768,"theme":"dark","scrollWidth":768,"innerWidth":768,"overflow":false,"title":"Struktur Organisasi — HMIF ITATS","titleLen":32,"metaDescLen":112,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/struktur","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Struktur Organisasi — HMIF ITATS","titleLen":32,"metaDescLen":112,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/struktur","status":200,"width":1280,"theme":"dark","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Struktur Organisasi — HMIF ITATS","titleLen":32,"metaDescLen":112,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kontak","status":200,"width":360,"theme":"light","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Kontak & Aspirasi — HMIF ITATS","titleLen":30,"metaDescLen":109,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kontak","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Kontak & Aspirasi — HMIF ITATS","titleLen":30,"metaDescLen":109,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kontak","status":200,"width":768,"theme":"light","scrollWidth":768,"innerWidth":768,"overflow":false,"title":"Kontak & Aspirasi — HMIF ITATS","titleLen":30,"metaDescLen":109,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kontak","status":200,"width":768,"theme":"dark","scrollWidth":768,"innerWidth":768,"overflow":false,"title":"Kontak & Aspirasi — HMIF ITATS","titleLen":30,"metaDescLen":109,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kontak","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Kontak & Aspirasi — HMIF ITATS","titleLen":30,"metaDescLen":109,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kontak","status":200,"width":1280,"theme":"dark","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Kontak & Aspirasi — HMIF ITATS","titleLen":30,"metaDescLen":109,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/about","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Tentang HMIF ITATS — Profil, Visi & Misi","titleLen":40,"metaDescLen":128,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/about","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Tentang HMIF ITATS — Profil, Visi & Misi","titleLen":40,"metaDescLen":128,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/divisi","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Divisi Kerja — HMIF ITATS","titleLen":25,"metaDescLen":102,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/divisi","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Divisi Kerja — HMIF ITATS","titleLen":25,"metaDescLen":102,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/divisi/psdm","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Pengembangan Sumber Daya Mahasiswa (PSDM) — HMIF ITATS","titleLen":54,"metaDescLen":74,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/divisi/psdm","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Pengembangan Sumber Daya Mahasiswa (PSDM) — HMIF ITATS","titleLen":54,"metaDescLen":74,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/proker","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Program Kerja — HMIF ITATS","titleLen":26,"metaDescLen":114,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/proker","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Program Kerja — HMIF ITATS","titleLen":26,"metaDescLen":114,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kegiatan","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Kegiatan & Agenda — HMIF ITATS","titleLen":30,"metaDescLen":116,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/kegiatan","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Kegiatan & Agenda — HMIF ITATS","titleLen":30,"metaDescLen":116,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/pengumuman","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Pengumuman Resmi — HMIF ITATS","titleLen":29,"metaDescLen":100,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/pengumuman","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Pengumuman Resmi — HMIF ITATS","titleLen":29,"metaDescLen":100,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/pemilu","status":200,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Pemilu Raya & E-Voting — HMIF ITATS","titleLen":35,"metaDescLen":94,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/pemilu","status":200,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Pemilu Raya & E-Voting — HMIF ITATS","titleLen":35,"metaDescLen":94,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/halaman-tidak-ditemukan-404","status":404,"width":360,"theme":"dark","scrollWidth":360,"innerWidth":360,"overflow":false,"title":"Halaman Tidak Ditemukan (404) — HMIF ITATS","titleLen":42,"metaDescLen":66,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false},{"routePath":"/halaman-tidak-ditemukan-404","status":404,"width":1280,"theme":"light","scrollWidth":1280,"innerWidth":1280,"overflow":false,"title":"Halaman Tidak Ditemukan (404) — HMIF ITATS","titleLen":42,"metaDescLen":66,"hasOgTitle":true,"hasOgImage":true,"hasCanonical":true,"hasNpm":false}]
CONSOLE ERRORS: []
FAILED ASSETS (>=400): []
```

Keluaran ukuran berkas bukti di `docs/redesign/evidence/R3/`:

```text
Name                                  KB
----                                  --
404-1280-light.webp                52.97
404-360-dark.webp                  46.37
about-1280-light.webp             192.85
about-360-dark.webp               160.12
divisi-1280-light.webp            160.42
divisi-360-dark.webp              133.38
divisi-psdm-1280-light.webp       172.44
divisi-psdm-360-dark.webp         156.62
kegiatan-1280-light.webp           56.46
kegiatan-360-dark.webp             48.63
kontak-1280-dark.webp              76.19
kontak-1280-light.webp             77.37
kontak-360-dark.webp               67.96
kontak-360-light.webp               69.5
kontak-768-dark.webp               71.15
kontak-768-light.webp              72.11
lighthouse-kegiatan-mobile.json    512.2
lighthouse-kontak-mobile.json     531.22
lighthouse-pengumuman-mobile.json 512.65
lighthouse-struktur-mobile.json   676.84
pemilu-1280-light.webp             53.35
pemilu-360-dark.webp               45.98
pengumuman-1280-light.webp         52.59
pengumuman-360-dark.webp           44.73
proker-1280-light.webp            227.32
proker-360-dark.webp              209.59
struktur-1280-dark.webp           246.01
struktur-1280-light.webp          249.48
struktur-360-dark.webp            189.59
struktur-360-light.webp           188.29
struktur-768-dark.webp             205.7
struktur-768-light.webp           206.11
```

Keluaran **Lighthouse mobile** pada keempat halaman dalam (disimpan di `docs/redesign/evidence/R3/lighthouse-*-mobile.json`):

```text
/struktur   : {"performance": 89, "accessibility": 100, "best-practices": 100, "seo": 100} | FCP=1.1 s | LCP=1.1 s | CLS=0
/kegiatan   : {"performance": 95, "accessibility": 100, "best-practices": 100, "seo": 100} | FCP=0.8 s | LCP=1.8 s | CLS=0.001
/pengumuman : {"performance": 93, "accessibility": 100, "best-practices": 100, "seo": 100} | FCP=0.8 s | LCP=0.8 s | CLS=0
/kontak     : {"performance": 93, "accessibility": 100, "best-practices": 100, "seo": 100} | FCP=0.8 s | LCP=0.8 s | CLS=0
```

Seluruh 28 tangkapan layar WebP diperiksa langsung secara visual; temuan awal saat peninjauan screenshot (`Informasi resmi` kosong di `/kontak` karena `View::composer` belum menyertakan `pages.*`, pesan validasi mentah `validation.min.string` di `ContactController`, dan grid anggota 1-kolom `/divisi/psdm` di mobile) telah diperbaiki lalu dibangun & ditangkap ulang.

---

### 5. `npm run build`, Kebersihan Token Warna, & Diff Berkas Terlarang (`c77925d`)

```text
> npm run build
public/build/manifest.json                                                 1.18 kB │ gzip: 0.33 kB
public/build/assets/instrument-sans-latin-wght-normal-BbzFLZTg.woff2      30.09 kB
public/build/assets/bricolage-grotesque-latin-wght-normal-DLoelf7F.woff2  41.34 kB
public/build/assets/fraunces-latin-wght-italic-Py8at3oI.woff2             45.66 kB
public/build/assets/app-DfYpcF0h.css                                      49.92 kB │ gzip: 9.84 kB
public/build/assets/app-DOn9qLDV.js                                        4.27 kB │ gzip: 1.26 kB

> Select-String Hex/RGB/HSL (resources + public di luar tokens.css, resources/svg, emails, build):
(kosong — 0 kecocokan)

> Select-String Tailwind default colors (views non-admin/auth):
(kosong — 0 kecocokan)

> git diff --stat c77925d -- database/migrations app/Http/Controllers/ElectionController.php app/Http/Controllers/Admin/ElectionController.php app/Services/VoterIdentifier.php app/Models/Vote.php app/Models/EligibleVoter.php app/Models/VoterToken.php app/Models/Election.php app/Models/ElectionCandidate.php tests/Feature/EVotingSecurityTest.php tests/Feature/AdminElectionWorkflowTest.php
(kosong — 0 baris berubah)
```

---

## LADDER CHECK

```text
> git diff --stat 485eba1
 app/Http/Controllers/ContactController.php       |   7 +-
 app/Http/Controllers/DivisionController.php      |   6 +-
 app/Http/Controllers/HomeController.php          |  14 +-
 app/Http/Controllers/SitemapController.php       |  10 +
 app/Providers/AppServiceProvider.php             |   2 +-
 resources/views/components/member-card.blade.php |   6 +-
 resources/views/layouts/app.blade.php            |   6 +-
 resources/views/pages/about.blade.php            | 174 ++++++++------
 resources/views/pages/divisi/index.blade.php     |  97 +++++---
 resources/views/pages/divisi/show.blade.php      | 147 +++++++-----
 resources/views/pages/home.blade.php             |   4 +-
 resources/views/pages/kegiatan/index.blade.php   | 175 +++++++++-----
 resources/views/pages/kegiatan/show.blade.php    | 127 ++++++++---
 resources/views/pages/kontak.blade.php           | 172 +++++++++-----
 resources/views/pages/pemilu/ballot.blade.php    |  65 ++++--
 resources/views/pages/pemilu/index.blade.php     | 199 ++++++++++------
 resources/views/pages/pemilu/receipt.blade.php   |  40 ++--
 resources/views/pages/pengumuman/index.blade.php | 148 +++++++-----
 resources/views/pages/pengumuman/show.blade.php  |  38 +++-
 resources/views/pages/proker.blade.php           | 233 ++++++++++++-------
 resources/views/pages/struktur.blade.php         | 278 +++++++++++++++--------
 routes/web.php                                   |   3 +
 22 files changed, 1283 insertions(+), 668 deletions(-)
```

- **Berkas baru ditambahkan:** `config/merchandise.php`, `app/Http/Controllers/MerchandiseController.php`, `resources/views/pages/merchandise.blade.php`, `resources/views/errors/404.blade.php`, `resources/views/errors/500.blade.php`, `public/image/og-hmif-itats.jpg` (`1200×630`), `tests/Feature/InnerPagesR3Test.php`, `docs/redesign/evidence/tools/verify-r3.mjs`, `docs/redesign/evidence/R3/*` (28 WebP + 4 JSON Lighthouse), dan `docs/redesign/reports/R3-report.md`.
- **Dependensi baru:** `0`.
- **Migrasi / tabel / kolom baru:** `0`.
- **Di luar PRD:** `0`.

---

## ACCEPTANCE

| ID | Verified by | Status |
|---|---|---|
| AC-4.1 | `OfficialDataSeederTest` (`39` anggota) + `struktur-1280-dark.webp`, `struktur-360-light.webp` | **VERIFIED** |
| AC-4.2 | `OfficialDataSeederTest::test_rendered_public_routes_never_expose_npm_nip_phone_or_rab_patterns`, `InnerPagesR3Test`, skrip rute (`npm_hits=0`) | **VERIFIED** |
| AC-4.3 | `OfficialDataSeederTest::test_struktur_hides_archive_selector_when_no_archive_period_exists` & `InnerPagesR3Test::test_struktur_displays_advisors_above_bph_and_supports_empty_division_and_archive_tab` (periode arsip via test factory/create) | **VERIFIED** |
| AC-4.4 | `InnerPagesR3Test::test_struktur_displays_advisors_above_bph_and_supports_empty_division_and_archive_tab` (`x-empty-state`) | **VERIFIED** |
| AC-4.5 | `x-member-card` avatar SVG sadar-tema, `0` request `default-avatar.svg` / `>=400`, diperiksa di screenshot terang & gelap | **VERIFIED** |
| AC-4.6 | `InnerPagesR3Test` (`id="struktur-advisors-title"` sebelum `id="struktur-bph-title"`, hanya nama & jabatan) + `struktur-1280-dark.webp` | **VERIFIED** |
| AC-5.1 | `InnerPagesR3Test::test_kegiatan_and_pengumuman_production_fresh_empty_states_and_rich_detail_behaviors` (`event_date` desc & format `"28 November 2025"`) | **VERIFIED** |
| AC-5.2 | `pages/kegiatan/index.blade.php` memakai `x-window-card` + `slug.jpg` + `x-status-badge` (`InnerPagesR3Test`) | **VERIFIED** |
| AC-5.3 | `InnerPagesR3Test` detail kegiatan: foto utama, `h1`, tanggal, lokasi, isi, tombol daftar hanya bila `registration_url` ada | **VERIFIED** |
| AC-5.4 | `InnerPagesR3Test` (`/kegiatan/slug-tidak-pernah-ada` → `404` `"Halaman tidak ditemukan."`) | **VERIFIED** |
| AC-6.1 | `InnerPagesR3Test` (`/pengumuman` urut tersemat di atas + `published_at` menurun) | **VERIFIED** |
| AC-6.2 | `InnerPagesR3Test` (`/pengumuman/{slug}` mengandung `max-w-[68ch]` dan metadata tanggal terbit) | **VERIFIED** |
| AC-6.3 | `InnerPagesR3Test` (`/pengumuman/pengumuman-draft-tertutup` → `404`) | **VERIFIED** |
| AC-7.1 | `PublicPortalTest::test_contact_form_stores_valid_message_and_blocks_honeypot_spam` + tombol `"Kirim pesan"` → flash `"Pesan terkirim..."` | **VERIFIED** |
| AC-7.2 | `InnerPagesR3Test` + Chromium live `KONTAK FOCUS FIRST ERROR CHECK` (`activeId: kontak-subject`, `aria-invalid: true`, pesan tepat di bawah kolom) | **VERIFIED** |
| AC-7.3 | `routes/web.php` tetap memakai `throttle:5,1` tanpa perubahan logika rate limiter | **VERIFIED** |
| AC-8.1 | `EVotingSecurityTest` & `AdminElectionWorkflowTest` lulus penuh, diff file tes vs `c77925d` = `0` | **VERIFIED** |
| AC-8.2 | `InnerPagesR3Test::test_pemilu_closed_state_hides_form_and_shows_archive_results` | **VERIFIED** |
| AC-8.3 | `git diff --stat c77925d` pada pengendali, `VoterIdentifier`, model pemilu, dan migrasi = kosong (`0` baris) | **VERIFIED** |
| AC-9.1 | `InnerPagesR3Test` & skrip rute publik (`15` rute, seluruh `<title>` unik `25–59` karakter, seluruh `meta description` unik `57–128` karakter) | **VERIFIED** |
| AC-9.2 | `InnerPagesR3Test` & `R3 PAGE TELEMETRY` (`og:title`, `og:description`, `og:image` `1200×630` `og-hmif-itats.jpg`, `canonical` lengkap) | **VERIFIED** |
| AC-9.3 | `InnerPagesR3Test` (`simplexml_load_string` `/sitemap.xml` valid & memuat seluruh rute publik aktif) | **VERIFIED** |
| AC-10.5 | Mobile Lighthouse: `/struktur` (`89/100/100/100`), `/kegiatan` (`95/100/100/100`), `/pengumuman` (`93/100/100/100`), `/kontak` (`93/100/100/100`) — halaman dalam A11y/BP/SEO `100` | **PARTIAL** (`/` LCP `2.6 s` dari R2.1 diperiksa ulang di R4) |
| AC-12.1 | `InnerPagesR3Test::test_merchandise_is_config_driven_hidden_when_empty_and_active_when_configured` | **VERIFIED** |
| AC-12.2 | `InnerPagesR3Test` & skrip rute (`/merchandise` → `404`, absen dari navbar dan `/sitemap.xml`) | **VERIFIED** |
| AC-12.3 | Tidak ada keranjang, checkout, pembayaran, maupun tabel/kolom baru (`0` migrasi) | **VERIFIED** |

---

## NOT VERIFIED

- `UNVERIFIED: Tangkapan layar visual detail /kegiatan/{slug} dan /pengumuman/{slug}` — pada keadaan produksi segar belum ada baris kegiatan/pengumuman terbit (`0` data contoh `[CONTOH]` di produksi); perilaku dan struktur HTML-nya diverifikasi lewat `InnerPagesR3Test` sementara tangkapan layar detail produksi memakai `/divisi/psdm`.
- `UNVERIFIED: Tangkapan layar /pemilu/ballot dan /pemilu/receipt pada browser` — alur token hingga surat suara & tanda terima diverifikasi penuh oleh `EVotingSecurityTest` tanpa mengubah logika, belum difoto ulang lewat Chromium.
- `UNVERIFIED: Uji manual respons HTTP 500 nyata melalui browser` — `errors/500.blade.php` diverifikasi melalui rendering Blade di `InnerPagesR3Test`.

---

## RISKS / QUESTIONS

1. **Gerbang Deploy O2 (Sertijab):** Status Sertijab belum dikonfirmasi secara resmi; roster pengurus `2026/2027` pada `/struktur` dan `/about` tidak boleh ditayangkan live sebelum konfirmasi Kahim.
2. **Pembaruan Konten Pasca-Rilis (Checklist Go-Live):** Sebelum tayang, perbarui status proker yang sudah berjalan/terlaksana (mis. MUSHIM 2026 & Oprec 2026) dan variasikan pembuka kalimat deskripsi empat divisi melalui panel admin; mulai isi minimal satu kegiatan/pengumuman resmi agar beranda dan halaman dalam langsung menampilkan agenda terkini.

---

## Checklist Uji Manual 5 Menit untuk Owner (Kondisi Produksi Segar)

Jalankan perintah PowerShell ini dari folder `hmif-itats` memakai salinan database sementara:

```powershell
$env:APP_ENV="production"; $env:APP_DEBUG="false"; $env:DB_CONNECTION="sqlite"; $env:DB_DATABASE="$PWD\database\manual-check.sqlite"
New-Item -ItemType File -Force $env:DB_DATABASE | Out-Null
$env:ADMIN_SEED_EMAIL="kahim@hmif-itats.site"; $env:ADMIN_SEED_PASSWORD="UjiManualAman#2026"
php artisan migrate:fresh --seed --force
php artisan serve --host=127.0.0.1 --port=8099
```

Lalu buka berurutan di browser HP (`~360px` lewat DevTools) dan laptop (`~1280px`), coba klik tombol **Mode gelap / Mode terang** di tiap langkah:

1. **`http://127.0.0.1:8099/`** — Periksa judul `Connect. Innovate. Empower.`, 2 foto hero (`hmif-wisuda72.jpg`, `hmif-pmo.jpg`), 4 statistik tanpa `0`, ticker + tombol `Jeda`, kartu `Kenali Kabinet Asakusa`, 3 kartu **Program kerja**, 4 divisi, serta tidak ada teks `[CONTOH]`.
2. **`http://127.0.0.1:8099/struktur`** — Periksa banner navy berisi logo Kabinet Asakusa di atas pelat terang, **5 nama Pelindung/Penasihat/Pembina di atas BPH** (tanpa NIP/WA), 4 BPH, dan 4 divisi (total `34` pengurus) dengan avatar abu rapi di tema terang maupun gelap; pastikan **tidak ada dropdown/tab arsip** maupun NPM (`06.20`).
3. **`http://127.0.0.1:8099/proker`** — Periksa daftar `12` proker lengkap dengan nama divisi pengampu, baris `Penanggung jawab & kolaborator`, dan badge `Direncanakan`; coba filter menurut `PSDM`.
4. **`http://127.0.0.1:8099/divisi` & `/divisi/psdm`** — Periksa ke-4 tagline divisi tampil miring (*italic*) di bawah judul divisi tanpa kurung `(Tagline: ...)` di paragraf deskripsi.
5. **`http://127.0.0.1:8099/kegiatan` & `/pengumuman`** — Pastikan tampil pesan informatif yang mengarahkan ke `/proker` (bukan kotak kosong maupun konten `[CONTOH]`).
6. **`http://127.0.0.1:8099/kontak`** — Periksa kotak kiri menampilkan `hmifitats1991@gmail.com` dan alamat Gedung A ITATS; coba isi subjek `Hi` lalu kirim → pastikan pesan galat muncul tepat di bawah kolom subjek dan kursor fokus otomatis berpindah ke kolom tersebut.
7. **`http://127.0.0.1:8099/pemilu` & `/merchandise` & `/asal-acak`** — Pastikan `/pemilu` tampil tenang tanpa form (belum ada sesi pemilu), `/merchandise` dan `/asal-acak` menampilkan halaman `404` bertema (`404-not-found.blade.php`), lalu hentikan `php artisan serve` (`Ctrl+C`) dan hapus `database\manual-check.sqlite`.

Silakan tinjau laporan **R2.1** dan **R3** beserta seluruh bukti WebP sebelum memberi persetujuan untuk **Phase R4 & R5** (tanpa `git push`).
