@extends('layouts.app')

@section('title', '429 Terlalu Banyak Permintaan — SAHAJA ID')
@section('back_url', route('landing'))
@section('back_label', 'Beranda')
@section('hide_footer', '1')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-md items-center px-5 py-12">
        <div class="w-full rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-8 text-center shadow-console">
            <p class="font-mono text-5xl font-bold tracking-tight text-[var(--warning)]">429</p>
            <div class="mx-auto my-5 h-px w-16 bg-[var(--border-strong)]"></div>
            <h1 class="text-lg font-semibold text-[var(--text-primary)]">Terlalu Banyak Permintaan</h1>
            <p class="mt-2 text-xs leading-relaxed text-[var(--text-secondary)]">
                Batas rate limit tercapai. Silakan tunggu satu menit sebelum mencoba kembali.
            </p>
            <div class="mt-6 flex items-center justify-center gap-2.5">
                <x-btn :href="route('landing')" variant="primary" size="sm">Kembali ke Beranda</x-btn>
            </div>
        </div>
    </div>
@endsection

