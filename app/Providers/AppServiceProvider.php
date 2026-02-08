<?php

namespace App\Providers;

use App\Interfaces\LeaveApplicationRepositoryInterface;
use App\Interfaces\AttendanceRepositoryInterface;
use App\Repositories\LeaveApplicationRepository;
use App\Repositories\AttendanceRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LeaveApplicationRepositoryInterface::class, LeaveApplicationRepository::class);
        $this->app->bind(AttendanceRepositoryInterface::class, AttendanceRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
