<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\Tests;

use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Pjuros\DynamicComponents\DynamicComponentsServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            DynamicComponentsServiceProvider::class,
        ];
    }
}
