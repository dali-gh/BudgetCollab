@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'placeholder' => '',
    'icon' => 'text',
    'value' => '',
    'required' => false,
    'autofocus' => false,
])

@php
    $icons = [
        'email' => '<svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',

        'password' => '<svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',

        'password-confirm' => '<svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',

        'text' => '',
    ];

    $hasError = $errors->has($name);
    $errorId = $name . '_error';
@endphp

<div class="mb-4">

    @if($label)
        <label
            for="{{ $name }}"
            class="block text-sm font-semibold text-[var(--navy)] mb-2 tracking-[0.01em]"
        >
            {{ $label }}
        </label>
    @endif

    <div class="relative">

        @if($icon !== 'text')
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[var(--muted)]">
                {!! $icons[$icon] ?? '' !!}
            </span>
        @endif

        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            placeholder="{{ $placeholder }}"
            value="{{ old($name, $value) }}"
            @if($required) required @endif
            @if($autofocus) autofocus @endif
            @if($hasError) aria-describedby="{{ $errorId }}" aria-invalid="true" @endif
            {{ $attributes->except(['label','name','type','placeholder','icon','value','required','autofocus']) }}
            class="
                w-full
                bg-white
                text-[var(--text)]
                font-sans
                text-sm
                rounded-[9px]
                border-[1.5px]
                transition
                outline-none

                @if($icon !== 'text')
                    pl-10 pr-3 py-3
                @else
                    px-3 py-3
                @endif

                @if($hasError)
                    border-red-500
                @else
                    border-[var(--border)]
                @endif

                focus:border-[var(--navy)]
                focus:ring-2
                focus:ring-[rgba(27,45,79,0.1)]
            "
        >
    </div>

    @error($name)
        <p id="{{ $errorId }}" class="text-red-500 text-xs mt-1">
            {{ $message }}
        </p>
    @enderror

</div>