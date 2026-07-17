<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            try {
                $view->with('mqttConnectionStatus', Setting::get('mqtt_connection_status', 'disconnected'));
            } catch (\Throwable) {
                // Allow the login page to render before the database has been migrated.
                $view->with('mqttConnectionStatus', 'disconnected');
            }
        });
    }
}
