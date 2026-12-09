# Runbook Pemilu Raya (E-Voting) HMIF ITATS

> Untuk panitia pemilu, Divisi 6, dan dosen pembina. Logika e-voting **tidak diubah** oleh redesain. Seluruh tombol, format DPT, masa berlaku token, isi ekspor audit, dan prosedur uji paralel pada dokumen ini telah diverifikasi terhadap kode aktual (`ElectionController`, `Admin\ElectionController`, `VoterIdentifier`, dan `routes/web.php`).

## 1. Prinsip

1. **Pemisahan peran:** panitia pemilu (akun `panitia_pemilu`) dan penguji hasil adalah orang berbeda; **calon dan tim sukses tidak boleh memegang akun admin pemilu**.
2. **Rahasia suara:** tabel `votes` hanya menyimpan `election_id`, `candidate_id`, `receipt_hash`, dan `cast_at` (tanpa identitas pemilih, email, NPM, maupun IP). Jangan mencoba mengaitkan suara dengan pemilih.
3. Dosen pembina memegang salinan ekspor audit CSV resmi.

## 2. Jadwal (T = hari pemungutan)

| Waktu | Pekerjaan |
|---|---|
| T-60 hari | Pilih hosting MySQL/MariaDB (InnoDB); uji kirim email SMTP; tetapkan panitia |
| T-45 | **Gladi bersih** dengan DPT uji dan email nyata: token terkirim, token kedaluwarsa (20 menit), token dipakai ulang, pemilu ditutup, serta uji paralel di staging MySQL |
| T-30 | Verifikasi DPT dengan Akademik/Prodi; tetapkan identifier pemilih (NPM/NIDN hanya disimpan sebagai hash HMAC-SHA256 di sistem, tidak pernah tampil publik) |
| T-14 | Calon ditetapkan; materi kampanye; uji beban ringan |
| T-3 | Beku DPT; cadangan database; cek SMTP |
| T | Buka sesi sesuai jadwal; pantau pesan kontak dan log server |
| T+0 | Tutup sesi; ekspor CSV audit; cadangan database |
| T+1 | Hitung dan verifikasi oleh dua orang; umumkan hasil resmi di portal |
| T+7 | Arsipkan: salinan ke dosen pembina; hapus token kedaluwarsa sesuai kebijakan |

## 3. Pra-syarat teknis (wajib)

- Produksi memakai **MySQL/MariaDB (InnoDB)**, bukan SQLite.
- Email token (`VoteTokenMail`) dikirim **sinkron** lewat `Mail::to(...)->send(...)` (`QUEUE_CONNECTION=sync` di `.env` produksi atau worker aktif di Supervisor — lihat [DEPLOYMENT.md](../DEPLOYMENT.md)).
- Cadangan database sebelum dan sesudah sesi (lihat [BACKUP_PEMULIHAN_INSIDEN.md](BACKUP_PEMULIHAN_INSIDEN.md)).
- **Uji paralel e-voting (wajib di staging MySQL/MariaDB sebelum pemilu nyata):**
  - Alur kode aktual pada `routes/web.php` dan `ElectionController::castVote`:
    1. `GET /pemilu/ballot/{token}` memvalidasi token (hash SHA-256, `used_at IS NULL`, `expires_at > now()`, pemilu sedang `open` dalam jadwal, `has_voted = false`) dan menerbitkan cookie sesi Laravel beserta nilai CSRF `<input type="hidden" name="_token">`.
    2. `POST /pemilu/ballot/{token}` dibatasi **`throttle:10,1`** (maksimal 10 permintaan/menit per IP), memverifikasi CSRF + `candidate_id`, lalu menjalankan `DB::transaction` dengan `lockForUpdate()` pada baris `voter_tokens`, `elections`, dan `eligible_voters`.
    3. Permintaan yang berhasil menandai `voter_tokens.used_at = now()`, `eligible_voters.has_voted = true`, menyisipkan 1 baris ke `votes`, dan mengembalikan `302` ke `/pemilu/receipt`. Permintaan berikutnya untuk token yang sama dikembalikan `302` ke `/pemilu` dengan pesan error.
  - **Prosedur menjalankan skrip alat [parallel-vote-test.mjs](tools/parallel-vote-test.mjs)** (Node.js 20+ ad hoc, nol dependensi npm):
    1. Siapkan sesi pemilu uji (`status = open`, jadwal aktif, minimal 1 kandidat, 1 DPT uji) di staging **MySQL/MariaDB (InnoDB)** dan buat 1 token valid (`rawToken` 64 karakter).
    2. Catat jumlah baris `votes` sebelum uji (`V0`).
    3. Jalankan skrip (pakai `--concurrency=8`, yaitu `<= 10` agar tidak terblokir `throttle:10,1` sebelum mencapai `lockForUpdate()`):
       ```powershell
       node docs/ops/tools/parallel-vote-test.mjs --base-url=https://<staging-url> --token=<RAW_TOKEN> --concurrency=8
       ```
       *(Skrip otomatis membuka `GET /pemilu/ballot/{token}` pada 8 sesi terpisah guna memperoleh cookie sesi & token CSRF masing-masing, lalu menembakkan 8 `POST` serentak lewat `Promise.all`.)*
    4. **Kriteria lulus di staging MySQL/MariaDB:**
       - `counts.accepted === 1` (tepat satu `302` ke `/pemilu/receipt`),
       - sisanya `rejected_redirect` (`302` ke `/pemilu`), nol `server_error` (`5xx`), nol `csrf_mismatch` (`419`),
       - jumlah baris `votes` di database bertambah **tepat `+1`** (`V0 + 1`), `eligible_voters.has_voted = 1`, dan `voter_tokens.used_at IS NOT NULL`.
    5. Catat keluaran mentah dan verifikasi database pada log uji staging di `docs/ops/` sebelum hari pemungutan.
  - **Status saat ini (Desember 2026):** Skrip telah diuji secara fungsional di lokal (SQLite) hanya untuk memverifikasi alur sesi/CSRF dan penolakan suara ganda sekuensial; karena SQLite mengabaikan `lockForUpdate()`, **status produksi MySQL adalah `UNVERIFIED` sampai uji paralel dijalankan di staging MySQL/MariaDB.**

## 4. Operasi di panel (`/admin/pemilu`)

![Halaman Manajemen Pemilu & E-Voting di panel admin](img/admin-pemilu.webp)

### 4.1 Menyiapkan sesi, kandidat, dan DPT

1. Buka menu **E-Voting & DPT** (`/admin/pemilu`, hanya `super_admin` dan `panitia_pemilu`).
2. Pada formulir **Buat Sesi Pemilu Baru**, isi `Periode`, `Judul Pemilu` (maks 180), `Deskripsi` (opsional, maks 2.000), `Waktu Mulai`, dan `Waktu Selesai` (harus lebih lambat dari Waktu Mulai), lalu klik **`Simpan Draft Pemilu`**. Status awal selalu **`Draft`**.
3. Klik **`Kelola & Audit`** pada sesi yang baru dibuat (`/admin/pemilu/{id}`).
4. **Tambah Kandidat:** isi `No. Urut` (`1–99`, unik per pemilu), `Nama Calon Ketua` (maks 120), `Calon Wakil (opsional)` (maks 120), `Tagline` (opsional, maks 200), `Visi & Misi` (wajib, maks 5.000), dan `Foto (opsional)` (maks 2 MB, dikompresi maks lebar 700 px) → klik **`Tambah Kandidat`**.
5. **Impor DPT (`Import DPT (CSV Baris)`):**
   - Tempel daftar pemilih (maks **100.000 karakter** per pengiriman; pecah beberapa kali bila DPT sangat besar) dengan format **satu pemilih per baris**:
     ```text
     NPM_ATAU_NIDN,Nama Pemilih,email@domain,mahasiswa|dosen
     ```
   - Minimal 3 kolom (`identifier`, `nama`, `email`). Kolom ke-4 opsional: hanya nilai `dosen` (tidak peka huruf besar/kecil) yang disimpan sebagai `dosen`; selain itu otomatis `mahasiswa`.
   - Identifier dinormalisasi (hapus seluruh spasi dan ubah ke huruf besar), disimpan sebagai hash **HMAC-SHA256** memakai `APP_KEY` (`identifier_hash`) dan versi tersamar (`identifier_masked`, menampilkan 4 karakter awal + `*` + 2 karakter akhir). Email diubah ke huruf kecil dan divalidasi formatnya. Baris tidak valid atau duplikat (hash identifier atau email sama dalam satu pemilu) otomatis dilewati (`skipped`).
   - Klik **`Import ke DPT`**.
6. **Membuka & menutup pemilu:** pilih status (`Draft`, **`Dibuka`**, atau **`Ditutup`**) lalu klik **`Ubah Status`**. Sistem menolak pembukaan bila kandidat `< 1` atau DPT `< 1`. Di halaman publik `/pemilu`, pemungutan suara hanya terbuka apabila status **`Dibuka`** **dan** waktu sistem berada di antara `Waktu Mulai` dan `Waktu Selesai` (inklusif).

### 4.2 Alur pemilih & masa berlaku token

1. Pemilih membuka `/pemilu`, mengisi `NPM / NIDN terdaftar` (`4–64` karakter) dan `Email terdaftar` (maks `160`), lalu mengklik **`Kirim tautan surat suara`** (`POST /pemilu/request-token`, batas laju `throttle:6,1`).
2. Jika cocok dengan DPT dan belum memilih: sistem membatalkan token lama yang belum dipakai (`used_at = now()`), membuat token acak **64 karakter** (disimpan hash SHA-256 di `voter_tokens`) dengan **masa berlaku tepat 20 menit** (`now()->addMinutes(20)`), dan mengirim tautan `/pemilu/ballot/{token}` secara sinkron ke email terdaftar. Respons di halaman selalu generik agar keanggotaan DPT tidak bisa ditebak.
3. Di `/pemilu/ballot/{token}`, pemilih memilih satu kandidat lalu mengklik **`Kirim suara sah saya`**. Setelah berhasil, sistem mengarahkan ke `/pemilu/receipt` dan menampilkan **kode tanda terima anonim (SHA-256)** sekali lewat session flash.

### 4.3 Ekspor audit CSV (`Ekspor CSV Audit Pembina`)

- Klik tombol **`Ekspor CSV Audit Pembina`** di sudut kanan atas halaman `Kelola & Audit` (`GET /admin/pemilu/{id}/export`). Aksi ini otomatis dicatat pada `activity_logs` (`election.audit_exported`).
- Nama berkas yang diunduh: `audit-pemilu-{slug}-{YYYYMMDD-HHMMSS}.csv` (`text/csv; charset=UTF-8`).
- **Struktur isi CSV:**
  1. **Header laporan:** `LAPORAN AUDIT PEMILU HMIF ITATS`, `Judul Pemilu`, `Status`, `Waktu Ekspor` (ISO-8601 `Asia/Jakarta`).
  2. **Rekap perolehan suara:** `NO URUT`, `NAMA KANDIDAT`, `JUMLAH SUARA SAH` (dihitung dari tabel anonim `votes`).
  3. **Log partisipasi DPT (`LOG PARTISIPASI DPT (TANPA PILIHAN SUARA - KERAHASIAAN TERJAGA)`):** `ID DPT`, `IDENTIFIER MASKED`, `NAMA`, `KATEGORI` (`mahasiswa`/`dosen`), `STATUS MEMILIH` (`SUDAH`/`BELUM`), `WAKTU MEMILIH` (ISO-8601 `Asia/Jakarta` atau `-`). **Tidak memuat pilihan kandidat, email mentah, maupun NPM utuh.**

## 5. Risiko yang diketahui

- Pada pemilih sedikit, selisih waktu `voted_at` (`eligible_voters`) dan `cast_at` (`votes`) dapat dipakai menebak pilihan. **Sebelum pemilu berikutnya**, putuskan untuk mengkasarkan salah satu stempel waktu (jam atau hari) dan mengacak urutan ekspor. Ini perubahan kode terpisah dengan tes, bukan bagian redesain.
- Token dikirim ke email terdaftar; email salah berarti pemilih tidak bisa memilih. Siapkan jalur pelaporan verifikasi ke panitia.
- Jangan mengubah `APP_KEY` saat sesi pemilu sedang berlangsung, karena `VoterIdentifier::hash` bergantung pada `APP_KEY`.

## 6. Bila terjadi masalah

Server mati saat sesi: umumkan perpanjangan resmi; pulihkan dari cadangan; jangan membuka ulang token yang sudah dipakai. Dugaan kecurangan: hentikan sesi (`Ubah Status` → `Ditutup`), amankan log server dan `activity_logs`, libatkan dosen pembina, dan ikuti [BACKUP_PEMULIHAN_INSIDEN.md](BACKUP_PEMULIHAN_INSIDEN.md).
