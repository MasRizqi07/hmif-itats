# Kebijakan Keamanan (Security Policy)

Keamanan portal, integritas sistem E-Voting, dan perlindungan data pribadi anggota merupakan prioritas utama **HMIF ITATS**.

## Melaporkan Kerentanan atau Kebocoran Data Secara Privat

**JANGAN membuka GitHub Issue publik, Pull Request publik, atau mengirim rincian ke grup percakapan umum** apabila Anda menemukan:

- Kerentanan aplikasi (bypass autentikasi/RBAC, XSS, CSRF, SQL injection, manipulasi token e-voting, dsb.).
- Kredensial, kata sandi, token API, atau kunci konfigurasi yang terekspos.
- Data pribadi (NPM, NIP, nomor telepon/WhatsApp pribadi, rekening, nominal RAB, atau foto/dokumen sensitif) di halaman web maupun repositori Git.

### Saluran Pelaporan Privat

1. **GitHub Private Vulnerability Reporting** (tab *Security → Advisories → Report a vulnerability*) apabila aktif pada repositori organisasi.
2. **Kontak langsung secara privat** kepada **Ketua Umum (Kahim) HMIF ITATS** dan **Maintainer Divisi 6** melalui email resmi organisasi: `hmifitats1991@gmail.com` dengan subjek `[SECURITY] Ringkasan Singkat`.

### Informasi yang Perlu Disertakan

- Alamat URL, rute, atau jalur berkas yang terdampak.
- Langkah reproduksi yang jelas namun aman (jangan menyebarkan data pribadi mentah atau kata sandi di saluran tidak terenkripsi).
- Perkiraan dampak (kerahasiaan suara, akses admin, kebocoran data pribadi, atau ketersediaan layanan).

## Target Waktu Respons

Mengacu pada klasifikasi insiden di [docs/ops/BACKUP_PEMULIHAN_INSIDEN.md](docs/ops/BACKUP_PEMULIHAN_INSIDEN.md):

| Tingkat | Contoh | Target Respons Awal |
|---|---|---|
| **Kritis** | Kebocoran kredensial/data pribadi, peretasan situs, kerentanan integritas e-voting | Segera (jam yang sama) |
| **Tinggi** | Situs mati, kehilangan data | Dalam 2 jam |
| **Sedang** | Halaman rusak, kesalahan otorisasi non-kritis | Dalam 1 hari |
| **Rendah** | Masalah minor non-keamanan | Rutin |

## Pengungkapan Bertanggung Jawab

Mohon tidak mempublikasikan detail kerentanan sebelum perbaikan diverifikasi dan diterapkan. Prosedur operasional akun dan penanganan insiden tersedia di [docs/ops/SOP_KONTEN_DAN_KEAMANAN.md](docs/ops/SOP_KONTEN_DAN_KEAMANAN.md) dan [docs/ops/BACKUP_PEMULIHAN_INSIDEN.md](docs/ops/BACKUP_PEMULIHAN_INSIDEN.md).
