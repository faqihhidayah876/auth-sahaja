@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'backHref' => null,
    'backLabel' => 'Kembali',
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        @if ($backHref)
            <div class="mb-3">
                <x-back-button :href="$backHref" :label="$backLabel" />
            </div>
        @endif

        @if ($eyebrow)
            <p class="font-mono text-[11px] font-medium uppercase tracking-[0.1em] text-[var(--brand-500)]">{{ $eyebrow }}</p>
        @endif

        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-[var(--text-primary)]">{{ $title }}</h1>

        @if ($description)
            <p class="mt-1 text-sm text-[var(--text-secondary)]">{{ $description }}</p>
        @endif
    </div>

    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>

