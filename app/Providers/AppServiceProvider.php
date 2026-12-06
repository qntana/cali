<?php
namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        // Profil cafe tersedia di halaman customer (lazy, aman saat migrate)
        View::composer(['home', 'start', 'layouts.app'], function ($view) {
            static $cafe = false;
            if ($cafe === false) $cafe = \App\Models\CafeProfile::first();
            $view->with('cafe', $cafe);
        });
    }
}
