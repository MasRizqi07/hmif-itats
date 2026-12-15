# Status Proyek Website HMIF ITATS

> Desember 2026. Satu halaman untuk Kahim, Divisi 6, dan siapa pun yang mewarisi proyek ini. Perbarui setiap kali ada perubahan besar.

## 1. Posisi saat ini

| Bagian | Status | Bukti |
|---|---|---|
| Kode dan tampilan (identitas Hitam, Pink, Putih) | Selesai, terverifikasi lokal | Laporan V0 sampai V8, `82` tes (`4067` assertion), termasuk unggah flyer pengumuman (AC-A1) & batas sandi admin 12 karakter (AC-A2), kontras DOM `0` pelanggaran di dua keadaan data + halaman admin |
| Data resmi Kabinet Asakusa 2026/2027 | Ter-seed (`4` divisi, `39` personil [`34` pengurus + `5` pembina], `12` proker) | `OfficialDataSeeder` bootstrap-sekali |
| Arsip Kabinet Reboot 2025/2026 | Siap diimpor `legacy:import` (`6` divisi, `27` pengurus, `10` proker, `10` kegiatan, `9` pengumuman) | Tes idempoten (`LegacyImportV3Test`) |
| Merchandise | Aktif, sadar tanggal (PO PDH tutup 14 Des 2026) | `MerchandiseV6Test` |
| Keamanan | `npm audit --omit=dev` bersih (`0` kerentanan); sandi admin ≥ 12 karakter; e-voting tanpa diff terhadap `c77925d`; PII bersih di berkas terlacak/riwayat/HTML. **Catatan:** `composer audit --locked` mendeteksi `13` advisory baru Des 2026 (`11` medium, `2` low; `0` high/critical pada `laravel/framework`, `guzzlehttp/guzzle`, `nesbot/carbon`) karena `composer.lock` dibekukan di V8 | Audit V5, V6, V7, dan V8 (wajib `composer update` pasca-V8 agar CI hijau) |
| Dokumen operasional & templat repo | Lengkap dan terverifikasi terhadap kode/UI | [docs/ops/PANDUAN_ADMIN.md](ops/PANDUAN_ADMIN.md), [docs/ops/REPO_ORGANISASI.md](ops/REPO_ORGANISASI.md), [docs/ARCHITECTURE.md](ARCHITECTURE.md), `SECURITY.md`, `.github/*`, Laporan V7 & V8 |
| Repo GitHub | `MasRizqi07/hmif-itats`, `main` mutakhir; dry run repo bersih V8 lulus 100% (`490` berkas / `19,21 MiB`, `82` tes lulus, `0` PII PDF, `17,53 MiB` loose / `17,46 MiB` packed) | [ops/REPO_ORGANISASI.md](ops/REPO_ORGANISASI.md) & Laporan V8 |
| Hosting, domain, staging | **Belum ada** | Gerbang D9 ([SURAT_PERMOHONAN_HOSTING.md](ops/SURAT_PERMOHONAN_HOSTING.md) siap) |
| Performa produksi (LCP ≤ 2,5 s) | Belum terukur di server nyata | Lokal: `1,5 s` (segar), `2,3 s` (pasca-impor) |
| Uji paralel e-voting MySQL | **`UNVERIFIED` di MySQL produksi** (skrip siap) | [parallel-vote-test.mjs](ops/tools/parallel-vote-test.mjs) diuji fungsional di SQLite lokal |
| Uji 5 mahasiswa | Belum dijalankan | [ops/UJI_PENGGUNA.md](ops/UJI_PENGGUNA.md) |

## 2. Gerbang sebelum tayang

| # | Gerbang | Pemilik | Status |
|---|---|---|---|
| 1 | Sertijab sah (bukti SK 29 Okt 2026) | Kahim | Dicatat "ya, sah" |
| 2 | Gambar hasil impor ditinjau manusia | Kahim | Disetujui |
| 3 | Repo organisasi baru ber-riwayat bersih | Kahim + Divisi 6 | Belum dieksekusi owner di GitHub (dry run bersih V8 lulus 100%; panduan terverifikasi di [ops/REPO_ORGANISASI.md](ops/REPO_ORGANISASI.md)) |
| 4 | Hosting/subdomain `itats.ac.id` atau hosting atas nama organisasi, MySQL/MariaDB, HTTPS | Kahim + Divisi 6 | Belum (surat permohonan siap) |
| 5 | Snapshot portal lama + ekspor log e-voting disimpan di luar Git | Kahim + panitia | Belum |
| 6 | Ganti sandi admin portal live bila memakai sandi lama | Kahim | Belum |
| 7 | Staging: LCP, header keamanan, email, backup dan latihan pemulihan | Divisi 6 | Belum |
| 8 | Isi konten lewat admin (status proker, deskripsi divisi, foto Asakusa, 3 sampai 5 kegiatan/pengumuman) | Kahim + Media | Belum |

## 3. Keputusan yang sudah final

Identitas Hitam, Pink, Putih (pink identitas `#E82C98`). Tagline hero "Connect. Innovate. Empower." Arsip Reboot berlabel periode. Foto pengurus lama tayang sebagai arsip. Tanpa NPM/NIP/telepon pribadi/RAB. Tombol WhatsApp disembunyikan sampai ada nomor organisasi. LinkedIn/YouTube disembunyikan sampai ada URL resmi. Riwayat commit `3beecad` dibiarkan pada repo pengembangan (rekomendasi: repo organisasi baru ber-riwayat bersih).

## 4. Risiko terbuka

Riwayat Git publik lama memuat sandi lama dan berkas ber-NPM (diselesaikan lewat pemindahan ke repo organisasi baru ber-riwayat bersih sesuai [ops/REPO_ORGANISASI.md](ops/REPO_ORGANISASI.md)). `composer audit --locked` mendeteksi 13 advisory keamanan baru Desember 2026 (`11` medium, `2` low pada `laravel/framework`, `guzzlehttp/guzzle`, `nesbot/carbon`) karena dependensi dibekukan pada V8 — CI GitHub Actions (`.github/workflows/ci.yml`) akan gagal di langkah `composer audit` sampai owner menjalankan `composer update laravel/framework guzzlehttp/guzzle nesbot/carbon` setelah V8. Tes berjalan di SQLite sementara produksi wajib MySQL/MariaDB InnoDB (uji paralel e-voting wajib dijalankan di staging sebelum pemilu). Satu orang pengelola = titik gagal (tetapkan dua maintainer Divisi 6 dan nama organisasi GitHub). Konten kosong saat tayang bila Tahap 8 dilewati. Menu admin di HP panjang (daftar tunggu). Form ubah Kegiatan dan Pengurus saat ini mendukung ganti foto saat edit, namun belum memiliki tombol hapus foto tanpa mengganti (berkas foto lama otomatis terhapus saat diganti atau data dihapus).

## 5. Dokumen

[GO_LIVE_CHECKLIST.md](redesign/GO_LIVE_CHECKLIST.md) · [DEPLOY_RUNBOOK.md](redesign/DEPLOY_RUNBOOK.md) · [DEPLOYMENT.md](DEPLOYMENT.md) · [HANDOVER.md](HANDOVER.md) · [ARCHITECTURE.md](ARCHITECTURE.md) · [ROADMAP_REKOMENDASI.md](redesign/ROADMAP_REKOMENDASI.md) · [ops/PANDUAN_ADMIN.md](ops/PANDUAN_ADMIN.md) · [ops/SOP_KONTEN_DAN_KEAMANAN.md](ops/SOP_KONTEN_DAN_KEAMANAN.md) · [ops/PEMILU_RUNBOOK.md](ops/PEMILU_RUNBOOK.md) · [ops/BACKUP_PEMULIHAN_INSIDEN.md](ops/BACKUP_PEMULIHAN_INSIDEN.md) · [ops/UJI_PENGGUNA.md](ops/UJI_PENGGUNA.md) · [ops/SURAT_PERMOHONAN_HOSTING.md](ops/SURAT_PERMOHONAN_HOSTING.md) · [ops/REPO_ORGANISASI.md](ops/REPO_ORGANISASI.md) · [CONTRIBUTING.md](../CONTRIBUTING.md) · [SECURITY.md](../SECURITY.md) · spesifikasi di `docs/redesign/`.
