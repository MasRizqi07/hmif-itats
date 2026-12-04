# DEPLOY RUNBOOK — Website HMIF ITATS (untuk Kahim dan Divisi 6)

> 3 Desember 2026. Dokumen untuk manusia, bukan untuk agen. Agen menulis `docs/DEPLOYMENT.md` yang teknis di R5 dari perintah yang benar-benar ia jalankan; dokumen ini memutuskan **siapa, di mana, dan kapan**. Detail harga dan produk hosting tidak saya verifikasi: cek penyedia langsung.

## 1. Keputusan yang harus diambil dulu

| # | Keputusan | Rekomendasi |
|---|---|---|
| 1 | **Siapa pemilik hosting dan domain?** | Minta UPT/Pusba kampus menyediakan hosting atau subdomain di `itats.ac.id`, mis. `hmif.itats.ac.id`. Kepemilikan institusional menyelesaikan masalah serah terima yang membuat repo ini jatuh ke akun pribadi. Bila ditolak, domain dan hosting wajib atas nama organisasi (email organisasi, bukan pribadi) dengan dua admin |
| 2 | **Jenis hosting** | Syarat: PHP 8.2+ (ekstensi Laravel standar), Composer, MySQL/MariaDB, HTTPS, akses SSH atau minimal terminal, dokumen root bisa diarahkan ke `public/`. VPS kecil cocok bila Divisi 6 sanggup merawat; hosting PHP bersama cocok bila memenuhi syarat itu |
| 3 | **Database produksi** | **MySQL/MariaDB, bukan SQLite.** Tes berjalan di SQLite, dan `lockForUpdate()` (dipakai logika e-voting) tidak berpengaruh di SQLite |
| 4 | **Cutover** | Staging dulu (`staging.…`), uji, baru alihkan DNS. Turunkan TTL DNS sehari sebelumnya. Portal lama tetap hidup sampai situs baru lolos uji |
| 5 | **Data lama** | Jangan membangun migrasi. Arsipkan dump database dan kode portal lama (di luar Git), lalu masukkan 5 sampai 10 kegiatan/pengumuman terpenting lewat panel admin |

## 2. Urutan kerja (jangan melompat)

1. **Kendali:** repo ke GitHub Organization, 2 admin, 2FA; snapshot kode+DB portal live diarsipkan; log e-voting 2026 diekspor read-only dan salinannya dipegang panitia/dosen pembina. Ganti sandi akun admin portal live bila memakai email atau sandi lama.
2. **Siapkan server:** PHP 8.2+, MySQL/MariaDB, HTTPS, SMTP yang diuji (token e-voting dikirim lewat email), backup terjadwal ke lokasi terpisah.
3. **Instal dari `docs/DEPLOYMENT.md`** (versi agen, R5). Pegangan: build aset di mesin build/CI lalu unggah `public/build` bila server tanpa Node; `.env` dibuat di server, tidak pernah di Git; `APP_ENV=production`, `APP_DEBUG=false`; `migrate --force`; **satu kali** `db:seed --force` dengan `ADMIN_SEED_EMAIL` dan `ADMIN_SEED_PASSWORD` unik (≥ 12 karakter); jangan menaruh `db:seed` di skrip deploy.
4. **Isi konten lewat panel admin:** perbarui status 12 program kerja (terutama MUSHIM 2026 dan Open Recruitment 2026), baca ulang dan variasikan deskripsi 4 divisi, masukkan kegiatan/pengumuman awal. Kahim memastikan Sertijab sah **sebelum** roster tayang.
5. **Uji di staging:** Lighthouse mobile untuk `/` dengan gzip dan OPcache aktif (target LCP ≤ 2,5 s, AC-2.5), uji 5 menit dari `ROADMAP_REKOMENDASI.md` bagian 7, uji kirim email token, dan **uji paralel e-voting di MySQL** bila pemilu sudah dekat.
6. **Cutover:** alihkan DNS, pantau 48 jam, simpan rencana kembali ke portal lama.
7. **Setelah tayang:** uji "5 mahasiswa" (PRD bagian 7), daftarkan pemantau uptime, jadwalkan perawatan bulanan.

## 3. Keamanan minimum di server

- Header respons: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Strict-Transport-Security` hanya setelah HTTPS stabil. Snippet Nginx dan `.htaccess` dari agen di `docs/DEPLOYMENT.md`.
- Cookie sesi aman: `SESSION_SECURE_COOKIE=true` di HTTPS.
- Akun super admin ≤ 2 orang; akun redaksi memakai peran `admin_kominfo`; semua sandi unik dari pengelola kata sandi tim.
- `storage/` dan `.env` tidak boleh bisa diakses dari web (dokumen root harus `public/`).
- Log rotasi harian; jangan mencatat token pemilih atau sandi.
- Backup database terjadwal **dan** satu kali latihan restore berhasil sebelum tayang.

## 4. Gerbang tayang (semua harus centang)

Lihat tabel di `ROADMAP_REKOMENDASI.md` bagian 1 (butir 1 sampai 10 dan 9a sampai 9d), ditambah:

- [ ] Hosting dan domain atas nama institusi/organisasi (keputusan 1)
- [ ] MySQL/MariaDB di produksi (keputusan 3)
- [ ] LCP `/` ≤ 2,5 s di staging
- [ ] Laporan R3.1, R4, R5 disetujui dan semua tes lulus
- [ ] `git log --all -- docs/redesign/source docs/redesign/reference` kosong dan pemindaian PII bersih sebelum push terakhir
- [ ] Tangkapan layar R3 terbaru ditinjau (struktur, proker, divisi, kontak, pemilu, 404) di kedua tema

## 5. Setelah tayang: bulan pertama

| Minggu | Pekerjaan |
|---|---|
| 1 | Pantau log dan uptime; perbaiki laporan pengunjung; uji "5 mahasiswa" |
| 2 | Latihan restore backup; periksa pesan kontak masuk |
| 4 | `composer audit`, `npm audit --omit=dev`, perbarui patch; evaluasi apakah pendaftaran kegiatan di situs dibutuhkan |
| Rutin | Aturan 48 jam untuk kegiatan; satu pemilik konten dan satu cadangan |
