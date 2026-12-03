<?php

namespace App\Providers;

use App\Models\Election;
use App\Models\OrganizationSetting;
use App\Models\Period;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.*', 'partials.*', 'components.*', 'pages.*'], function ($view): void {
            $request = app()->bound('request') ? request() : null;
            $cacheAttr = '__hmif_view_shared';

            if ($request && $request->attributes->has($cacheAttr)) {
                $view->with($request->attributes->get($cacheAttr));

                return;
            }

            $settings = [];
            $activePeriod = null;
            $openElection = null;

            try {
                if (Schema::hasTable('organization_settings')) {
                    $settings = OrganizationSetting::allCached();
                }
                if (Schema::hasTable('periods')) {
                    $activePeriod = Period::current();
                }
                if (Schema::hasTable('elections')) {
                    $openElection = Election::query()
                        ->where('status', Election::STATUS_OPEN)
                        ->where('starts_at', '<=', now())
                        ->where('ends_at', '>=', now())
                        ->latest('id')
                        ->first();
                }
            } catch (Throwable) {
                // Keep view rendering resilient if database is not yet initialized.
            }

            $shared = [
                'orgSettings' => $settings,
                'activePeriod' => $activePeriod,
                'openElection' => $openElection,
            ];

            if ($request) {
                $request->attributes->set($cacheAttr, $shared);
            }

            $view->with($shared);
        });
    }
}
