@props([
    'variant' => 'neutral',
    'dot' => false,
    'dotColor' => 'brand',
])

@php
    $styles = match ($variant) {
        'scope' => 'rounded-full font-mono text-[11px] bg-[var(--bg-subtle)] text-[var(--text-secondary)] border border-[var(--border-hairline)] px-2.5 py-0.5',
        'status' => 'rounded-full text-xs font-medium bg-[var(--bg-subtle)] text-[var(--text-primary)] border border-[var(--border-hairline)] px-2.5 py-0.5',
        'first-party' => 'rounded-md font-mono text-[11px] font-medium bg-[var(--brand-soft)] text-[var(--brand-ink)] border border-[var(--brand-500)]/20 px-2 py-0.5',
        'success' => 'rounded-md text-xs font-medium bg-emerald-500/10 text-[var(--success)] border border-emerald-500/20 px-2 py-0.5',
        'danger' => 'rounded-md text-xs font-medium bg-red-500/10 text-[var(--danger)] border border-red-500/20 px-2 py-0.5',
        'warning' => 'rounded-md text-xs font-medium bg-amber-500/10 text-[var(--warning)] border border-amber-500/20 px-2 py-0.5',
        default => 'rounded-md font-mono text-[11px] bg-[var(--bg-subtle)] text-[var(--text-secondary)] border border-[var(--border-hairline)] px-2 py-0.5',
    };

    $dotBg = match ($dotColor) {
        'success' => 'bg-[var(--success)]',
        'danger' => 'bg-[var(--danger)]',
        'warning' => 'bg-[var(--warning)]',
        default => 'bg-[var(--brand-500)]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 {$styles}"]) }}>
    @if ($dot)
        <span class="h-1.5 w-1.5 rounded-full {{ $dotBg }}"></span>
    @endif
    {{ $slot }}
</span>

