<?php

declare(strict_types=1);

namespace DynamicComponents\DynamicComponents\Tests;

use DynamicComponents\DynamicComponents\DynamicComponentsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            DynamicComponentsServiceProvider::class,
        ];
    }
}
