<div
    x-data="{
        toasts: [],
        init() {
            @if (session('success'))
                this.add(@js(session('success')), 'success');
            @endif
            @if (session('error'))
                this.add(@js(session('error')), 'error');
            @endif
            @if (session('info'))
                this.add(@js(session('info')), 'info');
            @endif
        },
        add(message, type = 'info') {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message, type });
            setTimeout(() => this.remove(id), 4500);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }"
    @toast.window="add($event.detail.message, $event.detail.type || 'info')"
    class="pointer-events-none fixed top-5 right-5 z-50 flex w-full max-w-sm flex-col gap-2.5"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex items-start gap-3 rounded-xl border border-[var(--border-strong)] bg-[var(--bg-surface)] px-4 py-3 text-sm text-[var(--text-primary)] shadow-console"
            :class="{
                'border-l-2 border-l-[var(--success)]': toast.type === 'success',
                'border-l-2 border-l-[var(--danger)]': toast.type === 'error',
                'border-l-2 border-l-[var(--brand-500)]': toast.type === 'info'
            }"
        >
            <span
                class="mt-1.5 h-2 w-2 shrink-0 rounded-full"
                :class="{
                    'bg-[var(--success)]': toast.type === 'success',
                    'bg-[var(--danger)]': toast.type === 'error',
                    'bg-[var(--brand-500)]': toast.type === 'info'
                }"
            ></span>
            <p class="flex-1 text-xs leading-relaxed text-[var(--text-primary)]" x-text="toast.message"></p>
            <button
                type="button"
                @click="remove(toast.id)"
                class="text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
