# Cadangan, Pemulihan, dan Penanganan Insiden

## 1. Yang dicadangkan

| Aset | Cara | Lokasi cadangan |
|---|---|---|
| Database | `mysqldump --single-transaction` terkompresi, harian | Penyimpanan terpisah dari server (akun organisasi), terenkripsi |
| Unggahan (`storage/app/public`) | Salin harian atau mingguan | Sama |
| `.env` produksi | **Bukan** di Git dan bukan di cadangan umum | Pengelola kata sandi tim |
| Kode | Git organisasi | GitHub org |

Retensi saran: 14 harian dan 8 mingguan. Penanggung jawab: Divisi 6 (utama dan cadangan).

## 2. Latihan pemulihan (wajib sebelum tayang, lalu tiap kuartal)

1. Buat database kosong di staging.
2. Pulihkan dump terbaru: `mysql -u USER -p NAMA_DB < dump.sql`.
3. Salin unggahan ke `storage/app/public`; jalankan `php artisan storage:link`; jalankan `php artisan optimize:clear` lalu cache ulang sesuai [DEPLOYMENT.md](../DEPLOYMENT.md).
4. Buka `/`, `/struktur`, `/kegiatan`, `/admin`; cocokkan data terbaru: pada kondisi awal Kabinet Asakusa `2026/2027`, jumlah di `/admin` Ringkasan Sistem adalah **4 divisi / 39 personil** (`34` pengurus aktif + `5` Pelindung/Penasihat/Pembina) dan **12 program kerja** (pada beranda publik `/` terhitung `4` divisi dan `34` pengurus aktif).
5. Catat waktu pemulihan dan tanggal latihan di `docs/ops/log-pemulihan.md` (tanpa kredensial).

## 3. Insiden: klasifikasi

| Tingkat | Contoh | Respons |
|---|---|---|
| Kritis | Kebocoran kredensial atau data pribadi, situs diretas | Segera (jam yang sama) |
| Tinggi | Situs mati, data hilang | Dalam 2 jam |
| Sedang | Halaman rusak, tampilan salah | Dalam 1 hari |
| Rendah | Typo | Rutin |

## 4. Prosedur

**Situs mati:** cek `php artisan down`/log (`storage/logs/laravel.log`), cek ruang disk dan koneksi database, pulihkan dari rilis stabil ([DEPLOYMENT.md](../DEPLOYMENT.md) bagian rollback), umumkan di Instagram bila gangguan lebih dari 1 jam.

**Dugaan kredensial bocor:** (1) ganti sandi akun terkait, nonaktifkan akun terdampak di `/admin/users`, dan cabut sesi aktif (hapus tabel `sessions` bila perlu); (2) rotasi `DB_PASSWORD`, SMTP, `APP_KEY` bila perlu (perhatian: merotasi `APP_KEY` mengubah hash `VoterIdentifier::hash` sehingga jangan dilakukan saat sesi pemilu sedang berjalan), serta token GitHub; (3) periksa audit log di `/admin`; (4) catat kronologi.

**Kebocoran data pribadi (mis. NPM/foto di situs atau Git):** (1) turunkan konten dari situs segera; (2) di Git, hapus dari `HEAD` dan nilai apakah riwayat harus dibersihkan (repo organisasi baru ber-riwayat bersih atau `git filter-repo`); (3) beri tahu pihak terdampak; (4) tulis catatan insiden.

**Situs diubah pihak lain:** jalankan `php artisan down`; ambil cadangan dari kondisi saat ini untuk forensik; pulihkan dari kode bersih di Git; rotasi semua kredensial; periksa seluruh akun admin di `/admin/users` yang tidak dikenal.

## 5. Catatan pasca-insiden

Satu halaman: apa yang terjadi, dampak, penyebab, perbaikan, tindakan pencegahan. Disimpan di folder internal pengurus (di luar Git), tanpa kredensial. Untuk pelaporan awal kerentanan, rujuk [SECURITY.md](../../SECURITY.md) dan [SOP_KONTEN_DAN_KEAMANAN.md](SOP_KONTEN_DAN_KEAMANAN.md).
