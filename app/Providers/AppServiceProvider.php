<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\StockService;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(StockService::class);
    }

    public function boot()
    {
        //
    }
}