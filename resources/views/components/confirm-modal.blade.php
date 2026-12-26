<div
    x-data="{
        open: false,
        title: 'Konfirmasi Tindakan',
        message: 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        confirmText: 'Lanjutkan',
        cancelText: 'Batal',
        variant: 'danger',
        formId: null,
        show(detail) {
            this.title = detail.title || 'Konfirmasi Tindakan';
            this.message = detail.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            this.confirmText = detail.confirmText || 'Lanjutkan';
            this.cancelText = detail.cancelText || 'Batal';
            this.variant = detail.variant || 'danger';
            this.formId = detail.formId || null;
            this.open = true;
            this.$nextTick(() => this.$refs.cancelBtn?.focus());
        },
        confirm() {
            this.open = false;
            if (this.formId) {
                const form = document.getElementById(this.formId);
                if (form) form.submit();
            }
        }
    }"
    @open-confirm.window="show($event.detail)"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div
        x-show="open"
        x-transition.opacity.duration.150ms
        @click="open = false"
        class="fixed inset-0 bg-slate-950/65 backdrop-blur-xs"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative z-10 w-full max-w-md rounded-2xl border border-[var(--border-strong)] bg-[var(--bg-surface)] p-6 shadow-console"
    >
        <div class="flex items-start gap-3.5">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border"
                :class="variant === 'danger'
                    ? 'border-red-500/25 bg-red-500/10 text-[var(--danger)]'
                    : 'border-[var(--brand-500)]/25 bg-[var(--brand-soft)] text-[var(--brand-500)]'"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-base font-semibold text-[var(--text-primary)]" x-text="title"></h3>
                <p class="mt-1.5 text-sm leading-relaxed text-[var(--text-secondary)]" x-text="message"></p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-2.5 border-t border-[var(--border-hairline)] pt-4">
            <button
                type="button"
                x-ref="cancelBtn"
                @click="open = false"
                class="focus-ring rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-4 py-2 text-sm font-medium text-[var(--text-secondary)] hover:border-[var(--border-strong)] hover:text-[var(--text-primary)] transition-colors duration-150 cursor-pointer"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                @click="confirm()"
                class="focus-ring rounded-xl px-4 py-2 text-sm font-medium text-white transition-colors duration-150 cursor-pointer"
                :class="variant === 'danger'
                    ? 'bg-red-600 hover:bg-red-500'
                    : 'bg-[var(--brand-600)] hover:bg-[var(--brand-500)]'"
                x-text="confirmText"
            ></button>
        </div>
    </div>
</div>
