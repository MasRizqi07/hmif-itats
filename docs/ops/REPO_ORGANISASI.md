# Memindahkan Proyek ke Repositori Organisasi (riwayat bersih)

> Draf. Agen memverifikasi setiap perintah lewat dry run di folder sementara dan mengganti tanda **[VERIFIKASI AGEN]**. Tindakan di GitHub dilakukan owner.

## 1. Mengapa repo baru
Repo pengembangan (`MasRizqi07/hmif-itats`) adalah fork dari repo publik mantan kahim. Riwayatnya memuat sandi bawaan lama dan berkas mentah ber-NPM (commit `3beecad`), dan fork dari repo publik tidak bisa dijadikan privat. Repo organisasi baru dengan satu commit awal menghilangkan semua itu dari jejak organisasi. Riwayat kerja tetap terdokumentasi di `docs/redesign/reports/` dan `CHANGELOG.md`.

## 2. Syarat sebelum mulai
- Organisasi GitHub HMIF ITATS sudah dibuat; minimal 2 owner; 2FA wajib untuk semua anggota. **[OWNER: nama organisasi]**
- Dua maintainer Divisi 6 ditetapkan. **[OWNER: nama]**
- Semua perubahan V8 sudah masuk dan tes lulus 100%.

## 3. Menyiapkan pohon bersih (lokal)
```powershell
# dari folder repo pengembangan (bersih, semua commit tersimpan)
$dest = "..\hmif-itats-clean"
New-Item -ItemType Directory -Force $dest | Out-Null
git checkout-index -a -f --prefix="$dest\"
# pangkas bukti besar (tetap simpan MANIFEST.md)
Get-ChildItem "$dest\docs\redesign\evidence" -Recurse -File | Where-Object { $_.Name -ne "MANIFEST.md" } | Remove-Item -Force
```
**[VERIFIKASI AGEN: perintah ini di Windows PowerShell, ukuran hasil, jumlah berkas]**

## 4. Membuktikan pohon bersih berdiri sendiri
```powershell
cd ..\hmif-itats-clean
composer install
npm ci
npm run build
php artisan test
```
Semua tes harus lulus. Lalu pemindaian PII: tidak ada NPM, NIP, telepon, rekening; tidak ada berkas dari `docs/redesign/source`, `reference`, `legacy/raw`, `legacy/intake`, `legacy/review-sheets`.

## 5. Membuat repo organisasi
```powershell
git init -b main
git add .
git commit -m "feat: HMIF ITATS portal v1.0 (initial clean snapshot)"
git remote add origin https://github.com/<ORG>/hmif-itats.git
git push -u origin main
```
Buat repo **privat dulu** di organisasi. Setelah semuanya benar, ubah ke publik hanya bila organisasi memutuskan demikian.

## 6. Pengaturan GitHub (owner)
1. Branch protection `main`: wajib Pull Request, 1 peninjau, CI hijau, tanpa force push.
2. Aktifkan Dependabot alerts dan secret scanning.
3. Ganti `@<org>/maintainers` di `.github/CODEOWNERS` dengan tim nyata; buat tim `maintainers` berisi dua maintainer.
4. Tambahkan LICENSE hanya setelah ada keputusan hak cipta.
5. Pastikan Actions berjalan hijau pada commit pertama.

## 7. Menutup repo lama
Setelah repo organisasi terverifikasi dan deploy berjalan dari sana: ganti URL di dokumen, lalu hapus fork lama (`MasRizqi07/hmif-itats`) agar riwayat bermasalah tidak tinggal publik. Riwayat asli di repo mantan kahim berada di luar kendali kita: minta beliau membersihkan atau menerima risikonya.

## 8. Setelah itu
Deploy dari repo organisasi (`DEPLOYMENT.md`), isi `HANDOVER.md` versi internal, jalankan `GO_LIVE_CHECKLIST.md`.
