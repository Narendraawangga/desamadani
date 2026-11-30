<?php

namespace App\Providers;

use App\Http\Controllers\AdminController;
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
        $periodSettings = AdminController::getPodesPeriodSettings();
        config(['podes.periode_label' => $periodSettings['active_period']]);
        View::share('podesPeriode', $periodSettings['active_period']);
        View::share('availablePodesPeriods', $periodSettings['available_periods']);
    }
}
