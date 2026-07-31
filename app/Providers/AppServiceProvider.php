<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// 1. Import the Paginator class
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 2. Force simple semantic styling
        Paginator::useBootstrapFive();
    }
}
