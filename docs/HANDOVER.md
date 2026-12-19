# Dokumen Serah Terima & Tata Kelola Operasional (Handover)

Template ini menjadi pegangan estafet teknis dan administratif antar-kepengurusan **HMIF ITATS**. **Jangan pernah menulis nilai kata sandi, token API, atau kredensial nyata di dalam dokumen atau repositori Git.**

---

## 1. Inventaris Sistem & Pemilik Akses

Isi kolom **Penanggung Jawab Utama** dan **Cadangan** di salinan internal (password manager / dokumen pengurus terbatas) sebelum rilis publik:

| Sistem / Aset | Penanggung Jawab Utama | Cadangan (Two-Maintainer Rule) | Lokasi Penyimpanan Rahasia | Jadwal Rotasi Wajib |
|---|---|---|---|---|
| **Repositori GitHub** | `<isi-nama-role>` | `<isi-nama-cadangan>` | Akun org / GitHub SSH & 2FA | Setiap pergantian kabinet / akses keluar |
| **Hosting / VPS / Server Web** | `<isi-nama-role>` | `<isi-nama-cadangan>` | Brankas kata sandi pengurus | Setiap pergantian kabinet / insiden |
| **Registrar Domain & DNS** | `<isi-nama-role>` | `<isi-nama-cadangan>` | Brankas kata sandi pengurus | Tahunan / pergantian BPH |
| **Database Produksi (`.env`)** | `<isi-nama-role>` | `<isi-nama-cadangan>` | `.env` di server + salinan brankas | Setiap pergantian kabinet / insiden |
| **SMTP / Email Resmi Himpunan** | `<isi-nama-role>` | `<isi-nama-cadangan>` | `.env` di server + brankas | Setiap pergantian admin / kominfo |
| **Portal Admin `/admin` (`super_admin`)** | `<isi-nama-role>` | `<isi-nama-cadangan>` | Brankas kata sandi pengurus | Minimal tiap pergantian kabinet |
| **Akun Instagram `@hmif_itats`** | `<isi-nama-role>` | `<isi-nama-cadangan>` | Brankas kata sandi Kominfo | Setiap pergantian kadiv/kabinet |

---

## 2. Aturan Keamanan Kredensial & Dua Pengelola (*Two-Maintainer Rule*)

1. **Brankas Kata Sandi Tim (*Password Manager*):** Seluruh kata sandi server, `DB_PASSWORD`, kunci SMTP, token GitHub, dan akun `super_admin` wajib disimpan di pengelola kata sandi tim yang mendukung berbagi peran (*role-based vault*), **bukan** lewat pesan WhatsApp, berkas teks lokal tak terenkripsi, atau commit Git.
2. **Sandi Baseline Lama Hangus Permanen:** Kata sandi bawaan lama dari riwayat awal repo sudah terekspos publik dan diperlakukan hangus. Pastikan kredensial akun admin portal live telah dirotasi sebelum tayang.
3. **Risiko Riwayat Awal (`3beecad`) & Pemindahan ke Repositori Organisasi:** Commit riwayat awal (`3beecad`) masih berada pada riwayat repositori pribadi sebelumnya (keputusan pemilik `Q1` membiarkannya selama masa pengembangan). Saat memindahkan kode ke **repositori GitHub organisasi resmi HMIF ITATS**, disarankan membuat repositori baru dengan **riwayat bersih** (snapshot tunggal dari `main` siap rilis) serta memastikan tidak ada data pribadi atau kata sandi lama yang pernah digunakan kembali di sistem nyata.
4. **Aturan Dua Pengelola:** Minimal **2 orang** pengurus aktif (mis. Ketua Umum + Koordinator Litbang / Sekretaris Umum) harus memegang akses pemulihan ke hosting, registrar domain, dan repositori Git agar portal tidak terkunci saat satu pengurus berhalangan atau demisioner.

---

## 3. Prosedur Estafet Pergantian Kabinet Tahunan

Setiap kali kepengurusan HMIF ITATS berganti periode:

1. **Rotasi Akses & Kredensial:**
   - Cabut akses SSH / GitHub / admin `/admin/users` untuk pengurus demisioner.
   - Rotasi kata sandi database produksi, SMTP, panel hosting, dan akun `super_admin`.
2. **Pembuatan Periode Baru di Panel Admin (`/admin/periods`):**
   - Buat periode kepengurusan baru dan tandai sebagai **aktif**.
   - Periode sebelumnya otomatis tetap tersimpan sebagai arsip, dan pemilih tab arsip pada `/struktur` muncul secara otomatis (`AC-4.3`) tanpa mengubah kode sumber.
3. **Pengisian Data Struktur & Proker Baru (`OfficialData` Hygiene):**
   - Masukkan jajaran Pelindung/Penasihat/Pembina, BPH, anggota divisi, dan program kerja melalui panel admin.
   - **Larangan Data Pribadi:** Jangan menuliskan NPM mahasiswa, NIP dosen, nomor WhatsApp pribadi individu, maupun nominal RAB terperinci pada kolom deskripsi publik mana pun.
4. **Identitas Visual Organisasi (Hitam, Pink, Putih — Tetap):**
   - Identitas warna portal HMIF ITATS adalah **Hitam, Pink, dan Putih** (palet monokrom + *Identity Pink*) dan berlaku **tetap lintas kabinet**. Jangan mengganti warna aksen per pergantian kabinet.
   - Perubahan warna identitas hanya boleh dilakukan atas **keputusan tertulis Ketua Umum (Kahim) dan Badan Pengurus Harian (BPH)** melalui pembaruan [tokens.css](../resources/css/tokens.css) (lihat bagian *Design system* pada [README.md](../README.md)).
   - Bila ada perubahan resmi tersebut, wajib menjalankan `npm run build`, `node docs/redesign/evidence/tools/contrast-audit.mjs` terhadap server uji lokal, `php vendor/bin/pint --test`, dan `php artisan test` sebelum merilis.

---

## 4. Checklist Sebelum Go-Live Kabinet Asakusa `2026/2027`

Butir di bawah masih menjadi prasyarat operasional pemilik sebelum situs dipublikasikan ke domain live (lihat rincian bertahap pada [GO_LIVE_CHECKLIST.md](redesign/GO_LIVE_CHECKLIST.md) dan prosedur teknis di [DEPLOYMENT.md](DEPLOYMENT.md)):

- [x] **Gerbang O2 (Sertijab):** Bukti ada (`SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026`, tanggal `29 Oktober 2026`); **konfirmasi tertulis eksplisit Kahim telah diterima (`"ya, sah"`, 7 Desember 2026)** sehingga roster 34 pengurus dan 5 pembina Kabinet Asakusa sah ditayangkan saat deploy.
- [ ] **Gerbang D9 (Domain & Hosting):** Menetapkan URL domain produksi dan target server/hosting dengan PHP `>= 8.2`, OPcache, gzip/Brotli, serta sertifikat HTTPS aktif.
- [ ] **Gerbang O1 (Rotasi Preventif):** Memastikan portal admin live tidak memakai akun/sandi baseline lama.
- [x] **Arsip Kabinet Reboot `2025/2026` & Visi Misi Prodi:** Paket JSON bebas PII dan aset teroptimasi siap diimpor sekali jalan lewat `php artisan legacy:import`.
- [ ] **Foto Potret Kabinet Asakusa `2026/2027` (Opsional):** Unggah potret anggota Kabinet Asakusa via panel admin `/admin` bila sudah tersedia; sebelum diunggah, kartu memakai fallback monogram inisial.
- [ ] **Pembaruan Status Proker & Deskripsi Divisi:** Melalui `/admin/proker`, perbarui status program kerja yang sudah berjalan/terlaksana (mis. MUSHIM 2026 & Open Recruitment 2026), variasikan kalimat pembuka deskripsi empat divisi di `/admin/divisions`, dan tambahkan kegiatan terbaru Kabinet Asakusa bila ada.
- [ ] **Merchandise & Nomor WhatsApp Danus (`config/merchandise.php`):** Katalog `Official PDH Informatika ITATS` (`Rp 145.000 / pcs`, Google Form PO aktif `30 November – 14 Desember 2026` dengan penutupan otomatis setelah `14 Desember 2026`, ketentuan wajib angkatan 2026, & tabel ukuran `S–3XL`) serta `Official Jacket HMIF ITATS` (`Rp 180.000`, `Informasi pemesanan menyusul.`) telah terpasang; bagian `Pemesanan Khusus` WhatsApp tetap disembunyikan sampai nomor resmi organisasi Danus ditetapkan.

---

## 5. Indeks Dokumen Operasional & Arsitektur

Seluruh panduan harian, tata kelola, dan referensi teknis serah terima tersimpan di dalam repositori:

- **Ringkasan & Arsitektur:** [Status Proyek](PROJECT_STATUS.md) · [Arsitektur Teknis](ARCHITECTURE.md) · [Panduan Deployment](DEPLOYMENT.md)
- **Operasional Harian (`docs/ops/`):**
  - [Panduan Admin Website](ops/PANDUAN_ADMIN.md) — matriks izin per peran, tata cara terbit kegiatan/pengumuman/proker/pengurus, dan pergantian kabinet
  - [SOP Konten dan Keamanan Akun](ops/SOP_KONTEN_DAN_KEAMANAN.md) — aturan 48 jam, kebijakan kata sandi, dan larangan data pribadi
  - [Runbook Pemilu Raya (E-Voting)](ops/PEMILU_RUNBOOK.md) — jadwal T-60 s.d. T+7, format DPT, masa berlaku token, ekspor CSV audit, dan uji paralel ([parallel-vote-test.mjs](ops/tools/parallel-vote-test.mjs))
  - [Cadangan, Pemulihan, dan Penanganan Insiden](ops/BACKUP_PEMULIHAN_INSIDEN.md) — jadwal backup, latihan restore, dan prosedur insiden
  - [Uji Pengguna "5 Mahasiswa"](ops/UJI_PENGGUNA.md) — skenario verifikasi kemudahan akses mahasiswa baru
  - [Templat Surat Permohonan Subdomain & Hosting](ops/SURAT_PERMOHONAN_HOSTING.md) — pengajuan ke UPT/Pusba kampus
  - [Panduan Pemindahan ke Repositori Organisasi](ops/REPO_ORGANISASI.md) — langkah snapshot riwayat bersih, verifikasi pohon bersih, dan pengaturan GitHub Organization
  - [Daftar Uji Server Staging](ops/STAGING_TEST.md) — checklist siap cetak (Lulus/Gagal) pra-tayang di server staging Linux/MySQL
  - [Paket Konfigurasi Server Contoh](ops/server/README.md) — contoh Nginx, skrip `backup-db.sh`, crontab, dan catatan Apache `.htaccess` (`UNVERIFIED (butuh server)`)
- **Tata Kelola Repositori:** [Panduan Kontribusi](../CONTRIBUTING.md) · [Kebijakan Keamanan](../SECURITY.md) · [Checklist Go-Live](redesign/GO_LIVE_CHECKLIST.md)
