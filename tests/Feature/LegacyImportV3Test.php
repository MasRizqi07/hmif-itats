<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\BoardMember;
use App\Models\Division;
use App\Models\OrganizationSetting;
use App\Models\Period;
use App\Models\WorkProgram;
use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class LegacyImportV3Test extends TestCase
{
    use RefreshDatabase;

    private function seedOfficial(): Period
    {
        $this->seed(OfficialDataSeeder::class);

        return Period::query()->where('name', '2026/2027')->firstOrFail();
    }

    public function test_dry_run_does_not_mutate_database(): void
    {
        $this->seedOfficial();

        $exit = Artisan::call('legacy:import', ['--dry-run' => true]);

        $this->assertSame(0, $exit);
        $this->assertFalse(Period::query()->where('name', '2025/2026')->exists());
        $this->assertNull(OrganizationSetting::getValue('legacy_import_reboot_completed_at'));
    }

    public function test_legacy_import_populates_complete_reboot_archive_and_preserves_asakusa_active(): void
    {
        $asakusa = $this->seedOfficial();
        $initialAsakusaTitle = WorkProgram::query()->where('period_id', $asakusa->id)->value('title');

        $exit = Artisan::call('legacy:import');
        $this->assertSame(0, $exit);

        $reboot = Period::query()->where('name', '2025/2026')->firstOrFail();
        $this->assertFalse($reboot->is_active);
        $this->assertTrue($asakusa->fresh()->is_active);

        $this->assertSame(6, Division::query()->where('period_id', $reboot->id)->count());
        $this->assertSame(27, BoardMember::query()->where('period_id', $reboot->id)->count());
        $this->assertSame(4, BoardMember::query()->where('period_id', $reboot->id)->where('is_core', true)->count());
        $this->assertSame(24, BoardMember::query()->where('period_id', $reboot->id)->whereNotNull('photo_path')->count());
        $this->assertSame(3, BoardMember::query()->where('period_id', $reboot->id)->whereNull('photo_path')->count());

        $this->assertSame(10, WorkProgram::query()->where('period_id', $reboot->id)->where('status', 'completed')->count());
        $this->assertSame(10, Activity::query()->where('period_id', $reboot->id)->where('is_published', true)->count());
        $this->assertSame(8, Activity::query()->where('period_id', $reboot->id)->whereNotNull('cover_image')->count());
        $this->assertSame(9, Announcement::query()->where('period_id', $reboot->id)->where('is_published', true)->count());
        $this->assertSame(9, Announcement::query()->where('period_id', $reboot->id)->whereNotNull('attachment_path')->count());

        // Prodi & Reboot Recap settings stored
        $this->assertNotEmpty(OrganizationSetting::getValue('prodi_vision'));
        $missions = json_decode((string) OrganizationSetting::getValue('prodi_mission'), true);
        $this->assertCount(5, $missions);
        $this->assertSame('image/hmif-reboot-group.jpg', OrganizationSetting::getValue('about_group_image'));
        $recap = json_decode((string) OrganizationSetting::getValue('reboot_recap_stats'), true);
        $this->assertSame('Kabinet Reboot · 2025/2026', $recap['period_label']);
        $this->assertCount(4, $recap['items']);
        $this->assertNotNull(OrganizationSetting::getValue('legacy_import_reboot_completed_at'));

        // Active Asakusa unchanged
        $this->assertSame($initialAsakusaTitle, WorkProgram::query()->where('period_id', $asakusa->id)->value('title'));
        $this->assertSame('Connect. Innovate. Empower.', OrganizationSetting::getValue('hero_headline'));
    }

    public function test_second_legacy_import_is_strictly_idempotent_and_preserves_admin_edits_and_deletions(): void
    {
        $this->seedOfficial();
        Artisan::call('legacy:import');

        $reboot = Period::query()->where('name', '2025/2026')->firstOrFail();

        // Simulate admin editing a work program and deleting records
        $editedProgram = WorkProgram::query()->where('period_id', $reboot->id)->firstOrFail();
        $editedProgram->update(['title' => 'Judul Program Diedit Admin']);

        $deletedMember = BoardMember::query()->where('period_id', $reboot->id)->where('is_core', false)->firstOrFail();
        $deletedMemberName = $deletedMember->name;
        $deletedMember->delete();

        $deletedActivity = Activity::query()->where('period_id', $reboot->id)->firstOrFail();
        $deletedActivitySlug = $deletedActivity->slug;
        $deletedActivity->delete();

        $deletedAnnouncement = Announcement::query()->where('period_id', $reboot->id)->firstOrFail();
        $deletedAnnouncementSlug = $deletedAnnouncement->slug;
        $deletedAnnouncement->delete();

        // Re-run import
        $exit = Artisan::call('legacy:import');
        $this->assertSame(0, $exit);

        $this->assertSame('Judul Program Diedit Admin', $editedProgram->fresh()->title);
        $this->assertFalse(BoardMember::query()->where('period_id', $reboot->id)->where('name', $deletedMemberName)->exists());
        $this->assertFalse(Activity::query()->where('slug', $deletedActivitySlug)->exists());
        $this->assertFalse(Announcement::query()->where('slug', $deletedAnnouncementSlug)->exists());
    }

    public function test_curated_legacy_data_merchandise_and_assets_have_zero_pii_and_valid_optimized_files(): void
    {
        $jsonFiles = [
            database_path('data/legacy/prodi-about.json'),
            database_path('data/legacy/reboot-2025-2026.json'),
            config_path('merchandise.php'),
        ];

        $bannedRegexes = [
            '/(?:\+62|08\d{2}|628\d{2})[-.\s\d]{5,}/',
            '/\b0\d{2}\.\d{4}\.\d{5,}\b/',
            '/\b105101\d+|\b901635\d+/',
            '/portal\.hmif-itats\.site|placehold\.co/i',
            '/\.blade\.php|DIV-0|\bPDF\b/',
        ];

        foreach ($jsonFiles as $file) {
            $this->assertFileExists($file);
            $content = (string) file_get_contents($file);
            foreach ($bannedRegexes as $pattern) {
                $this->assertDoesNotMatchRegularExpression($pattern, $content, "Forbidden pattern {$pattern} matched in {$file}");
            }
        }

        $reboot = json_decode((string) file_get_contents(database_path('data/legacy/reboot-2025-2026.json')), true, 512, JSON_THROW_ON_ERROR);
        $prodi = json_decode((string) file_get_contents(database_path('data/legacy/prodi-about.json')), true, 512, JSON_THROW_ON_ERROR);

        $assetPaths = [$prodi['about_group_image']];
        foreach ($reboot['members'] as $m) {
            if (! empty($m['photo_path'])) {
                $assetPaths[] = $m['photo_path'];
            }
        }
        foreach ($reboot['activities'] as $a) {
            if (! empty($a['cover_image'])) {
                $assetPaths[] = $a['cover_image'];
            }
        }
        foreach ($reboot['announcements'] as $an) {
            if (! empty($an['attachment_path'])) {
                $assetPaths[] = $an['attachment_path'];
            }
        }
        foreach (config('merchandise.items', []) as $item) {
            $assetPaths[] = $item['photo'];
        }
        foreach (['image/asakusa-sertijab.jpg', 'image/asakusa-mushim-bersama.jpg', 'image/asakusa-mushim-forum.jpg', 'image/asakusa-mushim-sidang.jpg'] as $asakusaPhoto) {
            $assetPaths[] = $asakusaPhoto;
        }

        foreach (array_unique($assetPaths) as $relPath) {
            $fullPath = public_path($relPath);
            $this->assertFileExists($fullPath, "Missing optimized image {$relPath}");
            $ext = pathinfo($fullPath, PATHINFO_EXTENSION);
            $stem = substr($fullPath, 0, -strlen($ext) - 1);
            $this->assertFileExists("{$stem}-480w.webp", "Missing 480w WebP for {$relPath}");
            $this->assertFileExists("{$stem}-960w.webp", "Missing 960w WebP for {$relPath}");

            $maxBytes = str_contains($relPath, 'asakusa-sertijab') || str_contains($relPath, 'asakusa-mushim')
                ? 180 * 1024
                : 120 * 1024;
            $this->assertLessThanOrEqual($maxBytes, filesize($fullPath), "Base asset too large: {$relPath}");
            $this->assertLessThanOrEqual($maxBytes, filesize("{$stem}-960w.webp"), "960w WebP too large: {$relPath}");
        }

        // Merch config checks
        $items = config('merchandise.items');
        $this->assertCount(2, $items);
        $this->assertNull(config('merchandise.custom_whatsapp_url'));
        $this->assertSame('Rp 145.000', $items[0]['price']);
        $this->assertSame('Rp 180.000', $items[1]['price']);

        // Logo hashes immutable (AC-V4)
        $logos = [
            'image/hima.png' => '6510cb6fb113ba6ebe0fce2baf4e33c11d99a7e60a9c6efaa78626c566d5b1cf',
            'image/itats-biru.png' => '59e3df1a93ea558f4e025348d15ac0c814426dd94bd32ba87468f5cf83bf5178',
            'image/logo-asakusa.webp' => '626eb134717fd5a7a2091644a7b0969030cf9a8a08b527e3f4643dde69a2d07e',
            'image/Logo-Icon-Kabinet-Asakusa-Potrait.jpg' => 'dcc7ce4a12c3d4286ae5dd78ebf93b0781638f47f9dfb6e43075c2f767f6623b',
            'image/icon-hmif.jpg' => 'b72f6efdbe102cee939e899140a4b51aec4bd98f3e9a6ef06827bef5903153cb',
            'image/favicon.png' => 'd5aa6f3b7a9577d602d396854c4aad1de1a5db1fa26edfa23c810eef1d609851',
        ];
        foreach ($logos as $rel => $expectedHash) {
            $this->assertSame($expectedHash, hash_file('sha256', public_path($rel)), "Logo hash changed: {$rel}");
        }
    }
}
