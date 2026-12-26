@extends('layouts.dashboard')

@section('title', 'Profil — SAHAJA ID')
@section('back_url', route('dashboard'))
@section('back_label', 'Overview')
@section('breadcrumb', 'profile')

@section('content')
    <x-page-header
        eyebrow="PROFILE SETTINGS"
        title="Pengaturan Profil"
        description="Identitas permanen Anda dikunci lintas aplikasi; Anda dapat memperbarui nama tampilan."
    />

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Permanent Identity (Readonly) -->
        <div class="min-w-0 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-6 shadow-console lg:col-span-6">
            <p class="font-mono text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--brand-500)]">IDENTITAS PERMANEN</p>
            <h2 class="mt-1 text-base font-semibold text-[var(--text-primary)]">Data Terkunci</h2>

            <div class="mt-5 flex items-center gap-3.5 pb-5 border-b border-[var(--border-hairline)]">
                @if ($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" class="h-12 w-12 rounded-xl object-cover ring-2 ring-[var(--brand-500)]/30">
                @else
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[var(--brand-soft)] font-mono text-sm font-bold text-[var(--brand-ink)]">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-xs font-medium text-[var(--text-primary)]">Foto Profil Google</p>
                    <p class="text-xs text-[var(--text-muted)]">Disinkronkan otomatis saat login via Google.</p>
                </div>
            </div>

            <div class="mt-5 space-y-3">
                <x-copy-field label="Username" :value="$user->username" toast="Username disalin" />
                <x-copy-field label="Alamat SAHAJA ID" :value="$user->sahaja_email" toast="Alamat SAHAJA ID disalin" />
                <x-copy-field label="Email Google" :value="$user->email" toast="Email Google disalin" />
            </div>

            <div class="mt-5 rounded-xl border border-[var(--border-hairline)] border-l-2 border-l-[var(--brand-500)] bg-[var(--bg-subtle)]/70 px-4 py-3 text-xs leading-relaxed text-[var(--text-secondary)]">
                Username &amp; email dikunci untuk menjaga konsistensi identitas lintas aplikasi SAHAJA Suite.
            </div>
        </div>

        <!-- Editable Display Name -->
        <div class="min-w-0 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-6 shadow-console lg:col-span-6">
            <p class="font-mono text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--brand-500)]">DETAIL TAMPILAN</p>
            <h2 class="mt-1 text-base font-semibold text-[var(--text-primary)]">Perbarui Nama</h2>

            <form method="POST" action="{{ route('dashboard.profile.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">
                        Nama Lengkap
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="100"
                        class="focus-ring mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[var(--bg-canvas)] px-4 py-2.5 text-sm text-[var(--text-primary)] focus:border-[var(--brand-500)]"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end border-t border-[var(--border-hairline)] pt-4">
                    <x-btn type="submit" variant="primary" size="md">
                        Simpan Perubahan
                    </x-btn>
                </div>
            </form>
        </div>
    </div>
@endsection
