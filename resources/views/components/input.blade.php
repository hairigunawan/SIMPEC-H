@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'id' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'leadingIcon' => null,
    'trailingIcon' => null,
])

@php
    $inputId = $id ?? 'input-'.$name.'-'.\Illuminate\Support\Str::random(4);
    $fieldError = $error ?? ($errors->has($name) ? $errors->first($name) : null);
    $hasLeading = (bool) $leadingIcon;
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'w-full']) }}>
    <div class="relative">
        @if ($leadingIcon)
            <span class="material-symbols-rounded pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-[20px] {{ $fieldError ? 'text-m3-danger' : 'text-m3-on-surface-variant' }}" aria-hidden="true">
                {{ $leadingIcon }}
            </span>
        @endif

        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            placeholder=" "
            @required($required)
            @disabled($disabled)
            aria-invalid="{{ $fieldError ? 'true' : 'false' }}"
            @if ($fieldError) aria-describedby="{{ $inputId }}-error" @endif
            {{ $attributes->except('class')->merge([
                'class' => trim(implode(' ', [
                    'peer m3-transition h-14 w-full rounded-m3-input border bg-transparent pt-2 pb-1 text-sm text-m3-on-surface outline-none',
                    $hasLeading ? 'pl-11' : 'pl-4',
                    $trailingIcon ? 'pr-11' : 'pr-4',
                    $fieldError
                        ? 'border-m3-danger focus:border-2 focus:border-m3-danger'
                        : 'border-m3-outline hover:border-m3-on-surface focus:border-2 focus:border-m3-primary',
                    $disabled ? 'opacity-40 cursor-not-allowed bg-m3-surface-secondary/50' : '',
                ])),
            ]) }}
        />

        <label
            for="{{ $inputId }}"
            class="m3-transition pointer-events-none absolute top-1/2 -translate-y-1/2 bg-m3-surface px-1 text-sm {{ $hasLeading ? 'left-10' : 'left-3' }} {{ $fieldError ? 'text-m3-danger' : 'text-m3-on-surface-variant peer-focus:text-m3-primary' }} peer-focus:top-0 peer-focus:left-3 peer-focus:text-xs peer-[:not(:placeholder-shown)]:top-0 peer-[:not(:placeholder-shown)]:left-3 peer-[:not(:placeholder-shown)]:text-xs"
        >
            {{ $label }}@if ($required)<span aria-hidden="true"> *</span>@endif
        </label>

        @if ($trailingIcon)
            <span class="material-symbols-rounded pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-[20px] {{ $fieldError ? 'text-m3-danger' : 'text-m3-on-surface-variant' }}" aria-hidden="true">
                {{ $trailingIcon }}
            </span>
        @endif
    </div>

    @if ($fieldError)
        <p id="{{ $inputId }}-error" class="mt-1.5 flex items-center gap-1 px-4 text-xs text-m3-danger" role="alert">
            <span class="material-symbols-rounded text-[14px]" aria-hidden="true">error</span>
            <span>{{ $fieldError }}</span>
        </p>
    @elseif ($hint)
        <p class="mt-1.5 px-4 text-xs text-m3-on-surface-variant">{{ $hint }}</p>
    @endif
</div>
