<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents;

use Illuminate\Support\ServiceProvider;
use Pjuros\DynamicComponents\Console\Commands\DynamicComponentsCommand;

class DynamicComponentsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/dynamic-components.php', 'dynamic-components');

        $this->app->singleton(DynamicComponents::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/dynamic-components.php');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'dynamic-components');

        $this->loadTranslationsFrom(__DIR__.'/../lang', 'dynamic-components');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/dynamic-components.php' => config_path('dynamic-components.php'),
        ], ['dynamic-components', 'dynamic-components-config']);

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/dynamic-components'),
        ], ['dynamic-components', 'dynamic-components-views']);

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/dynamic-components'),
        ], ['dynamic-components', 'dynamic-components-lang']);

        $this->publishes([
            __DIR__.'/../public' => public_path('vendor/dynamic-components'),
        ], ['dynamic-components', 'dynamic-components-assets']);

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['dynamic-components', 'dynamic-components-migrations']);

        $tableMigration = '2026_12_24_000000_create_dt_table_preferences_table.php';
        $this->publishesMigrations([
            __DIR__.'/../database/migrations/'.$tableMigration => database_path('migrations/'.$tableMigration),
        ], 'dynamic-components-table-preferences-migration');

        $this->commands([
            DynamicComponentsCommand::class,
        ]);
    }
}
