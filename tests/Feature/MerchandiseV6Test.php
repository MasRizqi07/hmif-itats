<?php

namespace Tests\Feature;

use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Router;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MerchandiseV6Test extends TestCase
{
    use RefreshDatabase;

    public function test_pdh_preorder_window_transitions_status_and_hides_order_button_outside_window(): void
    {
        $this->seed(OfficialDataSeeder::class);

        $formUrl = 'https://docs.google.com/forms/d/e/1FAIpQLSfmcH64NSF4XvGZDbNFzdZq7-Ml3kgYWrlcjUqn4C2ppPAUtQ/viewform?usp=dialog';

        // Before PO start (2026-11-29 23:59:59 WIB)
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 23, 59, 59, 'Asia/Jakarta'));
        try {
            $this->get(route('merchandise'))
                ->assertOk()
                ->assertSee('Segera dibuka')
                ->assertDontSee($formUrl, false)
                ->assertDontSee('Isi Form Pre-Order PDH');
        } finally {
            Carbon::setTestNow();
        }

        // Exact inclusive start boundary (2026-11-30 00:00:00 WIB)
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 0, 0, 0, 'Asia/Jakarta'));
        try {
            $this->get(route('merchandise'))
                ->assertOk()
                ->assertSee('Pre-order dibuka')
                ->assertSee($formUrl, false)
                ->assertSee('Isi Form Pre-Order PDH');
        } finally {
            Carbon::setTestNow();
        }

        // Exact inclusive end boundary (2026-12-14 23:59:59 WIB)
        Carbon::setTestNow(Carbon::create(2026, 12, 14, 23, 59, 59, 'Asia/Jakarta'));
        try {
            $this->get(route('merchandise'))
                ->assertOk()
                ->assertSee('Pre-order dibuka')
                ->assertSee($formUrl, false)
                ->assertSee('Isi Form Pre-Order PDH');
        } finally {
            Carbon::setTestNow();
        }

        // After PO end (2026-12-15 00:00:00 WIB) -> closed, button & form URL hidden
        Carbon::setTestNow(Carbon::create(2026, 12, 15, 0, 0, 0, 'Asia/Jakarta'));
        try {
            $this->get(route('merchandise'))
                ->assertOk()
                ->assertSee('Pre-order ditutup')
                ->assertDontSee($formUrl, false)
                ->assertDontSee('Isi Form Pre-Order PDH');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_merchandise_shows_pdh_rules_size_chart_table_zero_cp_numbers_and_jacket_notice(): void
    {
        $this->seed(OfficialDataSeeder::class);

        Carbon::setTestNow(Carbon::create(2026, 12, 7, 12, 0, 0, 'Asia/Jakarta'));
        try {
            $html = (string) $this->get(route('merchandise'))->assertOk()->getContent();

            // AC-M3 factual PDH details
            $this->assertStringContainsString('Rp 145.000 / pcs', $html);
            $this->assertStringContainsString('30 November – 14 Desember 2026', $html);
            $this->assertStringContainsString('Angkatan 2024 &amp; 2025: pembelian bersifat terbuka.', $html);
            $this->assertStringContainsString('Angkatan 2026: pembelian PDH WAJIB bagi seluruh mahasiswa Teknik Informatika angkatan 2026.', $html);
            $this->assertStringContainsString('@hmif_itats', $html);

            // Strict zero personal CP numbers
            $this->assertStringNotContainsString('0881', $html);
            $this->assertStringNotContainsString('0821', $html);
            $this->assertStringNotContainsString('Mas Gansa', $html);
            $this->assertStringNotContainsString('Mas Drajat', $html);

            // AC-M4 accessible size chart table
            $this->assertStringContainsString('<table', $html);
            $this->assertStringContainsString('<caption', $html);
            $this->assertStringContainsString('<th scope="col"', $html);
            $this->assertStringContainsString('<th scope="row"', $html);
            foreach (['S', 'M', 'L', 'XL', '2XL', '3XL'] as $size) {
                $this->assertStringContainsString(">{$size}</th>", $html);
            }
            $this->assertStringContainsString('Lebar dada (cm)', $html);
            $this->assertStringContainsString('Panjang badan (cm)', $html);
            $this->assertStringContainsString('Panjang tangan (cm)', $html);
            $this->assertStringContainsString('Pundak (cm)', $html);
            foreach ([50, 52, 54, 56, 58, 60, 68, 70, 72, 74, 76, 78, 59, 61, 62, 63, 44, 45, 46, 47, 48, 49] as $cm) {
                $this->assertStringContainsString(">{$cm}</td>", $html);
            }
            $this->assertStringContainsString('Periksa tabel ukuran sebelum memesan.', $html);

            // AC-M6 Jacket has no CTA link and displays pending notice
            $this->assertStringContainsString('Official Jacket HMIF ITATS', $html);
            $this->assertStringContainsString('Rp 180.000', $html);
            $this->assertStringContainsString('Informasi pemesanan menyusul.', $html);
            $this->assertStringNotContainsString('Pesan lewat kanal resmi', $html);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_styleguide_product_cards_are_clearly_marked_sample_and_avoid_unrelated_photos(): void
    {
        $router = new Router($this->app['events'], $this->app);
        $this->app->instance('router', $router);
        Route::swap($router);

        $this->app->detectEnvironment(fn () => 'local');
        Route::middleware('web')->group(base_path('routes/web.php'));
        $router->getRoutes()->refreshNameLookups();
        $router->getRoutes()->refreshActionLookups();

        $html = (string) $this->get('/_styleguide')->assertOk()->getContent();
        $this->assertStringContainsString('[CONTOH]', $html);
        $this->assertStringContainsString('merchandise-pdh-2026', $html);
        $this->assertStringNotContainsString('hmif-baksos', $html);
    }

    public function test_handover_locks_identity_colors_notes_3beecad_and_distinguishes_sertijab_o2(): void
    {
        $handover = (string) file_get_contents(base_path('docs/HANDOVER.md'));

        // AC-I1
        $this->assertStringNotContainsString('Opsional — Mengganti Warna Aksen Kabinet Baru', $handover);
        $this->assertStringContainsString('Hitam, Pink, dan Putih', $handover);
        $this->assertStringContainsString('Kahim', $handover);
        $this->assertStringContainsString('BPH', $handover);
        $this->assertStringContainsString('3beecad', $handover);

        // AC-X2
        $this->assertStringContainsString('SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026', $handover);
        $this->assertStringContainsString('29 Oktober 2026', $handover);
        $this->assertStringContainsString('konfirmasi tertulis eksplisit Kahim', $handover);
    }

    public function test_home_hero_lcp_card_uses_responsive_webp_srcset_and_preload_in_both_states(): void
    {
        $this->seed(OfficialDataSeeder::class);

        $freshHome = (string) $this->get(route('home'))->assertOk()->getContent();
        $this->assertStringContainsString('hmif-wisuda72-720w.webp', $freshHome);
        $this->assertStringContainsString('type="image/webp"', $freshHome);

        $this->artisan('legacy:import');

        $legacyHome = (string) $this->get(route('home'))->assertOk()->getContent();
        $this->assertStringContainsString('penyambutan-mahasiswa-baru-teknik-informatika-2026-720w.webp', $legacyHome);
        $this->assertStringContainsString('type="image/webp"', $legacyHome);
        $this->assertFileExists(public_path('image/legacy/activities/penyambutan-mahasiswa-baru-teknik-informatika-2026-720w.webp'));
    }
}
