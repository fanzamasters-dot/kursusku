<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Observers\ActivityObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai tampilan Bootstrap 5
        Paginator::useBootstrapFive();

        // Audit Log otomatis untuk 3 modul
        Course::observe(ActivityObserver::class);
        Participant::observe(ActivityObserver::class);
        Enrollment::observe(ActivityObserver::class);
    }
}
