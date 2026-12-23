<?php

declare(strict_types=1);

namespace DynamicComponents\DynamicComponents\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \DynamicComponents\DynamicComponents\DynamicComponents
 */
class DynamicComponents extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \DynamicComponents\DynamicComponents\DynamicComponents::class;
    }
}
