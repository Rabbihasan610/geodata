<?php

namespace GeoData;

use Illuminate\Support\Facades\Blade;
use GeoData\Console\SyncGeoDataCommand;
use Illuminate\Support\ServiceProvider;
use GeoData\View\Components\LocationSelector;

class GeoDataServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/Database/migrations');
        $this->loadRoutesFrom(__DIR__.'/routes.php');

        if ($this->app->runningInConsole()) {
            $this->commands([
                SyncGeoDataCommand::class,
            ]);
        }

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'geodata');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/geodata'),
        ], 'geodata-views');

        Blade::component('geodata-location-selector', LocationSelector::class);
    }

    public function register()
    {
        //
    }
}
