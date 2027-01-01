<?php

namespace LaveroAdmin\Admin\Config;

use Illuminate\Support\ServiceProvider;
use LaveroAdmin\Admin\Config\Console\ClearConfigCacheCommand;

/**
 * Service provider registering views, translations, migrations, commands, and routes.
 */
class ConfigServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the Config extension services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'lavero-admin-config');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'lavero-admin-config');

        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
            $this->commands([
                ClearConfigCacheCommand::class,
            ]);
        }

        Config::boot();
    }
}
