<td class="text-center">
    <p class="m-0">
        @if ($paginator->total() > 0)
            <b>{{ $paginator->firstItem() }}</b> - <b>{{ $paginator->lastItem() }}</b> {{ __('dynamic-components::messages.of') }}
            <b>{{ $paginator->total() }}</b>
        @endif
        @if ($paginator->total() < ($total ?? 0))
            ({{ __('dynamic-components::messages.filtered_from_total') }} {{ $total ?? '' }})
        @endif
    </p>
</td>
<td style="width: 200px;" class="text-end">
    <div class="btn-group">
        <div class="me-3 pt-1" wire:loading><div class="spinner-border spinner-border-sm" role="status"></div></div>
        @if ($paginator->onFirstPage())
            <button class="btn btn-sm btn-square text-secondary"><i class="ti ti-chevrons-left ps-1 pe-1"></i></button>
            <button class="btn btn-sm btn-square text-secondary"><i class="ti ti-chevron-left ps-1 pe-1"></i></button>
        @else
            <button class="btn btn-sm btn-square text-secondary" wire:click="resetPage"><i class="ti ti-chevrons-left ps-1 pe-1"></i></button>
            <button class="btn btn-sm btn-square text-secondary" wire:click="previousPage"><i class="ti ti-chevron-left ps-1 pe-1"></i></button>
        @endif
        <button class="btn btn-sm btn-square text-secondary"><span class="ps-2 pe-2">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span></button>
        @if ($paginator->hasMorePages())
            <button class="btn btn-sm btn-square text-secondary" wire:click="nextPage"><i class="ti ti-chevron-right ps-1 pe-1"></i></button>
            <button class="btn btn-sm btn-square text-secondary" wire:click="setPage({{ $paginator->lastPage() }})"><i class="ti ti-chevrons-right ps-1 pe-1"></i></button>
        @else
            <button class="btn btn-sm btn-square text-secondary"><i class="ti ti-chevron-right ps-1 pe-1"></i></button>
            <button class="btn btn-sm btn-square text-secondary"><i class="ti ti-chevrons-right ps-1 pe-1"></i></button>
        @endif
    </div>
</td>
