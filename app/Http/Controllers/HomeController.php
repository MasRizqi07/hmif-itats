<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\BoardMember;
use App\Models\Election;
use App\Models\OrganizationSetting;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $period = Period::current();

        $activeMembersCount = $period
            ? $period->boardMembers()
                ->where(function ($query): void {
                    $query->where('is_core', true)
                        ->orWhereNotNull('division_id');
                })
                ->count()
            : 0;

        $stats = [
            'divisions' => $period ? $period->divisions()->count() : 0,
            'members' => $activeMembersCount,
            'programs' => $period ? $period->workPrograms()->count() : 0,
            'completed_programs' => $period ? $period->workPrograms()->where('status', 'completed')->count() : 0,
            'activities' => Activity::query()->published()->count(),
        ];

        $statItems = [
            ['value' => $stats['divisions'], 'label' => 'Divisi'],
            ['value' => $stats['members'], 'label' => 'Pengurus'],
            ['value' => $stats['programs'], 'label' => 'Program kerja'],
            ['value' => $stats['completed_programs'], 'label' => 'Proker terlaksana'],
        ];
        if ($stats['completed_programs'] === 0 && $period) {
            $statItems[] = ['value' => $period->name, 'label' => 'Periode aktif'];
        }

        $divisions = $period
            ? $period->divisions()->withCount(['members', 'workPrograms'])->get()
            : collect();

        $rawTaglines = OrganizationSetting::getValue('division_taglines', '{}');
        $decodedTaglines = json_decode((string) $rawTaglines, true);
        $divisionTaglines = is_array($decodedTaglines) ? $decodedTaglines : [];

        $latestActivities = Activity::query()
            ->published()
            ->latest('event_date')
            ->latest('id')
            ->limit(3)
            ->get();

        $featuredPrograms = collect();
        if ($latestActivities->isEmpty() && $period) {
            $allPrograms = $period->workPrograms()
                ->with('division')
                ->orderBy('id')
                ->get();

            $uniqueByDivision = $allPrograms
                ->filter(fn ($program): bool => $program->division !== null)
                ->sortBy(fn ($program): array => [$program->division->sort_order, $program->id])
                ->unique('division_id')
                ->take(3);

            $featuredPrograms = $uniqueByDivision->count() >= 3
                ? $uniqueByDivision->values()
                : $uniqueByDivision
                    ->concat($allPrograms->whereNotIn('id', $uniqueByDivision->pluck('id')))
                    ->take(3)
                    ->values();
        }

        $heroCards = $this->buildHeroCards($latestActivities);

        $latestAnnouncements = Announcement::query()
            ->published()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->limit(4)
            ->get();

        $tickerAnnouncements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $tickerSlogan = ($period && $period->tagline)
            ? $period->tagline
            : (OrganizationSetting::getValue('hero_headline', 'Connect. Innovate. Empower.') ?: 'Connect. Innovate. Empower.');

        $tickerItems = $tickerAnnouncements->isNotEmpty()
            ? $tickerAnnouncements
            : ($period ? collect([$period->cabinet_name, 'Periode '.$period->name]) : collect());

        $openElection = Election::query()
            ->where('status', Election::STATUS_OPEN)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->latest('id')
            ->first();

        $nowCard = self::resolveNowCard($openElection);

        $oprecActivity = Activity::query()
            ->published()
            ->whereDate('event_date', '>=', today())
            ->where(function ($query): void {
                $query->whereRaw('LOWER(TRIM(category)) = ?', ['rekrutmen'])
                    ->orWhereRaw('LOWER(title) LIKE ?', ['%open recruitment%'])
                    ->orWhereRaw('LOWER(title) LIKE ?', ['%rekrutmen%']);
            })
            ->orderBy('event_date')
            ->orderBy('id')
            ->first();

        return view('pages.home', compact(
            'period',
            'stats',
            'statItems',
            'divisions',
            'divisionTaglines',
            'heroCards',
            'latestActivities',
            'featuredPrograms',
            'latestAnnouncements',
            'tickerAnnouncements',
            'tickerItems',
            'tickerSlogan',
            'openElection',
            'nowCard',
            'oprecActivity'
        ));
    }

    /**
     * Resolve the single priority "Sedang berlangsung" card per PRD AC-1.1 through AC-1.4.
     *
     * @return array{branch: string, status: string, label: string, title: string, meta: string, url: string, cta: string}
     */
    public static function resolveNowCard(?Election $openElection = null): array
    {
        $today = today()->toDateString();

        $election = $openElection ?? Election::query()
            ->where('status', Election::STATUS_OPEN)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->latest('id')
            ->first();

        if ($election) {
            return [
                'branch' => 'election',
                'status' => 'in_progress',
                'label' => 'Pemilu dibuka',
                'title' => $election->title,
                'meta' => 'Ditutup '.$election->ends_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB',
                'url' => route('pemilu.index'),
                'cta' => 'Buka halaman pemilu',
            ];
        }

        $upcomingActivity = Activity::query()
            ->published()
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->orderBy('id')
            ->first();

        if ($upcomingActivity) {
            $isToday = $upcomingActivity->event_date->isSameDay(today());

            return [
                'branch' => 'upcoming_activity',
                'status' => $isToday ? 'in_progress' : 'upcoming',
                'label' => $isToday ? 'Berlangsung hari ini' : 'Akan datang',
                'title' => $upcomingActivity->title,
                'meta' => $upcomingActivity->event_date->translatedFormat('d F Y').($upcomingActivity->location ? ' · '.$upcomingActivity->location : ''),
                'url' => route('kegiatan.show', $upcomingActivity->slug),
                'cta' => 'Lihat detail kegiatan',
            ];
        }

        $pinnedAnnouncement = Announcement::query()
            ->published()
            ->where('is_pinned', true)
            ->latest('published_at')
            ->latest('id')
            ->first();

        if ($pinnedAnnouncement) {
            return [
                'branch' => 'pinned_announcement',
                'status' => 'in_progress',
                'label' => 'Pengumuman penting',
                'title' => $pinnedAnnouncement->title,
                'meta' => optional($pinnedAnnouncement->published_at)->translatedFormat('d F Y') ?? $pinnedAnnouncement->category,
                'url' => route('pengumuman.show', $pinnedAnnouncement->slug),
                'cta' => 'Baca pengumuman',
            ];
        }

        $lastActivity = Activity::query()
            ->published()
            ->latest('event_date')
            ->latest('id')
            ->first();

        if ($lastActivity) {
            return [
                'branch' => 'last_activity',
                'status' => 'completed',
                'label' => 'Terakhir',
                'title' => $lastActivity->title,
                'meta' => $lastActivity->event_date->translatedFormat('d F Y').($lastActivity->location ? ' · '.$lastActivity->location : ''),
                'url' => route('kegiatan.index'),
                'cta' => 'Lihat semua kegiatan',
            ];
        }

        if (! Activity::published()->exists() && ! Announcement::published()->exists()) {
            $period = Period::current();
            $cabinetName = $period?->cabinet_name ?: 'Kabinet Asakusa';
            $periodName = $period?->name ?: '2026/2027';
            $instagramUrl = trim((string) OrganizationSetting::getValue('instagram_url', ''));

            return [
                'branch' => 'cabinet_intro',
                'status' => 'in_progress',
                'label' => "{$cabinetName} · {$periodName}",
                'title' => "Kenali {$cabinetName}",
                'meta' => 'Telusuri jajaran pengurus inti, pembina, dan empat divisi resmi HMIF ITATS.',
                'url' => route('struktur'),
                'cta' => 'Kenali Kabinet Asakusa',
                'secondary_url' => $instagramUrl !== '' ? $instagramUrl : 'https://www.instagram.com/hmif_itats/',
                'secondary_cta' => 'Instagram @hmif_itats',
            ];
        }

        return [
            'branch' => 'fallback',
            'status' => 'archived',
            'label' => 'Terakhir',
            'title' => 'Arsip kegiatan dan agenda himpunan',
            'meta' => 'Telusuri program kerja dan dokumentasi kegiatan HMIF ITATS.',
            'url' => route('kegiatan.index'),
            'cta' => 'Lihat semua kegiatan',
        ];
    }

    /**
     * Build up to two hero documentation window cards using real public/image photography.
     *
     * @param  Collection<int, Activity>  $latestActivities
     * @return array<int, array<string, mixed>>
     */
    private function buildHeroCards($latestActivities): array
    {
        $realPhotoActivities = Activity::query()
            ->published()
            ->whereNotNull('cover_image')
            ->latest('event_date')
            ->latest('id')
            ->limit(10)
            ->get()
            ->filter(fn (Activity $activity): bool => str_starts_with((string) $activity->cover_image, 'image/')
                && is_file(public_path((string) $activity->cover_image)))
            ->take(2);

        if ($realPhotoActivities->isNotEmpty()) {
            $cards = $realPhotoActivities->values()->map(function (Activity $activity, int $index): array {
                $isWidescreen = $activity->cover_image === 'image/hmif-wisuda72.jpg';

                return [
                    'filename' => $activity->slug.'.jpg',
                    'date' => $activity->event_date->translatedFormat('d M Y'),
                    'image' => $activity->cover_url,
                    'alt' => $activity->title,
                    'aspect' => $isWidescreen ? 'aspect-video' : 'aspect-[4/3]',
                    'imgWidth' => 960,
                    'imgHeight' => $isWidescreen ? 540 : 720,
                    'tilt' => $index === 0 ? 'left' : 'right',
                    'fetchpriority' => $index === 0 ? 'high' : null,
                ];
            })->all();

            if (count($cards) === 1) {
                $secondary = $cards[0]['image'] === asset('image/hmif-pmo.jpg')
                    ? ['image' => asset('image/hmif-wisuda72.jpg'), 'filename' => 'hmif-wisuda72.jpg', 'alt' => 'Pelepasan Wisudawan Teknik Informatika ITATS', 'aspect' => 'aspect-video', 'imgHeight' => 540]
                    : ['image' => asset('image/hmif-pmo.jpg'), 'filename' => 'hmif-pmo.jpg', 'alt' => 'Pelatihan Manajemen Organisasi HMIF ITATS', 'aspect' => 'aspect-[4/3]', 'imgHeight' => 720];

                $cards[] = [
                    'filename' => $secondary['filename'],
                    'date' => null,
                    'image' => $secondary['image'],
                    'alt' => $secondary['alt'],
                    'aspect' => $secondary['aspect'],
                    'imgWidth' => 960,
                    'imgHeight' => $secondary['imgHeight'],
                    'tilt' => 'right',
                    'fetchpriority' => null,
                ];
            }

            return $cards;
        }

        return [
            [
                'filename' => 'hmif-wisuda72.jpg',
                'date' => null,
                'image' => asset('image/hmif-wisuda72.jpg'),
                'alt' => 'Dokumentasi Wisudawan Teknik Informatika HMIF ITATS',
                'aspect' => 'aspect-video',
                'imgWidth' => 960,
                'imgHeight' => 540,
                'tilt' => 'left',
                'fetchpriority' => 'high',
            ],
            [
                'filename' => 'hmif-pmo.jpg',
                'date' => null,
                'image' => asset('image/hmif-pmo.jpg'),
                'alt' => 'Dokumentasi Pelatihan Manajemen Organisasi HMIF ITATS',
                'aspect' => 'aspect-[4/3]',
                'imgWidth' => 960,
                'imgHeight' => 720,
                'tilt' => 'right',
                'fetchpriority' => null,
            ],
        ];
    }

    public function about(): View
    {
        $period = Period::current();
        $coreMembers = $period
            ? $period->boardMembers()->where('is_core', true)->orderBy('sort_order')->get()
            : collect();
        $allPeriods = Period::query()
            ->withCount(['divisions', 'boardMembers', 'workPrograms', 'activities'])
            ->orderByDesc('is_active')
            ->orderByDesc('name')
            ->get();
        $archivePeriods = $allPeriods->where('is_active', false)->values();

        $prodiDefaults = [];
        $prodiPath = database_path('data/legacy/prodi-about.json');
        if (is_file($prodiPath)) {
            $decoded = json_decode((string) file_get_contents($prodiPath), true);
            if (is_array($decoded)) {
                $prodiDefaults = $decoded;
            }
        }

        $prodiVision = trim((string) OrganizationSetting::getValue('prodi_vision', ''))
            ?: (string) ($prodiDefaults['prodi_vision'] ?? '');

        $rawMission = OrganizationSetting::getValue('prodi_mission', '');
        $decodedMission = is_string($rawMission) && $rawMission !== '' ? json_decode($rawMission, true) : null;
        $prodiMission = is_array($decodedMission) && $decodedMission !== []
            ? $decodedMission
            : (array) ($prodiDefaults['prodi_mission'] ?? []);

        $configuredGroupImage = trim((string) OrganizationSetting::getValue('about_group_image', ''));
        $aboutGroupImage = $configuredGroupImage !== '' && is_file(public_path($configuredGroupImage))
            ? $configuredGroupImage
            : (is_file(public_path('image/asakusa-mushim-bersama.jpg')) ? 'image/asakusa-mushim-bersama.jpg' : 'image/hmif-webinar.jpg');

        $asakusaGallery = array_values(array_filter([
            [
                'path' => 'image/asakusa-sertijab.jpg',
                'filename' => 'asakusa-sertijab.jpg',
                'date' => '29 Okt 2026',
                'title' => 'Serah Terima Jabatan Kabinet Asakusa',
                'summary' => 'Penyerahan mandat kepengurusan kepada Kabinet Asakusa 2026/2027 berdasarkan SK Nomor 05/MUSHIM/HMIF-ITATS/X/2026.',
            ],
            [
                'path' => 'image/asakusa-mushim-bersama.jpg',
                'filename' => 'asakusa-mushim-bersama.jpg',
                'date' => 'Okt 2026',
                'title' => 'Kebersamaan Forum MUSHIM & Sertijab',
                'summary' => 'Dokumentasi bersama fungsionaris lintas periode usai penetapan kepengurusan baru HMIF ITATS.',
            ],
            [
                'path' => 'image/asakusa-mushim-sidang.jpg',
                'filename' => 'asakusa-mushim-sidang.jpg',
                'date' => 'Okt 2026',
                'title' => 'Sidang Pleno Musyawarah Himpunan',
                'summary' => 'Pembahasan tata tertib persidangan, AD/ART, GBHO, dan laporan pertanggungjawaban organisasi.',
            ],
            [
                'path' => 'image/asakusa-mushim-forum.jpg',
                'filename' => 'asakusa-mushim-forum.jpg',
                'date' => 'Okt 2026',
                'title' => 'Forum Musyawarah Mahasiswa Informatika',
                'summary' => 'Partisipasi pengurus dan delegasi mahasiswa Teknik Informatika dalam forum permusyawaratan himpunan.',
            ],
        ], fn (array $item): bool => is_file(public_path($item['path']))));

        return view('pages.about', compact(
            'period',
            'coreMembers',
            'allPeriods',
            'archivePeriods',
            'prodiVision',
            'prodiMission',
            'aboutGroupImage',
            'asakusaGallery'
        ));
    }

    public function struktur(Request $request): View
    {
        $allPeriods = Period::query()->orderByDesc('is_active')->orderByDesc('name')->get();
        $hasArchivePeriods = $allPeriods->where('is_active', false)->isNotEmpty();
        $requestedPeriod = $request->query('periode');

        $selectedPeriod = $requestedPeriod
            ? $allPeriods->firstWhere('name', $requestedPeriod)
            : null;
        $selectedPeriod ??= Period::current();

        $advisors = collect();
        $coreMembers = collect();
        $divisions = collect();

        if ($selectedPeriod) {
            $advisors = BoardMember::query()
                ->where('period_id', $selectedPeriod->id)
                ->where('is_core', false)
                ->whereNull('division_id')
                ->orderBy('sort_order')
                ->get();

            $coreMembers = BoardMember::query()
                ->where('period_id', $selectedPeriod->id)
                ->where('is_core', true)
                ->whereNull('division_id')
                ->orderBy('sort_order')
                ->get();

            $divisions = $selectedPeriod->divisions()
                ->with(['members' => fn ($q) => $q->orderBy('sort_order')])
                ->withCount('workPrograms')
                ->get();
        }

        $rawTaglines = OrganizationSetting::getValue('division_taglines', '{}');
        $decodedTaglines = json_decode((string) $rawTaglines, true);
        $divisionTaglines = is_array($decodedTaglines) ? $decodedTaglines : [];

        return view('pages.struktur', compact(
            'allPeriods',
            'hasArchivePeriods',
            'selectedPeriod',
            'advisors',
            'coreMembers',
            'divisions',
            'divisionTaglines'
        ));
    }
}
