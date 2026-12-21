<?php

namespace App\Providers;

use App\Models\PublicPage;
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
        View::composer([
            'welcome',
            'event-show',
            'resultados-index',
            'event-resultados',
            'public-page-show',
        ], function ($view) {
            $footerPublicPages = Schema::hasTable('public_pages')
                ? PublicPage::noRodape()->orderBy('titulo')->get(['titulo', 'slug'])
                : collect();

            $view->with('footerPublicPages', $footerPublicPages);
        });
    }
}
