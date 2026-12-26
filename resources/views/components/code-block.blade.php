@props([
    'title' => 'snippet',
    'copyText' => null,
    'badge' => null,
])

<div
    x-data="{
        copied: false,
        copy() {
            const text = this.$refs.codeBody ? this.$refs.codeBody.innerText : '';
            window.copyToClipboard(@js($copyText) || text, 'Kode disalin');
            this.copied = true;
            setTimeout(() => this.copied = false, 1500);
        }
    }"
    {{ $attributes->merge(['class' => 'w-full max-w-full min-w-0 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-code)] text-slate-200 shadow-console']) }}
>
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 px-4 py-2.5">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
            </div>
            <span class="truncate font-mono text-xs text-slate-400">{{ $title }}</span>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if ($badge)
                <span class="rounded-md bg-blue-500/15 px-2 py-0.5 font-mono text-[11px] font-medium text-blue-300 border border-blue-400/20">{{ $badge }}</span>
            @endif
            <button
                type="button"
                @click="copy()"
                class="focus-ring inline-flex items-center gap-1 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-300 hover:bg-white/10 hover:text-white transition-colors duration-150 cursor-pointer"
                aria-label="Salin kode"
            >
                <svg x-show="!copied" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                </svg>
                <svg x-show="copied" x-cloak class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span x-text="copied ? 'Copied' : 'Copy'"></span>
            </button>
        </div>
    </div>

    <div x-ref="codeBody" class="overflow-x-auto p-4 font-mono text-xs leading-relaxed text-slate-200">
        {{ $slot }}
    </div>
</div>

