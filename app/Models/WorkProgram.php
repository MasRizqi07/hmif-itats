<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkProgram extends Model
{
    use HasFactory;

    public const STATUSES = [
        'planned' => 'Direncanakan',
        'in_progress' => 'Berjalan',
        'completed' => 'Terlaksana',
    ];

    /**
     * Approved Kabinet Asakusa 2026/2027 schedule, scope, and collaborator metadata.
     *
     * @var array<string, array{schedule: string, scope: string, collaborators: string}>
     */
    public const OFFICIAL_METADATA = [
        'musyawarah-himpunan-mushim-hmif-itats-2026' => [
            'schedule' => 'Oktober 2026',
            'scope' => 'Internal',
            'collaborators' => 'BPH Inti & PSDM',
        ],
        'open-recruitment-member-onboarding-hmif-itats-2026' => [
            'schedule' => 'Oktober – November 2026',
            'scope' => 'Internal',
            'collaborators' => 'PSDM',
        ],
        'pengembangan-manajemen-organisasi-pmo-hmif-itats-2026' => [
            'schedule' => 'November – Desember 2026',
            'scope' => 'Internal',
            'collaborators' => 'PSDM',
        ],
        'hmif-competency-mapping' => [
            'schedule' => 'November – Desember 2026',
            'scope' => 'Internal',
            'collaborators' => 'PSDM & Litbang',
        ],
        'hmif-community' => [
            'schedule' => 'Desember 2026 – Juli 2027',
            'scope' => 'Internal',
            'collaborators' => 'Litbang',
        ],
        'pengadaan-dan-penjualan-atribut-hmif-teknik-informatika' => [
            'schedule' => 'November 2026',
            'scope' => 'Internal',
            'collaborators' => 'Danus & Minat Bakat',
        ],
        'penyambutan-wisudawan-ke-75' => [
            'schedule' => 'November 2026',
            'scope' => 'Internal',
            'collaborators' => 'Seluruh Divisi',
        ],
        'bakti-sosial-technology-for-community' => [
            'schedule' => 'Februari 2027',
            'scope' => 'Internal & Eksternal',
            'collaborators' => 'Media HUMAS & Litbang',
        ],
        'penyambutan-wisudawan-ke-76' => [
            'schedule' => 'Mei 2027',
            'scope' => 'Internal',
            'collaborators' => 'Seluruh Divisi',
        ],
        'debat-calon-ketua-hmif-pemilu-raya-2027-2028' => [
            'schedule' => 'September 2027',
            'scope' => 'Internal',
            'collaborators' => 'PSDM & BPH Inti',
        ],
        'musyawarah-himpunan-periode-2027-2028' => [
            'schedule' => 'Oktober 2027',
            'scope' => 'Internal',
            'collaborators' => 'BPH Inti',
        ],
        'hmif-academy-hard-skill-soft-skill-development' => [
            'schedule' => 'Januari – Juni 2027',
            'scope' => 'Internal',
            'collaborators' => 'Litbang',
        ],
    ];

    protected $fillable = [
        'period_id',
        'division_id',
        'title',
        'slug',
        'description',
        'status',
        'target_date',
        'realized_at',
        'target_participants',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date',
            'realized_at' => 'date',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * @return array{schedule: ?string, scope: ?string, collaborators: ?string}
     */
    public function officialMetadata(): array
    {
        $configured = [];
        $raw = OrganizationSetting::getValue('work_program_schedules', '');
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && isset($decoded[$this->slug]) && is_array($decoded[$this->slug])) {
                $configured = $decoded[$this->slug];
            }
        }

        $fallback = self::OFFICIAL_METADATA[$this->slug] ?? [];

        return [
            'schedule' => $configured['schedule'] ?? $fallback['schedule'] ?? null,
            'scope' => $configured['scope'] ?? $fallback['scope'] ?? null,
            'collaborators' => $configured['collaborators'] ?? $fallback['collaborators'] ?? null,
        ];
    }
}
