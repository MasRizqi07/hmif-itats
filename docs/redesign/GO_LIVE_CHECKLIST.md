# GO LIVE CHECKLIST — Website HMIF ITATS (final, urut)

> 6 Desember 2026. Satu daftar, urut, dengan pemilik dan cara bukti. Kerjakan dari atas; jangan melompat. Penjelasan ada di `DEPLOY_RUNBOOK.md` dan `ROADMAP_REKOMENDASI.md`.

## Tahap 0 — Sebelum push apa pun (Kahim, 30 menit)
- [x] Baca lembar kontak gambar di `docs/redesign/legacy/review-sheets/`: tidak ada nomor telepon, QR, rekening, atau NPM yang terbaca. Tulis "gambar disetujui" ke agen. *(Disetujui Kahim: `"gambar disetujui"`, 7 Desember 2026.)*
- [ ] Jalankan 5 menit uji manual (ROADMAP bagian 7) di `php artisan serve`, kedua tema, 360 px.
- [x] `git log --all --oneline -- docs/redesign/source docs/redesign/reference docs/redesign/legacy/raw docs/redesign/legacy/intake` kosong. *(Terverifikasi kosong pada 7 Desember 2026.)*

## Tahap 1 — Kendali (Kahim + Divisi 6)
- [ ] Buat GitHub Organization HMIF; **repo baru dengan riwayat bersih** (menghilangkan sandi lama dan berkas ber-NPM dari jejak). Repo lama dijadikan privat/arsip. Minimal 2 admin, 2FA wajib.
- [ ] Snapshot kode dan dump database portal live (`portal.hmif-itats.site`) diarsipkan di luar Git.
- [ ] Log e-voting 2026 diekspor read-only; salinan dipegang panitia/dosen pembina.
- [ ] Ganti sandi akun admin portal live bila memakai email/sandi lama.
- [ ] Minta UPT/Pusba menyediakan hosting atau subdomain `itats.ac.id`. Bila tidak: VPS/hosting PHP 8.2+ dengan MySQL/MariaDB atas nama organisasi.

## Tahap 2 — Server dan staging (Divisi 6)
- [ ] **Database baru**, bukan database portal lama. Backup terjadwal + satu kali latihan restore.
- [ ] Ikuti `docs/DEPLOYMENT.md` sampai `legacy:import`. `ADMIN_SEED_*` unik (≥ 12 karakter). `APP_DEBUG=false`. HTTPS aktif. Header keamanan terpasang.
- [ ] SMTP diuji kirim (token e-voting terkirim; `QUEUE_CONNECTION=sync` atau worker di Supervisor).
- [ ] Lighthouse mobile `/` di staging ber-gzip + OPcache: LCP ≤ 2,5 s (AC-2.5).
- [ ] Uji paralel e-voting di MySQL sebelum pemilu berikutnya (bukan syarat tayang).

## Tahap 3 — Isi konten lewat `/admin` (Kahim + Divisi Media)
- [ ] Status 12 program kerja: perbarui (MUSHIM 2026, Open Recruitment 2026 kemungkinan sudah berjalan).
- [ ] Baca ulang dan variasikan deskripsi 4 divisi.
- [ ] Unggah foto potret pengurus Kabinet Asakusa; yang belum ada tetap monogram.
- [ ] Terbitkan 3 sampai 5 kegiatan/pengumuman Asakusa (MUSHIM dan Sertijab, Open Recruitment 2026, PO PDH).
- [ ] Merchandise: pastikan status PO (ditutup 14 Desember 2026) dan tautan Google Form benar.
- [x] Konfirmasi tertulis Sertijab sah (bukti SK 29 Oktober 2026 sudah ada). *(Dikonfirmasi Kahim: `"ya, sah"`, 7 Desember 2026.)*
- [ ] Nomor WhatsApp resmi organisasi (opsional) dan URL LinkedIn/YouTube (opsional).

## Tahap 4 — Tayang
- [ ] Turunkan TTL DNS sehari sebelumnya; alihkan DNS; portal lama tetap hidup 48 jam sebagai cadangan.
- [ ] Buka semua rute: `/_styleguide` harus 404; `/robots.txt` dan `/sitemap.xml` benar.
- [ ] Uji kirim formulir kontak dan email.
- [ ] Daftarkan pemantau uptime.

## Tahap 5 — Setelah tayang
- [ ] Uji "5 mahasiswa" (PRD bagian 7): 4 dari 5 menemukan kegiatan berikutnya dalam ≤ 10 detik dan ≤ 2 klik.
- [ ] Minggu ke-2: latihan restore backup. Minggu ke-4: `composer audit`, `npm audit`, patch.
- [ ] Aturan 48 jam: kegiatan di Instagram masuk website dalam 48 jam. Satu pemilik konten, satu cadangan.
- [ ] Isi `docs/HANDOVER.md` versi internal di pengelola kata sandi tim (bukan di Git).

## Daftar tunggu (bukan syarat tayang)
Menu admin mobile; maskot; pendaftaran kegiatan di situs; analitik; tes konkurensi e-voting otomatis; pemilu berikutnya (korelasi waktu `voted_at`/`cast_at`).
