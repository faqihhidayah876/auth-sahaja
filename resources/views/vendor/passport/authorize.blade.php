@php
    if (! $client->isActive()) {
        abort(403, 'OAuth client tidak aktif.');
    }
    $shouldAutoApprove = $client->isFirstParty() && $request->query('prompt') !== 'consent';
    $consentBackUrl = \App\Services\OAuthOriginResolver::resolve($request, $client, (string) $request->query('redirect_uri', ''));
@endphp
@extends('layouts.auth')

@section('title', 'Izin Akses — SAHAJA ID')
@section('back_url', $consentBackUrl)
@section('back_aria', 'Kembali ke '.$client->name)

@section('content')
    <div
        class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-[460px] items-center px-5 py-12"
        @if ($shouldAutoApprove)
            x-data
            x-init="$nextTick(() => $refs.approveForm.submit())"
        @endif
    >
        <div class="w-full rounded-2xl border border-[var(--border-strong)] bg-[var(--bg-surface)] p-7 shadow-console">
            <!-- Header: SAHAJA ID -> Client -->
            <div class="flex items-center justify-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-1.5">
                    <img src="{{ asset('images/sahaja-id-logo.png') }}" alt="SAHAJA ID" class="h-full w-full object-contain">
                </div>

                <svg class="h-4 w-4 text-[var(--text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>

                @if ($client->logo_url)
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-1.5">
                        <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="h-full w-full object-contain">
                    </div>
                @else
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--brand-soft)] font-mono text-xs font-bold text-[var(--brand-ink)]">
                        {{ strtoupper(substr($client->name, 0, 2)) }}
                    </div>
                @endif
            </div>

            <div class="mt-5 text-center">
                <p class="font-mono text-[10px] uppercase tracking-[0.1em] text-[var(--brand-500)]">OAUTH2 AUTHORIZATION</p>
                <h1 class="mt-1.5 text-lg font-bold tracking-tight text-[var(--text-primary)]">
                    {{ $client->name }} meminta akses ke akun SAHAJA ID Anda
                </h1>
            </div>

            <!-- Logged-in Account Box -->
            <div class="mt-5 flex items-center gap-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] px-3.5 py-2.5">
                @if ($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" class="h-9 w-9 rounded-lg object-cover">
                @else
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[var(--brand-soft)] font-mono text-xs font-semibold text-[var(--brand-ink)]">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-[var(--text-primary)]">{{ $user->name }}</p>
                    <p class="truncate font-mono text-[11px] text-[var(--text-secondary)]">{{ $user->sahaja_email ?? $user->email }}</p>
                </div>
            </div>

            <!-- Requested Scopes -->
            @if (count($scopes) > 0)
                <div class="mt-5 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] p-4">
                    <p class="font-mono text-[10px] font-medium uppercase tracking-[0.08em] text-[var(--text-muted)]">
                        Izin yang Diminta
                    </p>
                    <ul class="mt-3 space-y-2.5 text-xs text-[var(--text-primary)]">
                        @foreach ($scopes as $scope)
                            <li class="flex items-start gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[var(--brand-500)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <div>
                                    <span class="font-mono text-[11px] font-semibold text-[var(--brand-ink)]">{{ $scope->id }}</span>
                                    <p class="text-[var(--text-secondary)] leading-relaxed">{{ $scope->description }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="mt-6 flex items-center gap-3">
                <form method="POST" action="{{ route('passport.authorizations.deny') }}" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <x-btn type="submit" variant="secondary" size="md" class="w-full">
                        Tolak
                    </x-btn>
                </form>

                <form method="POST" action="{{ route('passport.authorizations.approve') }}" x-ref="approveForm" class="flex-1">
                    @csrf
                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <x-btn type="submit" variant="primary" size="md" class="w-full">
                        Izinkan Akses
                    </x-btn>
                </form>
            </div>

            <!-- Transparent Redirect URI -->
            <div class="mt-5 border-t border-[var(--border-hairline)] pt-4">
                <p class="font-mono text-[10px] uppercase tracking-[0.08em] text-[var(--text-muted)]">Redirect Tujuan</p>
                <p class="mt-1 break-all font-mono text-[11px] text-[var(--text-secondary)]">
                    {{ $request->query('redirect_uri') }}
                </p>
            </div>
        </div>
    </div>
@endsection
