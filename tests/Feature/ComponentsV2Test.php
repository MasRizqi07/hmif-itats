<?php

namespace Tests\Feature;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ComponentsV2Test extends TestCase
{
    public function test_portrait_card_renders_photo_with_srcset_and_monogram_fallback(): void
    {
        $photoHtml = Blade::render(
            '<x-portrait-card name="Ahmad Rizqi" position="Ketua Umum" :photo-url="$url" />',
            ['url' => asset('image/hmif-pmo.jpg')]
        );

        $this->assertStringContainsString('aspect-[4/5]', $photoHtml);
        $this->assertStringContainsString('<picture', $photoHtml);
        $this->assertStringContainsString('hmif-pmo-480w.webp', $photoHtml);
        $this->assertStringContainsString('from-band', $photoHtml);
        $this->assertStringContainsString('hover:border-accent', $photoHtml);
        $this->assertStringContainsString('Ahmad Rizqi', $photoHtml);
        $this->assertStringContainsString('Ketua Umum', $photoHtml);

        $monoHtml = Blade::render('<x-portrait-card name="Gansa Alega Putra Utomo" position="Wakil Ketua Umum" />');

        $this->assertStringNotContainsString('<img', $monoHtml);
        $this->assertStringContainsString('role="img"', $monoHtml);
        $this->assertStringContainsString('GU', $monoHtml);
        $this->assertStringContainsString('bg-band', $monoHtml);

        $legacyAvatarHtml = Blade::render('<x-portrait-card name="Siti Nur" position="Sekretaris" photo-url="/image/default-avatar.svg" />');
        $this->assertStringNotContainsString('<img', $legacyAvatarHtml);
        $this->assertStringContainsString('SN', $legacyAvatarHtml);
    }

    public function test_stat_card_renders_period_label_and_accessible_pink_tone(): void
    {
        $pinkStat = Blade::render('<x-stat-card value="351+" label="Mahasiswa terlibat" period-label="Kabinet Reboot · 2025/2026" />');

        $this->assertStringContainsString('351+', $pinkStat);
        $this->assertStringContainsString('Mahasiswa terlibat', $pinkStat);
        $this->assertStringContainsString('Kabinet Reboot · 2025/2026', $pinkStat);
        $this->assertStringContainsString('text-link', $pinkStat);

        $neutralStat = Blade::render('<x-stat-card value="4" label="Divisi aktif" tone="neutral" />');
        $this->assertStringContainsString('text-text', $neutralStat);
        $this->assertStringNotContainsString('text-link', $neutralStat);
    }

    public function test_flyer_card_and_announcement_row_render_images_and_fallbacks(): void
    {
        $flyerPhoto = Blade::render(
            '<x-flyer-card title="Open Recruitment 2026" date="26 Okt 2026" category="Kaderisasi" :pinned="true" :image="$img" href="/pengumuman/oprec" />',
            ['img' => asset('image/hmif-webinar.jpg')]
        );
        $this->assertStringContainsString('hmif-webinar-480w.webp', $flyerPhoto);
        $this->assertStringContainsString('Tersemat', $flyerPhoto);
        $this->assertStringContainsString('Kaderisasi', $flyerPhoto);
        $this->assertStringContainsString('/pengumuman/oprec', $flyerPhoto);

        $flyerFallback = Blade::render('<x-flyer-card title="Rapat Anggota" category="Organisasi" />');
        $this->assertStringNotContainsString('<img', $flyerFallback);
        $this->assertStringContainsString('bg-band', $flyerFallback);
        $this->assertStringContainsString('Rapat Anggota', $flyerFallback);

        $rowPhoto = Blade::render(
            '<x-announcement-row title="Wisuda 75" date="01 Des 2026" category="Akademik" excerpt="Undangan resmi pelepasan wisudawan." :image="$img" href="/pengumuman/wisuda" />',
            ['img' => asset('image/hmif-wisuda72.jpg')]
        );
        $this->assertStringContainsString('hmif-wisuda72-480w.webp', $rowPhoto);
        $this->assertStringContainsString('Baca selengkapnya', $rowPhoto);
        $this->assertStringContainsString('Undangan resmi pelepasan wisudawan.', $rowPhoto);

        $rowFallback = Blade::render('<x-announcement-row title="Pengumuman Singkat" href="/pengumuman/singkat" />');
        $this->assertStringNotContainsString('<img', $rowFallback);
        $this->assertStringContainsString('Info', $rowFallback);
    }

    public function test_product_card_formats_rupiah_sizes_and_cta_attributes(): void
    {
        $internalProduct = Blade::render(
            '<x-product-card name="Official PDH HMIF" :price="145000" status="open" status-label="Pre-Order Dibuka" :sizes="[\'S\', \'M\', \'XL\']" cta-href="/kontak" />'
        );

        $this->assertStringContainsString('Official PDH HMIF', $internalProduct);
        $this->assertStringContainsString('Rp 145.000', $internalProduct);
        $this->assertStringContainsString('Pre-Order Dibuka', $internalProduct);
        $this->assertStringContainsString('>S<', preg_replace('/\s+/', '', $internalProduct) ?: $internalProduct);
        $this->assertStringContainsString('Detail produk', $internalProduct);
        $this->assertStringNotContainsString('target="_blank"', $internalProduct);

        $externalProduct = Blade::render(
            '<x-product-card name="Official Jacket" price-formatted="Rp 180.000" status="planned" cta-label="Pesan Resmi" cta-href="https://example.test/form" :external="true" />'
        );
        $this->assertStringContainsString('Rp 180.000', $externalProduct);
        $this->assertStringContainsString('target="_blank"', $externalProduct);
        $this->assertStringContainsString('rel="noopener noreferrer"', $externalProduct);
    }

    public function test_band_section_and_tabs_render_tablist_roles_and_tones(): void
    {
        $bandHtml = Blade::render(
            '<x-band-section id="visi-kabinet" eyebrow="Kabinet Asakusa" title="Visi dan Misi" action-label="Tentang kami" action-href="/about"><p>Konten pita</p></x-band-section>'
        );

        $this->assertStringContainsString('bg-band text-band-text', $bandHtml);
        $this->assertStringContainsString('aria-labelledby="visi-kabinet"', $bandHtml);
        $this->assertStringContainsString('text-on-band', $bandHtml);
        $this->assertStringContainsString('Konten pita', $bandHtml);

        $linkTabs = Blade::render(
            '<x-tabs tone="band" label="Periode" :items="[['.'\'label\'=>\'2026/2027\',\'href\'=>\'/struktur\',\'active\'=>true],['.'\'label\'=>\'2025/2026\',\'badge\'=>\'(Arsip)\',\'href\'=>\'/struktur?periode=2025/2026\',\'active\'=>false]]" />'
        );
        $this->assertStringContainsString('role="tablist"', $linkTabs);
        $this->assertStringContainsString('aria-selected="true"', $linkTabs);
        $this->assertStringContainsString('aria-selected="false"', $linkTabs);
        $this->assertStringContainsString('bg-primary text-on-primary', $linkTabs);
        $this->assertStringContainsString('(Arsip)', $linkTabs);

        $interactiveTabs = Blade::render(
            '<x-tabs :interactive="true" label="Demo tab" :items="[['.'\'label\'=>\'Tab A\',\'panelId\'=>\'p-a\',\'active\'=>true],['.'\'label\'=>\'Tab B\',\'panelId\'=>\'p-b\',\'active\'=>false]]" />'
        );
        $this->assertStringContainsString('data-tabs', $interactiveTabs);
        $this->assertStringContainsString('data-tab-trigger', $interactiveTabs);
        $this->assertStringContainsString('aria-controls="p-a"', $interactiveTabs);
    }

    public function test_styleguide_showcases_all_v2_components_in_local(): void
    {
        $router = new Router($this->app['events'], $this->app);
        $this->app->instance('router', $router);
        Route::swap($router);

        $this->app->detectEnvironment(fn () => 'local');
        Route::middleware('web')->group(base_path('routes/web.php'));
        $router->getRoutes()->refreshNameLookups();
        $router->getRoutes()->refreshActionLookups();

        $res = $this->get('/_styleguide')->assertOk();
        $res->assertSee('Komponen baru V2')
            ->assertSee('x-stat-card')
            ->assertSee('x-portrait-card')
            ->assertSee('x-flyer-card')
            ->assertSee('x-announcement-row')
            ->assertSee('x-product-card')
            ->assertSee('x-tabs')
            ->assertSee('x-band-section')
            ->assertSee('Official PDH Informatika ITATS')
            ->assertSee('Rp 145.000')
            ->assertSee('Kabinet Reboot · 2025/2026')
            ->assertSee('Pesan terkirim');
    }

    public function test_styleguide_stays_hidden_when_environment_is_production(): void
    {
        $router = new Router($this->app['events'], $this->app);
        $this->app->instance('router', $router);
        Route::swap($router);

        $this->app->detectEnvironment(fn () => 'production');
        Route::middleware('web')->group(base_path('routes/web.php'));
        $router->getRoutes()->refreshNameLookups();
        $router->getRoutes()->refreshActionLookups();

        $this->get('/_styleguide')->assertNotFound();
    }
}
