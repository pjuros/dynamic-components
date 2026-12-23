<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\DynamicTable;

final class Column
{
    public string $title = '';

    public string $field = '';

    /** @var literal-string */
    public string $searchField = '';

    public string $sortField = '';

    public string $headerClass = '';

    public string $cellClass = '';

    public bool $searchable = false;

    public bool $sortable = false;

    public bool $hidden = false;

    public bool $visible = true;

    public static function create(): self
    {
        return new Column;
    }

    public function title(string $value): Column
    {
        $this->title = $value;

        return $this;
    }

    /**
     * @param  literal-string  $field
     * @param  literal-string  $searchField  Trusted SQL expression, never user input.
     */
    public function field(string $field, string $sortField = '', string $searchField = ''): Column
    {
        $this->field = $field;
        $this->searchField = filled($searchField) ? $searchField : $field;
        $this->sortField = filled($sortField) ? $sortField : $field;

        return $this;
    }

    public function headerClass(string $value): Column
    {
        $this->headerClass = $value;

        return $this;
    }

    public function cellClass(string $value): Column
    {
        $this->cellClass = $value;

        return $this;
    }

    public function searchable(): Column
    {
        $this->searchable = true;

        return $this;
    }

    public function sortable(): Column
    {
        $this->sortable = true;

        return $this;
    }

    public function visible(bool $visible = true): Column
    {
        $this->visible = $visible;

        return $this;
    }

    public function hidden(): Column
    {
        $this->hidden = true;

        return $this;
    }
}
