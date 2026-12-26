@props([
    'label',
    'value',
    'subtext' => null,
    'eyebrow' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 shadow-console']) }}>
    <div class="flex items-center justify-between gap-2">
        <span class="font-mono text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--text-muted)]">{{ $label }}</span>
        @if ($eyebrow)
            <span class="font-mono text-[10px] text-[var(--brand-500)]">{{ $eyebrow }}</span>
        @endif
    </div>
    <p class="mt-2.5 truncate text-2xl font-semibold tracking-tight tabular-nums text-[var(--text-primary)]">
        {{ $value }}
    </p>
    @if ($subtext)
        <p class="mt-1 truncate text-xs text-[var(--text-secondary)]">{{ $subtext }}</p>
    @endif
</div>

