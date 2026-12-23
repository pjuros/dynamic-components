<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\Models;

use Illuminate\Database\Eloquent\Model;

class DTColumnPreference extends Model
{
    protected $table = 'dt_column_preferences';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
