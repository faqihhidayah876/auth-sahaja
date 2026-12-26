@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'focus-ring inline-flex items-center justify-center gap-2 font-medium rounded-xl transition-colors duration-150 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed whitespace-nowrap';

    $variants = match ($variant) {
        'primary' => 'bg-[var(--brand-600)] text-white hover:bg-[var(--brand-500)] border border-transparent',
        'secondary' => 'bg-[var(--bg-surface)] text-[var(--text-primary)] border border-[var(--border-hairline)] hover:border-[var(--border-strong)] hover:bg-[var(--bg-subtle)]',
        'ghost' => 'bg-transparent text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] border border-transparent',
        'danger' => 'bg-red-600/10 text-[var(--danger)] border border-red-500/25 hover:bg-red-600/15',
        default => 'bg-[var(--brand-600)] text-white hover:bg-[var(--brand-500)]',
    };

    $sizes = match ($size) {
        'sm' => 'min-h-[36px] px-3 py-1.5 text-xs',
        'lg' => 'min-h-[44px] px-5 py-3 text-sm font-semibold',
        default => 'min-h-[42px] px-4 py-2 text-sm',
    };

    $classes = "{$base} {$variants} {$sizes}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

