<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\DynamicTable;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Pjuros\DynamicComponents\Models\DTColumnPreference;

class ColumnPreferenceStore
{
    /**
     * Additional key columns for shared databases, e.g. ['tenant_id' => $tenantId].
     * These must also be part of the database's unique index.
     *
     * @return array<non-empty-string, int|string>
     */
    protected function scope(): array
    {
        return [];
    }

    /** @return non-empty-array<non-empty-string, int|string> */
    private function key(string $table): array
    {
        return ['user_id' => auth()->id(), 'table_class' => $table] + $this->scope();
    }

    /** @return Builder<Model> */
    private function query(): Builder
    {
        /** @var class-string<Model> $model */
        $model = config('dynamic-components.column_preferences.model', DTColumnPreference::class);

        return $model::query();
    }

    private function tablePreferences(): QueryBuilder
    {
        return $this->query()->getModel()->getConnection()->table('dt_table_preferences');
    }

    public function pageSize(string $table): ?int
    {
        $size = $this->tablePreferences()->where($this->key($table))->value('page_size');

        return $size === null ? null : (int) $size;
    }

    public function savePageSize(string $table, int $size): void
    {
        $key = $this->key($table);
        $this->tablePreferences()->upsert([$key + ['page_size' => $size]], array_keys($key), ['page_size']);
    }

    /** @return array<string, array{visible: bool, sort_order: int|null}> */
    public function forTable(string $table): array
    {
        $preferences = $this->query()
            ->where($this->key($table))
            ->orderBy('sort_order')
            ->get(['field', 'visible', 'sort_order']);

        $result = [];
        foreach ($preferences as $preference) {
            $result[$preference->getAttribute('field')] = [
                'visible' => (bool) $preference->getAttribute('visible'),
                'sort_order' => $preference->getAttribute('sort_order'),
            ];
        }

        return $result;
    }

    public function setVisibility(string $table, string $field, bool $visible): void
    {
        $key = $this->key($table) + ['field' => $field];
        $this->query()->upsert([$key + ['visible' => $visible]], array_keys($key), ['visible']);
    }

    /** @param list<Column> $columns */
    public function saveOrder(string $table, array $columns): void
    {
        $key = $this->key($table);
        $rows = [];
        foreach ($columns as $index => $column) {
            $rows[] = $key + [
                'field' => $column->field,
                'visible' => $column->visible,
                'sort_order' => $index,
            ];
        }

        $this->query()->upsert($rows, [...array_keys($key), 'field'], ['sort_order']);
    }

    public function reset(string $table): void
    {
        $this->query()->where($this->key($table))->delete();
    }
}
