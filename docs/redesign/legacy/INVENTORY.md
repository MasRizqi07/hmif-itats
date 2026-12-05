# Inventaris Situs Resmi Lama (`portal.hmif-itats.site`) & Analisis Kesenjangan V0

Dipanen secara *read-only* ke `docs/redesign/legacy/raw/` (diabaikan Git melalui `.gitignore`) pada **5 Desember 2026**. Sesuai aturan privasi `PRD_V2.md`, berkas ini **tidak memuat satu pun nilai PII** (hanya judul/seksi, panjang blok teks, ukuran aset, dan *jumlah* kecocokan pola).

---

## 1. Ringkasan Panen URL & Aset

- **Total berkas HTML terpanen:** `42` berkas (`raw/pages/`).
- **Rute utama & detail berhasil (`HTTP 200`):**
  - `/` (`home.html`, `32,790 B`)
  - `/tentang` (`tentang.html`, `40,793 B`)
  - `/struktur-organisasi` (`struktur-organisasi.html`, `63,006 B`, periode aktif Kabinet Reboot `2025/2026` + opsi arsip `Kabinet Pacul 2026/2027`)
  - `/program-kerja` (`program-kerja.html`, `79,501 B`)
  - `/kegiatan` (`kegiatan.html`, `58,946 B`) + **10** halaman detail (`/kegiatan/{slug}`, masing-masing `27,360–29,875 B`)
  - `/pengumuman` (`pengumuman.html`, `72,662 B`) + **9** halaman detail (`/pengumuman/{slug}`, masing-masing `32,632–34,165 B`)
  - `/merchandise` (`merchandise.html`, `36,675 B`) + **2** halaman detail produk (`29,992–30,525 B`) + **12** rute order/ukuran (`32,527–32,591 B`)
  - `/pemilu` (`pemilu.html`, `45,473 B`)
- **Rute portal baru yang mengembalikan `HTTP 404` di situs lama (`UNVERIFIED` di situs lama):** `/about`, `/struktur`, `/proker`, `/berita`, `/kontak`, `/program` (karena situs lama memakai `/tentang`, `/struktur-organisasi`, `/program-kerja`, dan CTA kontak mengarah ke Instagram).
- **Total aset gambar terunduh (`HTTP 200`):** `50` berkas (`raw/assets/`, total ~`87,869 KB` / ~`85.8 MB` sebelum optimasi):
  - `image/` (`3` berkas: `1,736.7 KB` — `hima-infor.png`, `icon-hmif.png`, `wisuda72.png`)
  - `storage/about_pages/` (`1` berkas: `1,091.6 KB`)
  - `storage/activity_reports/` (`8` berkas: `8,962.2 KB`)
  - `storage/work_programs/` (`1` berkas: `273.6 KB`)
  - `storage/announcements/` (`9` berkas flyer: `3,883.9 KB`)
  - `storage/members/` (`24` berkas potret PNG besar: `69,933.2 KB` / ~`2.8–3.1 MB` per berkas)
  - `storage/merchandises/` (`2` berkas produk: `1,963.9 KB`)
  - Placeholder SVG/PNG URL `/1200x600`, `/600x400` (`2` berkas: `7.1 KB`)
- **Aset gagal diunduh (`HTTP 403 Forbidden`, `UNVERIFIED`):**
  1. `storage/about_pages/kRbZq5aBN5qianChK1WnnMxMbPiLrcekqE5Bgm10.jpg` (gambar latar hero Visi & Misi Program Studi di `/tentang`).
  2. `storage/members/dNjjMiigFLhyJs8NFYE8CMJYuncVIU9P7G6smseq.jpg` (potret Bendahara Umum Kabinet Reboot `Rizka Amalia` di `/struktur-organisasi`).

---

## 2. Inventaris Halaman Per Seksi & Jumlah Pola PII di HTML Mentah

*(Email organisasi resmi `hmifitats1991@gmail.com` muncul `1x` di footer setiap halaman dan dihitung pada kolom `email-like` di bawah.)*

| Halaman Mentah | Urutan Seksi & Judul Blok Teks (Panjang Teks) | Gambar & Ukuran Total | Pola PII Terhitung *(nilai tidak dicatat)* |
|---|---|---|---|
| **Beranda** (`home.html`, `32,790 B`) | `nav` (7 tautan + CTA Hubungi Kami); `sec 1` Hero (`469` char: headline, `Sekilas Angka` `10+`/`6`/`27+`, `Kegiatan Terdekat`, `Pengumuman Terbaru`); `sec 2` `Jelajahi HMIF` (`375` char: 5 kartu); `sec 3` `Program Unggulan`, `Kegiatan Terbaru`, `Pengumuman & Berita` (`295` char); `footer` (`Instagram`, `LinkedIn:#`, `YouTube:#`). | `3` tag `<img>` (`1,736.7 KB` total) | `npm-like: 0`, `phone-like: 0`, `email-like: 1` (`0` non-org) |
| **Tentang** (`tentang.html`, `40,793 B`) | `sec 1` `Mengenal Lebih Dekat HMIF ITATS` (`220` char); `sec 2` `Visi & Misi Program Studi` (`1,378` char — Visi + 5 butir Misi, blok terkurasi `1,445` char); `sec 3` `Visi & Misi Kabinet REBOOT` (`776` char — Visi Utama + 4 Misi); `sec 4` BPH kosong (`Belum ada informasi`); `sec 5` `Punya Pertanyaan Lain?` (`128` char). | `5` tag `<img>` (`4` terunduh `3,919.9 KB`; `1` aset `kRbZq5...jpg` **`403`**) | `npm-like: 0`, `phone-like: 0`, `email-like: 1` (`0` non-org) |
| **Struktur Organisasi** (`struktur-organisasi.html`, `63,006 B`) | `sec 1` Banner `Fungsionaris Kabinet Reboot Periode 2025/2026` (`245` char + pemilih periode `Kabinet Pacul 2026/2027` & `Kabinet Reboot 2025/2026`); `sec 2` `Pengurus Inti` (`4` pengurus, `299` char); `sec 3` `Penelitian dan Pengembangan` (`5` pengurus, `459` char); `sec 4` `Pengembangan Sumber Daya Manusia` (`9` pengurus, `460` char); `sec 5` `Media Digital dan Hubungan Masyarakat` (`7` pengurus, `386` char); `sec 6–8` `Dana dan Usaha`, `Pengembangan Minat dan Bakat`, `Pengembangan dan Sistem Digital` (`0` anggota, `71–115` char); `sec 9` `Ingin menjadi bagian dari kami?` (`148` char). | `25` tag `<img>` anggota (`24` terunduh `69,933.2 KB`, `1` potret **`403`**, `2` anggota tanpa foto) | **`npm-like: 27`**, `phone-like: 0`, `email-like: 1` (`0` non-org) -> *wajib dibersihkan 100% sebelum JSON/DB* |
| **Program Kerja** (`program-kerja.html`, `79,501 B`) | `sec 1` Header `Program Kerja` (`10` total proker berstatus `selesai`); daftar + panel rincian Alpine (`Deskripsi Program`, `Ketua Program`, `Tim Pelaksana`, `Informasi Program`, `Progress Program`, `Dokumentasi`) untuk 10 program kerja Kabinet Reboot `2025/2026`. | `5` tag `<img>` (`558.1 KB` referensi utama; gambar dokumentasi terbagi ke `/kegiatan`) | `npm-like: 0`, `phone-like: 0`, `email-like: 1` (`0` non-org) |
| **Kegiatan (Recap)** (`kegiatan.html`, `58,946 B` + `10` halaman detail) | `sec 1` `Recap Kegiatan Himpunan Mahasiswa` (`205` char); `sec 2` Pita 4 statistik (`10 Program Kerja Selesai`, `351+ Mahasiswa Terlibat`, `7 Mitra Kerjasama`, `8 Bulan Aktif` — `231` char); `sec 3` Grid `Program Kerja yang Telah Selesai` berisi `10` kartu (`4,551` char total) menuju `10` halaman detail (`1` galeri dokumentasi + `Informasi Program`). | `kegiatan.html`: `12` tag `<img>` (bersama gambar detail: `18` berkas terunduh `18,482.6 KB`) | `npm-like: 0`, `phone-like: 0`, `email-like: 1` (`0` non-org) pada list maupun `10` detail |
| **Pengumuman & Berita** (`pengumuman.html`, `72,662 B` + `9` halaman detail) | Daftar `9` pengumuman berbaris (tanggal, chip kategori, judul, kutipan, `Baca selengkapnya ->`) menuju `9` halaman detail (`Rekap Pengumuman Lainnya` di sidebar). | `9` flyer `/storage/announcements/*` terunduh penuh (`3,883.9 KB` total) | List: `npm:0, phone:0, email:1`. Pada `3` halaman detail (`Bakti Sosial` = `3`, `Coding Competition` = `2`, `Open PO PDH` = `2`): **total `7` pola nomor narahubung** -> *wajib dibersihkan saat kurasi V3* |
| **Merchandise** (`merchandise.html`, `36,675 B` + `2` produk + `12` order/size) | `sec 1` `Koleksi HMIF ITATS` (`142` char); `sec 2` Grid `2` produk: `Official PDH Teknik Informatika ITATS` (`Rp 135.000`, `S–XXL`) & `Official Jacket HMIF ITATS` (`Rp 180.000`, `S–XXL`) (`1,070` char); `sec 3` `Pemesanan Custom` (`175` char + tombol WhatsApp). | `2` gambar produk (`1,963.9 KB` total; `83.2 KB` WebP PDH & `1,880.7 KB` JPG Jaket) | List: **`phone-like: 1`** (`wa.me` di tombol custom). Rute `/order`: **`1` `phone-like` + `1` email contoh** per halaman, plus `2` `href="#"` |
| **Pemilu** (`pemilu.html`, `45,473 B`) | `Pemilihan Ketua Umum HMIF ITATS 2026/2027` (2 kandidat + `Konfirmasi Suara Voting`). *(Tidak diimpor oleh `legacy:import`; dipertahankan modul E-Voting repo saat ini).* | `6` tag `<img>` | `npm-like: 4`, `email-like: 2` (`1` placeholder contoh) |

---

## 3. Tabel Kesenjangan (*Gap Mapping*) Situs Asli -> `DESIGN_V2` & Skema Database Saat Ini

Sesuai `AC-L2`, **tidak ada perubahan skema, tabel, maupun kolom database** (`0` migrasi). Pemetaan penyimpanan seluruh konten situs asli ke model/tabel dan konfigurasi yang sudah ada:

| Seksi / Konten Asli | Target `DESIGN_V2` §5.x | Penyimpanan di Repo Saat Ini | Status Kecocokan & Catatan Kekurangan |
|---|---|---|---|
| Hero Beranda & Statistik Asakusa | §5.1 Beranda (`x-window-card`, `x-stat-strip`) | `organization_settings` (`hero_headline`, `hero_subtitle`), `divisions`, `board_members`, `work_programs`, `public/image/` | **Siap.** Tambahkan foto dokumentasi MUSHIM/Sertijab Asakusa dari `intake/` setelah disensor SK-nya & dioptimasi WebP (`<= 180 KB`). |
| Seksi `Pengumuman dan Berita` (3–4 flyer di Beranda) | §5.1 & §5.6 (`x-flyer-card`, `x-announcement-row`) | `announcements` (`period_id`, `attachment_path`, `category`, `published_at`, `excerpt`, `content`, `is_pinned`, `is_published`) | **Siap.** Kolom lengkap (`9` flyer arsip dari `raw/assets/` perlu konversi WebP `<= 120 KB` & hapus `7` nomor telepon di body teks). |
| Tentang: (a) Pengenalan + Foto Kelompok | §5.2 (a) | `organization_settings` (`org_name`, `about_*` bila perlu) + `public/image/` | **Siap.** Foto kelompok terunduh `HTTP 200` (`oA9PdM...jpg`). |
| Tentang: (b) **Visi & Misi Program Studi** | §5.2 (b) | `organization_settings` (`prodi_vision`, `prodi_mission` JSON) — atau teks terkurasi resmi | **Tidak perlu kolom baru** (`organization_settings.value` bertipe `text`). Gambar latar `kRbZq5...jpg` `403` -> tidak krusial (kartu putih bersih sesuai `DESIGN_V2`), teks `1,445` char terpanen lengkap (**menunggu konfirmasi owner**). |
| Tentang: (c) Visi & Misi Kabinet Asakusa & (d) BPH 4 Potret | §5.2 (c), §5.2 (d) | `periods` (`vision`, `mission`), `board_members` (`is_core`, `photo_path`) | **Kekurangan aset foto (Intake):** 4 foto potret BPH (dan anggota divisi) **Kabinet Asakusa `2026/2027`** belum ada; memakai fallback monogram `x-portrait-card` hingga foto diserahkan ke `intake/`. |
| Struktur Organisasi: Tab Arsip `2025/2026 · Kabinet Reboot` + 6 Divisi + 27 Pengurus | §5.3 (`x-tabs`, `x-portrait-card`) | `periods` (`is_active=false`), `divisions` (6 divisi lama), `board_members` (`photo_path` relatif, tanpa NPM) | **Siap secara skema.** Catatan: `1` anggota (`Rizka Amalia`, Bendahara Umum) potretnya `403` -> fallback monogram; `2` anggota tanpa foto di situs asli -> monogram. Perlu **izin owner (`PRD_V2` V4)** atas impor foto arsip 2025/2026. |
| Program Kerja: Filter Periode + `10` Proker Terlaksana Kabinet Reboot | §5.4 (`x-status-badge`, filter periode) | `work_programs` (`period_id`, `division_id`, `title`, `slug`, `description`, `status='completed'`, `target_date`, `realized_at`, `target_participants`) | **Siap 100%.** Semua kolom sudah ada (`realized_at` dan `target_participants` tersedia). |
| Kegiatan (Rekap): Pita Statistik `10 / 351+ / 7 / 8` **Berlabel Periode Reboot** | §5.5 (`x-stat-card`) | `work_programs` (`sum(target_participants)` = `353` -> `351+`, count `completed` = `10`) + **`organization_settings` (`period_recap_metrics` JSON keyed by `2025/2026` untuk `partners_count: 7`, `active_months: 8`, `participants_label: "351+"`)** | **Siap tanpa kolom baru** (`AC-L2`). Wajib tampil berlabel `"Kabinet Reboot · 2025/2026"` (`PRD_V2` V3). |
| Kegiatan (Rekap): Grid `10 Program Kerja yang Telah Selesai` (`foto + judul + tanggal + peserta`) | §5.5 (`activities` + detail) | `activities` (`period_id`, `work_program_id`, `title`, `slug`, `category`, `event_date`, `summary`, `content`, `cover_image`) + relasi `workProgram->target_participants` | **Siap.** Mengaitkan `activities.work_program_id` ke `work_programs.id` menyuplai jumlah peserta (`target_participants`) ke kartu/detail kegiatan **tanpa menambah kolom baru pada `activities`**. |
| Merchandise (`Official PDH` & `Official Jacket` + Custom WA) | §5.7 (`x-product-card`) | [`config/merchandise.php`](../../../config/merchandise.php) + kunci item (`name`, `price`, `photo`, `order_url`, `description`, `sizes`, `stock`, `category`) + `organization_settings` / config untuk `custom_whatsapp_url` | **Butuh keputusan owner (Q3):** `config/merchandise.php` bisa memuat metadata ukuran & stok tanpa perubahan DB, namun aktivasi `/merchandise` & tombol WhatsApp **ditunda/404** sampai daftar item, URL pesan resmi, dan **nomor WA resmi organisasi** disetujui owner. |
| Kontak & Footer (`LinkedIn`, `YouTube`, Email, Alamat) | §5.8 Kontak | `organization_settings` (`email`, `address`, `instagram_url`, `linkedin_url`, `youtube_url`) | **Siap.** Di situs lama `LinkedIn` & `YouTube` bernilai `#` -> tetap dikosongkan dan tidak dirender sampai URL resmi ada (`AC-C8`). |

---

## 4. Instruksi & Daftar *Intake* yang Masih Dibutuhkan dari Owner

Folder drop mentah (diabaikan Git): **`docs/redesign/legacy/intake/`**.

Saat ini sudah tersedia di `intake/` (dari 10 berkas terbaru): `Poster Pre-Order PDH Informatika.png` + `4` foto MUSHIM & Sertijab Kabinet Asakusa. Kekurangan yang perlu dikonfirmasi atau dilengkapi bila ingin ditayangkan:

1. **Persetujuan Impor Foto Pengurus Lama (`2025/2026`):** Konfirmasi apakah `24` foto pengurus Kabinet Reboot yang sudah terpanen ke `raw/assets/storage/members/` disetujui tayang di tab arsip `/struktur`, dan (opsional) unggah foto `Rizka Amalia` bila ada karena URL situs lamanya mengembalikan `HTTP 403`.
2. **Foto Pengurus Kabinet Asakusa (`2026/2027` — Opsional):** Saat ini belum ada foto potret perorangan pengurus Asakusa `2026/2027` di `intake/`. Selama belum diserahkan, `x-portrait-card` otomatis menampilkan monogram inisial rapi (`AC-C3`). Jika ingin berfoto, taruh berkas foto bernama `<slug-atau-nama>.jpg/.png` ke `docs/redesign/legacy/intake/asakusa-members/`.
3. **Konfirmasi `Poster Pre-Order PDH` & Item Merchandise:** Konfirmasi apakah `Official PDH` (memakai gambar resmi `Poster Pre-Order PDH Informatika.png` atau foto baju produk) + `Official Jacket` (dari situs lama) disetujui aktif di `config/merchandise.php` beserta **tautan/URL pemesanan resmi** (`order_url`) dan **nomor WhatsApp resmi organisasi** (bukan nomor pribadi pengurus) bila tombol *Pemesanan Custom* akan diaktifkan.
4. **URL Resmi Media Sosial Lainnya (Opsional):** Tautan resmi `LinkedIn` / `YouTube` HMIF ITATS bila ada; bila belum ada, hanya `Instagram (@hmif_itats)` yang tampil (`AC-C8`).
5. **Pengganti Foto Latar `/tentang` yang `HTTP 403` (Opsional):** `oA9PdM...jpg` (foto kelompok) sudah berhasil diunduh, sehingga ketiadaan `kRbZq5...jpg` tidak menghambat layout §5.2.
