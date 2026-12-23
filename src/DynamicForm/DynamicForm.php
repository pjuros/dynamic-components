<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\DynamicForm;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

abstract class DynamicForm extends Component
{
    #[Locked]
    public string $rowId = '0';

    /** @var array<string, mixed> */
    public array $data = [];

    /** @var array<string, list<array{id: int|string, value: string}>> */
    #[Locked]
    public array $multiselect = [];

    /** @var view-string */
    protected string $formTemplate = 'dynamic-components::form';

    protected string $logTag = 'DYNAMIC_FORM';

    #[Locked]
    public string $idField = 'id';

    protected string $titleField = 'id';

    /** @var class-string<Model> */
    protected string $model;

    protected string $title = '';

    protected string $titleEdit = '';

    #[Locked]
    public string $dateFormat = '';

    #[Locked]
    public string $dateLocale = '';

    protected string $routeAfterCreate = '';

    protected string $routeAfterEdit = '';

    protected string $routeAfterClose = 'home';

    /** @var array<string, string> */
    protected array $validationAttributes = [];

    #[Locked]
    public bool $editMode = false;

    /** @var array<string, int|string> */
    #[Locked]
    public array $navigationParams = [];

    protected bool $enableDelete = false;

    /** @var list<Field>|null */
    private ?array $resolvedFields = null;

    /** @return list<Field> */
    abstract public function fields(): array;

    /** @return list<Field> */
    private function formFields(): array
    {
        return $this->resolvedFields ??= $this->fields();
    }

    public function mount(): void
    {
        $this->dateFormat = $this->dateFormat ?: config('dynamic-components.date_format');
        $this->dateLocale = $this->dateLocale ?: config('dynamic-components.date_locale');
        $this->navigationParams = [$this->idField => $this->rowId];
        $this->editMode = $this->rowId !== '0';

        $row = null;

        if ($this->editMode) {
            $row = $this->findRow();

            if (! $row) {
                $this->missingRow();

                return;
            }

            $this->authorizeRow('view', $row);
            $this->title = $row->getAttribute($this->titleField).$this->titleEdit;
        } else {
            $this->authorizeRow('create');
        }

        foreach ($this->formFields() as $field) {
            $value = $field->default;

            if ($row && ! $field->isPassword()) {
                $value = $row->getAttribute($field->model);
                $value = match ($field->type) {
                    FieldType::DATE => filled($value) ? $value->format($this->dateFormat) : null,
                    FieldType::CURRENCY => $this->formatCurrencyForDisplay($value),
                    default => $value,
                };
            } elseif ($field->isSelect() && $value === null) {
                $value = $field->options[0]['id'] ?? null;
            }

            $this->data[$field->model] = $value;

            if ($field->isMultiselect()) {
                $this->data[$field->model] ??= [];
                $this->setMultiselectValues($field);
            }
        }
    }

    private function findRow(): ?Model
    {
        return $this->model::query()->where($this->idField, $this->rowId)->first();
    }

    protected function authorizeRow(string $ability, ?Model $row = null): void
    {
        if (Gate::getPolicyFor($this->model)) {
            Gate::authorize($ability, $row ?? $this->model);
        }
    }

    private function missingRow(): RedirectResponse
    {
        session()->flash('danger', __('dynamic-components::messages.no_data'));

        return redirect()->route($this->routeAfterClose, $this->navigationParams);
    }

    public function clickOnMultiselect(string $model, int|string $id): void
    {
        $field = $this->multiselectField($model);

        if (in_array($id, $this->data[$model])) {
            $this->removeFromMultiselect($model, $id);

            return;
        }

        abort_unless(in_array($id, array_column($field->options, 'id')), 422);
        $this->data[$model][] = $id;
        $this->setMultiselectValues($field);
    }

    public function removeFromMultiselect(string $model, int|string $id): void
    {
        $field = $this->multiselectField($model);
        $this->data[$model] = array_values(array_diff($this->data[$model], [$id]));
        $this->setMultiselectValues($field);
    }

    private function multiselectField(string $model): Field
    {
        foreach ($this->formFields() as $field) {
            if ($field->model === $model && $field->isMultiselect() && ! $field->readonly) {
                return $field;
            }
        }

        abort(422);
    }

    private function setMultiselectValues(Field $field): void
    {
        $labels = array_column($field->options, 'name', 'id');
        $this->multiselect[$field->model] = [];
        foreach ($this->data[$field->model] as $id) {
            abort_unless(is_int($id) || is_string($id), 422);
            $label = $labels[$id] ?? (string) $id;

            if (isset($labels[$id], $field->data[0], $field->data[1])) {
                $label = $field->data[0]::{$field->data[1]}($id);
            }

            $this->multiselect[$field->model][] = ['id' => $id, 'value' => $label];
        }
    }

    public function setValidationAttributes(): void
    {
        foreach ($this->formFields() as $field) {
            $this->validationAttributes['data.'.$field->model] = $field->label;
        }
    }

    /** @return array<string, string|list<mixed>> */
    public function getValidationRules(): array
    {
        $rules = [];
        foreach ($this->formFields() as $field) {
            if ($field->readonly) {
                continue;
            }

            $key = 'data.'.$field->model;
            $rules[$key] = $field->validation;

            if ($field->isMultiselect()) {
                $rules[$key] = $field->validation === '' ? 'array' : 'array|'.$field->validation;
                $rules[$key.'.*'] = [Rule::in(array_column($field->options, 'id'))];
            }
        }

        return $rules;
    }

    public function beforeNewSave(Model &$row): void {}

    public function afterNewSave(Model $row): void {}

    public function save(): mixed
    {
        $row = $this->editMode ? $this->findRow() : new $this->model;

        if (! $row) {
            return $this->missingRow();
        }

        $this->authorizeRow($this->editMode ? 'update' : 'create', $this->editMode ? $row : null);
        $this->setValidationAttributes();
        $displayData = $this->data;

        try {
            $this->normalizeCurrencyFields();
            $validated = $this->validate($this->getValidationRules())['data'] ?? [];
        } finally {
            $this->data = $displayData;
        }

        if (! $this->editMode) {
            $this->beforeNewSave($row);
        }

        foreach ($this->formFields() as $field) {
            if ($field->readonly) {
                continue;
            }

            $value = array_key_exists($field->model, $validated) ? $validated[$field->model] : $field->default;

            if ($field->isDate()) {
                $value = filled($value) ? Carbon::createFromFormat($this->dateFormat, $value) : null;
            }

            $row->setAttribute($field->model, $value);
        }

        if (! $row->save()) {
            session()->flash('danger', __('dynamic-components::messages.error_save'));

            return null;
        }

        if (! $this->editMode) {
            $this->afterNewSave($row);
        }

        $this->logChange($this->editMode ? 'EDIT' : 'NEW', $row);
        session()->flash('success', $this->editMode
            ? __('dynamic-components::messages.data_saved')
            : __('dynamic-components::messages.new_data_created'));
        $route = $this->editMode ? $this->routeAfterEdit : $this->routeAfterCreate;

        return redirect()->route($route ?: $this->routeAfterClose, $this->navigationParams);
    }

    public function delete(): ?RedirectResponse
    {
        abort_unless($this->editMode && $this->enableDelete, 403);
        $row = $this->findRow();

        if (! $row) {
            return $this->missingRow();
        }

        $this->authorizeRow('delete', $row);

        if (! $row->delete()) {
            session()->flash('danger', __('dynamic-components::messages.error_delete'));

            return null;
        }

        $this->logChange('DELETE', $row);
        session()->flash('success', __('dynamic-components::messages.data_deleted'));

        return redirect()->route($this->routeAfterClose, $this->navigationParams);
    }

    protected function logChange(string $action, Model $row): void
    {
        if (config('dynamic-components.log_changes')) {
            Log::info($this->logTag.' '.$action, ['model_id' => $row->getKey(), 'user_id' => auth()->id()]);
        }
    }

    public function render(): View
    {
        return view($this->formTemplate, [
            'fields' => $this->formFields(),
            'title' => $this->title,
            'routeAfterClose' => $this->routeAfterClose,
            'navigationParams' => $this->navigationParams,
            'enableDelete' => $this->enableDelete,
        ]);
    }

    protected function normalizeCurrencyFields(): void
    {
        foreach ($this->formFields() as $field) {
            $value = $this->data[$field->model] ?? null;

            if (! $field->isCurrency() || ! is_string($value)) {
                continue;
            }

            $normalized = str_replace([' ', config('dynamic-components.thousands_separator')], '', trim($value));
            $normalized = str_replace(config('dynamic-components.decimal_separator'), '.', $normalized);

            if (is_numeric($normalized)) {
                $this->data[$field->model] = $normalized;
            }
        }
    }

    protected function formatCurrencyForDisplay(mixed $value): mixed
    {
        if (! is_numeric($value)) {
            return $value;
        }

        return number_format((float) $value, 2, config('dynamic-components.decimal_separator'), config('dynamic-components.thousands_separator'));
    }
}
