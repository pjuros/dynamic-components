<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\DynamicTable;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

abstract class DynamicTable extends Component
{
    use WithPagination;

    /** @var view-string */
    #[Locked]
    public string $tableTemplate = 'dynamic-components::table';

    #[Locked]
    public string $paginatorTemplate = 'dynamic-components::paginator';

    public string $cardClass = 'card';

    public string $tableClass = '';

    public string $rowClass = '';

    #[Locked]
    public int $pageSize = 15;

    /** @var list<positive-int> */
    protected array $pageSizes = [5, 10, 15, 20, 25, 50];

    /** @var list<positive-int>|null */
    #[Locked]
    public ?array $pageSizeOptions = null;

    #[Locked]
    public bool $enableRowClick = false;

    public string $search = '';

    #[Locked]
    public string $sortColumn = 'id';

    /** @var 'asc'|'desc' */
    #[Locked]
    public string $sortDirection = 'desc';

    #[Locked]
    public string $docExcelRoute = '';

    public function mount(): void
    {
        if (! $this->preferencesEnabled() || $this->pageSizes === []) {
            return;
        }

        $saved = app(ColumnPreferenceStore::class)->pageSize(static::class);

        if ($saved !== null && in_array($saved, $this->pageSizes, true)) {
            $this->pageSize = $saved;
        } elseif (! in_array($this->pageSize, $this->pageSizes, true)) {
            $this->pageSize = $this->pageSizes[0];
        }
    }

    /** @return list<positive-int> */
    private function allowedPageSizes(): array
    {
        // Livewire only persists public properties after the initial render.
        return $this->pageSizeOptions ??= $this->pageSizes;
    }

    public function setPageSize(int $size): void
    {
        abort_unless($this->preferencesEnabled(), 403);
        abort_unless($size > 0 && in_array($size, $this->allowedPageSizes(), true), 422);

        app(ColumnPreferenceStore::class)->savePageSize(static::class, $size);
        $this->pageSize = $size;
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function rowLink(): Closure
    {
        return static fn (Model $model): string => '';
    }

    public function rowFormatter(): Closure
    {
        return static fn (Model $model): string => '';
    }

    /** @return array<string, Closure> */
    public function dataFormatters(): array
    {
        return [];
    }

    /** @return array<string, Closure> */
    public function cellFormatters(): array
    {
        return [];
    }

    /** @return list<Column> */
    abstract public function columns(): array;

    /** @return Builder<covariant Model> */
    abstract public function query(): Builder;

    /** @return array<string, Column> */
    private function selectableColumns(): array
    {
        $columns = [];
        foreach ($this->columns() as $column) {
            if (! $column->hidden) {
                $columns[$column->field] = $column;
            }
        }

        return $columns;
    }

    private function preferencesEnabled(): bool
    {
        return config('dynamic-components.column_preferences.enabled', true) && auth()->check();
    }

    public function setColumnVisibility(string $field, bool $visible): void
    {
        abort_unless($this->preferencesEnabled(), 403);
        abort_unless(isset($this->selectableColumns()[$field]), 422);

        app(ColumnPreferenceStore::class)->setVisibility(static::class, $field, $visible);
    }

    public function pageLoaded(int $page): void {}

    /** @return Builder<covariant Model> */
    public function queryWithSearch(): Builder
    {
        $queryWithSearch = $this->query();

        if ($this->search != '') {
            $queryWithSearch->where(function (Builder $query): void {
                foreach ($this->columns() as $column) {
                    if ($column->searchable) {
                        $query->orWhereRaw('UPPER('.$column->searchField.') LIKE ?', ['%'.mb_strtoupper($this->search).'%']);
                    }
                }
            });
        }

        return $queryWithSearch;
    }

    /** @return array<int|string, mixed> */
    public function getQueryString(): array
    {
        return array_merge(['sortColumn', 'sortDirection'], $this->queryString ?? []);
    }

    public function sortBy(string $field): void
    {
        $sortable = array_filter($this->selectableColumns(), fn (Column $column): bool => $column->sortable);
        abort_unless(in_array($field, array_column($sortable, 'sortField'), true), 422);

        $this->resetPage();

        if ($this->sortColumn == $field) {
            $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $field;
            $this->sortDirection = 'asc';
        }
    }

    /** @return LengthAwarePaginator<int, Model> */
    private function getData(): LengthAwarePaginator
    {
        $data = $this->queryWithSearch()->orderBy($this->sortColumn, $this->sortDirection)->paginate($this->pageSize);
        $this->pageLoaded($data->currentPage());

        return $data;
    }

    public function resetColumnPreferences(): void
    {
        abort_unless($this->preferencesEnabled(), 403);

        app(ColumnPreferenceStore::class)->reset(static::class);
    }

    /** @return array<string, Column> */
    private function orderedColumns(): array
    {
        $columns = $this->selectableColumns();

        if (! $this->preferencesEnabled()) {
            return $columns;
        }

        $ordered = [];
        foreach (app(ColumnPreferenceStore::class)->forTable(static::class) as $field => $preference) {
            if (! isset($columns[$field])) {
                continue;
            }

            $columns[$field]->visible($preference['visible']);

            if ($preference['sort_order'] !== null) {
                $ordered[$field] = $columns[$field];
            }
        }

        return $ordered + $columns;
    }

    public function reorderColumn(string $field, int $position): void
    {
        abort_unless($this->preferencesEnabled(), 403);

        $columns = $this->orderedColumns();
        abort_unless(isset($columns[$field]) && $position >= 0 && $position < count($columns), 422);

        $moved = $columns[$field];
        unset($columns[$field]);
        $ordered = array_values($columns);
        array_splice($ordered, $position, 0, [$moved]);

        app(ColumnPreferenceStore::class)->saveOrder(static::class, $ordered);
    }

    public function render(): View
    {
        $columns = $this->orderedColumns();
        $data = $this->getData();

        return view($this->tableTemplate, [
            'preferencesEnabled' => $this->preferencesEnabled(),
            'pageSizes' => $this->allowedPageSizes(),
            'columnOptions' => $columns,
            'columns' => array_filter($columns, fn (Column $column): bool => $column->visible),
            'rowFormatter' => $this->rowFormatter(),
            'rowLink' => $this->rowLink(),
            'cellFormatters' => $this->cellFormatters(),
            'dataFormatters' => $this->dataFormatters(),
            'data' => $data,
            'total' => $this->search === '' ? $data->total() : $this->query()->count(),
        ]);
    }
}
