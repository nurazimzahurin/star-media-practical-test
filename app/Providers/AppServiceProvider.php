<?php

namespace App\Providers;

use App\Models\ConsentVersion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (Schema::hasTable('consent_versions')) {
            $current_consent = ConsentVersion::select(['version'])
                ->orderByDesc('version')
                ->first();
            if (!isset($current_consent)) {
                $current_consent = new ConsentVersion([
                    'version' => 1,
                    'title'   => '',
                    'content' => '',
                ]);
            }

            View::composer('*', function ($view) use ($current_consent) {
                $view->with('consentVersion', $current_consent->version);
            });

            View::composer(['privacy', 'terms'], function ($view) use ($current_consent) {
                $page = $view->getName();

                $consent = ConsentVersion::where('version', $current_consent->version)
                    ->forPage($page)
                    ->first() ?? $current_consent;

                $view->with('consentTitle', $consent->title ?? '');
                $view->with('consentContent', $consent->content ?? '');
            });
        }
    }
}
