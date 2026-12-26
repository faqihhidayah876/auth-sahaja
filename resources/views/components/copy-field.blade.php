@props([
    'value' => '',
    'label' => null,
    'toast' => 'Disalin ke clipboard',
    'compact' => false,
])

<div
    x-data="{
        copied: false,
        copy() {
            window.copyToClipboard(@js((string) $value), @js($toast));
            this.copied = true;
            setTimeout(() => this.copied = false, 1500);
        }
    }"
    {{ $attributes->merge(['class' => $compact
        ? 'inline-flex max-w-full min-w-0 items-center gap-1.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-subtle)] px-2.5 py-1'
        : 'flex w-full max-w-full min-w-0 items-center justify-between gap-2 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] px-3.5 py-2'
    ]) }}
>
    <div class="min-w-0 flex-1">
        @if ($label)
            <span class="block font-mono text-[10px] uppercase tracking-[0.08em] text-[var(--text-muted)]">{{ $label }}</span>
        @endif
        <code class="block truncate font-mono text-xs text-[var(--text-primary)]">{{ $value }}</code>
    </div>

    <button
        type="button"
        @click="copy()"
        class="focus-ring shrink-0 inline-flex items-center gap-1 rounded-lg px-2 py-1 font-mono text-[11px] font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-surface)] hover:text-[var(--text-primary)] transition-colors duration-150 cursor-pointer"
        aria-label="Salin nilai"
        title="Salin"
    >
        <svg x-show="!copied" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
        </svg>
        <svg x-show="copied" x-cloak class="h-3.5 w-3.5 text-[var(--success)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
        @if (! $compact)
            <span x-text="copied ? 'Copied' : 'Copy'"></span>
        @endif
    </button>
</div>

