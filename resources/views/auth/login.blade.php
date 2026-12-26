@extends('layouts.app')

@section('title', 'Masuk — SAHAJA ID')
@section('back_url', route('landing'))
@section('back_label', 'Beranda')
@section('hide_footer', '1')

@php
    $domain = config('sahaja.domain', 'sahaja-ai.my.id');
@endphp

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-[1180px] items-center px-5 py-10 sm:px-8">
        <div class="grid w-full overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console lg:grid-cols-12">
            <!-- Left Identity Panel -->
            <div class="relative flex flex-col justify-between border-b border-[var(--border-hairline)] bg-[var(--bg-code)] p-8 text-slate-100 lg:col-span-5 lg:border-b-0 lg:border-r lg:p-10">
                <div class="pointer-events-none absolute inset-0 bg-arch-grid opacity-25" aria-hidden="true"></div>
                <div class="relative">
                    <div class="inline-flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 p-1.5">
                            <img src="{{ asset('images/sahaja-id-logo.png') }}" alt="SAHAJA ID" class="h-full w-full object-contain">
                        </div>
                        <div>
                            <span class="block text-sm font-semibold tracking-tight text-white">SAHAJA ID</span>
                            <span class="block font-mono text-[10px] uppercase tracking-[0.12em] text-blue-300">IDENTITY CONSOLE</span>
                        </div>
                    </div>

                    <h2 class="mt-8 text-2xl font-bold leading-snug tracking-[-0.02em] text-white">
                        One identity across SAHAJA.
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-slate-400">
                        Autentikasi terpusat dengan OAuth2 Authorization Code + PKCE dan kunci tanda tangan RSA-2048.
                    </p>
                </div>

                <div class="relative mt-8 pt-6 border-t border-white/10">
                    <p class="font-mono text-[10px] uppercase tracking-[0.1em] text-slate-400">Ekosistem Terhubung</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-200">SAHAJA AI</span>
                        <span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-200">Cloud Sahaja</span>
                        <span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-200">SAHAJA Mail</span>
                        <span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-200">SAHAJA Store</span>
                    </div>
                </div>
            </div>

            <!-- Right Login Card -->
            <div class="flex flex-col justify-center p-8 sm:p-12 lg:col-span-7">
                <div class="mx-auto w-full max-w-md">
                    <p class="font-mono text-[11px] font-medium uppercase tracking-[0.1em] text-[var(--brand-500)]">GOOGLE SIGN-IN</p>
                    <h1 class="mt-2 text-2xl font-bold tracking-[-0.02em] text-[var(--text-primary)]">
                        Masuk ke SAHAJA ID
                    </h1>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                        Tanpa password. Kami hanya membaca nama, email, dan avatar dari akun Google Anda.
                    </p>

                    @if (session('error'))
                        <div class="mt-6 rounded-xl border border-red-500/25 border-l-2 border-l-[var(--danger)] bg-red-500/10 px-4 py-3 text-xs leading-relaxed text-[var(--danger)]">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mt-7">
                        <a
                            href="{{ route('auth.google') }}"
                            class="focus-ring flex w-full items-center justify-center gap-3 rounded-xl border border-[var(--border-strong)] bg-[var(--bg-surface)] px-5 py-3.5 text-sm font-semibold text-[var(--text-primary)] hover:border-[var(--brand-500)] hover:bg-[var(--bg-subtle)] transition-colors duration-150"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.64Z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.44 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24Z"/>
                                <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.57.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1Z"/>
                                <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.59 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95Z"/>
                            </svg>
                            <span>Lanjutkan dengan Google</span>
                        </a>
                    </div>

                    <div class="mt-7 border-t border-[var(--border-hairline)] pt-5">
                        <p class="text-xs leading-relaxed text-[var(--text-muted)]">
                            Dengan masuk, Anda menyetujui identitas permanen
                            <code class="font-mono text-[var(--text-secondary)]">username{{ '@' . $domain }}</code>
                            dibuat untuk akun ini.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
