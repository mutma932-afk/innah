<?php

namespace App\Providers;

use App\Contracts\KodePengambilanGeneratorInterface;
use App\Services\KodePengambilanService;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Dependency Inversion (PBO): bind interface ke implementasi konkret
        $this->app->bind(
            KodePengambilanGeneratorInterface::class,
            KodePengambilanService::class
        );
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
    }
}
