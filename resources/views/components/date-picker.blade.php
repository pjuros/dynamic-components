@props([
    'dateFormat' => config('dynamic-components.date_format'),
    'dateLocale' => config('dynamic-components.date_locale'),
    'cssClass' => '',
])

<div>
    <div class="input-icon">
        <span class="input-icon-addon" style="top: -5px;"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><rect x="4" y="5" width="16" height="16" rx="2"></rect><line x1="16" y1="3" x2="16" y2="7"></line><line x1="8" y1="3" x2="8" y2="7"></line><line x1="4" y1="11" x2="20" y2="11"></line><line x1="11" y1="15" x2="12" y2="15"></line><line x1="12" y1="15" x2="12" y2="18"></line></svg></span>
        <input
            x-data
            x-ref="input"
            x-init="window.flatpickr && window.flatpickr($refs.input, {dateFormat: @js($dateFormat), locale: @js($dateLocale)})"
            type="text"
            style="background: #fff;"
            wire:ignore
            {{ $attributes->class(['form-control', 'flatpickr-input', $cssClass]) }}
        >
    </div>
</div>
