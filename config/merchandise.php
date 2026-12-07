<?php

return [
    /*
     * Static official merchandise catalog entries supplied by Kabinet Asakusa / Danus.
     * While empty, /merchandise responds with 404 and remains hidden from navbar and sitemap.
     *
     * Supported keys per item:
     *   name (string), price (string), photo (string path/URL), order_url (?string URL),
     *   po_start (?string Y-m-d), po_end (?string Y-m-d), period (?string),
     *   audience (?string), mandatory_note (?string), description (?string),
     *   category (?string), badge (?string), sizes (?array), size_chart (?array),
     *   notes (?array), cta_label (?string), notice (?string)
     */
    'items' => [
        [
            'slug' => 'official-pdh-informatika-itats',
            'category' => 'Pakaian Dinas Harian',
            'badge' => 'Pre-Order 2026',
            'name' => 'Official PDH Informatika ITATS',
            'price' => 'Rp 145.000',
            'price_unit' => '/ pcs',
            'po_start' => '2026-11-30',
            'po_end' => '2026-12-14',
            'period' => '30 November – 14 Desember 2026',
            'audience' => 'Mahasiswa Teknik Informatika ITATS angkatan 2024, 2025, dan 2026',
            'mandatory_note' => 'Angkatan 2024 & 2025: pembelian bersifat terbuka. Angkatan 2026: pembelian PDH WAJIB bagi seluruh mahasiswa Teknik Informatika angkatan 2026.',
            'sizes' => ['S', 'M', 'L', 'XL', '2XL', '3XL'],
            'size_chart' => [
                'caption' => 'Panduan ukuran Official PDH Informatika ITATS (dalam satuan cm)',
                'note' => 'Periksa tabel ukuran sebelum memesan.',
                'sizes' => ['S', 'M', 'L', 'XL', '2XL', '3XL'],
                'rows' => [
                    ['label' => 'Lebar dada (cm)', 'values' => [50, 52, 54, 56, 58, 60]],
                    ['label' => 'Panjang badan (cm)', 'values' => [68, 70, 72, 74, 76, 78]],
                    ['label' => 'Panjang tangan (cm)', 'values' => [58, 59, 60, 61, 62, 63]],
                    ['label' => 'Pundak (cm)', 'values' => [44, 45, 46, 47, 48, 49]],
                ],
            ],
            'photo' => 'image/merchandise-pdh-2026.jpg',
            'order_url' => 'https://docs.google.com/forms/d/e/1FAIpQLSfmcH64NSF4XvGZDbNFzdZq7-Ml3kgYWrlcjUqn4C2ppPAUtQ/viewform?usp=dialog',
            'cta_label' => 'Isi Form Pre-Order PDH',
            'description' => 'PDH (Pakaian Dinas Harian) Informatics Engineering resmi sebagai identitas bersama mahasiswa Teknik Informatika ITATS.',
            'notes' => [
                'Sasaran pemesanan: Mahasiswa Teknik Informatika ITATS angkatan 2024, 2025, dan 2026.',
                'Angkatan 2024 & 2025: pembelian bersifat terbuka.',
                'Angkatan 2026: pembelian PDH WAJIB bagi seluruh mahasiswa Teknik Informatika angkatan 2026.',
                'Pertanyaan pemesanan dilayani melalui halaman Kontak resmi atau Instagram @hmif_itats.',
            ],
        ],
        [
            'slug' => 'official-jacket-hmif-itats',
            'category' => 'Bomber Jacket',
            'badge' => 'Katalog Resmi',
            'name' => 'Official Jacket HMIF ITATS',
            'price' => 'Rp 180.000',
            'po_start' => null,
            'po_end' => null,
            'period' => null,
            'audience' => 'Mahasiswa & alumni Teknik Informatika ITATS',
            'mandatory_note' => null,
            'sizes' => ['S', 'M', 'L', 'XL', '2XL'],
            'photo' => 'image/merchandise-jacket.jpg',
            'order_url' => null,
            'cta_label' => null,
            'notice' => 'Informasi pemesanan menyusul.',
            'description' => 'Jaket bomber berwarna hitam solid berpotongan regular fit dengan kerah, manset lengan, dan pinggang elastis (rib). Dilengkapi identitas Teknik Informatika ITATS di dada kiri, identitas anggota di dada kanan, tulisan "HIMPUNAN MAHASISWA PROGRAM STUDI TEKNIK INFORMATIKA" di punggung, ritsleting penuh, dua saku samping, serta utility pocket di lengan kiri.',
            'notes' => [
                'Informasi pemesanan menyusul sesuai jadwal pembukaan PO resmi HMIF ITATS.',
            ],
        ],
    ],

    /*
     * Keep hidden (null) until an official organizational Danus WhatsApp number exists.
     */
    'custom_whatsapp_url' => null,
];
