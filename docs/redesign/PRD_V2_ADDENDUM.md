# PRD_V2_ADDENDUM.md — Tambahan setelah review V1 sampai V5

> 6 Desember 2026. Berlaku bersama `PRD_V2.md` dan `PRD.md` v1.4. Bila konflik, urutan menang: ADDENDUM > PRD_V2 > PRD v1.4. Disetujui Kahim.

## A. Merchandise (data resmi dari Kahim)

- **AC-M1 Status pre-order sadar tanggal.** Item punya `po_start` dan `po_end` di `config/merchandise.php`. Pre-order PDH: 30 November 2026 sampai 14 Desember 2026. Sebelum `po_start`: "Segera dibuka". Dalam rentang: "Pre-order dibuka" + tombol ke Google Form resmi. Setelah `po_end`: "Pre-order ditutup", tombol pesan **disembunyikan**. Zona waktu Asia/Jakarta, dan akhir periode berarti akhir hari 14 Desember. Tes memakai `Carbon::setTestNow` untuk ketiga keadaan.
- **AC-M2 Ketentuan tampil.** Sasaran angkatan 2024, 2025, dan 2026; pembelian terbuka untuk 2024 dan 2025; **wajib bagi seluruh mahasiswa angkatan 2026**; harga **Rp145.000 / pcs**; tautan formulir resmi.
- **AC-M3 Panduan ukuran** sebagai `<table>` aksesibel (`caption`, `th scope`): ukuran S, M, L, XL, 2XL, 3XL dalam cm.

  | Ukuran | S | M | L | XL | 2XL | 3XL |
  |---|---|---|---|---|---|---|
  | Lebar dada | 50 | 52 | 54 | 56 | 58 | 60 |
  | Panjang badan | 68 | 70 | 72 | 74 | 76 | 78 |
  | Panjang tangan | 58 | 59 | 60 | 61 | 62 | 63 |
  | Pundak | 44 | 45 | 46 | 47 | 48 | 49 |

  Catatan tampil: "Periksa tabel ukuran sebelum memesan."
- **AC-M4 Tanpa kontak pribadi.** Nomor *contact person* di poster dan caption adalah nomor pribadi pengurus. **Tidak** masuk config, Git, atau HTML. Pemesanan lewat Google Form; pertanyaan lewat `/kontak` atau Instagram. Tombol WhatsApp tetap tersembunyi sampai ada nomor resmi organisasi.
- **AC-M5 Foto produk benar.** Kartu PDH memakai turunan poster PO resmi (bukan foto kegiatan lain); `/_styleguide` boleh memakai data contoh tetapi harus berlabel `[CONTOH]`.
- **AC-M6 Jaket.** Tampil sebagai produk dengan harga Rp180.000 dan tanpa tombol pesan bila belum ada tautan pemesanan resmi (teks: "Informasi pemesanan menyusul").

## B. Identitas dan dokumen

- **AC-I1** Identitas Hitam, Pink, Putih bersifat **tetap**. `HANDOVER.md` tidak boleh memuat prosedur "mengganti warna aksen kabinet baru". Gantinya: perubahan warna hanya dengan keputusan tertulis Kahim dan BPH, lewat `tokens.css`, dengan audit kontras.
- **AC-X1 Tautan relatif harus ada.** Tes memindai tautan relatif di `README.md` dan `docs/**/*.md` dan gagal bila targetnya tidak ada (mis. `DEPLOY_RUNBOOK.md` yang belum disalin).
- **AC-X2 Bukti Sertijab.** `HANDOVER.md` mencatat gerbang O2 sebagai "bukti ada (SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026, 29 Oktober 2026); konfirmasi tertulis Kahim diperlukan". Tidak memuat NPM atau salinan SK.

## C. Performa

- **AC-P1** LCP beranda diukur di **dua keadaan**: produksi segar dan pasca `legacy:import`. Lighthouse V5 pada pasca-impor memberi Perf 85 dan LCP 3,3 s (regresi dari 92 dan 2,6 s di R4). Agent menyebut elemen LCP di tiap keadaan, memperbaiki penyebab lokal (gambar di atas lipatan hanya satu yang eager, `fetchpriority` benar, gambar bawah `lazy`, `sizes` tepat), dan melaporkan sebelum-sesudah. Target tetap LCP ≤ 2,5 s di staging ber-gzip dan OPcache (AC-2.5).

## D. Privasi gambar

- **AC-G1 Tinjauan manusia atas gambar sebelum push.** Gambar hasil optimasi (24 potret, 8 foto kegiatan, 9 poster, 4 foto Asakusa, 2 produk) dapat memuat data pribadi yang tidak terbaca mesin (nomor di foto, QR, kertas SK, rekening). Agent membuat lembar kontak (contact sheet) resolusi cukup untuk dibaca di `docs/redesign/legacy/review-sheets/` (terabaikan Git). **Tidak ada `git push` sebelum Kahim menulis "gambar disetujui"**, dan laporan mencatat apa saja yang ditutup/dipotong.
- **AC-G2 Kebersihan repo.** Laporan `git count-objects -vH` dan total ukuran `docs/redesign/evidence/`. Tangkapan layar fase lama yang sudah disetujui tidak ditambah lagi; fase baru hanya menambah berkas final.

## E. Di luar cakupan (tetap)

Perubahan logika e-voting, skema, dependensi, redesain panel admin (termasuk menu admin mobile: masuk daftar tunggu), deploy, `git push`.
