<?php

declare(strict_types=1);

namespace App\Providers;

use App\View\Composers\LayoutComposer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LayoutComposer::class);
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        Carbon::setLocale('de');

        View::composer('layouts.app', LayoutComposer::class);
    }
}
