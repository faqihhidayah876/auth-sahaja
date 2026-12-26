@extends('layouts.admin')

@section('title', 'Audit Logs — Admin SAHAJA ID')
@section('back_url', route('admin.dashboard'))
@section('back_label', 'Overview')
@section('breadcrumb', 'audit-logs')

@section('content')
    <x-page-header
        eyebrow="SECURITY AUDIT TRAIL"
        title="Audit Logs"
        description="Rekam jejak seluruh event autentikasi, otorisasi OAuth2, penerbitan/pencabutan token, dan perubahan konfigurasi."
    />

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-4 shadow-console sm:grid-cols-2 lg:grid-cols-6">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari user, client, IP..."
            class="focus-ring lg:col-span-2 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
        >

        <select
            name="event_type"
            class="focus-ring rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3 py-2 font-mono text-xs text-[var(--text-primary)] focus:border-[var(--brand-500)]"
        >
            <option value="">Semua Event</option>
            @foreach ($eventTypes as $type)
                <option value="{{ $type }}" @selected(request('event_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>

        <select
            name="client_id"
            class="focus-ring rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3 py-2 text-xs text-[var(--text-primary)] focus:border-[var(--brand-500)]"
        >
            <option value="">Semua Client</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected((string) request('client_id') === (string) $client->id)>{{ $client->name }}</option>
            @endforeach
        </select>

        <input
            type="date"
            name="date_from"
            value="{{ request('date_from') }}"
            class="focus-ring rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3 py-2 font-mono text-xs text-[var(--text-primary)] focus:border-[var(--brand-500)]"
        >

        <div class="flex gap-2">
            <x-btn type="submit" variant="primary" size="sm" class="flex-1">Filter</x-btn>
            <x-btn :href="route('admin.audit-logs.index')" variant="secondary" size="sm">Reset</x-btn>
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
        @if ($logs->isEmpty())
            <x-empty-state title="Tidak ada audit log" description="Belum ada event yang cocok dengan filter yang dipilih." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[var(--border-hairline)] text-sm">
                    <thead class="bg-[var(--bg-subtle)]/70 text-left font-mono text-[11px] uppercase tracking-[0.08em] text-[var(--text-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-5 py-3.5">Event</th>
                            <th class="px-5 py-3.5">User</th>
                            <th class="px-5 py-3.5">Client</th>
                            <th class="px-5 py-3.5">IP Address</th>
                            <th class="px-5 py-3.5 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-hairline)]">
                        @foreach ($logs as $log)
                            <tr x-data="{ open: false }" class="hover:bg-[var(--bg-subtle)]/40 transition-colors">
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-muted)] whitespace-nowrap">
                                    {{ $log->created_at->format('d M Y H:i:s') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-badge variant="neutral">{{ $log->event_type }}</x-badge>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-primary)]">
                                    {{ $log->user?->sahaja_email ?? $log->user?->email ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-[var(--text-secondary)]">
                                    {{ $log->client?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-muted)]">
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-btn type="button" variant="secondary" size="sm" @click="open = !open">
                                        <span x-text="open ? 'Tutup' : 'JSON'"></span>
                                    </x-btn>

                                    <div x-show="open" x-cloak class="mt-3 text-left">
                                        <x-code-block title="audit_log #{{ $log->id }}" :badge="$log->event_type">
<pre class="whitespace-pre-wrap break-all">{{ json_encode([
    'ip_address' => $log->ip_address,
    'user_agent' => $log->user_agent,
    'metadata' => $log->metadata ?? new stdClass(),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </x-code-block>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="border-t border-[var(--border-hairline)] px-5 py-4">
                    {{ $logs->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
