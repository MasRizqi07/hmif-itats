<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\OrganizationSetting;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function index(Request $request): View
    {
        $allPeriods = Period::query()->orderByDesc('is_active')->orderByDesc('name')->get();
        $hasArchivePeriods = $allPeriods->where('is_active', false)->isNotEmpty();
        $requestedPeriod = $request->query('periode');

        $period = $requestedPeriod
            ? $allPeriods->firstWhere('name', $requestedPeriod)
            : null;
        $period ??= Period::current();

        $divisions = $period
            ? $period->divisions()
                ->with(['members' => fn ($q) => $q->orderBy('sort_order')])
                ->withCount(['members', 'workPrograms'])
                ->get()
            : collect();

        $rawTaglines = OrganizationSetting::getValue('division_taglines', '{}');
        $decodedTaglines = json_decode((string) $rawTaglines, true);
        $divisionTaglines = is_array($decodedTaglines) ? $decodedTaglines : [];

        return view('pages.divisi.index', compact(
            'period',
            'allPeriods',
            'hasArchivePeriods',
            'divisions',
            'divisionTaglines'
        ));
    }

    public function show(Request $request, string $slug): View
    {
        $activePeriod = Period::current();
        $requestedPeriodName = $request->query('periode');
        $targetPeriod = $requestedPeriodName
            ? Period::query()->where('name', $requestedPeriodName)->first()
            : $activePeriod;

        $relations = [
            'period',
            'members' => fn ($q) => $q->orderBy('sort_order'),
            'workPrograms' => fn ($q) => $q
                ->with(['activities' => fn ($aq) => $aq->published()->latest('event_date')])
                ->orderBy('target_date'),
        ];

        $division = null;
        if ($targetPeriod) {
            $division = Division::query()
                ->where('period_id', $targetPeriod->id)
                ->where('slug', $slug)
                ->with($relations)
                ->first();
        }

        if (! $division && ! $requestedPeriodName) {
            $division = Division::query()
                ->where('slug', $slug)
                ->orderByDesc('period_id')
                ->with($relations)
                ->first();
        }

        abort_if(! $division, 404);

        $period = $division->period ?? $activePeriod;

        $rawTaglines = OrganizationSetting::getValue('division_taglines', '{}');
        $decodedTaglines = json_decode((string) $rawTaglines, true);
        $divisionTagline = is_array($decodedTaglines) ? ($decodedTaglines[$division->slug] ?? null) : null;

        return view('pages.divisi.show', compact('period', 'division', 'divisionTagline'));
    }
}
