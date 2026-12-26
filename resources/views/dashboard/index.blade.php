@extends('layouts.dashboard')

@section('title', 'Overview — SAHAJA ID')
@section('back_url', route('landing'))
@section('back_label', 'Beranda')
@section('breadcrumb', 'overview')

@section('content')
    <x-page-header
        eyebrow="ACCOUNT OVERVIEW"
        :title="'Halo, '.$user->name"
        description="Identitas permanen SAHAJA ID dan daftar aplikasi yang memiliki akses ke akun Anda."
    >
        <x-slot:actions>
            <x-badge variant="status" dot="true" dotColor="success">Akun Aktif</x-badge>
            @if ($user->isAdmin())
                <x-badge variant="first-party">ADMIN</x-badge>
            @endif
        </x-slot:actions>
    </x-page-header>

    <!-- Identity Passport Card -->
    <div class="mt-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-6 shadow-console">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-12 md:items-center">
            <div class="flex min-w-0 items-center gap-4 md:col-span-6">
                @if ($user->avatar)
                    <img
                        src="{{ $user->avatar }}"
                        alt="{{ $user->name }}"
                        referrerpolicy="no-referrer"
                        class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-2 ring-[var(--brand-500)]/35"
                    >
                @else
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-[var(--brand-soft)] font-mono text-lg font-bold text-[var(--brand-ink)] ring-2 ring-[var(--brand-500)]/35">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif

                <div class="min-w-0">
                    <span class="font-mono text-[10px] uppercase tracking-[0.1em] text-[var(--brand-500)]">IDENTITY PASSPORT</span>
                    <h2 class="mt-0.5 truncate text-lg font-semibold text-[var(--text-primary)]">{{ $user->name }}</h2>
                    <p class="mt-0.5 truncate text-xs text-[var(--text-secondary)]">Google: {{ $user->email }}</p>
                    <p class="mt-0.5 font-mono text-[11px] text-[var(--text-muted)]">Bergabung {{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="min-w-0 space-y-2.5 md:col-span-6">
                <x-copy-field
                    label="Alamat SAHAJA ID"
                    :value="$user->sahaja_email"
                    toast="Alamat SAHAJA ID disalin"
                />
                <x-copy-field
                    label="Username Permanen"
                    :value="$user->username"
                    toast="Username disalin"
                />
            </div>
        </div>
    </div>

    <!-- 3 Stat Cards -->
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-stat-card
            label="Aplikasi Aktif"
            :value="$connectedClients->count()"
            subtext="Klien OAuth terhubung"
            eyebrow="APPS"
        />
        <x-stat-card
            label="Token Aktif"
            :value="$activeTokenCount"
            subtext="Access token belum dicabut"
            eyebrow="TOKENS"
        />
        <x-stat-card
            label="Akses Terakhir"
            :value="$user->last_login_at?->diffForHumans() ?? 'Baru saja'"
            :subtext="$user->last_login_at?->format('d M Y H:i') ?? '—'"
            eyebrow="LOGIN"
        />
    </div>

    <!-- Connected Applications -->
    <section id="aplikasi" class="mt-8 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
        <div class="flex flex-col gap-3 border-b border-[var(--border-hairline)] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">Aplikasi Terhubung</h2>
                <p class="mt-0.5 text-xs text-[var(--text-secondary)]">Kelola akses aplikasi pihak pertama maupun eksternal.</p>
            </div>

            @if ($activeTokenCount > 0)
                <form id="revoke-all-dashboard-form" method="POST" action="{{ route('dashboard.sessions.revoke-all') }}">
                    @csrf
                </form>
                <x-btn
                    variant="danger"
                    size="sm"
                    x-data
                    @click="$dispatch('open-confirm', {
                        title: 'Cabut Semua Akses?',
                        message: 'Seluruh token akses aplikasi dan sesi perangkat lain akan dicabut segera.',
                        confirmText: 'Cabut Semua',
                        variant: 'danger',
                        formId: 'revoke-all-dashboard-form'
                    })"
                >
                    Cabut Semua Akses
                </x-btn>
            @endif
        </div>

        @if ($connectedClients->isEmpty())
            <x-empty-state
                title="Belum ada aplikasi terhubung"
                description="Saat Anda masuk ke SAHAJA AI, Cloud Sahaja, SAHAJA Mail, atau SAHAJA Store menggunakan SAHAJA ID, aplikasi tersebut akan muncul di sini."
            />
        @else
            <div class="divide-y divide-[var(--border-hairline)]">
                @foreach ($connectedClients as $item)
                    @php
                        $client = $item['client'];
                        $latestToken = $item['latest_token'];
                    @endphp
                    <div class="flex flex-col justify-between gap-4 px-6 py-4 sm:flex-row sm:items-center">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-[var(--text-primary)]">{{ $client?->name ?? 'Aplikasi' }}</span>
                                @if ($client?->is_first_party)
                                    <x-badge variant="first-party">First-Party</x-badge>
                                @endif
                            </div>

                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                @foreach ($item['scopes'] as $scope)
                                    <x-badge variant="scope">{{ $scope }}</x-badge>
                                @endforeach
                                <span class="ml-1 font-mono text-[11px] text-[var(--text-muted)]">
                                    &middot; {{ $item['token_count'] }} token &middot; {{ $latestToken->created_at?->diffForHumans() }}
                                </span>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <form id="revoke-token-{{ $latestToken->id }}" method="POST" action="{{ route('dashboard.sessions.revoke', $latestToken->id) }}">
                                @csrf
                            </form>
                            <x-btn
                                variant="danger"
                                size="sm"
                                x-data
                                @click="$dispatch('open-confirm', {
                                    title: 'Cabut Akses {{ $client?->name }}?',
                                    message: 'Token aktif terbaru untuk aplikasi ini akan dicabut segera.',
                                    confirmText: 'Cabut Akses',
                                    variant: 'danger',
                                    formId: 'revoke-token-{{ $latestToken->id }}'
                                })"
                            >
                                Cabut Akses
                            </x-btn>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
