<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Division;
use App\Models\Election;
use App\Models\ElectionCandidate;
use App\Models\Period;
use App\Models\WorkProgram;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InnerPagesR3Test extends TestCase
{
    use RefreshDatabase;

    public function test_struktur_displays_advisors_above_bph_and_supports_empty_division_and_archive_tab(): void
    {
        $this->seed(OfficialDataSeeder::class);

        $period = Period::current();
        Division::create([
            'period_id' => $period->id,
            'code' => 'DIV-99',
            'name' => 'Divisi Uji Kosong',
            'slug' => 'divisi-uji-kosong',
            'short_description' => 'Divisi uji tanpa anggota.',
            'description' => 'Deskripsi uji.',
            'sort_order' => 99,
        ]);

        // Test active state first (no archive period -> no tablist)
        $response = $this->get(route('struktur'))->assertOk();
        $html = (string) $response->getContent();

        $advisorPos = mb_strpos($html, 'id="struktur-advisors-title"');
        $bphPos = mb_strpos($html, 'id="struktur-bph-title"');
        $this->assertNotFalse($advisorPos);
        $this->assertNotFalse($bphPos);
        $this->assertLessThan($bphPos, $advisorPos, 'Pelindung/Penasihat/Pembina section must render above BPH.');

        $response->assertSee("Dr. Mat Syai'in")
            ->assertSee('Muchamad Kurniawan')
            ->assertSee('Ahmad Rizqi Mubarok')
            ->assertSee('AM')
            ->assertSee('Gansa Alega Putra Utomo')
            ->assertSee('GU')
            ->assertSee('Ridho Pangestu')
            ->assertSee('RP')
            ->assertSee('Pengurus')
            ->assertSee('Anggota divisi ini belum ditambahkan.')
            ->assertDontSee('role="tablist"', false)
            ->assertDontSee('default-avatar.svg')
            ->assertDontSee('fill-opacity="0.16"', false)
            ->assertDontSee('DIV-')
            ->assertDontSee('01 //')
            ->assertDontSee('06.20');

        // Create archive period inside test (no seeder mutation) per AC-4.3
        Period::create([
            'name' => '2025/2026',
            'cabinet_name' => 'Kabinet Uji Arsip',
            'tagline' => 'Arsip Pengujian',
            'vision' => 'Visi arsip',
            'mission' => ['Misi arsip'],
            'is_active' => false,
        ]);

        $withTabs = $this->get(route('struktur'))->assertOk();
        $withTabs->assertSee('role="tablist"', false)
            ->assertSee('aria-selected="true"', false)
            ->assertSee('2025/2026')
            ->assertSee('(Arsip)');

        $archiveView = $this->get(route('struktur', ['periode' => '2025/2026']))->assertOk();
        $archiveView->assertSee('Kabinet Uji Arsip')
            ->assertSee('Arsip');
    }

    public function test_kegiatan_and_pengumuman_production_fresh_empty_states_and_rich_detail_behaviors(): void
    {
        $this->seed(OfficialDataSeeder::class);

        // Production-fresh state: empty lists show helpful empty states pointing to proker
        $this->get(route('kegiatan.index'))
            ->assertOk()
            ->assertSee('Belum ada kegiatan terjadwal.')
            ->assertSee(route('proker.index'), false);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee('Belum ada pengumuman resmi yang dipublikasikan.')
            ->assertSee(route('proker.index'), false);

        $period = Period::current();

        $older = Activity::create([
            'period_id' => $period->id,
            'title' => 'Workshop Arsitektur Uji',
            'slug' => 'workshop-arsitektur-uji',
            'category' => 'Akademik',
            'event_date' => '2025-11-28',
            'location' => 'Lab RPL',
            'summary' => 'Ringkasan workshop uji.',
            'content' => 'Konten lengkap workshop arsitektur.',
            'cover_image' => 'image/hmif-webinar.jpg',
            'registration_url' => null,
            'is_published' => true,
        ]);

        $newer = Activity::create([
            'period_id' => $period->id,
            'title' => 'Seminar Nasional Uji',
            'slug' => 'seminar-nasional-uji',
            'category' => 'Seminar',
            'event_date' => '2027-01-15',
            'location' => 'Graha ITATS',
            'summary' => 'Ringkasan seminar uji.',
            'content' => 'Konten lengkap seminar nasional.',
            'cover_image' => 'image/hmif-pmo.jpg',
            'registration_url' => 'https://example.org/daftar-seminar',
            'is_published' => true,
        ]);

        $indexHtml = (string) $this->get(route('kegiatan.index'))->assertOk()->getContent();
        $this->assertLessThan(
            mb_strpos($indexHtml, 'Workshop Arsitektur Uji'),
            mb_strpos($indexHtml, 'Seminar Nasional Uji'),
            '/kegiatan must order activities by event_date descending.'
        );
        $this->assertStringContainsString('28 November 2025', $indexHtml);
        $this->assertStringContainsString('workshop-arsitektur-uji.jpg', $indexHtml);

        $this->get(route('kegiatan.show', $older->slug))
            ->assertOk()
            ->assertSee('Workshop Arsitektur Uji')
            ->assertSee('max-w-[68ch]', false)
            ->assertDontSee('Daftar sekarang');

        $this->get(route('kegiatan.show', $newer->slug))
            ->assertOk()
            ->assertSee('Daftar sekarang')
            ->assertSee('https://example.org/daftar-seminar', false);

        $this->get('/kegiatan/slug-tidak-pernah-ada')
            ->assertStatus(404)
            ->assertSee('Halaman tidak ditemukan.');

        Announcement::create([
            'period_id' => $period->id,
            'title' => 'Pengumuman Biasa Lebih Baru',
            'slug' => 'pengumuman-biasa-lebih-baru',
            'category' => 'Umum',
            'published_at' => now()->subHour(),
            'excerpt' => 'Ringkasan pengumuman biasa.',
            'content' => 'Isi pengumuman biasa.',
            'is_pinned' => false,
            'is_published' => true,
        ]);

        Announcement::create([
            'period_id' => $period->id,
            'title' => 'Pengumuman Disematkan Lebih Lama',
            'slug' => 'pengumuman-disematkan-lebih-lama',
            'category' => 'Penting',
            'published_at' => now()->subDays(5),
            'excerpt' => 'Ringkasan disematkan.',
            'content' => 'Isi pengumuman penting.',
            'is_pinned' => true,
            'is_published' => true,
        ]);

        Announcement::create([
            'period_id' => $period->id,
            'title' => 'Pengumuman Draft Tertutup',
            'slug' => 'pengumuman-draft-tertutup',
            'category' => 'Draft',
            'published_at' => now(),
            'excerpt' => 'Draft',
            'content' => 'Rahasia',
            'is_pinned' => false,
            'is_published' => false,
        ]);

        $annHtml = (string) $this->get(route('pengumuman.index'))->assertOk()->getContent();
        $this->assertLessThan(
            mb_strpos($annHtml, 'Pengumuman Biasa Lebih Baru'),
            mb_strpos($annHtml, 'Pengumuman Disematkan Lebih Lama'),
            'Pinned announcement must appear above unpinned items.'
        );

        $this->get(route('pengumuman.show', 'pengumuman-disematkan-lebih-lama'))
            ->assertOk()
            ->assertSee('max-w-[68ch]', false)
            ->assertSee('Isi pengumuman penting.');

        $this->get(route('pengumuman.show', 'pengumuman-draft-tertutup'))
            ->assertStatus(404);
    }

    public function test_proker_shows_primary_division_collaborator_note_and_status_badge(): void
    {
        $this->seed(OfficialDataSeeder::class);

        $response = $this->get(route('proker.index'))->assertOk();
        $response->assertSee('Pengembangan Sumber Daya Mahasiswa (PSDM)')
            ->assertSee('Penanggung jawab &amp; kolaborator:', false)
            ->assertSee('BPH Inti &amp; PSDM', false)
            ->assertSee('Direncanakan')
            ->assertDontSee('DIV-')
            ->assertDontSee('01 //');

        $this->get(route('divisi.index'))
            ->assertOk()
            ->assertDontSee('DIV-')
            ->assertDontSee('01 //');

        $this->get(route('divisi.show', 'psdm'))
            ->assertOk()
            ->assertDontSee('DIV-')
            ->assertDontSee('01 //')
            ->assertDontSee('fill-opacity="0.16"', false);

        $this->assertSame(12, WorkProgram::count());
    }

    public function test_kontak_validates_with_inline_errors_focus_hook_and_consistent_action_label(): void
    {
        $this->seed(OfficialDataSeeder::class);

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('data-focus-first-error', false)
            ->assertSee('Kirim pesan')
            ->assertSee('hmifitats1991@gmail.com')
            ->assertSee('Gedung A Kampus ITATS')
            ->assertDontSee('Divisi 6');

        $followed = $this->followingRedirects()->from(route('kontak'))->post(route('kontak.store'), [
            'name' => 'A',
            'email' => 'bukan-email',
            'subject' => 'Hi',
            'message' => 'Pendek',
        ]);
        $followed->assertOk()
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('role="alert"', false)
            ->assertSee('Nama lengkap minimal 2 karakter.')
            ->assertSee('Format alamat email tidak valid.')
            ->assertSee('Subjek pesan minimal 4 karakter.')
            ->assertSee('Isi pesan minimal 10 karakter.');
    }

    public function test_pemilu_closed_state_hides_form_and_shows_archive_results(): void
    {
        $this->seed(OfficialDataSeeder::class);
        $period = Period::current();

        $closedElection = Election::create([
            'period_id' => $period->id,
            'title' => 'Pemilu Raya Arsip Uji',
            'slug' => 'pemilu-raya-arsip-uji',
            'description' => 'Arsip hasil pemilu sebelumnya.',
            'status' => Election::STATUS_CLOSED,
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDays(2),
        ]);

        ElectionCandidate::create([
            'election_id' => $closedElection->id,
            'candidate_number' => 1,
            'ketua_name' => 'Calon Arsip Satu',
            'vision_mission' => 'Visi Misi Arsip',
        ]);

        $response = $this->get(route('pemilu.index'))->assertOk();
        $response->assertSee('Pemilu Raya Arsip Uji')
            ->assertSee('PASLON 01')
            ->assertSee('Calon Arsip Satu')
            ->assertDontSee(route('pemilu.request-token'), false)
            ->assertDontSee('06.20');
    }

    public function test_merchandise_is_config_driven_hidden_when_empty_and_active_when_configured(): void
    {
        $this->seed(OfficialDataSeeder::class);

        // Empty default state -> 404, hidden from nav & sitemap
        config(['merchandise.items' => []]);
        $this->get(route('merchandise'))->assertStatus(404);
        $this->get(route('home'))->assertOk()->assertDontSee('/merchandise', false);
        $this->get(route('sitemap'))->assertOk()->assertDontSee('/merchandise', false);

        // Configured state -> 200, visible in nav & sitemap, static only
        config(['merchandise.items' => [
            [
                'name' => 'Kemeja PDH Resmi HMIF ITATS',
                'price' => 'Rp 145.000',
                'photo' => 'image/hmif-pmo.jpg',
                'order_url' => 'https://www.instagram.com/hmif_itats/',
                'description' => 'Atribut resmi HMIF ITATS Kabinet Asakusa.',
            ],
        ]]);

        $this->get(route('merchandise'))
            ->assertOk()
            ->assertSee('Kemeja PDH Resmi HMIF ITATS')
            ->assertSee('Rp 145.000')
            ->assertSee('Pesan lewat kanal resmi')
            ->assertDontSee('Keranjang');

        $this->get(route('home'))->assertOk()->assertSee('/merchandise', false);
        $this->get(route('sitemap'))->assertOk()->assertSee('/merchandise', false);
    }

    public function test_all_public_routes_have_unique_seo_titles_meta_og_canonical_valid_sitemap_and_themed_error_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Ensure default OG image exists and is exact 1200x630
        $ogPath = public_path('image/og-hmif-itats.jpg');
        $this->assertFileExists($ogPath);
        [$ogWidth, $ogHeight] = getimagesize($ogPath);
        $this->assertSame(1200, $ogWidth);
        $this->assertSame(630, $ogHeight);

        $routes = [
            route('home'),
            route('about'),
            route('struktur'),
            route('divisi.index'),
            route('divisi.show', 'psdm'),
            route('divisi.show', 'litbang'),
            route('divisi.show', 'media-humas'),
            route('divisi.show', 'danus'),
            route('proker.index'),
            route('kegiatan.index'),
            route('kegiatan.show', Activity::firstOrFail()->slug),
            route('pengumuman.index'),
            route('pengumuman.show', Announcement::firstOrFail()->slug),
            route('kontak'),
            route('pemilu.index'),
        ];

        $titles = [];
        $descriptions = [];

        foreach ($routes as $url) {
            $html = (string) $this->get($url)->assertOk()->getContent();

            preg_match('/<title>(.*?)<\/title>/s', $html, $tMatch);
            $title = html_entity_decode(trim($tMatch[1] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $this->assertNotSame('', $title, "Missing <title> on {$url}");
            $this->assertLessThanOrEqual(60, mb_strlen($title), "Title exceeds 60 chars on {$url}: {$title}");
            $titles[] = $title;

            preg_match('/<meta\s+name="description"\s+content="(.*?)"/s', $html, $dMatch);
            $desc = html_entity_decode(trim($dMatch[1] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $this->assertNotSame('', $desc, "Missing meta description on {$url}");
            $this->assertLessThanOrEqual(160, mb_strlen($desc), "Description exceeds 160 chars on {$url}: {$desc}");
            $descriptions[] = $desc;

            $this->assertStringContainsString('<meta property="og:title"', $html);
            $this->assertStringContainsString('<meta property="og:description"', $html);
            $this->assertStringContainsString('<meta property="og:image"', $html);
            $this->assertStringContainsString('<link rel="canonical"', $html);
        }

        $this->assertCount(count($routes), array_unique($titles), 'Duplicate <title> detected across public routes.');
        $this->assertCount(count($routes), array_unique($descriptions), 'Duplicate meta descriptions detected across public routes.');

        $sitemapResponse = $this->get(route('sitemap'))->assertOk();
        $xml = @simplexml_load_string((string) $sitemapResponse->getContent());
        $this->assertNotFalse($xml, '/sitemap.xml is not valid XML.');

        $sitemapLocs = [];
        foreach ($xml->url as $entry) {
            $sitemapLocs[] = (string) $entry->loc;
        }
        foreach ($routes as $url) {
            $this->assertContains($url, $sitemapLocs, "Sitemap missing public route {$url}");
        }

        // Themed 404 and 500 views
        $this->get('/halaman-tidak-ditemukan-404')
            ->assertStatus(404)
            ->assertSee('Halaman tidak ditemukan.');

        $view500 = view('errors.500')->render();
        $this->assertStringContainsString('Terjadi gangguan sementara pada sistem.', $view500);
    }
}
