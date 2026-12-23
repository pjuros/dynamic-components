<?php

declare(strict_types=1);

use Pjuros\DynamicComponents\DynamicTable\Column;

it('defaults sorting and searching to the display field', function () {
    $column = Column::create()->field('name');

    expect($column->sortField)->toBe('name')
        ->and($column->searchField)->toBe('name')
        ->and($column->sortable)->toBeFalse()
        ->and($column->searchable)->toBeFalse();
});

it('allows independent sort and search fields without changing the display field', function () {
    $column = Column::create()
        ->field('full_name', 'last_name', 'email')
        ->sortable()
        ->searchable();

    expect($column->field)->toBe('full_name')
        ->and($column->sortField)->toBe('last_name')
        ->and($column->searchField)->toBe('email')
        ->and($column->sortable)->toBeTrue()
        ->and($column->searchable)->toBeTrue();
});
