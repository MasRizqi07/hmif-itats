# Memindahkan Proyek ke Repositori Organisasi (riwayat bersih)

> Terverifikasi pada V9 lewat dry run penuh di Windows PowerShell 5.1 pada folder sementara di luar repositori. Tindakan pembuatan organisasi dan `git push` di GitHub dilakukan oleh owner.

## 1. Mengapa repo baru
Repo pengembangan (`MasRizqi07/hmif-itats`) adalah fork dari repo publik mantan kahim. Riwayatnya memuat sandi bawaan lama dan berkas mentah ber-NPM (commit `3beecad`), dan fork dari repo publik tidak bisa dijadikan privat. Repo organisasi baru dengan satu commit awal menghilangkan semua itu dari jejak organisasi. Riwayat kerja tetap terdokumentasi di folder `docs/redesign/reports/` dan [CHANGELOG.md](../redesign/CHANGELOG.md).

## 2. Syarat sebelum mulai
- Organisasi GitHub HMIF ITATS sudah dibuat; minimal 2 owner; 2FA wajib untuk semua anggota. **[OWNER: nama organisasi]**
- Dua maintainer Divisi 6 ditetapkan. **[OWNER: nama]**
- Semua perubahan V9 (termasuk pembaruan keamanan Composer `AC-B1`) sudah masuk dan tes lulus 100%.

## 3. Menyiapkan pohon bersih (lokal)
```powershell
# dari folder repo pengembangan (bersih, semua commit tersimpan)
$dest = "..\hmif-itats-clean"
New-Item -ItemType Directory -Force $dest | Out-Null
git checkout-index -a -f --prefix="$dest\"
# pangkas bukti besar (tetap simpan MANIFEST.md) dan hapus subdirektori kosong
Get-ChildItem "$dest\docs\redesign\evidence" -Recurse -File | Where-Object { $_.Name -ne "MANIFEST.md" } | Remove-Item -Force
Get-ChildItem "$dest\docs\redesign\evidence" -Directory | Remove-Item -Recurse -Force
```
Hasil verifikasi dry run V9 di Windows PowerShell 5.1: seluruh perintah di atas berjalan tanpa galat (`exit 0`), menghasilkan **499 berkas** dengan ukuran total **19,31 MiB** (sebelum `composer install`/`npm ci`). Berkas `.github/` (termasuk `workflows/ci.yml`, `CODEOWNERS`, `dependabot.yml`, dan templat PR/Issue), `docs/redesign/CHANGELOG.md`, `docs/ops/STAGING_TEST.md`, dan `docs/ops/server/` ikut terbawa utuh. Hanya `docs/redesign/evidence/MANIFEST.md` yang tersisa di dalam `docs/redesign/evidence/`, dan kelima folder sensitif (`source`, `reference`, `legacy/raw`, `legacy/intake`, `legacy/review-sheets`) tidak ada di pohon bersih.

## 4. Membuktikan pohon bersih berdiri sendiri
```powershell
cd ..\hmif-itats-clean
composer install --no-interaction --prefer-dist
composer audit --locked --no-interaction
npm ci
npm audit --omit=dev
npm run build
Copy-Item .env.example .env
php artisan key:generate
php artisan test
```
Catatan verifikasi: pada salinan bersih tanpa `.env`, `Copy-Item .env.example .env` dan `php artisan key:generate` wajib dijalankan sebelum `php artisan test` agar aplikasi memiliki `APP_KEY` (berkas `.env` sudah masuk `.gitignore`, sehingga tidak akan ikut ter-commit pada langkah 5). Pada dry run V9, `composer audit --locked` (`0` advisori), `npm audit --omit=dev` (`0` kerentanan), `pint --test`, dan seluruh **86 tes (4.138 assertion)** lulus 100% (`exit 0`). Pemindaian PII di memori terhadap 3 PDF sumber menghasilkan `0` kecocokan NPM, `0` NIP, `0` nomor telepon pribadi, dan `0` nama berkas ber-NPM; kelima folder sensitif dipastikan absen.

## 5. Membuat repo organisasi
```powershell
git init -b main
git add .
git commit -m "feat: HMIF ITATS portal v1.0 (initial clean snapshot)"
git remote add origin https://github.com/<ORG>/hmif-itats.git
git push -u origin main
```
Pada dry run V9, `git add .` men-stage tepat **499 berkas** (`0` kebocoran `.env`/`vendor/`/`node_modules/`), menghasilkan 1 commit awal dengan ukuran repositori `git count-objects -vH` sebesar **17,57 MiB** (`567` objek loose; **17,50 MiB** dalam 1 pack setelah `git gc`). Buat repo **privat dulu** di organisasi. Setelah semuanya benar, ubah ke publik hanya bila organisasi memutuskan demikian.

## 6. Pengaturan GitHub (owner)
1. Branch protection `main`: wajib Pull Request, 1 peninjau, CI hijau, tanpa force push.
2. Aktifkan Dependabot alerts dan secret scanning.
3. Ganti `@<org>/maintainers` di `.github/CODEOWNERS` dengan tim nyata; buat tim `maintainers` berisi dua maintainer.
4. Tambahkan LICENSE hanya setelah ada keputusan hak cipta.
5. Pastikan Actions berjalan hijau pada commit pertama.

## 7. Menutup repo lama
Setelah repo organisasi terverifikasi dan deploy berjalan dari sana: ganti URL di dokumen, lalu hapus fork lama (`MasRizqi07/hmif-itats`) agar riwayat bermasalah tidak tinggal publik. Riwayat asli di repo mantan kahim berada di luar kendali kita: minta beliau membersihkan atau menerima risikonya.

## 8. Setelah itu
Deploy dari repo organisasi ([DEPLOYMENT.md](../DEPLOYMENT.md)), jalankan uji staging ([STAGING_TEST.md](STAGING_TEST.md)) beserta paket server contoh ([server/README.md](server/README.md)), isi [HANDOVER.md](../HANDOVER.md) versi internal, lalu jalankan [GO_LIVE_CHECKLIST.md](../redesign/GO_LIVE_CHECKLIST.md).
