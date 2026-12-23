<?php

declare(strict_types=1);

use DynamicComponents\DynamicComponents\DynamicComponents;

it('resolves the singleton', function () {
    expect(app(DynamicComponents::class))->toBeInstanceOf(DynamicComponents::class);
});

it('returns the same instance from the container', function () {
    expect(app(DynamicComponents::class))->toBe(app(DynamicComponents::class));
});

it('merges the package config', function () {
    expect(config('dynamic-components.placeholder'))->toBe('default');
});

it('loads the package translations', function () {
    expect(trans('dynamic-components::messages.placeholder'))->toBe('DynamicComponents placeholder translation.');
});

it('loads the package views', function () {
    expect(view()->exists('dynamic-components::placeholder'))->toBeTrue();
});

it('registers the artisan command', function () {
    $this->artisan('dynamic-components:placeholder')
        ->expectsOutputToContain('DynamicComponents placeholder command executed.')
        ->assertSuccessful();
});
