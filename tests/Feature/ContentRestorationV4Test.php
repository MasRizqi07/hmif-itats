<?php

namespace Tests\Feature;

use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ContentRestorationV4Test extends TestCase
{
    use RefreshDatabase;

    private function seedDualState(): void
    {
        $this->seed(OfficialDataSeeder::class);
        Artisan::call('legacy:import');
    }

    public function test_production_fresh_state_keeps_about_prodi_merchandise_and_empty_archive_clean(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 12, 0, 0, 'Asia/Jakarta'));

        try {
            $this->seed(OfficialDataSeeder::class);

            $this->get(route('home'))
                ->assertOk()
                ->assertDontSee('Pengumuman & Berita');

            $this->get(route('about'))
                ->assertOk()
                ->assertSee('Visi & Misi Program Studi Teknik Informatika ITATS')
                ->assertSee('reputasi internasional pada 2045')
                ->assertSee('CONNECT')
                ->assertSee('INNOVATE')
                ->assertSee('EMPOWER')
                ->assertSee('Ahmad Rizqi Mubarok');

            $this->get(route('struktur'))
                ->assertOk()
                ->assertDontSee('role="tablist"', false);

            $this->get(route('kegiatan.index'))
                ->assertOk()
                ->assertDontSee('Kabinet Reboot · 2025/2026')
                ->assertSee('Belum ada kegiatan terjadwal.');

            $this->get(route('merchandise'))
                ->assertOk()
                ->assertSee('Official PDH Informatika ITATS')
                ->assertSee('Rp 145.000 / pcs')
                ->assertSee('Official Jacket HMIF ITATS')
                ->assertSee('Rp 180.000')
                ->assertDontSee('Hubungi Danus');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_post_legacy_import_restores_all_v4_pages_with_honest_period_labels_and_zero_pii(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 12, 0, 0, 'Asia/Jakarta'));

        try {
            $this->seedDualState();

            // / Beranda shows Pengumuman & Berita with flyers
            $home = $this->get(route('home'))->assertOk();
            $home->assertSee('Pengumuman & Berita')
                ->assertSee('Debat Calon Ketua HMIF ITATS 2026')
                ->assertSee('legacy/announcements/debat-calon-ketua-hmif-itats-2026');

            // /about shows Reboot group photo, Prodi V&M, Kabinet V&M, BPH, Instagram
            $this->get(route('about'))
                ->assertOk()
                ->assertSee('hmif-reboot-group')
                ->assertSee('Visi & Misi Program Studi Teknik Informatika ITATS')
                ->assertSee('reputasi internasional pada 2045')
                ->assertSee('CONNECT')
                ->assertSee('INNOVATE')
                ->assertSee('EMPOWER')
                ->assertSee('Ikuti @hmif_itats');

            // /struktur default active is Asakusa + archive tab Reboot 2025/2026
            $this->get(route('struktur'))
                ->assertOk()
                ->assertSee('Kabinet Asakusa')
                ->assertSee('2025/2026 · Kabinet Reboot')
                ->assertSee('(Arsip)');

            $rebootStruktur = $this->get(route('struktur', ['periode' => '2025/2026']))->assertOk();
            $rebootStruktur->assertSee('R. Abiyyu Ardi Lian Permadi')
                ->assertSee('legacy/members/r-abiyyu-ardi-lian-permadi')
                ->assertSee('Rizka Amalia')
                ->assertSee('RA')
                ->assertSee('Moch. Syahril Akbar')
                ->assertSee('MA')
                ->assertSee('Muhammad Rifqi')
                ->assertSee('MR');

            // /proker default active shows planned Asakusa, archive tab shows 10 completed Reboot
            $this->get(route('proker.index'))
                ->assertOk()
                ->assertSee('Kabinet Asakusa')
                ->assertSee('2025/2026 · Kabinet Reboot');

            $rebootProker = $this->get(route('proker.index', ['periode' => '2025/2026']))->assertOk();
            $rebootProker->assertSee('Informatics Coding Competition 2026')
                ->assertSee('Terlaksana')
                ->assertSee('100 peserta');

            // /kegiatan shows Reboot Recap x-stat-cards explicitly labeled Kabinet Reboot · 2025/2026
            $kegiatan = $this->get(route('kegiatan.index'))->assertOk();
            $kegiatan->assertSee('Kabinet Reboot · 2025/2026')
                ->assertSee('351+')
                ->assertSee('Program Kerja Selesai')
                ->assertSee('100 peserta');

            $this->get(route('kegiatan.show', 'mobile-legends-competition-2026-x-himateta-itats'))
                ->assertOk()
                ->assertSee('20 peserta');

            // /pengumuman shows flyer thumbs & detail shows large flyer + related cards
            $this->get(route('pengumuman.index'))
                ->assertOk()
                ->assertSee('legacy/announcements/debat-calon-ketua-hmif-itats-2026');

            $this->get(route('pengumuman.show', 'debat-calon-ketua-hmif-itats-2026'))
                ->assertOk()
                ->assertSee('legacy/announcements/debat-calon-ketua-hmif-itats-2026')
                ->assertSee('Pengumuman lainnya');

            // /merchandise shows 2 real items and hides WhatsApp Custom CTA
            $this->get(route('merchandise'))
                ->assertOk()
                ->assertSee('merchandise-pdh-2026')
                ->assertSee('merchandise-jacket')
                ->assertSee('Isi Form Pre-Order PDH')
                ->assertSee('30 November – 14 Desember 2026')
                ->assertDontSee('Hubungi Danus');

            // Scan rendered HTML across routes for strict zero PII, zero href="#", zero LinkedIn/YouTube, zero .blade.php
            $routesToScan = [
                route('home'),
                route('about'),
                route('struktur'),
                route('struktur', ['periode' => '2025/2026']),
                route('proker.index'),
                route('proker.index', ['periode' => '2025/2026']),
                route('kegiatan.index'),
                route('pengumuman.index'),
                route('merchandise'),
                route('kontak'),
            ];

            $banned = [
                '/(?:\+62|08\d{2}|628\d{2})[-.\s\d]{5,}/',
                '/\b0\d{2}\.\d{4}\.\d{5,}\b/',
                '/\b105101\d+|\b901635\d+/',
                '/href\s*=\s*["\']#["\']/',
                '/portal\.hmif-itats\.site|placehold\.co/i',
                '/\.blade\.php|DIV-0/',
            ];

            foreach ($routesToScan as $url) {
                $html = (string) $this->get($url)->assertOk()->getContent();
                foreach ($banned as $pattern) {
                    $this->assertDoesNotMatchRegularExpression($pattern, $html, "Forbidden pattern {$pattern} rendered on {$url}");
                }
                $this->assertStringNotContainsString('LinkedIn', $html, "Hidden LinkedIn appeared on {$url}");
                $this->assertStringNotContainsString('YouTube', $html, "Hidden YouTube appeared on {$url}");
            }
        } finally {
            Carbon::setTestNow();
        }
    }
}
