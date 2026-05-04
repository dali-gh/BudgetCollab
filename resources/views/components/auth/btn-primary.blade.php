@props([
    'type' => 'submit',
    'color' => 'navy', // navy | green
    'icon' => null,
])

@php
    $base = match($color) {
        'green' => '
            bg-[var(--green)]
            hover:bg-[var(--green-dark)]
            shadow-[0_4px_14px_rgba(45,138,78,0.35)]
        ',
        default => '
            bg-[var(--navy)]
            hover:bg-[var(--navy-dark)]
            shadow-[0_4px_14px_rgba(27,45,79,0.35)]
        ',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "
            flex items-center justify-center gap-2
            w-full mt-1 px-4 py-[0.82rem]

            text-white font-semibold text-[0.95rem]
            tracking-[0.02em]
            rounded-[10px]
            font-sora

            transition-all duration-150
            active:scale-[0.98]
            hover:-translate-y-[1px]

            focus:outline-none
            focus:ring-2
            focus:ring-[rgba(27,45,79,0.15)]

            disabled:opacity-60
            disabled:cursor-not-allowed

            $base
        "
    ]) }}
>
    <span class="flex items-center gap-2">
        @if($icon)
            <span class="flex items-center shrink-0">
                {!! $icon !!}
            </span>
        @endif

        <span class="leading-none">
            {{ $slot }}
        </span>
    </span>
</button>

