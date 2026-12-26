@extends('layouts.admin')

@section('title', ($client ? 'Edit Client' : 'Tambah Client').' — Admin SAHAJA ID')
@section('back_url', route('admin.clients.index'))
@section('back_label', 'Daftar Clients')
@section('breadcrumb', $client ? 'clients / edit' : 'clients / create')

@php
    $existingUris = old('redirect_uris');
    if (is_array($existingUris)) {
        $uriText = implode("\n", $existingUris);
    } elseif (is_string($existingUris)) {
        $uriText = $existingUris;
    } else {
        $uriText = implode("\n", $client?->redirect_uris ?? ($client?->redirect ? explode(',', $client->redirect) : []));
    }
    $selectedScopes = (array) old('scopes', $client?->scopes ?? $availableScopes);
    $appUrl = rtrim(config('app.url', 'https://auth.sahaja-ai.my.id'), '/');
@endphp

@section('content')
    <x-page-header
        eyebrow="OAUTH2 CLIENT CONFIGURATION"
        :title="$client ? 'Edit OAuth Client' : 'Tambah OAuth Client'"
        description="Konfigurasikan redirect URI exact-match, scope allowlist, dan mode client."
    />

    <div
        x-data="{
            name: @js(old('name', $client?->name ?? '')),
            urisRaw: @js($uriText),
            scopes: @js(array_values($selectedScopes)),
            isPublic: @js((bool) old('is_public', $client ? ! $client->confidential() : false)),
            clientId: @js($client ? (string) $client->id : '{CLIENT_ID}'),
            appUrl: @js($appUrl),
            get firstUri() {
                const lines = this.urisRaw.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
                return lines[0] || 'https://app.sahaja-ai.my.id/auth/sahaja-id/callback';
            },
            get scopeString() {
                return (this.scopes.length ? this.scopes : ['openid']).join(' ');
            },
            get authorizeUrl() {
                return this.appUrl + '/oauth/authorize\n'
                    + '  ?client_id=' + this.clientId + '\n'
                    + '  &redirect_uri=' + encodeURIComponent(this.firstUri) + '\n'
                    + '  &response_type=code\n'
                    + '  &scope=' + encodeURIComponent(this.scopeString) + '\n'
                    + '  &state=RANDOM_STATE\n'
                    + '  &code_challenge=PKCE_S256_CHALLENGE\n'
                    + '  &code_challenge_method=S256';
            },
            get tokenCurl() {
                let cmd = 'curl -X POST ' + this.appUrl + '/oauth/token \\\n'
                    + '  -H "Content-Type: application/x-www-form-urlencoded" \\\n'
                    + '  -d "grant_type=authorization_code" \\\n'
                    + '  -d "client_id=' + this.clientId + '" \\\n';
                if (!this.isPublic) {
                    cmd += '  -d "client_secret=YOUR_CLIENT_SECRET" \\\n';
                }
                cmd += '  -d "redirect_uri=' + this.firstUri + '" \\\n'
                    + '  -d "code=AUTH_CODE" \\\n'
                    + '  -d "code_verifier=ORIGINAL_VERIFIER"';
                return cmd;
            }
        }"
        class="mt-6 grid gap-6 lg:grid-cols-12"
    >
        <!-- Left: Form -->
        <div class="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 shadow-console lg:col-span-7">
            <form
                method="POST"
                action="{{ $client ? route('admin.clients.update', $client) : route('admin.clients.store') }}"
                class="space-y-5"
            >
                @csrf
                @if ($client)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">Nama Aplikasi *</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        x-model="name"
                        required
                        maxlength="100"
                        placeholder="SAHAJA Mail"
                        class="focus-ring mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[var(--bg-canvas)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="2"
                        maxlength="500"
                        placeholder="Deskripsi singkat aplikasi..."
                        class="focus-ring mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[var(--bg-canvas)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
                    >{{ old('description', $client?->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="logo_url" class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">Logo URL (opsional)</label>
                    <input
                        id="logo_url"
                        name="logo_url"
                        type="url"
                        value="{{ old('logo_url', $client?->logo_url) }}"
                        placeholder="https://sahaja-ai.my.id/logo.png"
                        class="focus-ring mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[var(--bg-canvas)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
                    >
                    @error('logo_url')
                        <p class="mt-1 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="redirect_uris" class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">
                        Redirect URIs * (baris per baris, maks. 5)
                    </label>
                    <textarea
                        id="redirect_uris"
                        name="redirect_uris"
                        rows="3"
                        x-model="urisRaw"
                        required
                        placeholder="https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback"
                        class="focus-ring mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[var(--bg-canvas)] px-4 py-2.5 font-mono text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--brand-500)]"
                    ></textarea>
                    <p class="mt-1 font-mono text-[11px] text-[var(--text-muted)]">Exact match wajib — tanpa wildcard (*).</p>
                    @error('redirect_uris')
                        <p class="mt-1 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                    @error('redirect_uris.*')
                        <p class="mt-1 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="block font-mono text-xs font-medium uppercase tracking-[0.06em] text-[var(--text-secondary)]">Allowed Scopes *</span>
                    <div class="mt-2 space-y-2">
                        @foreach ($availableScopes as $scope)
                            <label class="flex items-start gap-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 cursor-pointer hover:border-[var(--border-strong)] transition-colors">
                                <input
                                    type="checkbox"
                                    name="scopes[]"
                                    value="{{ $scope }}"
                                    x-model="scopes"
                                    class="mt-0.5 rounded border-[var(--border-strong)] text-[var(--brand-600)] focus:ring-[var(--brand-500)]"
                                >
                                <div>
                                    <span class="block font-mono text-xs font-semibold text-[var(--text-primary)]">{{ $scope }}</span>
                                    <span class="block text-xs text-[var(--text-secondary)]">{{ $scopeDescriptions[$scope] ?? '' }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('scopes')
                        <p class="mt-1 text-xs text-[var(--danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-3 border-t border-[var(--border-hairline)] pt-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_first_party"
                            value="1"
                            @checked(old('is_first_party', $client?->is_first_party ?? false))
                            class="mt-0.5 rounded border-[var(--border-strong)] text-[var(--brand-600)] focus:ring-[var(--brand-500)]"
                        >
                        <div>
                            <span class="block text-sm font-medium text-[var(--text-primary)]">First-Party Client (Auto-Approve)</span>
                            <span class="block text-xs text-[var(--text-secondary)]">Hanya untuk aplikasi resmi SAHAJA Suite; melewati layar consent.</span>
                        </div>
                    </label>

                    @if (! $client)
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input
                                type="checkbox"
                                name="is_public"
                                value="1"
                                x-model="isPublic"
                                class="mt-0.5 rounded border-[var(--border-strong)] text-[var(--brand-600)] focus:ring-[var(--brand-500)]"
                            >
                            <div>
                                <span class="block text-sm font-medium text-[var(--text-primary)]">Public Client (PKCE Only)</span>
                                <span class="block text-xs text-[var(--text-secondary)]">Tanpa client_secret (untuk SPA / mobile app).</span>
                            </div>
                        </label>
                    @endif

                    <label class="flex items-start gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $client?->is_active ?? true))
                            class="mt-0.5 rounded border-[var(--border-strong)] text-[var(--brand-600)] focus:ring-[var(--brand-500)]"
                        >
                        <div>
                            <span class="block text-sm font-medium text-[var(--text-primary)]">Aktif</span>
                            <span class="block text-xs text-[var(--text-secondary)]">Izinkan client memproses permintaan otorisasi OAuth2.</span>
                        </div>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-[var(--border-hairline)] pt-4">
                    <x-btn :href="route('admin.clients.index')" variant="secondary" size="md">Batal</x-btn>
                    <x-btn type="submit" variant="primary" size="md">
                        {{ $client ? 'Simpan Perubahan' : 'Buat Client' }}
                    </x-btn>
                </div>
            </form>
        </div>

        <!-- Right: Live Integration Preview -->
        <div class="space-y-4 lg:col-span-5">
            <div class="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 shadow-console">
                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.1em] text-[var(--brand-500)]">LIVE INTEGRATION PREVIEW</p>
                <h2 class="mt-1 text-sm font-semibold text-[var(--text-primary)]" x-text="name || 'OAuth Client Baru'"></h2>
                <p class="mt-1 text-xs text-[var(--text-secondary)]">
                    Snippet diperbarui otomatis mengikuti redirect URI, scope, dan tipe client yang Anda pilih.
                </p>

                <div class="mt-4 space-y-4">
                    <x-code-block title="GET /oauth/authorize" badge="PKCE S256">
                        <pre class="whitespace-pre-wrap break-all" x-text="authorizeUrl"></pre>
                    </x-code-block>

                    <x-code-block title="POST /oauth/token" badge="cURL">
                        <pre class="whitespace-pre-wrap break-all" x-text="tokenCurl"></pre>
                    </x-code-block>
                </div>
            </div>
        </div>
    </div>
@endsection
