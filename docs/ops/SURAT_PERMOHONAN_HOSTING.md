# Templat Surat Permohonan Subdomain dan Hosting

> Isi bagian `[...]`. Cetak di kop Himpunan, minta tanda tangan Kahim, Sekretaris Umum, dan mengetahui Dosen Pembina serta Ketua Program Studi. Sebaiknya disampaikan lewat Dosen Pembina.

Nomor : [NOMOR SURAT]/HMIF-ITATS/[BULAN]/2026
Lampiran : 1 berkas (ringkasan teknis)
Perihal : **Permohonan Subdomain dan Layanan Hosting Portal HMIF ITATS**

Kepada Yth.
Kepala [UPT/Pusat Data dan Sistem Informasi / Pusba] ITATS
di Surabaya

Dengan hormat,

Himpunan Mahasiswa Teknik Informatika (HMIF) ITATS Kabinet Asakusa periode 2026/2027 telah menyelesaikan pengembangan portal resmi himpunan sebagai pusat informasi struktur kepengurusan, program kerja, kegiatan, pengumuman, merchandise, dan pemilihan raya mahasiswa Teknik Informatika.

Agar portal dapat dikelola berkelanjutan dan tidak bergantung pada akun pribadi pengurus, kami mohon dukungan Bapak/Ibu berupa:

1. **Subdomain resmi** di bawah `itats.ac.id` (usulan: `hmif.itats.ac.id`).
2. **Layanan hosting atau server** dengan kebutuhan teknis berikut: PHP 8.2 atau lebih baru, MySQL/MariaDB (InnoDB) dengan database terpisah, akses SSH dan Composer, sertifikat HTTPS, kompresi HTTP dan OPcache, ruang penyimpanan minimal [10] GB, serta cadangan berkala.
3. **Penetapan penanggung jawab** dari pihak kampus (bila diperlukan) untuk pengelolaan DNS dan server.

Komitmen kami: portal dikelola oleh dua pengurus Divisi Pengembangan dan Sistem Digital (utama dan cadangan), kata sandi disimpan di pengelola kata sandi tim, akses dicabut pada setiap pergantian kepengurusan, dependensi diperbarui berkala, serta tidak ada data pribadi (NPM, NIP, nomor telepon pribadi) yang ditampilkan di situs. Dokumen teknis tersedia dan dapat diperiksa tim kampus.

Demikian permohonan ini kami sampaikan. Atas perhatian dan dukungan Bapak/Ibu, kami ucapkan terima kasih.

Surabaya, [TANGGAL] Desember 2026

Ketua Umum HMIF ITATS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Sekretaris Umum HMIF ITATS
[TTD] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; [TTD]
[Nama] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; [Nama]

Mengetahui,
Dosen Pembina HMIF ITATS &nbsp;&nbsp;&nbsp;&nbsp; Ketua Program Studi Teknik Informatika
[TTD] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; [TTD]

## Lampiran: ringkasan teknis (satu halaman)
- Aplikasi: Laravel 12 (PHP), Blade, Tailwind CSS v4; aset dibangun dengan Vite (Node 20+ hanya saat build).
- Database: MySQL/MariaDB baru, terpisah dari portal lama.
- Lalu lintas: situs informasi organisasi; puncak saat pemilu raya (token pemilih dikirim lewat email).
- Keamanan: HTTPS, header keamanan, kata sandi ≥ 12 karakter, dua admin, audit log, dependensi diaudit berkala.
- Cadangan: dump database harian, retensi 14 hari harian dan 8 mingguan.
- Kontak teknis: [nama, email organisasi Divisi 6].
