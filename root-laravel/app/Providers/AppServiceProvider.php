<?php

namespace App\Providers;

use App\Http\ViewComposers\SettingsComposer;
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
        // Override public_path() untuk hosting yang menggunakan public_html terpisah
        $customPublicPath = env('CUSTOM_PUBLIC_PATH');
        if ($customPublicPath && is_dir($customPublicPath)) {
            $this->app->usePublicPath($customPublicPath);
        }

        // Share settings with all views
        view()->composer('*', SettingsComposer::class);
    }
}
