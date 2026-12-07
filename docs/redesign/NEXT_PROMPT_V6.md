# NEXT PROMPT — kirim ini ke Antigravity (menjawab laporan V0 sampai V5)

> **Sebelum mengirim (owner):**
> 1. Salin ke `docs/redesign/` (biner): `PRD_V2_ADDENDUM.md` dan, bila belum ada, `DEPLOY_RUNBOOK.md`, `ROADMAP_REKOMENDASI.md`, `GO_LIVE_CHECKLIST.md`.
> 2. Jawaban Kahim sudah ada di bagian A. Ubah bila ada yang salah.
>
> Isi di bawah garis adalah pesan untuk agen.

---

**APPROVE V0, V1, V2, V3, V4, V5, dengan perbaikan di V6 di bawah.** Kerja kamu rapi: token whitelist dan tes, 0 pelanggaran kontras di 52 kombinasi, 69 tes lulus (3687 assertion), logo identik per bit, e-voting tanpa diff, pemindaian PII bersih, dan kejujuran menandai AC-2.5 sebagai PARTIAL. Kerjakan **V6** (perbaikan, merchandise, performa, privasi gambar, penutup) sekarang. Satu laporan: `docs/redesign/reports/V6-report.md`. Format dan aturan sama seperti `ANTIGRAVITY_MASTER_PROMPT_V2.md`. Rule C sekarang mencakup tujuh berkas spesifikasi: tambahkan `PRD_V2_ADDENDUM.md`. Hash yang benar tertulis di bawah; bila tidak cocok (setelah normalisasi CRLF/LF), berhenti.

`PRD_V2_ADDENDUM.md` SHA-256: `c4d177d88b77a5d0a13893ce09391413dddff3ace27bc541d0baed50449830e0`

Enam hash lain tidak berubah (v1.4 dan V2, sama seperti di prompt sebelumnya).

## A. Keputusan owner (default dari Claude, boleh diubah sebelum kirim)

| # | Keputusan | Jawaban |
|---|---|---|
| 1 | Gambar hasil impor dan foto Asakusa: **tidak ada push sebelum owner meninjau lembar kontak** (AC-G1) | Berlaku |
| 2 | Histori commit `3beecad` biarkan (keputusan owner). Rekomendasi Claude: saat repo dipindah ke organisasi, buat repo baru dengan riwayat bersih | Dicatat di HANDOVER |
| 3 | Nomor CP PO PDH (pribadi) tidak dipakai; pesan lewat Google Form dan `/kontak` | Final |
| 4 | Jaket Rp180.000: tanpa tombol pesan sampai ada tautan resmi | Final |
| 5 | Sertijab: bukti SK 29 Oktober 2026 ada; konfirmasi tertulis Kahim | **[ISI: ya, sah / belum]** |

## B. Catatan review

1. **Tetap benar:** semua gerbang V0 sampai V5 sesuai laporanmu.
2. **Regresi performa:** Lighthouse `/` pasca-impor Perf 85 dan LCP 3,3 s, padahal produksi segar R4 mencatat Perf 92 dan LCP 2,6 s. "Lulus tipis" bukan lulus aman. → AC-P1.
3. **`HANDOVER.md` bertentangan dengan keputusan identitas:** langkah "Opsional — Mengganti Warna Aksen Kabinet Baru" masih ada. → AC-I1.
4. **Tautan relatif:** `DEPLOYMENT.md` menaut ke `redesign/DEPLOY_RUNBOOK.md`. Pastikan targetnya ada. → AC-X1.
5. **Merchandise:** data dari owner sudah lengkap (harga Rp145.000, periode PO, ketentuan angkatan, panduan ukuran) dan **time-sensitive**: PO ditutup 14 Desember 2026. → AC-M1 sampai AC-M6.
6. **Privasi gambar:** pemindaian PII otomatis tidak membaca gambar. Penutupan nomor, QR, rekening, dan SK dilakukan manual dan butuh mata manusia. → AC-G1.
7. **Repo:** laporkan `git count-objects -vH` dan ukuran `docs/redesign/evidence/`. → AC-G2.
8. **Menu admin di 360 px** tampil penuh di atas konten (admin di luar cakupan); catat di CHANGELOG sebagai daftar tunggu, jangan dikerjakan.

## C. Kerjakan (V6)

1. **Merchandise (AC-M1 sampai M6).** Perluas `config/merchandise.php` (`po_start`, `po_end`, `audience`, `mandatory_note`, `size_chart`, `order_url`) tanpa menyimpan nomor pribadi. Tampilkan status sadar tanggal, ketentuan, dan tabel ukuran aksesibel. Tes dengan `Carbon::setTestNow` untuk sebelum, selama, setelah PO. Verifikasi visual halaman `/merchandise` di dua tema, 360 dan 1280 px. Kartu PDH memakai turunan poster resmi yang sudah bersih; **lihat kembali gambarnya** dan laporkan.
2. **Performa (AC-P1).** Lighthouse mobile `/` di **kedua** keadaan data; sebut elemen LCP, TTFB, render delay, sumber daya pemblokir; perbaiki penyebab lokal; tempel sebelum dan sesudah. Jangan mengorbankan konten.
3. **Dokumen (AC-I1, AC-X1, AC-X2).** Perbaiki `HANDOVER.md` dan `DEPLOYMENT.md`; tambahkan tes tautan relatif; catat catatan histori `3beecad` dan rekomendasi repo organisasi bersih di `HANDOVER.md` (tanpa menulis NPM).
4. **Privasi gambar (AC-G1).** Buat lembar kontak resolusi cukup di `docs/redesign/legacy/review-sheets/` (terabaikan Git; `git check-ignore -v` sebagai bukti) untuk 24 potret, 8 foto kegiatan, 9 poster, 4 foto Asakusa, dan 2 gambar produk; daftar area yang kamu tutup atau potong per berkas. **Berhenti** setelah laporan; jangan push.
5. **Kebersihan repo (AC-G2).** Laporan ukuran repo dan bukti. Tidak menghapus berkas atau menulis ulang riwayat.
6. **Penutup.** Perbarui `CHANGELOG.md`, `README.md`, `MANIFEST.md`. Jalankan penuh: `pint --test`, `php artisan test`, `npm run build`, `composer audit`, `npm audit --omit=dev`, kontras DOM dua keadaan, keyboard, aset, dry run produksi, pemindaian PII (repo, riwayat, HTML ter-render), diff e-voting vs `c77925d`. Tempel keluaran mentah.

## D. Batas

- Satu laporan, lalu berhenti. Tanpa `git push`, tanpa deploy.
- Tanpa migrasi, tabel, kolom, atau dependensi baru. Tanpa perubahan logika e-voting.
- Tanpa nomor telepon/WA pribadi, NPM, NIP, RAB di mana pun.
- Jangan mengubah berkas spesifikasi (Rule C); usulan perubahan ditulis di RISKS.
