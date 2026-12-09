# Berkontribusi ke Website HMIF ITATS

## Alur kerja

1. Buat cabang dari `main`: `fitur/<nama>` atau `perbaikan/<nama>`.
2. Kerjakan perubahan kecil dan terfokus. Satu PR, satu tujuan.
3. Jalankan sebelum PR: `php vendor/bin/pint --test`, `php artisan test`, `npm run build`, `composer audit`, `npm audit --omit=dev`. Untuk perubahan tampilan: `node docs/redesign/evidence/tools/contrast-audit.mjs` di dua tema.
4. Buka Pull Request (ikuti daftar periksa di [.github/pull_request_template.md](.github/pull_request_template.md)); minimal satu peninjau dari Divisi 6; CI ([.github/workflows/ci.yml](.github/workflows/ci.yml)) harus hijau; baru digabung.

## Aturan proyek

- **Identitas visual tetap: Hitam, Pink, Putih.** Warna hanya di [resources/css/tokens.css](resources/css/tokens.css) (daftar putih di [docs/redesign/DESIGN_V2.md](docs/redesign/DESIGN_V2.md)). Tidak ada hex di view.
- **Tidak ada data pribadi** (NPM, NIP, nomor pribadi, rekening, RAB) di kode, data, gambar, atau dokumen.
- **Logika e-voting** hanya diubah lewat PR khusus dengan tes yang diperluas dan persetujuan panitia/dosen pembina (lihat [docs/ops/PEMILU_RUNBOOK.md](docs/ops/PEMILU_RUNBOOK.md)).
- Tes yang ada tidak diubah demi lulus. Bila harus berubah, jelaskan di PR.
- Tidak menambah dependensi tanpa alasan tertulis.
- Berkas spesifikasi di `docs/redesign/` bersifat **hanya-baca** untuk agen AI; perubahan spesifikasi dilakukan manusia.
- Pahami struktur kode lewat [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) sebelum mengubah modul inti.

## Memakai agen AI

Boleh, dengan syarat: perubahan kecil, bukti mentah (keluaran perintah) ditempel di PR, tidak ada klaim "selesai" tanpa bukti, dan manusia meninjau diff sebelum digabung.

## Melaporkan masalah

Masalah umum: GitHub Issues (gunakan templat di `.github/ISSUE_TEMPLATE/`). Masalah keamanan atau data pribadi: langsung ke Kahim dan Divisi 6 secara privat mengikuti [SECURITY.md](SECURITY.md), **jangan** di Issues publik.
