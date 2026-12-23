<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Pjuros\DynamicComponents\DynamicComponents
 */
class DynamicComponents extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Pjuros\DynamicComponents\DynamicComponents::class;
    }
}
