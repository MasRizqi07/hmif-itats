<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\BoardMember;
use App\Models\Period;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalHandoverV9Test extends TestCase
{
    use RefreshDatabase;

    private function makeSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin V9',
            'email' => 'super.v9@hmif-itats.local',
            'password' => 'StrongAdminPassword#2026',
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);
    }

    private function makeActivePeriod(): Period
    {
        return Period::create([
            'name' => '2026/2027',
            'cabinet_name' => 'Kabinet Asakusa',
            'tagline' => 'Connect. Innovate. Empower.',
            'vision' => 'Visi pengujian Kabinet Asakusa.',
            'mission' => ['Misi pengujian 1', 'Misi pengujian 2'],
            'is_active' => true,
        ]);
    }

    public function test_ac_b5_activity_cover_can_be_removed_without_replacing_and_falls_back_cleanly(): void
    {
        Storage::fake('public');
        $admin = $this->makeSuperAdmin();
        $period = $this->makeActivePeriod();

        $this->actingAs($admin)->post(route('admin.kegiatan.store'), [
            'period_id' => $period->id,
            'title' => '[CONTOH] Workshop Hapus Sampul V9',
            'category' => 'Akademik',
            'event_date' => '2026-12-28',
            'location' => 'Lab Informatika',
            'summary' => 'Ringkasan workshop uji hapus sampul.',
            'content' => 'Konten workshop uji hapus foto sampul tanpa mengganti.',
            'cover' => UploadedFile::fake()->image('cover-v9.jpg', 960, 720),
            'is_published' => '1',
        ])->assertRedirect(route('admin.kegiatan.index'));

        $activity = Activity::query()->where('title', '[CONTOH] Workshop Hapus Sampul V9')->firstOrFail();
        $oldPath = $activity->cover_image;
        $this->assertNotNull($oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($admin)
            ->get(route('admin.kegiatan.edit', $activity))
            ->assertOk()
            ->assertSee('Hapus foto saat ini', false)
            ->assertSee($activity->cover_url, false);

        $this->actingAs($admin)->put(route('admin.kegiatan.update', $activity), [
            'period_id' => $period->id,
            'title' => $activity->title,
            'category' => $activity->category,
            'event_date' => '2026-12-28',
            'location' => 'Lab Informatika',
            'summary' => $activity->summary,
            'content' => $activity->content,
            'remove_cover' => '1',
            'is_published' => '1',
        ])->assertRedirect(route('admin.kegiatan.index'));

        $activity->refresh();
        $this->assertNull($activity->cover_image);
        Storage::disk('public')->assertMissing($oldPath);

        $audit = ActivityLog::query()
            ->where('action', 'activity.updated')
            ->where('subject_id', $activity->id)
            ->latest('id')
            ->first();
        $this->assertNotNull($audit);
        $this->assertSame('removed', $audit->metadata['cover'] ?? null);

        $this->get(route('kegiatan.show', $activity->slug))
            ->assertOk()
            ->assertDontSee($oldPath, false)
            ->assertSee(asset('image/hmif-pmo.jpg'), false);
    }

    public function test_ac_b5_board_member_portrait_can_be_removed_without_replacing_and_falls_back_to_monogram(): void
    {
        Storage::fake('public');
        $admin = $this->makeSuperAdmin();
        $period = $this->makeActivePeriod();

        $this->actingAs($admin)->post(route('admin.members.store'), [
            'period_id' => $period->id,
            'name' => 'Raka Pratama',
            'position' => 'Ketua Himpunan',
            'sort_order' => 1,
            'is_core' => '1',
            'photo' => UploadedFile::fake()->image('portrait-v9.jpg', 480, 600),
        ])->assertRedirect(route('admin.members.index'));

        $member = BoardMember::query()->where('name', 'Raka Pratama')->firstOrFail();
        $oldPath = $member->photo_path;
        $this->assertNotNull($oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($admin)
            ->get(route('admin.members.edit', $member))
            ->assertOk()
            ->assertSee('Hapus foto saat ini', false)
            ->assertSee($member->photo_url, false);

        $this->actingAs($admin)->put(route('admin.members.update', $member), [
            'period_id' => $period->id,
            'name' => $member->name,
            'position' => $member->position,
            'sort_order' => 1,
            'is_core' => '1',
            'remove_photo' => '1',
        ])->assertRedirect(route('admin.members.index'));

        $member->refresh();
        $this->assertNull($member->photo_path);
        Storage::disk('public')->assertMissing($oldPath);

        $audit = ActivityLog::query()
            ->where('action', 'member.updated')
            ->where('subject_id', $member->id)
            ->latest('id')
            ->first();
        $this->assertNotNull($audit);
        $this->assertSame('removed', $audit->metadata['photo'] ?? null);

        $this->get(route('struktur'))
            ->assertOk()
            ->assertDontSee($oldPath, false)
            ->assertSee('aria-label="Monogram Raka Pratama"', false);
    }

    public function test_ac_b6_admin_layout_renders_accessible_collapsible_menu_trigger_and_panel(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-admin-menu-toggle', false)
            ->assertSee('aria-controls="admin-sidebar-panel"', false)
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('id="admin-sidebar-panel"', false)
            ->assertSee('data-admin-menu-panel', false)
            ->assertSee('hidden lg:flex', false);
    }

    public function test_ac_b7_admin_forms_provide_category_datalists_and_gabung_hmif_ribbon_matches_case_insensitively(): void
    {
        $admin = $this->makeSuperAdmin();
        $period = $this->makeActivePeriod();

        $activity = Activity::create([
            'period_id' => $period->id,
            'title' => '[CONTOH] Agenda Akademik',
            'slug' => 'contoh-agenda-akademik-v9',
            'category' => 'Akademik',
            'event_date' => now()->addDays(10)->toDateString(),
            'summary' => 'Ringkasan akademik.',
            'content' => 'Konten akademik.',
            'is_published' => true,
        ]);

        $announcement = Announcement::create([
            'period_id' => $period->id,
            'title' => '[CONTOH] Info Tata Kelola',
            'slug' => 'contoh-info-tata-kelola-v9',
            'category' => 'Tata Kelola',
            'published_at' => now(),
            'excerpt' => 'Ringkasan tata kelola.',
            'content' => 'Konten tata kelola.',
            'is_published' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.kegiatan.index'))
            ->assertOk()
            ->assertSee('list="activity-categories"', false)
            ->assertSee('<datalist id="activity-categories">', false)
            ->assertSee('<option value="Rekrutmen"></option>', false)
            ->assertSee('<option value="Akademik"></option>', false)
            ->assertSee('<option value="Kegiatan"></option>', false);

        $this->actingAs($admin)->get(route('admin.kegiatan.edit', $activity))
            ->assertOk()
            ->assertSee('list="activity-categories"', false)
            ->assertSee('<datalist id="activity-categories">', false);

        $this->actingAs($admin)->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('list="announcement-categories"', false)
            ->assertSee('<datalist id="announcement-categories">', false)
            ->assertSee('<option value="Rekrutmen"></option>', false)
            ->assertSee('<option value="Tata Kelola"></option>', false)
            ->assertSee('<option value="Akademik"></option>', false)
            ->assertSee('<option value="Kegiatan"></option>', false);

        $this->actingAs($admin)->get(route('admin.pengumuman.edit', $announcement))
            ->assertOk()
            ->assertSee('list="announcement-categories"', false)
            ->assertSee('<datalist id="announcement-categories">', false);

        // Baseline: non-rekrutmen category does NOT show Gabung HMIF ribbon
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Pendaftaran terbuka untuk mahasiswa Teknik Informatika ITATS:', false);

        // Verify all 3 required variants: "rekrutmen", " Rekrutmen ", "REKRUTMEN"
        foreach (['rekrutmen', ' Rekrutmen ', 'REKRUTMEN'] as $variant) {
            $activity->update([
                'title' => '[CONTOH] Gelombang Pendaftaran Anggota Baru',
                'category' => $variant,
                'event_date' => now()->addDays(14)->toDateString(),
            ]);

            $this->get(route('home'))
                ->assertOk()
                ->assertSee('Gabung HMIF', false)
                ->assertSee('Pendaftaran terbuka untuk mahasiswa Teknik Informatika ITATS: [CONTOH] Gelombang Pendaftaran Anggota Baru', false);
        }
    }
}
