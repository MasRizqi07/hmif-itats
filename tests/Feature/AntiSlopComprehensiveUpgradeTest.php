<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\WorkProgram;
use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AntiSlopComprehensiveUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private function seedDualState(): void
    {
        $this->seed(OfficialDataSeeder::class);
        Artisan::call('legacy:import');
    }

    public function test_all_public_routes_contain_zero_em_dashes_and_complete_r39_document_semantics(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 12, 0, 0, 'Asia/Jakarta'));

        try {
            $this->seedDualState();

            $activity = Activity::query()->published()->firstOrFail();
            $announcement = Announcement::query()->published()->firstOrFail();

            $routes = [
                route('home'),
                route('about'),
                route('struktur'),
                route('struktur', ['periode' => '2025/2026']),
                route('divisi.index'),
                route('divisi.index', ['periode' => '2025/2026']),
                route('divisi.show', 'psdm'),
                route('divisi.show', 'penelitian-dan-pengembangan'),
                route('proker.index'),
                route('proker.index', ['periode' => '2025/2026']),
                route('kegiatan.index'),
                route('kegiatan.show', $activity->slug),
                route('pengumuman.index'),
                route('pengumuman.show', $announcement->slug),
                route('merchandise'),
                route('kontak'),
                route('pemilu.index'),
                route('login'),
            ];

            foreach ($routes as $url) {
                $html = (string) $this->get($url)->assertOk()->getContent();

                $this->assertStringNotContainsString('—', $html, "Em dash character rendered on {$url}");
                $this->assertStringNotContainsString('&mdash;', $html, "HTML entity &mdash; rendered on {$url}");
                $this->assertStringNotContainsString('subtitle="', $html, "Unconsumed subtitle prop leaked to HTML on {$url}");
                $this->assertStringContainsString('<html lang="id">', $html);
                $this->assertStringContainsString('<main id="main-content" tabindex="-1"', $html);
                $this->assertStringNotContainsString('user-scalable=no', $html);
                $this->assertStringNotContainsString('maximum-scale=1', $html);
            }

            $html404 = (string) $this->get('/halaman-tidak-ditemukan-uji')->assertStatus(404)->getContent();
            $this->assertStringNotContainsString('—', $html404);
            $this->assertStringNotContainsString('&mdash;', $html404);

            $html500 = view('errors.500')->render();
            $this->assertStringNotContainsString('—', $html500);
            $this->assertStringNotContainsString('&mdash;', $html500);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_all_curated_data_sources_and_archive_division_routes_are_fully_utilized(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 12, 0, 0, 'Asia/Jakarta'));

        try {
            $this->seedDualState();

            // 1. All 4 official Asakusa MUSHIM & Sertijab photos + Reboot archive profile render on /about
            $about = $this->get(route('about'))->assertOk();
            $about->assertSee('asakusa-sertijab.jpg')
                ->assertSee('asakusa-mushim-bersama.jpg')
                ->assertSee('asakusa-mushim-sidang.jpg')
                ->assertSee('asakusa-mushim-forum.jpg')
                ->assertSee('Dokumentasi MUSHIM & Serah Terima Jabatan')
                ->assertSee('Arsip Kepengurusan Sebelumnya')
                ->assertSee('Kabinet Reboot')
                ->assertSee('Bersama Kita Bisa')
                ->assertSee('Landasan akademik Program Studi S-1 Teknik Informatika');

            // 2. /struktur renders division taglines and work program counts
            $struktur = $this->get(route('struktur'))->assertOk();
            $struktur->assertSee('DEVELOP PEOPLE, BUILD LEADERS.')
                ->assertSee('EXPLORE IDEAS, CREATE INNOVATION.')
                ->assertSee('CONNECT PEOPLE, SHARE INFORMATION.')
                ->assertSee('BUILD OPPORTUNITIES, UNLEASH POTENTIAL.')
                ->assertSee('6 Program kerja');

            // 3. All 6 Kabinet Reboot archive division detail routes resolve cleanly (zero 404 dead links)
            $archiveDivisionSlugs = [
                'penelitian-dan-pengembangan',
                'pengembangan-sumber-daya-manusia',
                'media-digital-dan-hubungan-masyarakat',
                'dana-dan-usaha',
                'pengembangan-minat-dan-bakat',
                'pengembangan-dan-sistem-digital',
            ];

            $this->get(route('divisi.index', ['periode' => '2025/2026']))
                ->assertOk()
                ->assertSee('Penelitian dan Pengembangan')
                ->assertSee('Pengembangan dan Sistem Digital');

            foreach ($archiveDivisionSlugs as $slug) {
                $this->get(route('divisi.show', $slug))
                    ->assertOk()
                    ->assertSee('Kabinet Reboot')
                    ->assertSee('2025/2026');
            }

            // 4. /proker surfaces official schedules, scopes, collaborators, and archive activity links
            $prokerActive = $this->get(route('proker.index'))->assertOk();
            $prokerActive->assertSee('Jadwal: Oktober 2026')
                ->assertSee('Lingkup: Internal & Eksternal')
                ->assertSee('BPH Inti & PSDM')
                ->assertSee('Seluruh Divisi')
                ->assertDontSee('Belum dijadwalkan');

            $this->assertCount(12, WorkProgram::OFFICIAL_METADATA);

            $prokerArchive = $this->get(route('proker.index', ['periode' => '2025/2026']))->assertOk();
            $prokerArchive->assertSee('Baca dokumentasi');

            // 5. /kegiatan renders all 4 Reboot recap sublabels and visible section subtitle
            $kegiatan = $this->get(route('kegiatan.index'))->assertOk();
            $kegiatan->assertSee('Ringkasan dokumentasi resmi Kabinet Reboot · 2025/2026')
                ->assertSee('Berbagai kegiatan akademik dan non-akademik')
                ->assertSee('Partisipasi aktif dari seluruh angkatan')
                ->assertSee('Kolaborasi dengan industri dan institusi')
                ->assertSee('Konsistensi kegiatan sepanjang periode');

            // 6. /merchandise renders category and audience metadata + footer link
            $merch = $this->get(route('merchandise'))->assertOk();
            $merch->assertSee('Pakaian Dinas Harian')
                ->assertSee('Bomber Jacket')
                ->assertSee('Mahasiswa Teknik Informatika ITATS angkatan 2024, 2025, dan 2026');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_base_css_enforces_r39_pointer_and_disabled_cursor_affordances(): void
    {
        $appCss = (string) file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('cursor: pointer;', $appCss);
        $this->assertStringContainsString('cursor: not-allowed;', $appCss);
        $this->assertStringContainsString('[aria-disabled="true"]', $appCss);
        $this->assertStringContainsString('text-wrap: balance;', $appCss);
    }
}
