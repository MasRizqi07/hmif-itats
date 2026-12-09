## Ringkasan Perubahan

<!-- Jelaskan secara singkat apa yang diubah dan mengapa. Satu PR, satu tujuan. -->

## Issue / Referensi Terkait

<!-- Contoh: Menutup #12 atau merujuk dokumen di docs/ -->

## Jenis Perubahan

- [ ] Perbaikan bug (`perbaikan/...`)
- [ ] Fitur atau peningkatan (`fitur/...`)
- [ ] Dokumentasi / tata kelola operasional
- [ ] Pembaruan dependensi

## Daftar Periksa Wajib (dari `CONTRIBUTING.md`)

- [ ] Cabang dibuat dari `main` (`fitur/<nama>` atau `perbaikan/<nama>`), perubahan kecil dan terfokus.
- [ ] `php vendor/bin/pint --test` lulus.
- [ ] `php artisan test` lulus tanpa mengubah/melemahkan tes lama demi lulus (jika tes berubah, jelaskan alasannya di atas).
- [ ] `npm run build` lulus.
- [ ] `composer audit` dan `npm audit --omit=dev` bersih dari kerentanan.
- [ ] *(Khusus perubahan tampilan)* `node docs/redesign/evidence/tools/contrast-audit.mjs` lulus di tema terang dan gelap; identitas visual tetap Hitam-Pink-Putih (`resources/css/tokens.css`), tanpa hex literal di view.
- [ ] Tidak ada data pribadi (NPM, NIP, nomor pribadi, rekening, RAB) maupun kredensial di kode, data, gambar, atau dokumen.
- [ ] Tidak mengubah logika e-voting (atau jika PR khusus e-voting: sudah dilengkapi tes diperluas serta persetujuan panitia/dosen pembina).
- [ ] Tidak menambah dependensi baru tanpa alasan tertulis.
- [ ] Tidak mengubah berkas spesifikasi hanya-baca di `docs/redesign/`.
- [ ] *(Jika memakai agen AI)* Bukti mentah keluaran perintah ditempel di bawah dan seluruh diff telah ditinjau manusia.

## Bukti Mentah Verifikasi

```text
<!-- Tempel keluaran mentah perintah uji (pint, php artisan test, npm run build, audit, dll.) di sini -->
```
