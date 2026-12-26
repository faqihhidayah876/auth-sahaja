@extends('layouts.app')

@section('title', 'Klaim Username — SAHAJA ID')
@section('back_url', route('landing'))
@section('back_label', 'Beranda')
@section('hide_footer', '1')

@section('content')
    <div
        x-data="{
            username: @js(old('username', '')),
            domain: @js($domain),
            reserved: @js($reservedUsernames),
            get clean() {
                return this.username.toLowerCase().trim();
            },
            get fullEmail() {
                return (this.clean || 'username') + '@' + this.domain;
            },
            get status() {
                const v = this.clean;
                if (!v) return { state: 'idle', ok: false, msg: '' };
                if (v.length < 3) return { state: 'error', ok: false, msg: 'Minimal 3 karakter.' };
                if (v.length > 30) return { state: 'error', ok: false, msg: 'Maksimal 30 karakter.' };
                if (!/^[a-z0-9]([a-z0-9._-]{1,28}[a-z0-9])?$/.test(v)) {
                    return { state: 'error', ok: false, msg: 'Hanya huruf kecil, angka, titik, garis bawah, tanda hubung (awal & akhir huruf/angka).' };
                }
                if (this.reserved.includes(v)) {
                    return { state: 'error', ok: false, msg: 'Username ini dicadangkan oleh sistem.' };
                }
                return { state: 'ok', ok: true, msg: 'Format tersedia untuk diklaim.' };
            }
        }"
        class="mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-[1180px] items-center px-4 py-8 sm:px-8 sm:py-10"
    >
        <div class="grid w-full grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
            <!-- Left: Claim Form -->
            <div class="min-w-0 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-9 shadow-console lg:col-span-7">
                <p class="font-mono text-[11px] font-medium uppercase tracking-[0.1em] text-[var(--brand-500)]">ONBOARDING / STEP 01</p>
                <h1 class="mt-2 text-2xl font-bold tracking-[-0.02em] text-[var(--text-primary)]">
                    Klaim Username SAHAJA ID
                </h1>
                <p class="mt-2 text-sm text-[var(--text-secondary)]">
                    Halo <strong class="font-semibold text-[var(--text-primary)]">{{ auth()->user()->name }}</strong>, tentukan alamat identitas unik Anda di ekosistem SAHAJA.
                </p>

                <form method="POST" action="{{ route('onboarding.username.store') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label for="username" class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">
                                Username
                            </label>
                            <span
                                x-show="status.state === 'ok'"
                                x-cloak
                                class="inline-flex items-center gap-1.5 rounded-md border border-emerald-500/25 bg-emerald-500/10 px-2 py-0.5 font-mono text-[11px] font-medium text-[var(--success)]"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--success)]"></span>
                                Tersedia
                            </span>
                            <span
                                x-show="status.state === 'error'"
                                x-cloak
                                class="inline-flex items-center gap-1.5 rounded-md border border-red-500/25 bg-red-500/10 px-2 py-0.5 font-mono text-[11px] font-medium text-[var(--danger)]"
                            >
                                Tidak Valid
                            </span>
                        </div>

                        <div class="mt-2 flex overflow-hidden rounded-xl border border-[var(--border-strong)] bg-[var(--bg-canvas)] focus-within:border-[var(--brand-500)] focus-within:ring-2 focus-within:ring-blue-500/25">
                            <input
                                id="username"
                                name="username"
                                type="text"
                                x-model="username"
                                @input="username = username.toLowerCase().replace(/[^a-z0-9._-]/g, '')"
                                autocomplete="off"
                                required
                                minlength="3"
                                maxlength="30"
                                placeholder="nama.anda"
                                class="w-full bg-transparent px-4 py-3 font-mono text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none"
                            >
                            <span class="flex items-center border-l border-[var(--border-hairline)] bg-[var(--bg-subtle)] px-3.5 font-mono text-xs text-[var(--text-secondary)] whitespace-nowrap">
                                {{ '@' . $domain }}
                            </span>
                        </div>

                        <p
                            x-show="status.msg"
                            x-cloak
                            class="mt-2 text-xs"
                            :class="status.ok ? 'text-[var(--success)]' : 'text-[var(--danger)]'"
                            x-text="status.msg"
                        ></p>

                        @error('username')
                            <p class="mt-2 text-xs font-medium text-[var(--danger)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rules micro-bullets -->
                    <ul class="space-y-1.5 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)]/60 px-4 py-3 font-mono text-[11px] text-[var(--text-secondary)]">
                        <li>&bull; Panjang 3&ndash;30 karakter (huruf kecil, angka, titik, garis bawah, tanda hubung)</li>
                        <li>&bull; Harus diawali dan diakhiri dengan huruf atau angka</li>
                        <li>&bull; Username sistem (admin, root, support, dll.) tidak dapat digunakan</li>
                    </ul>

                    <div class="rounded-xl border border-amber-500/25 border-l-2 border-l-[var(--warning)] bg-amber-500/10 px-4 py-3 text-xs leading-relaxed text-[var(--warning)]">
                        Username bersifat <strong>permanen</strong> dan tidak dapat diubah setelah disimpan untuk menjaga konsistensi identitas lintas aplikasi.
                    </div>

                    <x-btn
                        type="submit"
                        variant="primary"
                        size="lg"
                        class="w-full"
                        x-bind:disabled="!status.ok"
                    >
                        Klaim Username &amp; Lanjut
                    </x-btn>
                </form>
            </div>

            <!-- Right: Real-Time Identity Card Preview -->
            <div class="min-w-0 lg:col-span-5">
                <div class="rounded-2xl border border-[var(--border-strong)] bg-[var(--bg-code)] p-6 text-slate-100 shadow-console">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <span class="font-mono text-[11px] uppercase tracking-[0.1em] text-blue-300">IDENTITY CARD PREVIEW</span>
                        <span class="rounded-md border border-blue-400/25 bg-blue-500/15 px-2 py-0.5 font-mono text-[10px] font-medium text-blue-300">PERMANEN</span>
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        @if (auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-14 w-14 rounded-2xl object-cover ring-2 ring-blue-500/40">
                        @else
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-500/20 font-mono text-base font-bold text-blue-300 ring-2 ring-blue-500/40">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="truncate text-base font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="truncate font-mono text-xs text-blue-300" x-text="fullEmail"></p>
                            <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl border border-white/10 bg-white/[0.03] p-4">
                        <p class="font-mono text-[10px] uppercase tracking-[0.1em] text-slate-400">Akses Otomatis ke 4 Aplikasi</p>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 font-mono text-[11px] text-slate-200">SAHAJA AI</div>
                            <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 font-mono text-[11px] text-slate-200">Cloud Sahaja</div>
                            <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 font-mono text-[11px] text-slate-200">SAHAJA Mail</div>
                            <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 font-mono text-[11px] text-slate-200">SAHAJA Store</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
