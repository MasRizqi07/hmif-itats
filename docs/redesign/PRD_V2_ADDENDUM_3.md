# PRD_V2_ADDENDUM_3.md — Penutup agen: keamanan dependensi, kebenaran dokumen, kenyamanan admin, paket server

> Berlaku bersama ADDENDUM_2, ADDENDUM, PRD_V2, PRD v1.4 (urutan menang: 3 > 2 > 1 > PRD_V2 > PRD). Disetujui Kahim. Sumber: temuan V8 (composer audit gagal, dokumen keliru) dan daftar tunggu yang terbukti mengganggu kerja admin.

## A. Keamanan dan CI

- **AC-B1 Pembaruan keamanan dependensi.** Perbarui hanya `laravel/framework`, `guzzlehttp/guzzle`, `nesbot/carbon` beserta dependensi turunannya yang diwajibkan (`composer update <tiga paket> --with-dependencies`), tetap di mayor yang sama (Laravel 12.x, PHP sesuai `composer.json`). **Tidak ada paket baru, tidak ada perubahan mayor, `composer.json` tidak berubah** kecuali batas bawah versi bila composer mewajibkannya (tempel diff). Hasil wajib: `composer audit --locked` exit 0 (bila ada advisori tersisa, tulis ID, tingkat, paket, dan alasan tidak bisa ditutup), daftar perubahan versi lama ke baru untuk setiap paket yang bergerak, `pint --test`, seluruh tes lulus tanpa mengubah tes, `npm run build`, dry run cache produksi (`config`, `route`, `view`, `event`) dengan 19 rute 200/404 yang benar, dan skrip `parallel-vote-test.mjs` tetap memberi 1 diterima dan N-1 ditolak di SQLite. Kode aplikasi hanya diubah bila pembaruan memaksa, minimal, dengan diff ditampilkan. Diff e-voting terhadap `c77925d` harus tetap kosong.
- **AC-B2 CI lokal paralel.** Jalankan berurutan persis langkah `.github/workflows/ci.yml` (composer install, composer audit, npm ci, npm audit, pint, build, test) dan tempel keluaran ringkas tiap langkah dengan exit code.

## B. Kebenaran dokumen

- **AC-B3 CHANGELOG benar.** Bagian R1 ("`#0A1429` navy, aksen biru, dan aksen emas") ditandai jelas sebagai **digantikan oleh V1** dan identitas saat ini dinyatakan: Hitam, Pink `#E82C98` (teks tautan di terang `#D41783`, di gelap `#EC50AA`, hover `#B5126C`), Putih. Baris V1 yang menulis `#FF1F9D` dikoreksi ke nilai daftar putih sebenarnya dari `tokens.css`. Buktikan dengan pemindaian: tidak ada hex di dokumen aktif (`README.md`, `docs/*.md` kecuali spesifikasi dan laporan fase, `docs/ops/*`) yang berada di luar daftar putih 13 hex atau tidak ditandai historis.
- **AC-B4 Konsistensi angka.** Jumlah tes, assertion, berkas, dan ukuran yang disebut di `PROJECT_STATUS.md`, `CHANGELOG.md`, dan `REPO_ORGANISASI.md` cocok dengan keluaran terakhir (hitung ulang setelah AC-B1).

## C. Kenyamanan admin (perubahan kode terbatas, tanpa migrasi)

- **AC-B5 Hapus foto tanpa mengganti.** Form ubah Kegiatan (foto sampul) dan Pengurus (foto potret) mendapat kotak "Hapus foto saat ini" seperti pada flyer pengumuman: berkas lama dihapus dari disk, kolom dikosongkan, halaman publik kembali ke fallback (monogram atau tanpa foto), audit log tercatat, dengan tes.
- **AC-B6 Menu admin di layar sempit.** Di bawah 1024 px menu samping admin menjadi tombol "Menu" yang membuka dan menutup panel (aksesibel: `aria-expanded`, `Esc` menutup, fokus kembali ke tombol, tidak menutupi konten saat tertutup). Di 1024 px ke atas tampilan tidak berubah. Batas: bila perubahan melebihi sekitar 150 baris, berhenti dan laporkan. Kontras dan keyboard diaudit pada rute admin di 360 dan 1280 px, dua tema.
- **AC-B7 Kategori tidak rapuh.** Kolom kategori Kegiatan dan Pengumuman memberi saran lewat `<datalist>` (mis. Rekrutmen, Tata Kelola, Akademik, Kegiatan; ambil dari kategori yang benar-benar dipakai kode dan data). Pemicu pita "Gabung HMIF" membandingkan kategori tanpa peka huruf dan tanpa spasi tepi. Tes untuk "rekrutmen", " Rekrutmen " dan "REKRUTMEN".

## D. Paket server

- **AC-B8 `docs/ops/STAGING_TEST.md`:** langkah yang bisa dijalankan di server staging, urut dan dengan hasil yang diharapkan: cek PHP dan ekstensi, `.env` produksi minimal (tanpa nilai rahasia), `composer install --no-dev -o`, migrasi dan seeder bootstrap, `legacy:import`, cache, izin direktori, `storage:link`, header keamanan (`curl -I`), HTTPS dan redirect, kompresi (`Content-Encoding`), OPcache aktif, Lighthouse mobile untuk `/`, `/struktur`, `/pengumuman`, uji email token (kirim satu), uji paralel e-voting di MySQL (`parallel-vote-test.mjs`), uji cadangan dan pemulihan, uji unggah flyer dan foto, dan uji 5 mahasiswa. Tiap langkah punya kolom Lulus/Gagal untuk dicetak.
- **AC-B9 `docs/ops/server/`:** `nginx.example.conf` (root ke `public/`, `try_files`, header keamanan, gzip, cache aset `build/`), catatan Apache `.htaccess` (sudah ada di `public/`), `backup-db.sh` (mysqldump terkompresi, retensi 14 harian dan 8 mingguan, tanpa kata sandi di skrip: baca dari berkas opsi MySQL), `cron.example`, dan `README.md` singkat. Semua tanpa rahasia dan tanpa jalur pribadi. Sintaks server tidak dapat diuji di Windows: tandai **UNVERIFIED (butuh server)** dan jangan mengklaim lebih.

## E. Penutup

- **AC-B10 Dry run pohon bersih ulang** (komposer terbaru, evidence dipangkas kecuali `MANIFEST.md`) lulus 100% termasuk `.env` + `key:generate`; `REPO_ORGANISASI.md` diperbarui dengan angka baru.
- **AC-B11 Paket serah ke owner.** Laporan V9 ditutup dengan bagian **"SIAP DIEKSEKUSI OWNER"**: daftar tindakan owner berurutan (buat organisasi, push snapshot bersih, hosting, staging, konten, uji pengguna, DNS) dengan tautan ke dokumen yang relevan dan satu baris "bukti yang harus dikirim balik ke Claude" untuk tiap tahap.

## F. Di luar cakupan
Redesain admin, fitur baru di luar AC di atas, perubahan logika e-voting, skema, tampilan publik, `git push`, LICENSE, pembuatan organisasi GitHub, pengadaan hosting.
