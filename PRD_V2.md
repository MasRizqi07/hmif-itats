# PRD_V2.md — Revisi Besar: Identitas Hitam-Pink-Putih dan Pemulihan Konten Situs Asli

> Versi 2.0 · 4 Desember 2026. Dokumen delta atas `PRD.md` v1.4. Semua kriteria v1.4 yang tidak disebut di sini tetap berlaku. Bila konflik, PRD_V2 menang. Pendamping: `DESIGN_V2.md`, `ANTIGRAVITY_MASTER_PROMPT_V2.md`.

## 1. Masalah dan tujuan

Redesain v1.x menghasilkan situs yang bersih secara teknis tetapi (a) memakai palet navy/emas/cerulean yang bukan identitas HMIF ITATS, dan (b) membuang sebagian besar isi situs resmi asli (foto pengurus, rekap kegiatan, flyer pengumuman, merchandise, Visi & Misi Prodi). Kahim menetapkan **identitas final: Hitam, Pink (ikon utama), Putih** dan meminta konten situs asli dipulihkan dengan gaya baru. Tujuan: situs yang tampak dan terasa seperti HMIF ITATS, terisi konten nyata saat tayang, tanpa mengorbankan keamanan, privasi, dan kontras.

## 2. Keputusan yang berubah atau baru

| # | Keputusan | Status |
|---|---|---|
| D5 (diganti) | Palet = **Hitam, Pink identitas #E82C98, Putih** + turunan netral dan tiga tingkat pink bertujuan kontras. Navy/emas/cerulean dibatalkan | Selesai (Kahim) |
| V1 | Warna fungsional hijau/merah **tidak dipakai**; status dan galat memakai bentuk + ikon + teks (DESIGN_V2 bagian 3) | Diputuskan (default) |
| V2 | Konten situs asli (Kabinet Reboot 2025/2026) dipulihkan sebagai **arsip berlabel periode**: pengurus berfoto (tanpa NPM), 10 program kerja/kegiatan terlaksana berfoto, pengumuman berflyer, Visi & Misi Prodi, merchandise | Diputuskan (default); Kahim mengonfirmasi inventaris di V0 |
| V3 | Angka rekap situs asli (mis. "351+ mahasiswa terlibat", "7 mitra", "8 bulan aktif", "10 program kerja selesai") milik **kabinet Reboot** dan tampil berlabel periode, **bukan** sebagai angka Kabinet Asakusa | Diputuskan |
| V4 | Foto orang dan flyer berasal dari situs resmi organisasi sendiri. Kahim mengonfirmasi bahwa foto pengurus periode lama boleh tampil sebagai arsip; item yang ia tolak dilewati | Menunggu konfirmasi di V0 |
| V5 | Tombol WhatsApp "Pemesanan Custom" hanya tampil bila ada **nomor resmi organisasi** yang disetujui Kahim (bukan nomor pribadi pengurus) | Menunggu nomor |
| V6 | Panel admin berganti warna lewat alias token; tidak dirombak | Diputuskan |
| P1–P3, O2, D9 | Tetap sebagai gerbang deploy (ROADMAP dan DEPLOY_RUNBOOK) | Terbuka |

## 3. Kriteria penerimaan baru

### Identitas dan warna
- **AC-V1** `tokens.css` hanya memuat primitif di DESIGN_V2 bagian 2 (daftar putih). Tes membaca berkas dan gagal bila ada hex lain.
- **AC-V2** Pencarian hex/rgb/hsl di `resources/` dan `public/` (termasuk `.svg`, templat email, gambar OG dibuat ulang) tidak menemukan warna di luar daftar putih, selain berkas logo resmi.
- **AC-V3** Tidak ada navy, emas, cerulean, biru, hijau, merah, oranye, ungu pada UI publik, panel admin, email, 404/500, atau OG (pencarian dan tinjauan visual dua tema).
- **AC-V4** Berkas logo HMIF dan Kabinet Asakusa tidak berubah (SHA-256 sama dengan sebelum revisi).
- **AC-V5** Kontras dari DOM: 0 pelanggaran di semua rute publik, kedua tema, 360 dan 1280 px; audit memuat aturan khusus "teks pink di atas gray-100 dilarang" dan "pink-500 bukan teks isi".
- **AC-V6** Status Terlaksana/Berjalan/Direncanakan/Arsip dan galat formulir tampil dengan bentuk + ikon + teks tanpa hijau/merah.

### Pemulihan konten
- **AC-C1 Beranda.** Urutan bagian sesuai DESIGN_V2 5.1. Seksi "Pengumuman dan Berita" menampilkan flyer terbit terbaru; bila tidak ada, seksi disembunyikan.
- **AC-C2 Tentang.** Memuat bagian (a) sampai (e) DESIGN_V2 5.2. Teks Visi & Misi Prodi berasal dari situs asli dan dikonfirmasi owner; Visi & Misi Kabinet Asakusa dari data resmi.
- **AC-C3 Struktur berfoto.** Pengurus dengan foto tampil sebagai `x-portrait-card`; tanpa foto tampil monogram. Tab arsip "2025/2026 · Kabinet Reboot" tampil bila periode arsip ada, dengan enam divisi lama dan pengurus berfoto. Tanpa NPM (tes `assertDontSee` pola NPM pada seluruh rute dan pada HTML sumber).
- **AC-C4 Program kerja.** Filter periode aktif/arsip. Item arsip terlaksana berpil hitam. Deskripsi tidak memuat sufiks "(Pelaksanaan: …; Lingkup: …; Penanggung jawab PDF: …)" dan tidak memuat kata "PDF".
- **AC-C5 Rekap Kegiatan.** Pita statistik berlabel periode; grid "Program kerja yang telah selesai" berfoto; detail kegiatan berfoto.
- **AC-C6 Pengumuman dan Berita.** Daftar berbaris dengan thumbnail flyer, tanggal, chip kategori, judul, kutipan; detail memuat flyer besar; tersemat di atas; tidak terbit = 404.
- **AC-C7 Merchandise.** Dengan ≥ 1 item di `config/merchandise.php` halaman aktif (menu dan sitemap ikut); tanpa item = 404 seperti sekarang. Harga dalam rupiah dari config. Tombol WhatsApp hanya bila nomor resmi disetujui.
- **AC-C8 Kontak dan footer.** LinkedIn/YouTube tampil hanya bila URL resmi ada; tidak ada tautan `#`.
- **AC-C9 Teks bersih.** Pencarian pada view publik, seeder, dan data impor untuk "PDF", ".blade.php", "DIV-0", "Penanggung jawab PDF" = 0.

### Impor konten legacy
- **AC-L1** Perintah `php artisan legacy:import` bersifat **sekali-jalan dan aman diulang**: hanya membuat baris yang belum ada (kunci slug), tidak pernah menimpa suntingan admin atau mengembalikan baris yang dihapus admin, dan berhenti dengan pesan jelas bila tabel arsip sudah terisi.
- **AC-L2** Tidak ada perubahan skema, tabel, atau kolom. Bila bidang yang dibutuhkan tidak ada, agen berhenti dan bertanya.
- **AC-L3** Tidak ada NPM, NIP, nomor telepon/WA pribadi, atau email pribadi di berkas data impor, di Git, di database setelah impor, dan di HTML. Tes memindai berkas dan semua rute.
- **AC-L4** Berkas mentah (HTML hasil panen, gambar asli) tidak dilacak Git (`.gitignore`); yang dilacak hanya JSON terkurasi tanpa PII dan gambar hasil optimasi yang disetujui.
- **AC-L5** Impor menghasilkan **keadaan data baru** yang ikut diverifikasi (tes + tangkapan layar) di samping produksi segar.
- **AC-L6** Setiap item hasil impor dapat ditelusuri ke halaman sumbernya lewat `docs/redesign/legacy/INVENTORY.md` (tanpa PII).

### Kebersihan dokumen
- **AC-H1** Tidak ada tautan `file:///` atau jalur lokal (`D:\…`) di dokumen yang dilacak Git; semua tautan relatif.
- **AC-H2** `docs/DEPLOYMENT.md` menyatakan **database baru dan terpisah dari database portal lama**, mencantumkan `chmod` direktori `storage` dan `bootstrap/cache`, dan memutuskan antrean: bila `VoteTokenMail` diantrekan, dokumentasikan `queue:work` di bawah supervisor atau ganti ke `sync`; agen melaporkan faktanya dari kode.

## 4. Di luar cakupan

Perubahan logika e-voting, autentikasi, RBAC; skema database; dependensi baru; fitur baru (pendaftaran kegiatan, pembayaran, keranjang); redesain panel admin (hanya ikut berganti warna); data pribadi apa pun; mewarnai ulang logo; deploy; `git push`. Pengecualian terbatas: panen halaman publik portal asli milik organisasi sendiri untuk keperluan impor (V0), tanpa mengubah situs live.

## 5. Risiko

| Risiko | Mitigasi |
|---|---|
| Foto pengurus lama tayang tanpa persetujuan | V4: konfirmasi Kahim; item ditolak dilewati; hanya arsip berlabel |
| Angka rekap lama dikira milik Asakusa | V3: label periode wajib (AC-C5) |
| Nomor pribadi bocor lewat tombol WhatsApp | V5: hanya nomor resmi organisasi |
| Warna lama tersisa di sudut (email, OG, admin) | AC-V2/V3 + tinjauan visual |
| Impor menimpa suntingan admin | AC-L1 |
| Rebranding menabrak kontras | AC-V5 dengan audit DOM di dua tema |
