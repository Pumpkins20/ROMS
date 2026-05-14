<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\BeanRepositoryInterface;
use App\Repositories\BeanRepository;
use App\Repositories\Contracts\RoastBatchRepositoryInterface;
use App\Repositories\RoastBatchRepository;
use App\Repositories\Contracts\DashboardRepositoryInterface;
use App\Repositories\DashboardRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Repository bindings
        $this->app->bind(BeanRepositoryInterface::class, BeanRepository::class);
        $this->app->bind(RoastBatchRepositoryInterface::class, RoastBatchRepository::class);
        $this->app->bind(DashboardRepositoryInterface::class, DashboardRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
