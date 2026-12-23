<?php

declare(strict_types=1);

namespace DynamicComponents\DynamicComponents\Console\Commands;

use Illuminate\Console\Command;

class DynamicComponentsCommand extends Command
{
    /**
     * The command signature.
     */
    protected $signature = 'dynamic-components:placeholder';

    /**
     * The command description.
     */
    protected $description = 'Placeholder Artisan command shipped by the package dynamic-components.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('DynamicComponents placeholder command executed.');

        return self::SUCCESS;
    }
}
