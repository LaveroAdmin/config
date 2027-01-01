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
        $this->loadUnpublishedMigrations(__DIR__ . '/../database/migrations');

        $this->registerPublishing();

        if ($this->app->runningInConsole()) {
            $this->commands([
                ClearConfigCacheCommand::class,
            ]);
        }

        Config::boot();
    }

    /**
     * Register publishable resources for safe customization.
     *
     * @return void
     */
    protected function registerPublishing(): void
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-config')
            : resource_path('lang/vendor/lavero-admin-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/lavero-admin-config'),
        ], 'lavero-admin-config-views');

        $this->publishes([
            __DIR__ . '/../resources/lang' => $langPath,
        ], 'lavero-admin-config-lang');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'lavero-admin-config-migrations');
    }

    /**
     * Register package migrations that have not been published to the application.
     *
     * @param string $directory Absolute path to the package migrations directory.
     *
     * @return void
     */
    protected function loadUnpublishedMigrations(string $directory): void
    {
        $this->callAfterResolving('migrator', static function ($migrator) use ($directory): void {
            foreach (glob($directory . '/*.php') ?: [] as $file) {
                if (!file_exists(database_path('migrations/' . basename($file)))) {
                    $migrator->path($file);
                }
            }
        });
    }
}
