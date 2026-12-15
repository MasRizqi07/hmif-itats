# PRD_V2_ADDENDUM_2.md — Kelayakan operasional dan repo organisasi

> 9 Desember 2026. Berlaku bersama `PRD_V2_ADDENDUM.md`, `PRD_V2.md`, `PRD.md`. Urutan menang: ADDENDUM_2 > ADDENDUM > PRD_V2 > PRD v1.4. Disetujui Kahim. Sumbernya: temuan nyata dari verifikasi V7 (dokumen diverifikasi terhadap kode dan dry run repo bersih).

## A. Fungsi admin yang kurang

- **AC-A1 Unggah flyer pada pengumuman.** Form tambah/ubah `/admin/pengumuman` menerima satu berkas gambar (JPG, PNG, atau WebP, maks 4 MB), memprosesnya lewat `MediaService` yang ada, menyimpannya di disk `public`, dan mengisi `attachment_path` (kolom sudah ada; **tanpa migrasi**). Form menampilkan flyer saat ini, mengizinkan mengganti atau menghapusnya, dan memuat catatan: "Pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar." Berkas lama dihapus dari disk saat diganti atau dibuang. Peran `admin_kominfo` dan `super_admin` boleh; peran lain mengikuti izin yang sudah ada. Validasi menolak tipe selain gambar dan berkas > 4 MB. Aksi tercatat di audit log. Halaman publik (`x-flyer-card`, `x-announcement-row`, detail) menampilkan flyer hasil unggahan (bukan hanya hasil `legacy:import`).
- **AC-A2 Kata sandi admin ≥ 12 karakter.** Form buat dan ubah akun di `/admin/users` menolak kata sandi < 12 karakter, selaras dengan SOP dan `DatabaseSeeder`. Pesan galat jelas. Akun yang sudah ada tidak dipaksa berganti sandi, tetapi perubahan sandi berikutnya mengikuti aturan baru.
- **AC-A3 Laporan fakta unggah lain.** Agen memverifikasi dan melaporkan apakah form Kegiatan (foto sampul) dan Pengurus (foto potret) benar-benar dapat mengunggah dan menampilkan gambar. Bila tidak berfungsi, laporkan sebagai temuan (tidak dibangun di V8).

## B. Repo organisasi bisa berdiri sendiri

- **AC-A4 `.gitattributes`.** Baris `export-ignore` untuk `.github/` dan `CHANGELOG.md` dihapus (tidak ada fungsi bagi proyek ini), sehingga `git archive` dan `checkout-index` menyertakan keduanya.
- **AC-A5 Tes tahan terhadap pemangkasan bukti.** Tes tautan relatif (`ContentHygieneV0Test`, AC-X1) mengizinkan target yang hilang **hanya** di dalam `docs/redesign/evidence/` (folder arsip yang tidak ikut dikirim ke repo organisasi). Target hilang di tempat lain tetap gagal. Regex mata uang di `OfficialDataSeederTest` (`/Rp\s?\d/i`) menjadi `/\bRp\s?\d/` (peka huruf, batas kata) agar hash aset Vite seperti `app-uxRP4dK-.css` tidak memicu kegagalan acak. Kedua perubahan tes ini disetujui Kahim; tampilkan diff-nya di laporan dan jangan melemahkan pemeriksaan yang ada.
- **AC-A6 Pohon bersih lulus 100%.** Dry run ulang di luar repo (`git checkout-index` atau `git archive`, evidence dipangkas kecuali `MANIFEST.md`): `composer install`, `npm ci`, `npm run build`, dan **`php artisan test` lulus semua**, tanpa kecocokan PII.
- **AC-A7 Paket pemindahan.** `docs/ops/REPO_ORGANISASI.md` berisi langkah yang **sudah dijalankan** di dry run (perintah dan hasil nyata), tanpa rahasia dan tanpa jalur lokal.

## C. Di luar cakupan

Perubahan logika e-voting, skema, dependensi, tampilan publik di luar flyer, redesain admin, deploy, `git push`, pembuatan organisasi GitHub (tindakan owner).
