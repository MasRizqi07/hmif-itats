<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Election;
use App\Models\Period;
use App\Models\WorkProgram;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeRedesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_now_card_prioritizes_open_election_over_upcoming_activity_and_announcement(): void
    {
        $period = Period::current();

        Election::query()->create([
            'period_id' => $period->id,
            'title' => 'Pemira HMIF Terbuka Test',
            'slug' => 'pemira-terbuka-test',
            'description' => 'Sesi voting dibuka.',
            'status' => Election::STATUS_OPEN,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHours(3),
        ]);

        Activity::query()->create([
            'period_id' => $period->id,
            'title' => 'Kegiatan Mendatang Cadangan',
            'slug' => 'kegiatan-mendatang-cadangan',
            'category' => 'Akademik',
            'event_date' => now()->addDays(2),
            'location' => 'Aula ITATS',
            'summary' => 'Ringkasan',
            'content' => 'Konten',
            'is_published' => true,
        ]);

        $response = $this->get(route('home'));
        $response->assertOk()
            ->assertSee('Pemilu dibuka')
            ->assertSee('Pemira HMIF Terbuka Test')
            ->assertSee(route('pemilu.index'), false);
    }

    public function test_now_card_picks_nearest_upcoming_activity_when_no_open_election(): void
    {
        $period = Period::current();

        Activity::query()->create([
            'period_id' => $period->id,
            'title' => 'Workshop Jauh Bulan Depan',
            'slug' => 'workshop-jauh-bulan-depan',
            'category' => 'Akademik',
            'event_date' => now()->addDays(25),
            'location' => 'Lab RPL',
            'summary' => 'Ringkasan',
            'content' => 'Konten',
            'is_published' => true,
        ]);

        Activity::query()->create([
            'period_id' => $period->id,
            'title' => 'Kuliah Tamu Terdekat',
            'slug' => 'kuliah-tamu-terdekat',
            'category' => 'Akademik',
            'event_date' => now()->addDays(2),
            'location' => 'Graha ITATS',
            'summary' => 'Ringkasan',
            'content' => 'Konten',
            'is_published' => true,
        ]);

        $resolved = HomeController::resolveNowCard();
        $this->assertSame('upcoming_activity', $resolved['branch']);
        $this->assertSame('Kuliah Tamu Terdekat', $resolved['title']);
        $this->assertSame(route('kegiatan.show', 'kuliah-tamu-terdekat'), $resolved['url']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Akan datang')
            ->assertSee('Kuliah Tamu Terdekat')
            ->assertSee(route('kegiatan.show', 'kuliah-tamu-terdekat'), false);
    }

    public function test_now_card_falls_back_to_latest_pinned_announcement_when_no_upcoming_activity(): void
    {
        $period = Period::current();
        Activity::query()->update(['event_date' => now()->subDays(10)]);
        Announcement::query()->update(['is_pinned' => false]);

        Announcement::query()->create([
            'period_id' => $period->id,
            'title' => 'Pengumuman Tersemat Lama',
            'slug' => 'pengumuman-tersemat-lama',
            'category' => 'Tata Kelola',
            'published_at' => now()->subDays(3),
            'excerpt' => 'Lama',
            'content' => 'Lama',
            'is_pinned' => true,
            'is_published' => true,
        ]);

        Announcement::query()->create([
            'period_id' => $period->id,
            'title' => 'Pengumuman Tersemat Paling Baru',
            'slug' => 'pengumuman-tersemat-paling-baru',
            'category' => 'Tata Kelola',
            'published_at' => now()->subHour(),
            'excerpt' => 'Baru',
            'content' => 'Baru',
            'is_pinned' => true,
            'is_published' => true,
        ]);

        $resolved = HomeController::resolveNowCard();
        $this->assertSame('pinned_announcement', $resolved['branch']);
        $this->assertSame('Pengumuman Tersemat Paling Baru', $resolved['title']);
        $this->assertSame(route('pengumuman.show', 'pengumuman-tersemat-paling-baru'), $resolved['url']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pengumuman penting')
            ->assertSee('Pengumuman Tersemat Paling Baru');
    }

    public function test_now_card_falls_back_to_last_activity_labeled_terakhir_and_never_bare_empty_text(): void
    {
        Activity::query()->update(['event_date' => now()->subDays(7)]);
        Announcement::query()->update(['is_pinned' => false]);

        $latest = Activity::query()->published()->latest('event_date')->latest('id')->firstOrFail();

        $resolved = HomeController::resolveNowCard();
        $this->assertSame('last_activity', $resolved['branch']);
        $this->assertSame('Terakhir', $resolved['label']);
        $this->assertSame($latest->title, $resolved['title']);
        $this->assertSame(route('kegiatan.index'), $resolved['url']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Terakhir')
            ->assertSee($latest->title)
            ->assertDontSee('Belum ada kegiatan');

        Activity::query()->delete();
        $fallback = HomeController::resolveNowCard();
        $this->assertSame('fallback', $fallback['branch']);
        $this->assertSame(route('kegiatan.index'), $fallback['url']);
    }

    public function test_home_hides_zero_stats_and_updates_when_work_program_completes(): void
    {
        $this->assertSame(0, WorkProgram::where('status', 'completed')->count());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Divisi')
            ->assertSee('Pengurus')
            ->assertSee('Program kerja')
            ->assertDontSee('Proker terlaksana');

        $program = WorkProgram::firstOrFail();
        $program->update(['status' => 'completed']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proker terlaksana');
    }

    public function test_home_ticker_shows_cabinet_slogan_and_five_latest_published_announcements(): void
    {
        $period = Period::current();
        Announcement::query()->delete();

        foreach (range(1, 7) as $i) {
            Announcement::query()->create([
                'period_id' => $period->id,
                'title' => sprintf('Pengumuman Ticker Urut %02d', $i),
                'slug' => "pengumuman-ticker-{$i}",
                'category' => 'Info',
                'published_at' => now()->subDays(10 - $i),
                'excerpt' => 'Ringkasan',
                'content' => 'Isi',
                'is_pinned' => false,
                'is_published' => true,
            ]);
        }

        Announcement::query()->create([
            'period_id' => $period->id,
            'title' => 'Pengumuman Draft Tidak Terbit',
            'slug' => 'pengumuman-draft-rahasia',
            'category' => 'Info',
            'published_at' => now(),
            'excerpt' => 'Draft',
            'content' => 'Draft',
            'is_pinned' => false,
            'is_published' => false,
        ]);

        $response = $this->get(route('home'))->assertOk();
        $response->assertSee('CONNECT. INNOVATE. EMPOWER.');
        foreach ([3, 4, 5, 6, 7] as $visible) {
            $response->assertSee(sprintf('Pengumuman Ticker Urut %02d', $visible));
        }

        // Verify ticker region specifically only renders top 5 and ignores old/draft items.
        $html = $response->getContent();
        $this->assertStringNotContainsString('Pengumuman Ticker Urut 01', $html);
        $this->assertStringNotContainsString('Pengumuman Ticker Urut 02', $html);
        $this->assertStringNotContainsString('Pengumuman Draft Tidak Terbit', $html);
    }

    public function test_home_closing_band_and_responsive_webp_hero_attributes(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kabinet Asakusa')
            ->assertSee('2026/2027')
            ->assertSee('Teknik Informatika')
            ->assertSee('Ikuti kabar terbaru')
            ->assertSee('Ikuti @hmif_itats')
            ->assertSee('<source type="image/webp"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('loading="lazy"', false)
            ->assertDontSee('Gabung HMIF');

        $period = Period::current();
        Activity::query()->create([
            'period_id' => $period->id,
            'title' => 'Open Recruitment Pengurus Baru 2026',
            'slug' => 'open-recruitment-pengurus-2026',
            'category' => 'Rekrutmen',
            'event_date' => now()->addDays(4),
            'location' => 'Kampus ITATS',
            'summary' => 'Pendaftaran anggota baru.',
            'content' => 'Konten oprec.',
            'is_published' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Gabung HMIF')
            ->assertSee('Lihat kegiatan')
            ->assertDontSee('Ikuti kabar terbaru')
            ->assertDontSee('DIV-')
            ->assertDontSee('Divisi PSDM');

        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_home_renders_production_fresh_cabinet_state_without_demo_content(): void
    {
        Activity::query()->delete();
        Announcement::query()->delete();
        Election::query()->delete();

        $resolved = HomeController::resolveNowCard();
        $this->assertSame('cabinet_intro', $resolved['branch']);
        $this->assertSame(route('struktur'), $resolved['url']);
        $this->assertSame('Kenali Kabinet Asakusa', $resolved['title']);

        $response = $this->get(route('home'));
        $response->assertOk()
            ->assertSee('<span class="sr-only">HMIF ITATS: </span>', false)
            ->assertSee('Connect.')
            ->assertSee('Innovate.')
            ->assertSee('Empower.')
            ->assertSee('Himpunan Mahasiswa Informatika ITATS: tempat bertumbuh, berjejaring, dan berkarya.')
            ->assertSee('Kenali kabinet')
            ->assertSee('Lihat program kerja')
            ->assertSee(route('proker.index'), false)
            ->assertSee('Kenali Kabinet Asakusa')
            ->assertSee(route('struktur'), false)
            ->assertSee('https://www.instagram.com/hmif_itats/', false)
            ->assertSee('hmif-wisuda72.jpg')
            ->assertSee('hmif-pmo.jpg')
            ->assertSee('Program kerja')
            ->assertSee('Profil divisi')
            ->assertSee('Musyawarah Himpunan (MUSHIM) HMIF ITATS 2026')
            ->assertSee('Ikuti kabar terbaru')
            ->assertDontSee('Lihat kegiatan')
            ->assertDontSee('Kegiatan terbaru')
            ->assertDontSee('[CONTOH]')
            ->assertDontSee('Belum ada kegiatan')
            ->assertDontSee('DIV-')
            ->assertDontSee('Divisi PSDM')
            ->assertDontSee('01 //');

        $homeHtml = (string) $response->getContent();
        $this->assertLessThan(
            mb_strpos($homeHtml, 'Agenda mendatang dan arsip dokumentasi.'),
            mb_strpos($homeHtml, 'Pelindung, pembina, pengurus inti, dan empat divisi Kabinet Asakusa.'),
            'BentoNav primary block on production-fresh home must prioritize Struktur over Kegiatan.'
        );
        $programSection = collect(preg_split('/<section\b/i', $homeHtml) ?: [])
            ->first(fn (string $section): bool => str_contains($section, 'Profil divisi'));
        $this->assertNotNull($programSection);
        preg_match_all('/\/divisi\/([a-z0-9-]+)/', $programSection, $divisionMatches);
        $this->assertCount(3, array_unique($divisionMatches[1] ?? []), 'Featured home programs should represent 3 distinct divisions.');
    }
}
