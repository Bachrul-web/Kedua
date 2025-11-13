<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        Gate::policy(\App\Models\KalingData::class, \App\Policies\KalingDataPolicy::class);
        Gate::policy(\App\Models\PkkData::class, \App\Policies\PkkDataPolicy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
    }
}
