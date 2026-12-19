# Panduan Admin Website HMIF ITATS

> Untuk pengelola konten (Divisi Media/Kominfo), Sekretaris, Panitia Pemilu, dan Kahim. Seluruh izin peran, nama kolom, batas panjang, dan perilaku form pada panduan ini telah diverifikasi langsung terhadap kode aplikasi dan panel admin.

## 1. Masuk dan peran

- Alamat masuk: `/login` di domain situs (alamat lama `/login-guest` otomatis dialihkan `301` ke `/login`). Batas percobaan masuk adalah `6` kali per menit (`throttle:6,1`). Gunakan akun pengurus pribadi; **jangan berbagi akun.**
- Keluar melalui tombol **"Keluar dari Panel"** di bagian bawah bilah samping, lalu konfirmasi di jendela keluar. Jangan memakai komputer umum tanpa keluar.
- Middleware `EnsureUserHasRole` (`app/Http/Middleware/EnsureUserHasRole.php`) memeriksa bahwa pengguna telah masuk **dan** berstatus aktif (`is_active = true`). Bila akun dinonaktifkan oleh `super_admin`, sesi pengguna langsung diakhiri, token CSRF diregenerasi, dan pengguna dialihkan ke `/login`. Bila peran tidak memiliki izin pada rute yang diminta, sistem mengembalikan `HTTP 403`.

### Matriks izin per peran (`routes/web.php` & `User.php`)

Semua peran aktif dapat membuka `/admin` (**Ringkasan Sistem**). Izin modul lainnya diatur ketat per peran:

| Grup & Menu Panel Admin | Rute | `super_admin` (Kahim / Divisi 6) | `admin_sekretariat` | `admin_kominfo` | `panitia_pemilu` |
|---|---|---|---|---|---|
| **Ringkasan Sistem** | `/admin` | Ya | Ya | Ya | Ya |
| **Periode & Kabinet** | `/admin/periods*` | Ya | Ya | Tidak | Tidak |
| **Divisi & Bidang** | `/admin/divisions*` | Ya | Ya | Tidak | Tidak |
| **Pengurus (Tanpa NPM)** | `/admin/members*` | Ya | Ya | Tidak | Tidak |
| **Program Kerja** | `/admin/proker*` | Ya | Ya | Tidak | Tidak |
| **Kegiatan & Agenda** | `/admin/kegiatan*` | Ya | Ya | Ya | Tidak |
| **Pengumuman Resmi** | `/admin/pengumuman*` | Ya | Ya | Ya | Tidak |
| **Pesan Kontak** | `/admin/pesan*` | Ya | Ya | Ya | Tidak |
| **E-Voting & DPT** | `/admin/pemilu*` | Ya | Tidak | Tidak | Ya |
| **Akun & Role Pengurus** | `/admin/users*` | Ya | Tidak | Tidak | Tidak |
| **Pengaturan Portal** | `/admin/settings` | Ya | Tidak | Tidak | Tidak |

*Catatan peran:*
- `super_admin` dibatasi maksimal **2 orang** (Kahim dan/atau penanggung jawab Divisi 6).
- **`admin_kominfo` tidak memiliki akses ke Program Kerja, Periode, Divisi, atau Pengurus.** Pembaruan Program Kerja dan data organisasi dilakukan oleh `admin_sekretariat` atau `super_admin`.

## 2. Peta menu admin

| Menu | Untuk apa |
|---|---|
| **Ringkasan Sistem** | Statistik langsung basis data (periode aktif, divisi/pengurus, proker/kegiatan/pengumuman, pesan belum dibaca, status pemilu terakhir) dan 12 catatan Audit Log terbaru |
| **Periode & Kabinet** | Membuat/menyunting periode kepengurusan, **Visi dan Misi** organisasi, tagline kabinet, dan mengaktifkan periode berjalan (periode lama menjadi arsip) |
| **Divisi & Bidang** | Kode, nama, urutan, ringkasan, dan deskripsi lengkap divisi per periode |
| **Pengurus (Tanpa NPM)** | Nama, jabatan, divisi atau BPH Inti / jajaran pembina, urutan, dan foto profil |
| **Program Kerja** | Daftar program kerja per periode & divisi, status pelaksanaan, target/realisasi tanggal, dan target peserta |
| **Kegiatan & Agenda** | Kegiatan berfoto sampul, kategori, tanggal, lokasi, tautan pendaftaran, dan status terbit/draft |
| **Pengumuman Resmi** | Pengumuman berflyer (JPG/PNG/WebP maks 4 MB) atau teks, jadwal terbit, sematkan, status terbit/draft |
| **Pesan Kontak** | Pesan masuk dari formulir `/kontak`, tombol **Tandai Dibaca**, dan **Hapus** |
| **E-Voting & DPT** | Manajemen sesi pemilu, kandidat, impor DPT CSV, perubahan status sesi, dan ekspor CSV audit (lihat [PEMILU_RUNBOOK.md](PEMILU_RUNBOOK.md)) |
| **Akun & Role Pengurus** | Membuat akun pengurus, mengubah peran, serta mengaktifkan/menonaktifkan akun (hanya `super_admin`) |
| **Pengaturan Portal** | Nama organisasi, kampus, email, telepon, alamat, tautan sosial media (Instagram, GitHub, LinkedIn, YouTube), serta Headline & Subjudul Hero beranda (hanya `super_admin`; Visi & Misi organisasi diatur di **Periode & Kabinet**) |

![Tampilan Ringkasan Sistem dan menu panel admin HMIF ITATS](img/admin-dashboard.webp)

> **Catatan tampilan HP (`< 1024 px`):** pada layar sempit, menu samping otomatis diringkas ke tombol **Menu** di kanan atas agar konten langsung terlihat. Klik **Menu** untuk membuka/menutup daftar menu, atau tekan `Esc` untuk menutup dan mengembalikan fokus ke tombol **Menu**. Pada layar desktop (`>= 1024 px`), menu samping tampil tetap di sebelah kiri.

## 3. Tugas rutin

### 3.1 Menerbitkan kegiatan (`Kegiatan & Agenda`)

1. Buka **Kegiatan & Agenda** (`/admin/kegiatan`) lalu isi formulir **Tambah Kegiatan** (atau klik **Edit** pada item yang ada):

| Label di Panel | Nama Field | Wajib | Aturan & Batas Panjang |
|---|---|---|---|
| **Periode** | `period_id` | Ya | Pilih periode kepengurusan yang tersedia |
| **Terkait Proker (opsional)** | `work_program_id` | Tidak | Pilih proker terkait atau `-- Tidak terikat --` |
| **Judul Kegiatan** | `title` | Ya | Teks, maks **180 karakter** (slug URL dibuat otomatis) |
| **Kategori** | `category` | Ya | Teks dengan saran otomatis (`<datalist>`), maks **64 karakter** (saran bawaan: `Rekrutmen`, `Akademik`, `Kaderisasi`, `Kompetisi`, `Sosial`, `Minat & Bakat`, `Kemahasiswaan`, `Kegiatan`) |
| **Tanggal Kegiatan** | `event_date` | Ya | Input kalender `YYYY-MM-DD`, rentang tervalidasi **2020-01-01 s.d. 2035-12-31** |
| **Lokasi** | `location` | Tidak | Teks, maks **180 karakter** |
| **Ringkasan Singkat** | `summary` | Ya | Teks, maks **320 karakter** (tampil di kartu daftar & meta deskripsi) |
| **Konten Lengkap** | `content` | Ya | Teks, maks **15.000 karakter** |
| **Link Pendaftaran (opsional)** | `registration_url` | Tidak | URL valid (`https://...`), maks **255 karakter** |
| **Foto Sampul (opsional, maks 3 MB)** | `cover` | Tidak | Berkas gambar maks **3 MB (3.072 KB)**; otomatis dikonversi/dikompresi ke JPEG progresif lebar maks **1400 px** di `storage/app/public/activities/`. Pada halaman **Edit**, tersedia pratinjau dan kotak centang **Hapus foto saat ini** (`remove_cover`) untuk menghapus berkas dari disk tanpa mengganti; halaman publik kembali ke gambar bawaan |
| **Publikasikan langsung** | `is_published` | Bawaan aktif | Dicentang otomatis saat tambah; **hapus centang jika ingin menyimpan sebagai `(DRAFT)` dulu** |

2. Klik **Simpan Kegiatan**. Jika masih perlu tinjauan, hapus centang **Publikasikan langsung** terlebih dahulu, lalu centang **Publikasikan** di halaman **Edit** setelah foto dan tanggal dipastikan benar. Pratinjau di `/kegiatan`.
3. **Kategori & pemicu pita `"Gabung HMIF"` di beranda:**
   - Pita gelap bagian bawah beranda (dan tombol sekunder di hero saat ada kegiatan terbit) otomatis berubah dari *"Ikuti kabar terbaru"* menjadi **"Gabung HMIF"** apabila terdapat kegiatan **terbit** dengan `Tanggal Kegiatan >= hari ini` yang memenuhi salah satu kriteria:
     1. **Kategori** bernilai **`Rekrutmen`** (pencocokan **tidak peka huruf besar/kecil dan mengabaikan spasi tepi**, mis. `rekrutmen`, ` Rekrutmen `, `REKRUTMEN`), atau
     2. **Judul Kegiatan** mengandung kata **`Open Recruitment`** atau **`Rekrutmen`** (tidak peka huruf).
   - Jika **Link Pendaftaran** diisi, tombol `"Gabung HMIF"` mengarah ke URL tersebut; jika kosong, mengarah ke halaman detail `/kegiatan/{slug}`.
4. **Kartu "Sedang berlangsung" di beranda (`resolveNowCard`):** sistem memilih otomatis satu sorotan teratas berdasarkan urutan prioritas: (1) Pemilu yang sedang dibuka dalam jadwal, (2) Kegiatan terbit terdekat dengan tanggal hari ini atau mendatang, (3) Pengumuman terbit yang disematkan (`Sematkan di atas`), (4) Kegiatan terbit terakhir, atau (5) Kartu perkenalan kabinet apabila belum ada kegiatan maupun pengumuman.

![Formulir Tambah Kegiatan dan daftar contoh di panel admin](img/admin-kegiatan.webp)

### 3.2 Menerbitkan pengumuman (`Pengumuman Resmi`)

1. Buka **Pengumuman Resmi** (`/admin/pengumuman`) lalu isi formulir **Terbitkan Pengumuman** (atau klik **Edit** untuk mengganti/menghapus flyer pada pengumuman yang sudah ada):

| Label di Panel | Nama Field | Wajib | Aturan & Batas Panjang |
|---|---|---|---|
| **Judul** | `title` | Ya | Teks, maks **180 karakter** |
| **Kategori** | `category` | Ya | Teks dengan saran otomatis (`<datalist>`), maks **64 karakter** (saran bawaan: `Rekrutmen`, `Tata Kelola`, `Akademik`, `Kompetisi`, `Pelatihan`, `Organisasi`, `Sosial`, `Pemilu`, `Merchandise`, `Kegiatan`) |
| **Periode** | `period_id` | Tidak | Pilih `-- Umum --` atau periode tertentu |
| **Tanggal Terbit (opsional)** | `published_at` | Tidak | Input `datetime-local` (`YYYY-MM-DDTHH:MM`). Jika dikosongkan, otomatis diisi waktu saat ini. Pengumuman bertanggal masa depan baru tampil di publik saat waktu tersebut tercapai |
| **Ringkasan** | `excerpt` | Ya | Teks, maks **320 karakter** |
| **Isi Pengumuman** | `content` | Ya | Teks, maks **15.000 karakter** |
| **Flyer Pengumuman (opsional, JPG/PNG/WebP, maks 4 MB)** | `flyer` | Tidak | Satu berkas gambar **JPG, PNG, atau WebP** maks **4 MB (4.096 KB)**, rasio potret 4:5 disarankan; diproses lewat `MediaService` ke JPEG progresif lebar maks **1200 px** di `storage/app/public/announcements/` dan tampil otomatis di beranda (`x-flyer-card`), daftar (`/pengumuman`), dan halaman detail. Pada halaman **Edit**, flyer saat ini ditampilkan bersama pilihan **Ganti Flyer** dan centang **Hapus flyer saat ini** (`remove_flyer`); berkas lama otomatis dihapus dari disk saat diganti, dibuang, atau saat pengumuman dihapus |
| **Sematkan di atas** | `is_pinned` | Tidak | Memprioritaskan pengumuman di bagian atas dan di kartu beranda bila tidak ada pemilu/kegiatan mendatang |
| **Publikasikan** | `is_published` | Bawaan aktif | Hapus centang jika ingin menyimpan sebagai `DRAFT` |

2. **Sebelum mengunggah flyer: pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar.** Tutup bagian sensitif tersebut sebelum diunggah.
3. Klik **Simpan Pengumuman**. Gunakan **Sematkan di atas** hanya untuk satu atau dua pengumuman terpenting agar tampilan beranda tetap fokus.

![Formulir Terbitkan Pengumuman dan daftar contoh di panel admin](img/admin-pengumuman.webp)

### 3.3 Memperbarui status program kerja (`Program Kerja`)

*Hanya dapat diakses oleh `super_admin` dan `admin_sekretariat`.*

1. Buka **Program Kerja** (`/admin/proker`), pilih program lalu klik **Edit** (atau tambahkan baru di formulir **Tambah Program Kerja**):

| Label di Panel | Nama Field | Wajib | Aturan & Batas Panjang |
|---|---|---|---|
| **Periode** | `period_id` | Ya | Pilih periode |
| **Divisi Penanggung Jawab** | `division_id` | Ya | Pilih divisi dalam periode |
| **Judul Proker** | `title` | Ya | Teks, maks **160 karakter** |
| **Deskripsi** | `description` | Ya | Teks, maks **2.000 karakter** (tanpa nominal RAB maupun penyebutan berkas internal) |
| **Status** | `status` | Ya | Pilih: `Direncanakan` (`planned`), `Berjalan` (`in_progress`), atau `Terlaksana` (`completed`) |
| **Target Peserta** | `target_participants` | Tidak | Angka bulat **1 s.d. 50.000** |
| **Tanggal Target** | `target_date` | Tidak | Format `YYYY-MM-DD` |
| **Tanggal Realisasi** | `realized_at` | Tidak | Format `YYYY-MM-DD` |

2. Klik **Simpan Proker** / **Simpan**. Perbarui status setiap kali proker mulai berjalan atau selesai terlaksana (saat go-live, perbarui proker yang sudah berjalan/terlaksana seperti MUSHIM 2026 dan Open Recruitment 2026).

![Formulir Tambah Program Kerja dan daftar proker resmi di panel admin](img/admin-proker.webp)

### 3.4 Pengurus (`Pengurus (Tanpa NPM)`)

*Hanya dapat diakses oleh `super_admin` dan `admin_sekretariat`.*

1. Buka **Pengurus (Tanpa NPM)** (`/admin/members`) untuk menambah atau menyunting pengurus:

| Label di Panel | Nama Field | Wajib | Aturan & Batas Panjang |
|---|---|---|---|
| **Periode** | `period_id` | Ya | Pilih periode |
| **Divisi (kosongkan jika BPH Inti)** | `division_id` | Tidak | Pilih divisi, atau `-- Badan Pengurus Harian (BPH) --` untuk BPH Inti maupun jajaran Pelindung/Penasihat/Pembina |
| **Nama Lengkap** | `name` | Ya | Teks, maks **120 karakter** |
| **Jabatan** | `position` | Ya | Teks, maks **120 karakter** (contoh: `Ketua Umum`, `Koordinator Divisi`, `Anggota`) |
| **Urutan** | `sort_order` | Ya | Angka bulat **0 s.d. 999** (bawaan `1`; angka kecil tampil lebih dulu) |
| **Termasuk BPH Inti** | `is_core` | Tidak | Centang untuk BPH Inti (tampil di kelompok BPH pada `/struktur` dan `/about`). Jika divisi kosong **dan** tidak dicentang, tampil di kelompok Pelindung/Penasihat/Pembina |
| **Foto Profil (opsional, maks 2 MB)** | `photo` | Tidak | Berkas gambar maks **2 MB (2.048 KB)**, rasio potret 4:5 disarankan; otomatis dikompresi JPEG lebar maks **600 px** di `storage/app/public/members/`. Pada halaman **Edit**, tersedia pratinjau dan kotak centang **Hapus foto saat ini** (`remove_photo`) untuk menghapus berkas dari disk tanpa mengganti; halaman publik otomatis kembali ke monogram inisial |

2. Klik **Simpan Pengurus** / **Simpan**. **Jangan mengisi NPM, NIP, nomor telepon, atau email pribadi di kolom mana pun.**

### 3.5 Merchandise

Daftar merchandise diatur di berkas [config/merchandise.php](../../config/merchandise.php) (bukan di panel admin) dan memerlukan developer Divisi 6: harga, jadwal pre-order (`po_start`, `po_end` dalam zona `Asia/Jakarta`), tabel ukuran, dan tautan formulir. Setelah mengubah konfigurasi di produksi, jalankan `php artisan optimize:clear` lalu bangun ulang cache (`config:cache`, `route:cache`, `view:cache`, `event:cache`). Pre-order PDH otomatis beralih ke status *"Pre-order ditutup"* dan menyembunyikan tombol formulir setelah `14 Desember 2026`.

### 3.6 Pesan kontak (`Pesan Kontak`)

Periksa **Pesan Kontak** (`/admin/pesan`, 20 pesan per halaman) minimal dua kali seminggu. Balas pesan lewat email resmi organisasi, lalu klik **Tandai Dibaca** (atau **Hapus** untuk spam). Jangan meneruskan isi pesan ke grup umum bila memuat data pribadi pengirim.

### 3.7 Akun pengurus & pengaturan portal (`super_admin` saja)

- **Akun & Role Pengurus (`/admin/users`):** isi `Nama` (maks 120), `Email` (unik, maks 160), `Kata Sandi Awal (min 12 karakter)` (divalidasi sistem minimal **12 karakter** selaras dengan SOP dan `DatabaseSeeder`), dan `Role`, lalu klik **Buat Akun**. Untuk mengganti kata sandi akun yang sudah ada, buka **Ubah kata sandi (min 12 karakter)** pada kartu akun terkait, masukkan sandi baru minimal **12 karakter**, lalu klik **Simpan Sandi** (akun lama tidak dipaksa berganti sandi sampai diubah). Gunakan **Ubah** untuk mengganti peran dan **Nonaktifkan** / **Aktifkan** untuk mencabut/memulihkan akses (sistem mencegah Anda menonaktifkan atau menurunkan peran akun sendiri).
- **Pengaturan Portal (`/admin/settings`):** mengatur identitas organisasi, kontak resmi, tautan sosial (tautan yang dikosongkan otomatis disembunyikan di footer agar tidak menjadi tautan mati), serta `Headline Hero Beranda` (maks 180) dan `Subjudul Hero Beranda` (maks 320).

## 4. Pergantian kabinet

Ikuti prosedur lengkap di [HANDOVER.md](../HANDOVER.md):
1. Buka **Periode & Kabinet** (`/admin/periods`), isi `Tahun Periode` (maks 32), `Nama Kabinet` (maks 120), `Tagline`, `Mulai`/`Selesai`, `Visi` (maks 2.000), dan `Misi` (satu poin per baris, maks 4.000).
2. Centang **Jadikan periode aktif sekarang** (atau klik tombol **Aktifkan** pada daftar periode). Periode lama otomatis menjadi arsip dan pemilih tab arsip muncul di `/struktur`, `/divisi`, dan `/proker`.
3. Tambahkan divisi baru, jajaran pembina, BPH Inti, anggota divisi, dan program kerja; cabut akun pengurus demisioner di `/admin/users`; rotasi kata sandi.

![Halaman Manajemen Periode & Kabinet di panel admin](img/admin-periods.webp)

## 5. Larangan

Dilarang memuat NPM, NIP, nomor pribadi, rekening, nominal RAB, foto tanpa izin, dan data pribadi apa pun di teks maupun gambar. Identitas warna visual (Hitam, Pink, Putih) tidak diubah tanpa keputusan tertulis Kahim dan BPH. Lihat [SOP_KONTEN_DAN_KEAMANAN.md](SOP_KONTEN_DAN_KEAMANAN.md).

## 6. Bila ada masalah

Halaman salah, data keliru, atau akun dicurigai bocor: hubungi Divisi 6 segera dan ikuti [BACKUP_PEMULIHAN_INSIDEN.md](BACKUP_PEMULIHAN_INSIDEN.md).
