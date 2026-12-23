<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\DynamicForm;

final class Field
{
    public string $label = '';

    public FieldType $type = FieldType::STRING;

    public string $model = '';

    public string $validation = '';

    /** @var array<int, array{id: int|string, name: string}> */
    public array $options = [];

    public mixed $default = null;

    public bool $readonly = false;

    public string $cssClass = '';

    public mixed $data = null;

    public static function create(): self
    {
        return new Field;
    }

    public function label(string $value): Field
    {
        $this->label = $value;

        return $this;
    }

    public function type(FieldType $value): Field
    {
        $this->type = $value;

        return $this;
    }

    public function model(string $value): Field
    {
        $this->model = $value;

        return $this;
    }

    public function validation(string $value): Field
    {
        $this->validation = $value;

        return $this;
    }

    public function default(mixed $value): Field
    {
        $this->default = $value;

        return $this;
    }

    public function readonly(): Field
    {
        $this->readonly = true;

        return $this;
    }

    /** @param array<int, array{id: int|string, name: string}> $value */
    public function options(array $value): Field
    {
        $this->options = $value;

        return $this;
    }

    public function cssClass(string $value): Field
    {
        $this->cssClass = $value;

        return $this;
    }

    public function data(mixed $value): Field
    {
        $this->data = $value;

        return $this;
    }

    public function isDate(): bool
    {
        return $this->type == FieldType::DATE;
    }

    public function isSelect(): bool
    {
        return $this->type == FieldType::SELECT;
    }

    public function isCurrency(): bool
    {
        return $this->type == FieldType::CURRENCY;
    }

    public function isPassword(): bool
    {
        return $this->type == FieldType::PASSWORD;
    }

    public function isMultiselect(): bool
    {
        return $this->type == FieldType::MULTISELECT;
    }
}
