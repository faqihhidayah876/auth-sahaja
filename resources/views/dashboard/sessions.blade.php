@extends('layouts.dashboard')

@section('title', 'Sesi & Token — SAHAJA ID')
@section('back_url', route('dashboard'))
@section('back_label', 'Overview')
@section('breadcrumb', 'sessions')

@section('content')
    <x-page-header
        eyebrow="ACTIVE SESSIONS & TOKENS"
        title="Sesi & Token Aktif"
        description="Daftar seluruh OAuth access token aktif yang terhubung ke akun SAHAJA ID Anda."
    >
        <x-slot:actions>
            @if ($tokens->total() > 0)
                <form id="revoke-all-sessions-form" method="POST" action="{{ route('dashboard.sessions.revoke-all') }}">
                    @csrf
                </form>
                <x-btn
                    variant="danger"
                    size="sm"
                    x-data
                    @click="$dispatch('open-confirm', {
                        title: 'Cabut Semua Sesi?',
                        message: 'Semua token akses aplikasi dan sesi perangkat lain akan langsung dicabut.',
                        confirmText: 'Cabut Semua Sesi',
                        variant: 'danger',
                        formId: 'revoke-all-sessions-form'
                    })"
                >
                    Cabut Semua Sesi
                </x-btn>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
        @if ($tokens->isEmpty())
            <x-empty-state
                title="Tidak ada token aktif"
                description="Belum ada sesi OAuth aktif yang tersimpan untuk akun Anda."
            />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[var(--border-hairline)] text-sm">
                    <thead class="bg-[var(--bg-subtle)]/70 text-left font-mono text-[11px] uppercase tracking-[0.08em] text-[var(--text-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Aplikasi</th>
                            <th class="px-5 py-3.5">Client ID</th>
                            <th class="px-5 py-3.5">Scopes</th>
                            <th class="px-5 py-3.5">Dibuat</th>
                            <th class="px-5 py-3.5">Kadaluarsa</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-hairline)]">
                        @foreach ($tokens as $token)
                            <tr class="hover:bg-[var(--bg-subtle)]/40 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-[var(--text-primary)] whitespace-nowrap">
                                    {{ $token->client?->name ?? 'Client #'.$token->client_id }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-copy-field :value="(string) $token->client_id" toast="Client ID disalin" :compact="true" />
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ((array) $token->scopes as $scope)
                                            <x-badge variant="scope">{{ $scope }}</x-badge>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-secondary)] whitespace-nowrap">
                                    {{ $token->created_at?->format('d M Y H:i') }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-secondary)] whitespace-nowrap">
                                    @if (! $token->expires_at || $token->expires_at->greaterThan(now()->addYear()))
                                        <x-badge variant="success">Permanen (s/d {{ $token->expires_at?->format('Y') ?? '2036' }})</x-badge>
                                    @else
                                        {{ $token->expires_at->diffForHumans() }}
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <form id="revoke-session-{{ $token->id }}" method="POST" action="{{ route('dashboard.sessions.revoke', $token->id) }}">
                                        @csrf
                                    </form>
                                    <x-btn
                                        variant="danger"
                                        size="sm"
                                        x-data
                                        @click="$dispatch('open-confirm', {
                                            title: 'Cabut Token Ini?',
                                            message: 'Aplikasi terkait tidak lagi dapat mengakses akun Anda menggunakan token ini.',
                                            confirmText: 'Cabut',
                                            variant: 'danger',
                                            formId: 'revoke-session-{{ $token->id }}'
                                        })"
                                    >
                                        Revoke
                                    </x-btn>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($tokens->hasPages())
                <div class="border-t border-[var(--border-hairline)] px-5 py-4">
                    {{ $tokens->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
