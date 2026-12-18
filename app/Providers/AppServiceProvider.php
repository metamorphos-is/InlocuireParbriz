<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Reîncercare la conectarea MySQL (erori 500 intermitente pe Hostinger la cereri simultane).
        $this->app->bind('db.connector.mysql', \App\Database\ResilientMySqlConnector::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
