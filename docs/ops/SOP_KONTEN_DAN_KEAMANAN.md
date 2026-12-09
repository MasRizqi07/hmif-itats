# SOP Konten dan Keamanan Akun

## A. Konten

1. **Satu pemilik konten (Kominfo) dan satu cadangan.** Nama dicatat di [HANDOVER.md](../HANDOVER.md) versi internal (di luar Git).
2. **Aturan 48 jam:** setiap kegiatan atau pengumuman yang diposting di Instagram harus masuk website dalam 48 jam. Website lebih dulu, lalu Instagram menautkannya.
3. **Alur:** Kominfo menyiapkan (`admin_kominfo`), Sekretaris atau Kahim memeriksa fakta (tanggal, nama, tautan), Kominfo menerbitkan. Pembaruan Program Kerja, Pengurus, Divisi, dan Periode dikerjakan oleh `admin_sekretariat` atau `super_admin`. Pengumuman darurat boleh diterbitkan Kominfo lalu dikabari ke pemeriksa.
4. **Daftar periksa sebelum terbit:** judul jelas, tanggal dan waktu benar, lokasi benar, tautan berfungsi, tidak ada data pribadi di teks dan gambar, foto layak tayang dan ada izin orang yang tampil jelas, ejaan nama benar.
5. **Gambar:**
   - **Foto sampul kegiatan (`/admin/kegiatan`):** lanskap, ukuran berkas asli maksimal **3 MB** (sistem mengompresi otomatis ke JPEG lebar maks 1400 px).
   - **Foto profil pengurus (`/admin/members`) & kandidat pemilu (`/admin/pemilu`):** potret rasio 4:5 disarankan, ukuran asli maksimal **2 MB** (sistem mengompresi ke JPEG lebar maks 600 px / 700 px).
   - **Flyer pengumuman:** form admin `/admin/pengumuman` saat ini berbasis teks (belum memiliki unggah berkas flyer). Bila flyer ditambahkan lewat pembaruan aset oleh Divisi 6, pakai rasio 4:5, hindari teks penting di tepi, dan pastikan bersih dari data pribadi.
6. **Kebijakan koreksi:** kesalahan diperbaiki segera dan dicatat di grup pengurus. Hapus konten hanya bila melanggar privasi atau tidak akurat secara fatal.
7. **Identitas visual tetap:** Hitam, Pink, Putih. Poster Instagram memakai kit warna yang sama (lihat [DESIGN_V2.md](../redesign/DESIGN_V2.md) bagian 2).

## B. Akun dan kata sandi

1. Kata sandi unik, **minimal 12 karakter** (meskipun form `/admin/users` menerima validasi minimum 10 karakter, seluruh akun pengurus wajib mengikuti standar SOP minimal 12 karakter; `DatabaseSeeder` memaksa minimal 12 karakter), disimpan di pengelola kata sandi tim. **Dilarang** mengirim kata sandi lewat WhatsApp, catatan tak terenkripsi, atau Git.
2. Akun `super_admin` maksimal **2 orang**. Akun redaksi konten memakai `admin_kominfo`, pengelolaan struktur/proker memakai `admin_sekretariat`, dan pengelolaan e-voting memakai `panitia_pemilu` (matriks lengkap di [PANDUAN_ADMIN.md](PANDUAN_ADMIN.md)).
3. **Daur hidup akun:** dibuat saat pengurus dilantik; dinonaktifkan (`Nonaktifkan`) di hari yang sama saat demisioner atau keluar. Akun nonaktif otomatis diputus sesinya oleh middleware `EnsureUserHasRole`.
4. GitHub: 2FA wajib untuk semua anggota organisasi; hanya Divisi 6 dan Kahim yang punya hak admin repositori.
5. Rotasi kredensial wajib: setiap pergantian kabinet, setiap ada orang dengan akses keluar, dan segera setelah dugaan kebocoran. Kata sandi bawaan lama sudah hangus dan ditolak secara otomatis oleh `DatabaseSeeder`; tidak boleh dipakai di sistem mana pun.
6. Jangan membuka panel admin lewat Wi-Fi umum tanpa HTTPS yang valid.

## C. Data pribadi

Yang boleh tampil: nama, jabatan, divisi, foto (dengan izin), email organisasi. Yang **tidak boleh** tampil atau tersimpan di Git: NPM, NIP, nomor telepon atau WhatsApp pribadi, rekening, nominal RAB, dokumen bertanda tangan yang memuat nomor identitas. Narahubung publik memakai kanal organisasi (formulir `/kontak`, Instagram `@hmif_itats`, email organisasi).

## D. Pelaporan

Temuan keamanan atau dugaan kebocoran data pribadi: kirim ke Kahim dan Divisi 6 secara pribadi, bukan ke grup besar atau Issues publik. Ikuti prosedur pelaporan di [SECURITY.md](../../SECURITY.md) dan penanganan insiden di [BACKUP_PEMULIHAN_INSIDEN.md](BACKUP_PEMULIHAN_INSIDEN.md). Jangan mempublikasikan detail kerentanan sebelum diperbaiki.
