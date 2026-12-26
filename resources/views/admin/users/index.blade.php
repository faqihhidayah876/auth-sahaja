@extends('layouts.admin')

@section('title', 'Users — Admin SAHAJA ID')
@section('back_url', route('admin.dashboard'))
@section('back_label', 'Overview')
@section('breadcrumb', 'users')

@section('content')
    <x-page-header
        eyebrow="IDENTITY DIRECTORY"
        title="Users"
        description="Kelola status aktif dan peran administrator pengguna SAHAJA ID."
    />

    <div class="mt-6 flex items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex w-full sm:w-auto items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, username, atau email..."
                class="focus-ring w-full sm:w-80 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-3.5 py-2 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
            >
            <x-btn type="submit" variant="secondary" size="md">Cari</x-btn>
        </form>
    </div>

    <div class="mt-5 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
        @if ($users->isEmpty())
            <x-empty-state title="Tidak ada pengguna ditemukan" description="Coba ubah kata kunci pencarian Anda." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[var(--border-hairline)] text-sm">
                    <thead class="bg-[var(--bg-subtle)]/70 text-left font-mono text-[11px] uppercase tracking-[0.08em] text-[var(--text-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Identitas SAHAJA</th>
                            <th class="px-5 py-3.5">Email Google</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Peran</th>
                            <th class="px-5 py-3.5">Last Login</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-hairline)]">
                        @foreach ($users as $user)
                            <tr class="hover:bg-[var(--bg-subtle)]/40 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($user->avatar)
                                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" class="h-8 w-8 rounded-lg object-cover">
                                        @else
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--brand-soft)] font-mono text-xs font-semibold text-[var(--brand-ink)]">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </span>
                                        @endif
                                        <span class="font-medium text-[var(--text-primary)] whitespace-nowrap">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($user->sahaja_email)
                                        <span class="font-mono text-xs text-[var(--text-primary)]">{{ $user->sahaja_email }}</span>
                                    @else
                                        <span class="font-mono text-xs italic text-[var(--text-muted)]">pending onboarding</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs text-[var(--text-secondary)]">{{ $user->email }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($user->is_active)
                                        <x-badge variant="success" dot="true" dotColor="success">Aktif</x-badge>
                                    @else
                                        <x-badge variant="danger" dot="true" dotColor="danger">Nonaktif</x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($user->is_admin)
                                        <x-badge variant="first-party">ADMIN</x-badge>
                                    @else
                                        <x-badge variant="neutral">USER</x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-[var(--text-muted)] whitespace-nowrap">
                                    {{ $user->last_login_at?->diffForHumans() ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($user->id !== auth()->id())
                                            <form id="toggle-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                                @csrf
                                            </form>
                                            <x-btn
                                                :variant="$user->is_active ? 'danger' : 'secondary'"
                                                size="sm"
                                                x-data
                                                @click="$dispatch('open-confirm', {
                                                    title: '{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $user->name }}?',
                                                    message: '{{ $user->is_active ? 'Pengguna ini tidak akan bisa login dan seluruh token aktifnya akan dicabut.' : 'Pengguna ini akan diizinkan kembali untuk login.' }}',
                                                    confirmText: '{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}',
                                                    variant: '{{ $user->is_active ? 'danger' : 'primary' }}',
                                                    formId: 'toggle-user-{{ $user->id }}'
                                                })"
                                            >
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </x-btn>
                                        @endif

                                        @if ($user->is_admin)
                                            @if (! ($user->id === auth()->id() && $adminCount <= 1))
                                                <form id="demote-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.demote', $user) }}">
                                                    @csrf
                                                </form>
                                                <x-btn
                                                    variant="secondary"
                                                    size="sm"
                                                    x-data
                                                    @click="$dispatch('open-confirm', {
                                                        title: 'Cabut Hak Admin?',
                                                        message: 'Pengguna {{ $user->name }} tidak lagi memiliki akses ke Admin Console.',
                                                        confirmText: 'Demote',
                                                        variant: 'danger',
                                                        formId: 'demote-user-{{ $user->id }}'
                                                    })"
                                                >
                                                    Demote
                                                </x-btn>
                                            @endif
                                        @else
                                            <form id="promote-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.promote', $user) }}">
                                                @csrf
                                            </form>
                                            <x-btn
                                                variant="secondary"
                                                size="sm"
                                                x-data
                                                @click="$dispatch('open-confirm', {
                                                    title: 'Promosikan Menjadi Admin?',
                                                    message: 'Pengguna {{ $user->name }} akan memiliki akses penuh ke Developer Console SAHAJA ID.',
                                                    confirmText: 'Promote',
                                                    variant: 'primary',
                                                    formId: 'promote-user-{{ $user->id }}'
                                                })"
                                            >
                                                Promote
                                            </x-btn>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-[var(--border-hairline)] px-5 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
