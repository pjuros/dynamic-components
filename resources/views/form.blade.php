@use('Pjuros\DynamicComponents\DynamicForm\FieldType')
<div>
    <div class="card">

        <form wire:submit="save">

            <div class="card-header">
                <h2 class="m-0">{{ $title }}</h2>
                <div class="card-actions pe-2">
                    <div class="me-auto text-muted">
                        @if ($editMode && $enableDelete)
                            <button type="button" class="btn p-2" wire:click="delete()" wire:confirm="{{ __('dynamic-components::messages.confirm_delete') }}"><i class="ti ti-trash"></i></button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body">
                @csrf
                <table class="w-100">
                @foreach($fields as $f)
                    <tr wire:key="field-{{ $f->model }}">
                        <td class="text-end pt-1 pb-2 pe-3 w-25" style="vertical-align: top;">{{ $f->label }}:</td>
                        <td class="pb-2">
                            @if($f->readonly)
                                <div style="padding-top: 3px;">{{ $data[$f->model] }}</div>
                            @else
                                @switch($f->type)
                                    @case(FieldType::STRING)
                                    @case(FieldType::CURRENCY)
                                        <input type="text" class="form-control {{ $f->cssClass }}" placeholder="" wire:model="data.{{ $f->model }}">
                                        @break
                                    @case(FieldType::SELECT)
                                        <select class="form-select {{ $f->cssClass }}" wire:model="data.{{ $f->model }}">
                                            @foreach ($f->options as $option)
                                                <option value="{{ $option["id"] }}">{{ $option["name"] }}</option>
                                            @endforeach
                                        </select>
                                        @break
                                    @case(FieldType::DATE)
                                        <x-dynamic-components::date-picker wire:model="data.{{ $f->model }}" id="{{ $f->model }}" :date-format="$dateFormat" :date-locale="$dateLocale" :css-class="$f->cssClass" />
                                        @break
                                    @case(FieldType::TEXT)
                                        <textarea class="form-control {{ $f->cssClass }}" rows="{{ ($f->data != null) ? $f->data : 4 }}" wire:model="data.{{ $f->model }}"></textarea>
                                        @break
                                    @case(FieldType::PASSWORD)
                                        <input type="password" class="form-control {{ $f->cssClass }}" placeholder="" wire:model="data.{{ $f->model }}">
                                        @break
                                    @case(FieldType::CHECKBOX)
                                        <input class="form-check-input {{ $f->cssClass }}" type="checkbox" wire:model="data.{{ $f->model }}">
                                        @break
                                    @case(FieldType::MULTISELECT)
                                        <div class="tags-list">
                                            <button type="button" class="tag tag-md cursor-pointer" data-bs-toggle="modal" data-bs-target="#modal-multiselect-{{ $this->getId() }}-{{ $f->model }}" aria-label="{{ __('dynamic-components::messages.select_value') }}"><i class="ti ti-plus"></i></button>
                                            @foreach($multiselect[$f->model] as $msv)
                                                <span class="tag tag-md" wire:key="selected-{{ $f->model }}-{{ $msv['id'] }}"><i class="ti {{ $f->data[2] ?? '' }}"></i>{{ $msv['value'] }}<button type="button" class="btn-close" wire:click="removeFromMultiselect(@js($f->model), @js($msv['id']))"></button></span>
                                            @endforeach
                                        </div>
                                        @break
                                @endswitch
                            @endif
                            @error('data.'.$f->model) <span class="text-danger">{{ $message }}</span> @enderror
                        </td>
                    </tr>
                @endforeach
                </table>
            </div>

            <div class="card-footer p-3">
                <div class="d-flex">
                    <a href="{{ route($routeAfterClose, $navigationParams) }}" class="btn btn-default btn-md" wire:loading.remove wire:navigate>
                        {{ $editMode ? __('dynamic-components::messages.close') : __('dynamic-components::messages.cancel') }}
                    </a>
                    <button class="btn btn-primary btn-md ms-auto" type="submit" wire:loading.class="btn-loading">
                        {{ $editMode ? __('dynamic-components::messages.save_changes') : __('dynamic-components::messages.save') }}
                    </button>
                </div>
            </div>

        </form>

        @foreach($fields as $f)
            @if($f->isMultiselect() && ! $f->readonly)
                <div wire:ignore.self wire:key="modal-{{ $f->model }}" class="modal" id="modal-multiselect-{{ $this->getId() }}-{{ $f->model }}" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ __('dynamic-components::messages.select_value') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dynamic-components::messages.close') }}"></button>
                            </div>
                            <div class="modal-body">
                                <div class="btn-list">
                                @foreach ($f->options as $option)
                                    <button wire:key="option-{{ $f->model }}-{{ $option['id'] }}" class="btn btn-md @if(in_array($option['id'], $data[$f->model])) btn-dark @endif" wire:click="clickOnMultiselect(@js($f->model), @js($option['id']))">
                                        <i class="ti {{ $f->data[2] ?? '' }} pe-1"></i>{{ $option["name"] }}
                                    </button>
                                @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

    </div>
</div>
