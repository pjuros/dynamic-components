<div>
    <div class="{{ $cardClass }}">
        <div class="card-header">
            <table class="w-100">
                <tr>
                    <td style="width: 175px;">
                        <div class="input-group">
                            <span class="input-group-text p-1"><i class="ti ti-search"></i></span>
                            <input type="text" class="form-control form-control-sm" wire:model.live.debounce.250ms="search"/>
                            @if ($search != '') <button class="btn btn-sm " type="button" wire:click="clearSearch()"><i class="ti ti-x"></i></button> @endif
                            @if ($docExcelRoute != '') <a href="{{ route($docExcelRoute) }}" class="btn btn-sm ms-2 pe-2"><i class="ti ti-file-spreadsheet text-green me-1"></i>excel</a> @endif
                        </div>
                    </td>
                    {{ $data->links($paginatorTemplate, ['total' => $total]) }}
                    @if ($preferencesEnabled)
                        @if ($pageSizes)
                            <td class="w-1 ps-2">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-icon" data-bs-toggle="dropdown"
                                            aria-expanded="false" wire:ignore.self
                                            aria-label="{{ __('dynamic-components::messages.page_size') }}: {{ $pageSize }}"
                                            title="{{ __('dynamic-components::messages.page_size') }}: {{ $pageSize }}">
                                        {{ $pageSize }}
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" wire:ignore.self>
                                        <div class="dropdown-header">{{ __('dynamic-components::messages.page_size') }}</div>
                                        @foreach ($pageSizes as $size)
                                            <button type="button" @class(['dropdown-item', 'active' => $size === $pageSize])
                                                    wire:click="setPageSize({{ $size }})" aria-pressed="{{ $size === $pageSize ? 'true' : 'false' }}">
                                                {{ $size }}
                                                @if ($size === $pageSize)
                                                    <i class="ti ti-check ms-auto" aria-hidden="true"></i>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </td>
                        @endif
                        <td class="w-1 ps-2">
                            <div class="dropdown">
                                <button type="button" class="btn btn-sm btn-icon" data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside" aria-expanded="false" wire:ignore.self
                                        aria-label="{{ __('dynamic-components::messages.columns') }}" title="{{ __('dynamic-components::messages.columns') }}">
                                    <i class="ti ti-columns" aria-hidden="true"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end overflow-auto" style="max-height: 60vh" wire:ignore.self>
                                    <div class="dropdown-header">{{ __('dynamic-components::messages.columns') }}</div>
                                    <div wire:sort="reorderColumn">
                                        @foreach ($columnOptions as $column)
                                            <div class="dropdown-item" wire:key="column-option-{{ $column->field }}" wire:sort:item="{{ $column->field }}">
                                                <i class="ti ti-grip-vertical me-2 text-secondary" wire:sort:handle
                                                   style="cursor: grab" title="{{ __('dynamic-components::messages.drag_to_reorder') }}"></i>
                                                <label class="d-flex align-items-center flex-fill cursor-pointer">
                                                    <input type="checkbox" class="form-check-input m-0 me-2" @checked($column->visible)
                                                           wire:change="setColumnVisibility(@js($column->field), $event.target.checked)">
                                                    {{ filled($column->title) ? $column->title : \Illuminate\Support\Str::headline($column->field) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    <button type="button" class="dropdown-item" wire:click="resetColumnPreferences">
                                        <i class="ti ti-restore me-2" aria-hidden="true"></i>
                                        {{ __('dynamic-components::messages.reset_columns') }}
                                    </button>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            </table>
        </div>
        <div class="table-responsive mb-0">
            <table class="table card-table table-vcenter {{ $tableClass }}">
                <thead>
                <tr>
                    @foreach($columns as $c)
                        <th wire:key="header-{{ $c->field }}" class="{{ $c->headerClass }} {{ $c->sortable ? 'cursor-pointer' : '' }}"
                            @if ($c->sortable) wire:click="sortBy(@js($c->sortField))" @endif>
                            @if ($c->sortable && $sortColumn == $c->sortField)
                                {{ $sortDirection == 'asc' ? '▲' : '▼' }}
                            @endif
                            {{ $c->title }}
                        </th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @foreach ($data as $d)
                    <tr class="{{ $rowClass }} {{ $rowFormatter($d) }}" wire:key="row-{{ $d->getKey() ?? $loop->index }}"
                        @isset($rowAction)
                            @php($action = $rowAction($d))
                            tabindex="0"
                            aria-haspopup="dialog"
                            x-data
                            x-on:click="if (!$event.target.closest('a, button')) $wire.{{ $action }}"
                            wire:keydown.enter.self="{{ $action }}"
                            wire:keydown.space.self.prevent="{{ $action }}"
                        @elseif ($enableRowClick)
                            onclick="window.location=@js($rowLink($d));"
                        @endif
                    >
                        @foreach($columns as $c)
                            <td wire:key="cell-{{ $d->getKey() ?? $loop->parent->index }}-{{ $c->field }}" class="{{ $c->cellClass }} @if (isset($cellFormatters[$c->field])) {{ $cellFormatters[$c->field]($d) }} @endif">
                                @if (isset($dataFormatters[$c->field]))
                                    {!! $dataFormatters[$c->field]($d) !!}
                                @else
                                    {{ object_get($d, "{$c->field}" ) }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
