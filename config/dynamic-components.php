<?php

declare(strict_types=1);

use Pjuros\DynamicComponents\Models\DTColumnPreference;

return [
    'column_preferences' => [
        'enabled' => true,
        'model' => DTColumnPreference::class,
    ],

    'date_format' => 'd.m.Y',
    'date_locale' => 'default',
    'decimal_separator' => ',',
    'thousands_separator' => '.',
    'log_changes' => false,
];
