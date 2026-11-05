<?php

namespace App\Providers;

use App\Models\Reservation;
use App\Policies\V1\ReservationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        // Register the reservation policy.
        Gate::policy(
            Reservation::class,
            ReservationPolicy::class
        );
    }
}
