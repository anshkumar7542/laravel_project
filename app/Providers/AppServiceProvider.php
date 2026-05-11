<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // UNIT II: Sharing data across all Blade views.
        View::share('sharedProjectName', 'Customer Experience Management System');

        // UNIT IV: Localization. Locale is stored in session by syllabus routes.
        if (! app()->runningInConsole() && session()->has('locale')) {
            App::setLocale(session('locale'));
        }
    }
}
