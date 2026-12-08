@extends('layouts.app')

@section('title', 'Styleguide Desain Sistem | HMIF ITATS')
@section('meta_description', 'Galeri token warna, tipografi, dan komponen UI HMIF ITATS untuk verifikasi tema terang dan gelap.')

@section('content')
    <div class="bg-bg-soft border-b border-border py-12 sm:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="max-w-[68ch] space-y-3">
                <h1
                    class="font-display font-bold text-text leading-[1.05] tracking-[-0.025em]"
                    style="font-size: clamp(2.25rem, 1rem + 4.5vw, 4rem);"
                >
                    Galeri komponen HMIF ITATS
                </h1>
                <p class="font-editorial text-text-muted" style="font-size: clamp(1.25rem, 1rem + 1.2vw, 1.75rem);">
                    Kabinet Asakusa &middot; 2026/2027
                </p>
                <p class="text-base text-text-muted leading-relaxed">
                    Halaman khusus environment lokal untuk memverifikasi palet Hitam-Pink-Putih, token 3 tingkat, kontras terang/gelap, serta 20 komponen Blade V1 dan V2.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <x-button variant="primary" :href="route('kegiatan.index')">
                    <span>Tombol utama</span>
                    <x-icon name="arrow-right" size="18" />
                </x-button>
                <x-button variant="secondary" :href="route('struktur')">
                    Tombol sekunder
                </x-button>
                <x-button variant="ghost" :href="route('about')">
                    Tombol hantu
                </x-button>
                <x-button variant="primary" :loading="true">
                    Memproses...
                </x-button>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-16 py-12 sm:py-16">
        <section aria-labelledby="sg-tokens" class="space-y-6">
            <x-section-header id="sg-tokens" title="Token semantik" />

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 text-sm">
                <div class="rounded-[20px] border border-border bg-bg p-4 space-y-2">
                    <div class="h-10 rounded-[12px] border border-border bg-bg"></div>
                    <div class="font-mono text-xs text-text">--bg</div>
                </div>
                <div class="rounded-[20px] border border-border bg-bg-soft p-4 space-y-2">
                    <div class="h-10 rounded-[12px] border border-border bg-bg-soft"></div>
                    <div class="font-mono text-xs text-text">--bg-soft</div>
                </div>
                <div class="rounded-[20px] border border-border bg-surface-raised p-4 shadow-card space-y-2">
                    <div class="h-10 rounded-[12px] border border-border bg-surface-raised"></div>
                    <div class="font-mono text-xs text-text">--surface-raised</div>
                </div>
                <div class="rounded-[20px] border border-border bg-surface p-4 space-y-2">
                    <div class="h-10 rounded-[12px] bg-primary flex items-center justify-center font-semibold text-on-primary text-xs">
                        Teks
                    </div>
                    <div class="font-mono text-xs text-text">--primary</div>
                </div>
                <div class="rounded-[20px] border border-border bg-surface p-4 space-y-2">
                    <div class="h-10 rounded-[12px] bg-band flex items-center justify-center font-semibold text-on-band text-xs">
                        Pita
                    </div>
                    <div class="font-mono text-xs text-text">--band / --on-band</div>
                </div>
                <div class="rounded-[20px] border border-border bg-surface p-4 space-y-2">
                    <div class="h-10 rounded-[12px] bg-plate border border-border flex items-center justify-center font-semibold text-plate-text text-xs">
                        Pelat Logo
                    </div>
                    <div class="font-mono text-xs text-text">--plate / --plate-text</div>
                </div>
            </div>
        </section>

        <section aria-labelledby="sg-type" class="space-y-6">
            <x-section-header id="sg-type" title="Tipografi dan status" />

            <div class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card space-y-4">
                <p class="font-display font-extrabold text-text leading-[0.95] tracking-[-0.03em]" style="font-size: clamp(2.75rem, 1rem + 8vw, 4.5rem);">
                    Bertumbuh. Berjejaring. Berkarya.
                </p>
                <p class="font-editorial text-text-muted" style="font-size: clamp(1.25rem, 1rem + 1.2vw, 1.75rem);">
                    Editorial italic Fraunces untuk nama kabinet dan kutipan.
                </p>
                <p class="text-base text-text max-w-[68ch]">
                    Instrument Sans untuk keterbacaan teks panjang maksimal enam puluh delapan karakter dengan ritme spasi yang tenang dan jelas.
                </p>
                <p class="font-mono text-sm text-text-muted">
                    wisuda-ke-73.jpg &middot; ui-monospace system stack
                </p>

                <div class="flex flex-wrap gap-2 pt-2">
                    <x-status-badge status="completed" />
                    <x-status-badge status="in_progress" />
                    <x-status-badge status="planned" />
                    <x-status-badge status="upcoming" />
                    <x-status-badge status="archive" />
                    <x-status-badge status="error" label="Ditolak" />
                </div>

                <div class="grid sm:grid-cols-2 gap-3 pt-2">
                    <div class="rounded-[12px] border border-band bg-band px-4 py-3 text-sm text-band-text flex items-center gap-2.5">
                        <x-icon name="check-circle" size="18" class="text-on-band shrink-0" />
                        <span class="font-medium">Pesan terkirim</span>
                    </div>
                    <div class="rounded-[12px] border-2 border-primary bg-surface px-4 py-3 text-sm text-text flex items-center gap-2.5">
                        <x-icon name="alert-circle" size="18" class="text-link shrink-0" />
                        <span class="font-medium">Periksa isian pada kolom yang ditandai</span>
                    </div>
                </div>
            </div>
        </section>

        <section aria-labelledby="sg-strip" class="space-y-6">
            <x-section-header id="sg-strip" title="Strip statistik dan ticker" />

            <x-stat-strip :stats="[
                ['value' => 4, 'label' => 'Divisi'],
                ['value' => 34, 'label' => 'Pengurus'],
                ['value' => 0, 'label' => 'Nilai nol tersembunyi'],
                ['value' => '2026/2027', 'label' => 'Periode berjalan'],
            ]" />

            <x-ticker
                :items="[
                    ['title' => 'Musyawarah Himpunan HMIF ITATS 2026', 'url' => route('pengumuman.index')],
                    ['title' => 'Pendaftaran Kuliah Tamu Rekayasa Perangkat Lunak', 'url' => route('pengumuman.index')],
                    ['title' => 'Arsip Laporan Kerja Kabinet Sebelumnya', 'url' => route('proker.index')],
                ]"
            />
        </section>

        <section aria-labelledby="sg-cards" class="space-y-6">
            <x-section-header id="sg-cards" title="Kartu jendela dan navigasi" actionLabel="Lihat kegiatan" :actionHref="route('kegiatan.index')" />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <x-window-card
                    filename="hmif-wisuda72.jpg"
                    date="28 Nov 2025"
                    tilt="left"
                    :image="asset('image/hmif-wisuda72.jpg')"
                    alt="Dokumentasi prosesi pelepasan wisudawan Teknik Informatika ITATS"
                    title="Pelepasan Wisudawan Teknik Informatika"
                    summary="Apresiasi kelulusan dan silaturahmi alumni bersama pengurus HMIF ITATS."
                    :href="route('kegiatan.index')"
                >
                    <x-slot:badge>
                        <x-status-badge status="completed" />
                    </x-slot:badge>
                </x-window-card>

                <x-window-card
                    filename="hmif-pmo.jpg"
                    date="14 Mar 2026"
                    tilt="right"
                    :image="asset('image/hmif-pmo.jpg')"
                    alt="Dokumentasi kegiatan pelatihan organisasi mahasiswa HMIF ITATS"
                    title="Pengkaderan dan Pelatihan Organisasi"
                    summary="Pembekalan tata kelola himpunan bagi calon pengurus periode terbaru."
                    :href="route('kegiatan.index')"
                >
                    <x-slot:badge>
                        <x-status-badge status="in_progress" />
                    </x-slot:badge>
                </x-window-card>

                <x-now-card
                    label="Sedang berlangsung"
                    title="Musyawarah & Agenda HMIF ITATS"
                    meta="Agenda terdekat • Kampus ITATS Surabaya"
                    :url="route('kegiatan.index')"
                    cta="Lihat jadwal kegiatan"
                />
            </div>

            <x-bento-nav />
        </section>

        <section aria-labelledby="sg-org" class="space-y-6">
            <x-section-header id="sg-org" title="Pengurus, divisi, dan keadaan kosong" />

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                <x-member-card name="Pengurus Inti HMIF" position="Ketua Himpunan" />
                <x-member-card name="Sekretaris Himpunan" position="Administrasi dan Arsip" />
            </div>

            <div class="border-t border-border">
                <x-division-item
                    name="Penelitian dan Pengembangan"
                    description="Riset akademik, lokakarya teknologi perangkat lunak, dan pendampingan kompetisi informatika."
                    count="Contoh baris"
                    :href="route('divisi.index')"
                />
                <x-division-item
                    name="Komunikasi dan Informasi"
                    description="Pengelolaan kanal informasi resmi, dokumentasi kegiatan, dan identitas visual himpunan."
                    count="Contoh baris"
                    :href="route('divisi.index')"
                />
            </div>

            <x-empty-state
                message="Anggota divisi ini belum ditambahkan."
                actionLabel="Lihat semua divisi"
                :actionHref="route('divisi.index')"
            />
        </section>

        <section aria-labelledby="sg-form" class="space-y-6">
            <x-section-header id="sg-form" title="Formulir dan ikon (14 SVG)" />

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <form method="GET" class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card space-y-4">
                    <x-form-field
                        name="sample_name"
                        label="Nama lengkap"
                        placeholder="Masukkan nama Anda"
                        hint="Nama tampil pada arsip pesan masuk sekretariat."
                        :required="true"
                    />
                    <x-form-field
                        name="sample_category"
                        label="Tujuan pesan"
                        type="select"
                        :options="['aspirasi' => 'Aspirasi mahasiswa', 'kemitraan' => 'Kerja sama dan kemitraan']"
                    />
                    <x-form-field
                        name="sample_message"
                        label="Isi pesan"
                        type="textarea"
                        placeholder="Tuliskan pertanyaan atau masukan Anda..."
                        :required="true"
                    />
                    <x-button type="submit" variant="primary">Kirim pesan</x-button>
                </form>

                <div class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card space-y-4">
                    <h3 class="font-display text-lg font-semibold text-text">Ikon inline SVG (stroke 1.75px)</h3>
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-3">
                        @foreach(['menu', 'x', 'sun', 'moon', 'play', 'pause', 'arrow-right', 'arrow-up-right', 'check-circle', 'clock', 'calendar', 'alert-circle', 'chevron-down', 'mail'] as $iconName)
                            <div class="flex flex-col items-center justify-center gap-1.5 rounded-[12px] border border-border bg-bg p-3 text-text">
                                <x-icon :name="$iconName" size="20" />
                                <span class="font-mono text-[10px] text-text-muted truncate max-w-full">{{ $iconName }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section aria-labelledby="sg-v2-components" class="space-y-8">
            <x-section-header id="sg-v2-components" title="Komponen baru V2 (DESIGN_V2 bagian 6)" />

            <div class="space-y-4">
                <h3 class="font-display text-lg font-semibold text-text">Kartu statistik berlabel periode (x-stat-card)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-stat-card
                        value="351+"
                        label="Mahasiswa terlibat"
                        period-label="Kabinet Reboot · 2025/2026"
                    />
                    <x-stat-card
                        value="7"
                        label="Mitra kerja sama"
                        period-label="Kabinet Reboot · 2025/2026"
                    />
                    <x-stat-card
                        value="4"
                        label="Divisi aktif"
                        period-label="Kabinet Asakusa · 2026/2027"
                        tone="neutral"
                    />
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-display text-lg font-semibold text-text">Kartu potret 4:5 (x-portrait-card)</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">
                    <x-portrait-card
                        name="Ketua Himpunan"
                        position="Badan Pengurus Harian"
                        :photo-url="asset('image/hmif-pmo.jpg')"
                        alt="Potret dokumentasi kegiatan pengurus HMIF ITATS"
                    />
                    <x-portrait-card
                        name="Sekretaris Umum"
                        position="Monogram fallback"
                    />
                    <x-portrait-card
                        name="Bendahara Umum"
                        position="Monogram fallback"
                    />
                    <x-portrait-card
                        name="Koordinator Divisi"
                        position="Monogram fallback"
                    />
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-display text-lg font-semibold text-text">Kartu flyer pengumuman (x-flyer-card) &amp; baris pengumuman (x-announcement-row)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <x-flyer-card
                        title="Open Recruitment Pengurus Baru 2026"
                        date="26 Okt 2026"
                        category="Kaderisasi"
                        :pinned="true"
                        :image="asset('image/hmif-webinar.jpg')"
                        :href="route('pengumuman.index')"
                    />
                    <x-flyer-card
                        title="Musyawarah Himpunan Mahasiswa Teknik Informatika"
                        date="29 Okt 2026"
                        category="Organisasi"
                        :href="route('pengumuman.index')"
                    />
                </div>

                <div class="space-y-4 pt-2">
                    <x-announcement-row
                        title="Contoh Pengumuman Resmi Berflyer"
                        date="05 Des 2026"
                        category="Akademik"
                        :pinned="true"
                        excerpt="Ringkasan informasi agenda resmi organisasi ditampilkan dalam baris berthumbnail dengan chip kategori dan tautan baca selengkapnya."
                        :image="asset('image/hmif-wisuda72.jpg')"
                        :href="route('pengumuman.index')"
                    />
                    <x-announcement-row
                        title="Contoh Pengumuman Tanpa Flyer (Fallback Monokrom)"
                        date="01 Des 2026"
                        category="Himpunan"
                        excerpt="Ketika berkas flyer belum diunggah, komponen menampilkan ubin hitam dengan garis aksen pink agar hierarki daftar tetap seragam."
                        :href="route('pengumuman.index')"
                    />
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-display text-lg font-semibold text-text">Kartu produk merchandise (x-product-card)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-3xl">
                    <x-product-card
                        name="[CONTOH] Official PDH Informatika ITATS"
                        :price="145000"
                        status="open"
                        status-label="Pre-Order Dibuka"
                        :sizes="['S', 'M', 'L', 'XL', '2XL', '3XL']"
                        description="[CONTOH] Kartu contoh untuk panduan gaya komponen merchandise; katalog aktif tersedia di /merchandise."
                        :image="asset('image/merchandise-pdh-2026.jpg')"
                        image-fit="contain"
                        cta-label="Detail produk"
                        :cta-href="route('kontak')"
                    />
                    <x-product-card
                        name="[CONTOH] Official Jacket HMIF ITATS"
                        :price="180000"
                        status="planned"
                        status-label="Segera Hadir"
                        description="[CONTOH] Jaket himpunan contoh dengan fallback placeholder saat foto produk belum tersedia."
                        notice="Informasi pemesanan menyusul."
                    />
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-display text-lg font-semibold text-text">Tab interaktif (x-tabs) &amp; pita hitam (x-band-section)</h3>
                <x-tabs
                    label="Contoh tab periode"
                    :interactive="true"
                    :items="[
                        ['label' => 'Kabinet Asakusa 2026/2027', 'badge' => 'Aktif', 'panelId' => 'sg-tab-aktif', 'active' => true],
                        ['label' => 'Kabinet Reboot 2025/2026', 'badge' => 'Arsip', 'panelId' => 'sg-tab-arsip', 'active' => false],
                    ]"
                />
                <div id="sg-tab-aktif" role="tabpanel" aria-labelledby="tab-sg-tab-aktif" class="rounded-[16px] border border-border bg-surface-raised p-5 text-sm text-text">
                    Panel tab aktif: menampilkan ringkasan Kabinet Asakusa 2026/2027 dengan navigasi keyboard panah kiri/kanan.
                </div>
                <div id="sg-tab-arsip" role="tabpanel" aria-labelledby="tab-sg-tab-arsip" class="hidden rounded-[16px] border border-border bg-surface-raised p-5 text-sm text-text-muted">
                    Panel tab arsip: menampilkan data historis Kabinet Reboot 2025/2026 secara terpisah.
                </div>
            </div>
        </section>
    </div>

    <x-band-section
        id="sg-band-demo"
        eyebrow="Komponen x-band-section"
        title="Pita hitam penyeimbang"
        subtitle="Dipakai untuk visi misi kabinet, ajakan Instagram, tab banner Struktur, serta penekanan bagian penting pada kedua tema."
        action-label="Lihat halaman Tentang"
        :action-href="route('about')"
    >
        <x-tabs
            tone="band"
            label="Contoh tab pada pita hitam"
            :items="[
                ['label' => '2026/2027 · Asakusa', 'href' => route('struktur'), 'active' => true],
                ['label' => '2025/2026 · Reboot', 'badge' => '(Arsip)', 'href' => route('struktur'), 'active' => false],
            ]"
        />
    </x-band-section>
@endsection
