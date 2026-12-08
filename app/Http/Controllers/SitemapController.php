<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Division;
use App\Models\Period;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $period = Period::current();

        $urls = collect([
            ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
            ['loc' => route('struktur'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
            ['loc' => route('divisi.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
            ['loc' => route('proker.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
            ['loc' => route('kegiatan.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => route('pengumuman.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => route('kontak'), 'lastmod' => now()->toAtomString(), 'priority' => '0.7'],
            ['loc' => route('pemilu.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.7'],
        ]);

        if (! empty(config('merchandise.items', [])) && Route::has('merchandise')) {
            $urls->push([
                'loc' => route('merchandise'),
                'lastmod' => now()->toAtomString(),
                'priority' => '0.7',
            ]);
        }

        $seenDivisionSlugs = [];
        if ($period) {
            Division::query()->where('period_id', $period->id)->get()->each(function (Division $div) use ($urls, &$seenDivisionSlugs): void {
                $seenDivisionSlugs[$div->slug] = true;
                $urls->push([
                    'loc' => route('divisi.show', $div->slug),
                    'lastmod' => ($div->updated_at ?? now())->toAtomString(),
                    'priority' => '0.7',
                ]);
            });
        }

        Division::query()
            ->when($period, fn ($q) => $q->where('period_id', '!=', $period->id))
            ->orderByDesc('period_id')
            ->orderBy('sort_order')
            ->get()
            ->each(function (Division $div) use ($urls, &$seenDivisionSlugs): void {
                if (isset($seenDivisionSlugs[$div->slug])) {
                    return;
                }
                $seenDivisionSlugs[$div->slug] = true;
                $urls->push([
                    'loc' => route('divisi.show', $div->slug),
                    'lastmod' => ($div->updated_at ?? now())->toAtomString(),
                    'priority' => '0.6',
                ]);
            });

        Activity::query()->published()->latest('event_date')->get()->each(function (Activity $activity) use ($urls): void {
            $urls->push([
                'loc' => route('kegiatan.show', $activity->slug),
                'lastmod' => ($activity->updated_at ?? now())->toAtomString(),
                'priority' => '0.7',
            ]);
        });

        Announcement::query()->published()->latest('published_at')->get()->each(function (Announcement $announcement) use ($urls): void {
            $urls->push([
                'loc' => route('pengumuman.show', $announcement->slug),
                'lastmod' => ($announcement->updated_at ?? now())->toAtomString(),
                'priority' => '0.7',
            ]);
        });

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /pemilu/ballot',
            'Disallow: /pemilu/receipt',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
