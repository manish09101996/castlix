<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Services\ShortlistService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ShortlistService::class);
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('components.layouts.app', function ($view) {
            if (app()->runningInConsole() && ! app()->runningUnitTests()) {
                return;
            }

            try {
                $shortlistIds = app(ShortlistService::class)->getShortlistedIds();
            } catch (\Throwable) {
                $shortlistIds = [];
            }

            try {
                $siteSettings = SiteSetting::allSettings();
            } catch (\Throwable) {
                $siteSettings = [];
            }

            $view->with('globalShortlistIds', $shortlistIds);
            $view->with('globalShortlistCount', count($shortlistIds));
            $view->with('globalSettings', $siteSettings);
        });
    }
}
