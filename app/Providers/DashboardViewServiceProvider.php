<?php

namespace App\Providers;

use App\Models\ImageProperty;
use App\Models\Profil;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class DashboardViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Share data with all dashboard views
        View::composer('dashboard.layouts.main', function ($view) {
            $properties = ImageProperty::all();
            $profils = Profil::all();
            
            $view->with('properties', $properties)
                 ->with('profils', $profils);
        });
    }
}
