@props([
    'size' => 'md',
    'withText' => true,
    'hideTextOnMobile' => false,
    'subtitle' => 'IDENTITY',
])

@php
    $boxClasses = match ($size) {
        'sm' => 'h-8 w-8 rounded-lg p-1',
        'lg' => 'h-11 w-11 rounded-xl p-1.5',
        default => 'h-9 w-9 rounded-xl p-1.5',
    };
    $titleClasses = match ($size) {
        'sm' => 'text-xs',
        'lg' => 'text-base',
        default => 'text-sm',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 min-w-0']) }}>
    <div class="{{ $boxClasses }} shrink-0 flex items-center justify-center border border-[var(--border-hairline)] bg-[var(--bg-surface)] dark:shadow-[0_0_20px_-6px_rgba(59,130,246,0.45)] transition">
        <img
            src="{{ asset('images/sahaja-id-logo.png') }}"
            alt="SAHAJA ID"
            class="h-full w-full object-contain"
        >
    </div>
    @if ($withText)
        <div class="{{ $hideTextOnMobile ? 'hidden sm:block' : 'block' }} leading-tight min-w-0">
            <span class="block {{ $titleClasses }} font-semibold tracking-tight text-[var(--text-primary)] whitespace-nowrap">SAHAJA ID</span>
            @if ($subtitle)
                <span class="block font-mono text-[10px] font-medium uppercase tracking-[0.12em] text-[var(--text-muted)] whitespace-nowrap">{{ $subtitle }}</span>
            @endif
        </div>
    @endif
</div>
