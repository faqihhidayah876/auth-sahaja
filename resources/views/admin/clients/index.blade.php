@extends('layouts.admin')

@section('title', 'OAuth Clients — Admin SAHAJA ID')
@section('back_url', route('admin.dashboard'))
@section('back_label', 'Overview')
@section('breadcrumb', 'clients')

@section('content')
    <x-page-header
        eyebrow="OAUTH2 REGISTRY"
        title="OAuth Clients"
        description="Kelola aplikasi pihak pertama maupun eksternal yang terintegrasi dengan SAHAJA ID."
    >
        <x-slot:actions>
            <x-btn :href="route('admin.clients.create')" variant="primary" size="md">+ Tambah Client</x-btn>
        </x-slot:actions>
    </x-page-header>

    @if (session('client_credentials'))
        @php $creds = session('client_credentials'); @endphp
        <div class="mt-6 rounded-2xl border border-amber-500/35 border-l-2 border-l-[var(--warning)] bg-amber-500/10 p-5 shadow-console">
            <div class="flex flex-col gap-1">
                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.1em] text-[var(--warning)]">ONE-TIME SECRET REVEAL</p>
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">Kredensial Client: {{ $creds['name'] }}</h2>
                <p class="text-xs text-[var(--text-secondary)]">
                    Secret tidak akan ditampilkan lagi setelah halaman ini ditutup. Segera salin dan simpan di konfigurasi aplikasi Anda.
                </p>
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <x-copy-field label="Client ID" :value="(string) $creds['id']" toast="Client ID disalin" />
                @if ($creds['is_public'] || empty($creds['secret']))
                    <div class="flex items-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] px-3.5 py-2 text-xs italic text-[var(--text-muted)]">
                        Public PKCE Client (tanpa client_secret)
                    </div>
                @else
                    <x-copy-field label="Client Secret" :value="$creds['secret']" toast="Client Secret disalin" />
                @endif
            </div>
        </div>
    @endif

    <!-- Toolbar: Search + Filter Tabs -->
    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-1.5 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-1">
            @php
                $tabs = [
                    'all' => 'All',
                    'active' => 'Active',
                    'first_party' => 'First-Party',
                    'inactive' => 'Inactive',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a
                    href="{{ route('admin.clients.index', array_filter(['filter' => $key, 'search' => request('search')])) }}"
                    class="rounded-lg px-3 py-1.5 font-mono text-xs font-medium transition-colors {{ $filter === $key
                        ? 'bg-[var(--brand-soft)] text-[var(--brand-ink)]'
                        : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau Client ID..."
                class="focus-ring w-full sm:w-64 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-3.5 py-2 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
            >
            <x-btn type="submit" variant="secondary" size="md">Cari</x-btn>
        </form>
    </div>

    <!-- Table -->
    <div class="mt-5 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
        @if ($clients->isEmpty())
            <x-empty-state
                title="Belum ada OAuth Client"
                description="Daftarkan aplikasi SAHAJA Suite atau klien eksternal pertama Anda untuk memulai otorisasi OAuth2."
            >
                <x-btn :href="route('admin.clients.create')" variant="primary" size="sm">+ Tambah Client</x-btn>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[var(--border-hairline)] text-sm">
                    <thead class="bg-[var(--bg-subtle)]/70 text-left font-mono text-[11px] uppercase tracking-[0.08em] text-[var(--text-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Aplikasi</th>
                            <th class="px-5 py-3.5">Client ID</th>
                            <th class="px-5 py-3.5">URIs</th>
                            <th class="px-5 py-3.5">Scopes</th>
                            <th class="px-5 py-3.5">Tipe</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Last Used</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-hairline)]">
                        @foreach ($clients as $client)
                            <tr class="hover:bg-[var(--bg-subtle)]/40 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[var(--text-primary)]">{{ $client->name }}</p>
                                    <p class="font-mono text-[11px] text-[var(--text-muted)]">
                                        {{ $client->confidential() ? 'Confidential' : 'Public PKCE' }} &middot; {{ $client->active_tokens_count }} token
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-copy-field :value="(string) $client->id" toast="Client ID disalin" :compact="true" />
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @php $uriCount = count($client->redirect_uris ?? ($client->redirect ? explode(',', $client->redirect) : [])); @endphp
                                    <x-badge variant="neutral">{{ $uriCount }} URI</x-badge>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($client->allowedScopes() as $scope)
                                            <x-badge variant="scope">{{ $scope }}</x-badge>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($client->is_first_party)
                                        <x-badge variant="first-party">First-Party</x-badge>
                                    @else
                                        <x-badge variant="neutral">External</x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <form id="toggle-client-{{ $client->id }}" method="POST" action="{{ route('admin.clients.toggle', $client) }}">
                                        @csrf
                                    </form>
                                    <button
                                        type="button"
                                        x-data
                                        @click="$dispatch('open-confirm', {
                                            title: '{{ $client->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Client {{ $client->name }}?',
                                            message: '{{ $client->is_active ? 'Menonaktifkan client akan mencabut seluruh token aktif milik client ini.' : 'Client ini akan diaktifkan kembali untuk menerima permintaan OAuth.' }}',
                                            confirmText: '{{ $client->is_active ? 'Nonaktifkan' : 'Aktifkan' }}',
                                            variant: '{{ $client->is_active ? 'danger' : 'primary' }}',
                                            formId: 'toggle-client-{{ $client->id }}'
                                        })"
                                        class="cursor-pointer"
                                    >
                                        @if ($client->isActive())
                                            <x-badge variant="success" dot="true" dotColor="success">Aktif</x-badge>
                                        @else
                                            <x-badge variant="danger" dot="true" dotColor="danger">Nonaktif</x-badge>
                                        @endif
                                    </button>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-muted)] whitespace-nowrap">
                                    {{ $client->last_used_at?->diffForHumans() ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <x-btn :href="route('admin.clients.edit', $client)" variant="secondary" size="sm">Edit</x-btn>

                                        @if ($client->confidential())
                                            <form id="regen-client-{{ $client->id }}" method="POST" action="{{ route('admin.clients.regenerate-secret', $client) }}">
                                                @csrf
                                            </form>
                                            <x-btn
                                                variant="secondary"
                                                size="sm"
                                                x-data
                                                @click="$dispatch('open-confirm', {
                                                    title: 'Generate Ulang Secret?',
                                                    message: 'Secret lama untuk {{ $client->name }} akan segera tidak berlaku.',
                                                    confirmText: 'Regenerate',
                                                    variant: 'danger',
                                                    formId: 'regen-client-{{ $client->id }}'
                                                })"
                                            >
                                                Regen
                                            </x-btn>
                                        @endif

                                        <form id="delete-client-{{ $client->id }}" method="POST" action="{{ route('admin.clients.destroy', $client) }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <x-btn
                                            variant="danger"
                                            size="sm"
                                            x-data
                                            @click="$dispatch('open-confirm', {
                                                title: 'Hapus Client {{ $client->name }}?',
                                                message: 'Tindakan ini permanen. Pastikan seluruh token aktif sudah dicabut.',
                                                confirmText: 'Hapus',
                                                variant: 'danger',
                                                formId: 'delete-client-{{ $client->id }}'
                                            })"
                                        >
                                            Hapus
                                        </x-btn>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($clients->hasPages())
                <div class="border-t border-[var(--border-hairline)] px-5 py-4">
                    {{ $clients->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
