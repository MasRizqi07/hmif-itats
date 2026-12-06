<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\BoardMember;
use App\Models\Division;
use App\Models\OrganizationSetting;
use App\Models\Period;
use App\Models\WorkProgram;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LegacyImportCommand extends Command
{
    protected $signature = 'legacy:import {--dry-run : Simulasikan impor tanpa mengubah basis data}';

    protected $description = 'Impor arsip PII-free Kabinet Reboot 2025/2026 dan konten Prodi ke basis data secara idempoten (sekali jalan).';

    public function handle(): int
    {
        $rebootPath = database_path('data/legacy/reboot-2025-2026.json');
        $prodiPath = database_path('data/legacy/prodi-about.json');

        if (! is_file($rebootPath) || ! is_file($prodiPath)) {
            $this->error('Berkas kurasi JSON di database/data/legacy/ tidak ditemukan.');

            return self::FAILURE;
        }

        $reboot = json_decode((string) file_get_contents($rebootPath), true, 512, JSON_THROW_ON_ERROR);
        $prodi = json_decode((string) file_get_contents($prodiPath), true, 512, JSON_THROW_ON_ERROR);

        $periodName = (string) ($reboot['period']['name'] ?? '2025/2026');
        $alreadyDone = OrganizationSetting::getValue('legacy_import_reboot_completed_at') !== null
            || Period::query()->where('name', $periodName)->exists();

        if ($alreadyDone) {
            $this->info("Arsip {$periodName} sudah pernah diimpor atau sudah tersedia. Melewati tanpa menimpa perubahan admin.");

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info(sprintf(
                '[DRY-RUN] Akan mengimpor periode %s (%s): %d divisi, %d pengurus, %d program kerja, %d kegiatan, %d pengumuman.',
                $periodName,
                $reboot['period']['cabinet_name'] ?? 'Kabinet Reboot',
                count($reboot['divisions'] ?? []),
                count($reboot['members'] ?? []),
                count($reboot['work_programs'] ?? []),
                count($reboot['activities'] ?? []),
                count($reboot['announcements'] ?? []),
            ));

            return self::SUCCESS;
        }

        $counts = DB::transaction(function () use ($reboot, $prodi, $periodName): array {
            $periodPayload = $reboot['period'];
            $period = Period::query()->firstOrCreate(
                ['name' => $periodName],
                [
                    'cabinet_name' => $periodPayload['cabinet_name'],
                    'tagline' => $periodPayload['tagline'] ?? null,
                    'vision' => $periodPayload['vision'],
                    'mission' => $periodPayload['mission'],
                    'is_active' => false,
                    'starts_at' => $periodPayload['starts_at'] ?? null,
                    'ends_at' => $periodPayload['ends_at'] ?? null,
                ]
            );

            $divisionIdsBySlug = [];
            $divCount = 0;
            foreach ($reboot['divisions'] as $div) {
                $record = Division::query()->firstOrCreate(
                    [
                        'period_id' => $period->id,
                        'slug' => $div['slug'],
                    ],
                    [
                        'code' => $div['code'],
                        'name' => $div['name'],
                        'short_description' => Str::limit($div['short_description'], 252, ''),
                        'description' => $div['description'] ?? null,
                        'sort_order' => (int) ($div['sort_order'] ?? 0),
                    ]
                );
                $divisionIdsBySlug[$div['slug']] = $record->id;
                $divCount++;
            }

            $memberCount = 0;
            foreach ($reboot['members'] as $member) {
                $divisionId = isset($member['division_slug']) && $member['division_slug'] !== null
                    ? ($divisionIdsBySlug[$member['division_slug']] ?? null)
                    : null;

                BoardMember::query()->firstOrCreate(
                    [
                        'period_id' => $period->id,
                        'name' => $member['name'],
                        'position' => $member['position'],
                    ],
                    [
                        'division_id' => $divisionId,
                        'is_core' => (bool) ($member['is_core'] ?? false),
                        'photo_path' => $member['photo_path'] ?? null,
                        'sort_order' => (int) ($member['sort_order'] ?? 0),
                    ]
                );
                $memberCount++;
            }

            $workProgramIdsBySlug = [];
            $wpCount = 0;
            foreach ($reboot['work_programs'] as $wp) {
                $divisionId = $divisionIdsBySlug[$wp['division_slug']] ?? null;
                if (! $divisionId) {
                    continue;
                }

                $record = WorkProgram::query()->firstOrCreate(
                    [
                        'period_id' => $period->id,
                        'slug' => $wp['slug'],
                    ],
                    [
                        'division_id' => $divisionId,
                        'title' => Str::limit($wp['title'], 157, ''),
                        'description' => $wp['description'],
                        'status' => $wp['status'] ?? 'completed',
                        'target_date' => $wp['target_date'] ?? null,
                        'realized_at' => $wp['realized_at'] ?? null,
                        'target_participants' => $wp['target_participants'] ?? null,
                    ]
                );
                $workProgramIdsBySlug[$wp['slug']] = $record->id;
                $wpCount++;
            }

            $activityCount = 0;
            foreach ($reboot['activities'] as $activity) {
                $wpId = isset($activity['work_program_slug']) && $activity['work_program_slug'] !== null
                    ? ($workProgramIdsBySlug[$activity['work_program_slug']] ?? null)
                    : null;

                Activity::query()->firstOrCreate(
                    ['slug' => $activity['slug']],
                    [
                        'period_id' => $period->id,
                        'work_program_id' => $wpId,
                        'title' => Str::limit($activity['title'], 177, ''),
                        'category' => $activity['category'],
                        'event_date' => $activity['event_date'],
                        'location' => $activity['location'] ?? null,
                        'summary' => Str::limit($activity['summary'], 317),
                        'content' => $activity['content'],
                        'cover_image' => $activity['cover_image'] ?? null,
                        'registration_url' => $activity['registration_url'] ?? null,
                        'is_published' => (bool) ($activity['is_published'] ?? true),
                    ]
                );
                $activityCount++;
            }

            $announcementCount = 0;
            foreach ($reboot['announcements'] as $ann) {
                Announcement::query()->firstOrCreate(
                    ['slug' => $ann['slug']],
                    [
                        'period_id' => $period->id,
                        'title' => Str::limit($ann['title'], 177, ''),
                        'category' => $ann['category'],
                        'published_at' => $ann['published_at'] ?? null,
                        'excerpt' => Str::limit($ann['excerpt'], 317),
                        'content' => $ann['content'],
                        'attachment_path' => $ann['attachment_path'] ?? null,
                        'is_pinned' => (bool) ($ann['is_pinned'] ?? false),
                        'is_published' => (bool) ($ann['is_published'] ?? true),
                    ]
                );
                $announcementCount++;
            }

            $settingsToApply = [
                'legacy_import_reboot_completed_at' => now()->toIso8601String(),
            ];

            if (! OrganizationSetting::getValue('prodi_vision')) {
                $settingsToApply['prodi_vision'] = (string) $prodi['prodi_vision'];
            }
            if (! OrganizationSetting::getValue('prodi_mission')) {
                $settingsToApply['prodi_mission'] = json_encode($prodi['prodi_mission'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            }
            if (! OrganizationSetting::getValue('about_group_image')) {
                $settingsToApply['about_group_image'] = (string) $prodi['about_group_image'];
            }
            if (! OrganizationSetting::getValue('reboot_recap_stats')) {
                $settingsToApply['reboot_recap_stats'] = json_encode($prodi['reboot_recap_stats'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            }

            OrganizationSetting::setMany($settingsToApply);

            return [
                'divisions' => $divCount,
                'members' => $memberCount,
                'work_programs' => $wpCount,
                'activities' => $activityCount,
                'announcements' => $announcementCount,
            ];
        });

        $this->info(sprintf(
            'Impor arsip %s selesai: %d divisi, %d pengurus, %d program kerja, %d kegiatan, %d pengumuman.',
            $periodName,
            $counts['divisions'],
            $counts['members'],
            $counts['work_programs'],
            $counts['activities'],
            $counts['announcements'],
        ));

        return self::SUCCESS;
    }
}
