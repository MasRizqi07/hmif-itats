<?php

return [
    /*
     * Static official merchandise catalog entries supplied by Kabinet Asakusa / Danus.
     * While empty, /merchandise responds with 404 and remains hidden from navbar and sitemap.
     *
     * Supported keys per item:
     *   name (string), price (string), photo (string path/URL), order_url (string URL),
     *   description (?string), category (?string), badge (?string), sizes (?array),
     *   period (?string), notes (?array), cta_label (?string)
     */
    'items' => [
        [
            'slug' => 'official-pdh-informatika-itats',
            'category' => 'Pakaian Dinas Harian',
            'badge' => 'Open Pre-Order 2026',
            'name' => 'Official PDH Informatika ITATS',
            'price' => 'Rp 145.000',
            'period' => '30 November – 14 Desember 2026',
            'sizes' => ['S', 'M', 'L', 'XL', '2XL', '3XL'],
            'photo' => 'image/merchandise-pdh-2026.jpg',
            'order_url' => 'https://docs.google.com/forms/d/e/1FAIpQLSfmcH64NSF4XvGZDbNFzdZq7-Ml3kgYWrlcjUqn4C2ppPAUtQ/viewform?usp=dialog',
            'cta_label' => 'Isi Form Pre-Order PDH',
            'description' => 'PDH (Pakaian Dinas Harian) Informatics Engineering resmi untuk mahasiswa Teknik Informatika ITATS angkatan 2024, 2025, dan 2026. Dirancang dengan bahan yang nyaman dipakai harian sebagai identitas serta simbol kebersamaan keluarga besar Teknik Informatika ITATS.',
            'notes' => [
                'Sasaran pemesanan: Angkatan 2024, 2025, dan 2026.',
                'Angkatan 2024 & 2025: pembelian bersifat terbuka.',
                'Angkatan 2026: pembelian PDH wajib bagi seluruh mahasiswa Teknik Informatika angkatan 2026.',
            ],
        ],
        [
            'slug' => 'official-jacket-hmif-itats',
            'category' => 'Bomber Jacket',
            'badge' => 'Katalog Resmi',
            'name' => 'Official Jacket HMIF ITATS',
            'price' => 'Rp 180.000',
            'period' => null,
            'sizes' => ['S', 'M', 'L', 'XL', '2XL'],
            'photo' => 'image/merchandise-jacket.jpg',
            'order_url' => '/kontak',
            'cta_label' => 'Pesan lewat kanal resmi',
            'description' => 'Jaket bomber berwarna hitam solid berpotongan regular fit dengan kerah, manset lengan, dan pinggang elastis (rib). Dilengkapi identitas Teknik Informatika ITATS di dada kiri, identitas anggota di dada kanan, tulisan "HIMPUNAN MAHASISWA PROGRAM STUDI TEKNIK INFORMATIKA" di punggung, ritsleting penuh, dua saku samping, serta utility pocket di lengan kiri.',
            'notes' => [
                'Pemesanan dibuka sesuai jadwal PO resmi yang diumumkan pada kanal informasi HMIF ITATS.',
            ],
        ],
    ],

    /*
     * Keep hidden (null) until an official organizational Danus WhatsApp number exists.
     */
    'custom_whatsapp_url' => null,
];
