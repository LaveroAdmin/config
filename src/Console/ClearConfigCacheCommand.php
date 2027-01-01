<?php

namespace LaveroAdmin\Admin\Config\Console;

use Illuminate\Console\Command;
use LaveroAdmin\Admin\Config\Config;

/**
 * Artisan command to clear the forever-cached LaveroAdmin configuration values.
 */
class ClearConfigCacheCommand extends Command
{
    /**
     * Console command signature.
     *
     * @var string
     */
    protected $signature = 'admin:config:clear';

    /**
     * Console command description.
     *
     * @var string
     */
    protected $description = 'Clear the cached LaveroAdmin dynamic configuration values';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        Config::flush();
        $this->info('LaveroAdmin configuration cache cleared.');

        return self::SUCCESS;
    }
}
