<?php

namespace App\Providers;

use App\Events\EmployeeCreated;
use App\Events\EmployeeDeleted;
use App\Events\EmployeeUpdated;
use App\Listeners\LogEmployeeActivity;
use Illuminate\Support\Facades\Event;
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
        // Register event listeners
        Event::listen(EmployeeCreated::class, [LogEmployeeActivity::class, 'handle']);
        Event::listen(EmployeeUpdated::class, [LogEmployeeActivity::class, 'updated']);
        Event::listen(EmployeeDeleted::class, [LogEmployeeActivity::class, 'deleted']);
    }
}
