# Config Manager for LaveroAdmin

Manage dynamic application settings stored in the database and cached permanently in runtime, featuring a 3-column Visual Form Builder studio, tabbed Settings Form with live search and server-side validation, 21 field types, one-click presets, and JSON import/export.

## Requirements

- PHP >= 8.1
- Laravel: ^10.0 | ^11.0 | ^12.0 | ^13.0
- `laveroadmin/laveroadmin`: `^1.0`

## Installation

```bash
composer require laveroadmin/config
php artisan migrate
php artisan admin:import config
```

## Features

- **Visual Form Builder Studio (`/admin/config/builder`):** 3-column studio with categorized Field Palette (click or drag onto canvas), 12-column responsive layout widths (`1/1`, `1/2`, `1/3`), live Field Inspector with two-way preview, visual key-value choices editor with bulk mode, draggable tab reordering, rename/delete tab modals, field duplication, one-click presets, and read-only live preview.
- **21 Field Types:** `text`, `textarea`, `number`, `range`, `switch`, `select`, `radio`, `checkbox`, `tags`, `email`, `url`, `tel`, `password`, `color`, `date`, `datetime`, `image`, `file`, `json` (with live validator, formatter, and optional auto-decode), `code`, and structural `section` headers.
- **Settings Form (`/admin/config`):** Tabbed responsive layout with cross-tab live search, unsaved changes indicator, `Ctrl+S` shortcut, active tab persistence, server-side type & custom Laravel rule validation, reset-to-default buttons, password masking with toggle, live image previews, and 1-click copy for `config('...')` keys.
- **All Keys Table (`/admin/config/table`):** Filterable raw Grid view with password masking and key search.
- **JSON Import & Export:** Download portable schema + values JSON (secrets excluded by default) and import in `merge`, `schema_only`, or `values_only` mode.
- **Presets:** One-click starter packs for Site Identity, Contacts & Social, Mail / SMTP, SEO & Analytics, and Maintenance & Access.
- **Developer API & CLI:** Static helpers `Config::load()`, `Config::all()`, `Config::get()`, `Config::has()`, `Config::set()`, `Config::forget()`, `Config::flush()`, and `php artisan admin:config:clear`.
- **Full Localization:** English and Russian (`en` / `ru`) with light and dark theme support.

## Configuration

Load stored settings into Laravel's config repository inside `app/Providers/AppServiceProvider.php`:

```php
namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use LaveroAdmin\Admin\Config\Config;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $table = config('admin.extensions.config.table', 'admin_config');
        if (Schema::hasTable($table)) {
            Config::load();
        }
    }
}
```

## Usage

Read, write, or flush settings anywhere in your application:

```php
use LaveroAdmin\Admin\Config\Config;

$siteName = config('site.name');
$perPage  = Config::get('site.per_page', 20);
$exists   = Config::has('site.tagline');

Config::set('site.tagline', 'Modern Laravel Admin', [
    'label' => 'Tagline',
    'tab'   => 'General',
    'type'  => 'text',
]);

Config::forget('legacy.option');
Config::flush();
```

Clear cached values from the command line:

```bash
php artisan admin:config:clear
```

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish config
php artisan vendor:publish --tag=lavero-admin-config-views
php artisan vendor:publish --tag=lavero-admin-config-lang
php artisan vendor:publish --tag=lavero-admin-config-migrations
```

## Documentation

Full guide: [docs/extensions/config.md](https://github.com/LaveroAdmin/docs/blob/main/extensions/config.md).

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish config
php artisan vendor:publish --tag=lavero-admin-config-views
php artisan vendor:publish --tag=lavero-admin-config-lang
php artisan vendor:publish --tag=lavero-admin-config-migrations
```

## License

The MIT License (MIT). See [LICENSE](LICENSE).
