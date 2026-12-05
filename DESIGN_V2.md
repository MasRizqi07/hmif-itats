# DESIGN_V2.md — Revisi Identitas Visual HMIF ITATS (Hitam, Pink, Putih)

> Versi 2.0 · 4 Desember 2026. **Menggantikan** `DESIGN.md` v1.4 untuk: palet dan token warna (bagian 4), sintesis referensi (bagian 2), banner Struktur, label warna pada komponen, dan semua penyebutan navy/emas/cerulean. **Tetap berlaku dari v1.4:** arsitektur token tiga tingkat, tipografi (Bricolage Grotesque, Instrument Sans, Fraunces italic), aksesibilitas, gerak, aturan citra, dua keadaan data (8.5), larangan desain generik (13), dan perilaku semua komponen yang tidak disebut di sini. Bila ada konflik, DESIGN_V2 menang.
> Referensi visual hidup: kanvas Claude "HMIF ITATS — Referensi UI/UX (Hitam, Pink, Putih)" (4 artboard: Beranda terang, Beranda mobile gelap, Struktur berfoto, Warna dan komponen). Ekspor ke PNG dan taruh di `docs/redesign/reference/` (folder itu terabaikan Git). Teks di dokumen ini yang menang atas gambar bila berbeda.

---

## 1. Identitas (final, ditetapkan Kahim)

**Tiga warna identitas HMIF ITATS: Hitam, Pink (ikon utama), Putih.** Tidak boleh diganti atau ditambah warna lain. Konsekuensinya:

- Tema terang = latar putih, teks hitam, aksen pink, pita hitam sebagai penyeimbang. Tema gelap = latar hitam, teks putih, aksen pink. Keduanya memakai **hanya** tiga warna itu dan turunan netralnya (abu dari hitam/putih).
- **Dilarang di UI publik, panel admin, email, gambar OG, SVG:** navy, emas, cerulean, biru, hijau, merah, oranye, ungu. (Keputusan palet v1.1 sampai v1.4 yang memakai navy/emas/cerulean dibatalkan.)
- **Logo tidak diwarnai ulang.** Logo HMIF dan logo Kabinet Asakusa (navy/emas) tampil apa adanya di atas pelat putih. Itu aset resmi, bukan warna antarmuka.
- Pink identitas **#E82C98** diambil dari sampling situs resmi asli. Agar lolos kontras WCAG, dipakai tiga tingkat pink dengan hue yang sama (sudut 325,5°) dan hanya berbeda terang-gelapnya: lihat 2.

## 2. Palet dan token

Arsitektur tetap tiga tingkat di `resources/css/tokens.css`. Nilai primitif **hanya** yang di bawah ini (daftar putih; tes memeriksanya).

```css
:root {
  /* Hitam dan turunannya */
  --p-ink-950: #0F0F10;  /* latar tema gelap */
  --p-ink-900: #1C1C1C;  /* hitam identitas: teks terang, pita, permukaan gelap */
  --p-ink-800: #262628;  /* permukaan terangkat tema gelap */
  --p-ink-700: #333336;
  /* Putih dan abu netral */
  --p-white:    #FFFFFF;
  --p-gray-50:  #F6F6F7;  /* latar lembut tema terang */
  --p-gray-100: #ECECEE;  /* garis/isian saja, JANGAN latar teks pink */
  --p-gray-300: #B4B4BA;  /* teks redup tema gelap */
  --p-gray-600: #5A5A60;  /* teks redup tema terang */
  /* Pink identitas (hue sama, terang-gelap berbeda) */
  --p-pink-400: #EC50AA;  /* teks/tautan pada latar hitam */
  --p-pink-500: #E82C98;  /* PINK IDENTITAS: isian besar, grafis, ikon, bingkai, teks di atas ink-950 */
  --p-pink-600: #D41783;  /* tombol utama + tautan/teks pink di atas putih */
  --p-pink-700: #B5126C;  /* hover, tekan, teks pink di atas abu */
}
```

Semantik (tingkat 2); nama token mengikuti v1.4 supaya komponen tidak berubah:

| Token | Terang | Gelap |
|---|---|---|
| `--bg` / `--bg-soft` | white / gray-50 | ink-950 / ink-900 |
| `--surface` / `--surface-raised` | white / white | ink-900 / ink-800 |
| `--border` | rgba(28,28,28,.12) | rgba(255,255,255,.12) |
| `--border-input` | gray-600 | gray-300 |
| `--text` / `--text-muted` | ink-900 / gray-600 | white / gray-300 |
| `--primary` / `--primary-hover` / `--on-primary` | pink-600 / pink-700 / white | pink-600 / pink-700 / white |
| `--link` | pink-600 | pink-400 |
| `--accent` (dekoratif) | pink-500 | pink-500 |
| `--focus-ring` | ink-900 | white |
| `--band` / `--on-band` / `--band-text` / `--band-muted` | ink-900 / pink-400 / white / gray-300 | ink-900 / pink-400 / white / gray-300 |
| `--border-on-band` | rgba(255,255,255,.45) | rgba(255,255,255,.45) |
| `--scrim` | rgba(15,15,16,.55) | rgba(0,0,0,.6) |

Tidak ada token `success` atau `danger` berwarna. Status dan galat memakai bentuk, ikon, dan teks (bagian 3).

Alias lama untuk panel admin (`--color-ink-*`, `--color-brand-*`, `--color-cyan-*`, `--color-surface`, `--color-line`) dipetakan ulang ke token baru sehingga panel admin ikut berganti warna tanpa dirombak. Komentar `delete when admin is restyled` tetap.

### Kontras terhitung (referensi; agent wajib menghitung ulang dan menempel skripnya)

| Pasangan | Rasio | Target | Hasil |
|---|---|---|---|
| Terang: teks ink-900 / putih; / gray-50 | 17,04; 15,78 | 4,5 | lulus |
| Terang: teks redup gray-600 / putih; / gray-50; / gray-100 | 6,85; 6,34; 5,81 | 4,5 | lulus |
| Terang: tautan pink-600 / putih; / gray-50 | 4,94; 4,58 | 4,5 | lulus |
| **Terang: tautan pink-600 / gray-100** | 4,19 | 4,5 | **gagal → dilarang; pakai pink-700 atau jangan beri teks di atas gray-100** |
| Terang: putih / isian tombol pink-600; / hover pink-700 | 4,94; 6,43 | 4,5 | lulus |
| Terang: batas tombol pink-600 / putih (komponen UI) | 4,94 | 3 | lulus |
| Terang: cincin fokus ink-900 / putih | 17,04 | 3 | lulus |
| Pita: putih / ink-900; muted gray-300 / ink-900; pink-400 / ink-900 | 17,04; 8,26; 5,11 | 4,5 | lulus |
| Pita: border-on-band 45% putih / ink-900 | 4,43 | 3 | lulus |
| Gelap: putih / ink-950; / ink-900 | 19,16; 17,04 | 4,5 | lulus |
| Gelap: gray-300 / ink-950; / ink-800 | 9,29; 7,32 | 4,5 | lulus |
| Gelap: tautan pink-400 / ink-950; / ink-900; / ink-800 | 5,74; 5,11; 4,53 | 4,5 | lulus |
| Gelap: pink-500 / ink-950 (teks besar/grafis) | 4,78 | 3 | lulus |
| Gelap: tombol pink-600 / ink-950; / ink-900 (batas UI) | 3,88; 3,45 | 3 | lulus |
| Gelap: cincin fokus putih / ink-950 | 19,16 | 3 | lulus |
| **Pink identitas pink-500 sebagai teks di atas putih** | 4,00 | 4,5 | **gagal → dilarang untuk teks biasa** |
| Putih / pink-500 | 4,00 | 3 (hanya teks besar tebal ≥ 24 px, atau 18,66 px tebal) | dipakai hanya untuk angka besar dan judul pada isian pink |

Aturan pemakaian warna (hasil hitung, bukan selera):
1. Teks pink di atas putih atau gray-50 = **pink-600**. Di atas gray-100 = pink-700. Di atas hitam = pink-400 (pink-500 untuk teks besar).
2. Tombol utama = isian **pink-600**, teks putih, hover pink-700. Sama di dua tema.
3. Pink-500 (identitas penuh) untuk isian besar, ikon, bingkai foto, garis aksen, dan angka besar. Bukan teks isi.
4. Tidak ada pink di atas pink, dan tidak ada teks pink di atas gradien foto.
5. Aktif di navbar = garis bawah warna `--text`, bukan pink saja.

## 3. Status, galat, dan semantik tanpa hijau/merah

| Keadaan | Tampilan (selalu ikon + teks) |
|---|---|
| Terlaksana | Pil hitam penuh (`--band`), teks putih, ikon centang |
| Berjalan | Pil garis pink-600 tebal, teks pink-600, ikon titik berisi |
| Direncanakan | Pil garis pink tipis, teks `--text`, ikon kalender |
| Akan datang / Arsip | Pil garis abu, teks muted, ikon kalender / arsip |
| Galat formulir | Garis pink-600 tebal (2 px) + ikon peringatan + teks "Periksa isian" di bawah kolom; fokus pindah ke galat pertama |
| Berhasil | Blok hitam (`--band`) berikon centang dan teks "Pesan terkirim" |

Bila Kahim kemudian mengizinkan merah untuk galat saja, itu perubahan spesifikasi tersendiri, bukan keputusan agen.

## 4. Gaya yang tetap dan yang berubah

Tetap (gaya baru dan terkini): pil navbar melayang, kartu jendela dengan nama berkas mono, ticker, bento, strip statistik, tipografi, ritme spasi, gerak sedikit. **Berubah:** semua warna dan pembagian bagian halaman mengikuti situs asli.

- Ritme latar per bagian: putih → gray-50 → putih → pita hitam. Pita hitam dipakai untuk ticker, bagian Visi & Misi Kabinet, pita ajakan, dan footer.
- Bingkai foto pengurus: potret rasio 4:5 dengan gradasi hitam di bawah, nama dan jabatan putih di atasnya, garis tipis pink-500 saat fokus/hover (gerak karena aksi pengguna).
- Di tema gelap, isian dan kartu memakai ink-900/ink-800 dengan border putih 12%, bukan bayangan.

## 5. Cetak biru halaman (urutan bagian mengikuti situs asli)

Teks dan foto yang sudah ada di situs asli dipakai ulang lewat fase impor (master V2). Angka dan nama diambil dari data, bukan diketik di tampilan. **Tanpa NPM, NIP, nomor pribadi, atau RAB di mana pun.**

**5.1 Beranda.** Navbar pil (Beranda, Tentang, Struktur, Program kerja, Kegiatan, Pengumuman, Merchandise bila aktif) + tombol "Kontak HMIF" pink. Hero: nama kabinet italic, judul tagline tiga baris, kalimat penjelas, dua CTA (keadaan produksi segar mengikuti 8.5), dua kartu jendela foto. Strip statistik 4 kolom. Ticker pita hitam. Baris "Sedang berlangsung" + bento "Jelajahi HMIF" (Struktur, Program kerja, Kegiatan, Pengumuman). Seksi "Program kerja" atau "Kegiatan terbaru". Seksi "Pengumuman dan Berita" berisi 3 sampai 4 flyer terbaru. Daftar divisi. Pita ajakan hitam (Instagram). Footer hitam.

**5.2 Tentang.** (a) "Mengenal lebih dekat HMIF ITATS": teks + foto kelompok. (b) "Visi & Misi Program Studi": visi dan butir misi (teks dari situs asli, dikonfirmasi owner). (c) Kartu hitam "Visi & Misi Kabinet Asakusa" dengan Visi dan tiga Misi CONNECT / INNOVATE / EMPOWER. (d) Badan Pengurus Harian (4 potret). (e) Pita "Punya pertanyaan lain?" → Instagram.

**5.3 Struktur Organisasi.** Header hitam: nama kabinet italic, judul, tab periode (aktif/arsip). Seksi Pelindung, Penasihat dan Pembina (nama dan jabatan saja). BPH: 4 potret berfoto. Per divisi: judul, tagline italic, jumlah pengurus, tautan "Lihat program kerja divisi", grid potret. **Tab Arsip "2025/2026 · Kabinet Reboot"** tampil karena data arsip diimpor (periode arsip, enam divisi lama, pengurus berfoto). Tanpa foto → monogram inisial.

**5.4 Program Kerja.** Header, penghitung (total, direncanakan, berjalan, terlaksana), filter divisi dan status, daftar kartu dengan pil status (bagian 3). Filter periode (aktif/arsip). Program kerja arsip yang terlaksana menampilkan ikon centang hitam.

**5.5 Kegiatan (Rekap).** Header "Rekap Kegiatan Himpunan Mahasiswa" + periode. Pita statistik per periode (program kerja selesai, mahasiswa terlibat, mitra kerja sama, bulan aktif) **berlabel periode** (angka situs asli milik kabinet Reboot 2025/2026, bukan milik Asakusa). Grid "Program kerja yang telah selesai": kartu foto + judul + tanggal + peserta. Detail kegiatan: foto utama, metadata, isi.

**5.6 Pengumuman dan Berita.** Baris daftar: thumbnail flyer, tanggal, chip kategori, judul, kutipan, "Baca selengkapnya". Detail: flyer besar, isi. Semua tersemat di atas.

**5.7 Merchandise.** Header "Koleksi HMIF". Kartu produk: foto, nama, harga, ketersediaan, tombol "Detail produk" (tautan pesan resmi). Seksi "Pemesanan Custom" dengan tombol WhatsApp **hanya bila nomor resmi organisasi disetujui owner**; tanpanya tombol disembunyikan. Rute tetap 404 sampai ada item.

**5.8 Kontak.** Informasi resmi (email, alamat, Instagram; LinkedIn dan YouTube hanya bila URL resmi ada) + formulir (galat sesuai bagian 3).

**5.9 Pemilu** (hanya tampilan; logika tidak disentuh), **404**, **500**: gaya sama; keterangan jendela tidak menampilkan nama berkas internal (`*.blade.php`).

## 6. Komponen baru atau berubah (Blade anonim, tanpa dependensi)

`x-portrait-card` (foto 4:5 + gradasi + nama/jabatan; fallback monogram), `x-stat-card` (angka pink-600 besar + label + keterangan periode), `x-flyer-card`, `x-announcement-row`, `x-product-card`, `x-band-section` (pita hitam dengan judul), `x-tabs` (periode aktif/arsip, `role="tablist"`), `x-status-badge` (bagian 3). Komponen lama hanya berganti token.

## 7. Aset dan teks

- Foto/flyer/produk dari situs asli masuk lewat folder intake dan dioptimasi: WebP, `srcset` 480/960w, ≤ 180 KB untuk gambar LCP, ≤ 120 KB lainnya, atribut `alt` bermakna, dimensi eksplisit.
- Gambar OG 1200×630, favicon-turunan, templat email, halaman 404/500: semuanya dibuat ulang memakai palet ini. Berkas email memakai hex inline yang **sama dengan primitif** di atas.
- Teks publik tidak boleh memuat kata "PDF", nama sumber dokumen, atau nama berkas internal. Contoh yang harus dibersihkan: sufiks "(Pelaksanaan: …; Lingkup: …; Penanggung jawab PDF: …)" pada deskripsi program kerja (data itu sudah tampil terstruktur) dan keterangan jendela "404-not-found.blade.php".

## 8. Checklist verifikasi (bukti, bukan klaim)

- [ ] Daftar putih hex: `tokens.css` hanya memuat primitif di bagian 2; tes otomatis. Pencarian hex di `resources/` dan `public/` (termasuk `.svg`, email, OG) tidak menemukan warna di luar daftar.
- [ ] Tidak ada navy, emas, cerulean, hijau, merah, biru, oranye, ungu di mana pun (pencarian + tinjauan visual kedua tema).
- [ ] Kontras dari DOM: 0 pelanggaran di semua rute publik, kedua tema, 360 dan 1280 px; skrip audit juga memeriksa **teks pink di atas gray-100**.
- [ ] Dua keadaan data diverifikasi: produksi segar **dan** setelah impor legacy.
- [ ] Logo tidak berubah (SHA-256 berkas logo sebelum dan sesudah sama).
- [ ] Tangkapan layar WebP ≤ 250 KB, tercatat di `MANIFEST.md`.
- [ ] Tidak ada tautan `file:///` atau jalur lokal di dokumen mana pun.
