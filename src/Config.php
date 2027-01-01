<?php

namespace LaveroAdmin\Admin\Config;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use LaveroAdmin\Admin\Admin;
use LaveroAdmin\Admin\Extension;

/**
 * LaveroAdmin Config extension bootstrapper and runtime configuration API.
 */
class Config extends Extension
{
    /**
     * Load database configuration values into Laravel config (cached forever until changed).
     *
     * @return void
     */
    public static function load(): void
    {
        try {
            $all = static::all();

            if (!empty($all)) {
                config($all);
            }
        } catch (\Throwable) {
            // Ignore if database or table does not exist yet before migrations run
        }
    }

    /**
     * Return all cached configuration values indexed by key.
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return Cache::rememberForever(ConfigModel::CACHE_KEY, function (): array {
            $model = new ConfigModel();
            $connection = $model->getConnectionName() ?: config('admin.database.connection') ?: config('database.default');
            $table = $model->getTable();
            $schema = Schema::connection($connection);

            if (!$schema->hasTable($table)) {
                return [];
            }

            $hasType = $schema->hasColumn($table, 'type');
            $hasOptions = $schema->hasColumn($table, 'options');

            $cols = ['name', 'value'];
            if ($hasType) {
                $cols[] = 'type';
            }
            if ($hasOptions) {
                $cols[] = 'options';
            }

            $result = [];
            foreach (ConfigModel::all($cols) as $config) {
                if ($hasType && $config->type === 'section') {
                    continue;
                }
                $result[$config->name] = $hasType ? $config->getTypedValue() : $config->value;
            }

            return $result;
        });
    }

    /**
     * Retrieve a setting value by key, loading the cache if necessary.
     *
     * @param string $key     Configuration key.
     * @param mixed  $default Default value returned when key is missing.
     *
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::all();

        if (array_key_exists($key, $all)) {
            return $all[$key];
        }

        return config($key, $default);
    }

    /**
     * Determine whether a non-structural configuration key exists in database.
     *
     * @param string $key Configuration key.
     *
     * @return bool
     */
    public static function has(string $key): bool
    {
        return ConfigModel::query()
            ->where('name', $key)
            ->where('type', '!=', 'section')
            ->exists();
    }

    /**
     * Create or update a configuration record and refresh runtime config and cache.
     *
     * @param string               $key        Configuration key.
     * @param mixed                $value      Setting value.
     * @param array<string, mixed> $attributes Optional extra attributes (`label`, `tab`, `type`, `options`, `description`, `sort`).
     *
     * @return ConfigModel
     */
    public static function set(string $key, mixed $value, array $attributes = []): ConfigModel
    {
        $model = ConfigModel::updateOrCreate(
            ['name' => $key],
            array_merge($attributes, ['value' => $value])
        );

        static::flush();

        if (!$model->isStructural()) {
            config([$key => $model->getTypedValue()]);
        }

        return $model;
    }

    /**
     * Delete a configuration key from database and invalidate the cache.
     *
     * @param string $key Configuration key.
     *
     * @return bool
     */
    public static function forget(string $key): bool
    {
        $deleted = ConfigModel::where('name', $key)->delete() > 0;

        if ($deleted) {
            static::flush();
        }

        return $deleted;
    }

    /**
     * Clear the cached configuration snapshot.
     *
     * @return void
     */
    public static function flush(): void
    {
        ConfigModel::flushCache();
    }

    /**
     * Bootstrap this extension.
     *
     * @return void
     */
    public static function boot(): void
    {
        static::registerRoutes();

        Admin::extend('config', __CLASS__);
    }

    /**
     * Register admin routes for the Settings Form, Visual Form Builder, Table, and Import/Export.
     *
     * @return void
     */
    protected static function registerRoutes(): void
    {
        parent::routes(function ($router) {
            /* @var \Illuminate\Routing\Router $router */
            $prefix = config('admin.extensions.config.name', 'config');
            $controller = config('admin.extensions.config.controller', 'LaveroAdmin\Admin\Config\ConfigController');

            $router->get("{$prefix}/table", "{$controller}@table")->name('config.table');
            $router->post("{$prefix}/save-form", "{$controller}@saveForm")->name('config.save-form');
            $router->post("{$prefix}/flush-cache", "{$controller}@flushCache")->name('config.flush-cache');
            $router->get("{$prefix}/export", "{$controller}@export")->name('config.export');
            $router->post("{$prefix}/import", "{$controller}@import")->name('config.import');

            $router->get("{$prefix}/builder", "{$controller}@builder")->name('config.builder');
            $router->post("{$prefix}/builder/save-field", "{$controller}@saveField")->name('config.builder.save-field');
            $router->post("{$prefix}/builder/duplicate-field", "{$controller}@duplicateField")->name('config.builder.duplicate-field');
            $router->post("{$prefix}/builder/save-order", "{$controller}@saveOrder")->name('config.builder.save-order');
            $router->post("{$prefix}/builder/delete-field", "{$controller}@deleteField")->name('config.builder.delete-field');
            $router->post("{$prefix}/builder/rename-tab", "{$controller}@renameTab")->name('config.builder.rename-tab');
            $router->post("{$prefix}/builder/delete-tab", "{$controller}@deleteTab")->name('config.builder.delete-tab');
            $router->post("{$prefix}/builder/apply-preset", "{$controller}@applyPreset")->name('config.builder.apply-preset');

            $router->resource($prefix, $controller);
        });
    }

    /**
     * Import the default menu item and permission entry for this extension.
     *
     * @return void
     */
    public static function import(): void
    {
        parent::createMenu('Config', 'config', 'icon-toggle-on');

        parent::createPermission('Admin Config', 'ext.config', 'config*');
    }
}
