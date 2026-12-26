@extends('layouts.app')

@section('title', 'SAHAJA ID — Satu Identitas untuk Seluruh Ekosistem SAHAJA')

@php
    $domain = config('sahaja.domain', 'sahaja-ai.my.id');
    $sampleJson = json_encode([
        'id' => 1,
        'name' => 'Faqih Hidayah',
        'username' => 'faqih',
        'sahaja_email' => 'faqih@'.$domain,
        'email' => 'vaaaqee@gmail.com',
        'avatar' => 'https://lh3.googleusercontent.com/...',
        'email_verified' => true,
        'is_admin' => false,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
@endphp

@section('content')
    <!-- Section A: Asymmetric Hero (7/5) -->
    <section class="relative overflow-hidden border-b border-[var(--border-hairline)]">
        <x-section-grid-bg />

        <div class="relative mx-auto max-w-[1180px] px-5 py-16 sm:px-8 sm:py-24">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <!-- Left 7 cols -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2.5 font-mono text-xs font-medium uppercase tracking-[0.1em] text-[var(--text-secondary)]">
                        <span class="h-2 w-2 rounded-full bg-[var(--brand-500)]"></span>
                        <span>01 / IDENTITY PROVIDER</span>
                    </div>

                    <h1 class="mt-5 text-[clamp(2.25rem,5vw,3.6rem)] font-bold leading-[1.08] tracking-[-0.03em] text-[var(--text-primary)]">
                        Satu Identitas Presisi untuk Seluruh Ekosistem <span class="text-[var(--brand-500)]">SAHAJA</span>.
                    </h1>

                    <p class="mt-5 max-w-xl text-[0.98rem] leading-[1.68] text-[var(--text-secondary)]">
                        Masuk menggunakan akun Google Anda, klaim identitas permanen
                        <code class="rounded-md border border-[var(--border-hairline)] bg-[var(--bg-subtle)] px-1.5 py-0.5 font-mono text-[0.85em] text-[var(--brand-ink)]">username{{ '@' . $domain }}</code>,
                        dan akses SAHAJA AI, Cloud Sahaja, SAHAJA Mail, hingga SAHAJA Store tanpa password tambahan.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <x-btn
                                :href="auth()->user()->hasUsername() ? route('dashboard') : route('onboarding.username')"
                                variant="primary"
                                size="lg"
                            >
                                <span>Buka Dashboard</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </x-btn>
                            <x-btn href="#oauth-flow" variant="secondary" size="lg">
                                Lihat Alur OAuth
                            </x-btn>
                        @else
                            <x-btn :href="route('auth.google')" variant="primary" size="lg">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-white p-0.5">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.64Z"/>
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.44 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24Z"/>
                                        <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.57.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1Z"/>
                                        <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.59 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95Z"/>
                                    </svg>
                                </span>
                                <span>Masuk dengan Google</span>
                            </x-btn>
                            <x-btn href="#oauth-flow" variant="secondary" size="lg">
                                Lihat Alur OAuth
                            </x-btn>
                        @endauth
                    </div>

                    <!-- Micro Trust Row -->
                    <div class="mt-7 flex flex-wrap items-center gap-2">
                        <x-badge variant="scope">No password stored</x-badge>
                        <x-badge variant="scope">PKCE S256</x-badge>
                        <x-badge variant="scope">RSA-2048</x-badge>
                        <x-badge variant="scope">SQLite WAL</x-badge>
                    </div>
                </div>

                <!-- Right 5 cols: Identity Passport / Live Response Preview -->
                <div class="lg:col-span-5">
                    <div class="relative">
                        <div class="pointer-events-none absolute -inset-4 rounded-3xl bg-arch-dots opacity-40" aria-hidden="true"></div>

                        <div
                            x-data="{
                                copied: false,
                                copy() {
                                    window.copyToClipboard(@js($sampleJson), 'Contoh respons JSON disalin');
                                    this.copied = true;
                                    setTimeout(() => this.copied = false, 1500);
                                }
                            }"
                            class="relative overflow-hidden rounded-2xl border border-[var(--border-strong)] bg-[var(--bg-code)] text-slate-200 shadow-console"
                        >
                            <!-- Console Header -->
                            <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="rounded-md bg-blue-500/20 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-blue-300">GET</span>
                                    <code class="truncate font-mono text-xs text-slate-300">/api/user</code>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-md border border-emerald-400/25 bg-emerald-500/15 px-2 py-0.5 font-mono text-[11px] font-medium text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    200 OK
                                </span>
                            </div>

                            <!-- JSON Body -->
                            <div class="overflow-x-auto p-5 font-mono text-xs leading-6">
<pre class="text-slate-300">{
  <span class="text-blue-400">"id"</span>: <span class="text-slate-100">1</span>,
  <span class="text-blue-400">"name"</span>: <span class="text-slate-200">"Faqih Hidayah"</span>,
  <span class="text-blue-400">"username"</span>: <span class="text-slate-200">"faqih"</span>,
  <span class="text-blue-400">"sahaja_email"</span>: <span class="text-blue-300">"faqih{{ '@' . $domain }}"</span>,
  <span class="text-blue-400">"email"</span>: <span class="text-slate-200">"vaaaqee@gmail.com"</span>,
  <span class="text-blue-400">"avatar"</span>: <span class="text-slate-400">"https://lh3.googleusercontent.com/..."</span>,
  <span class="text-blue-400">"email_verified"</span>: <span class="text-emerald-400">true</span>,
  <span class="text-blue-400">"is_admin"</span>: <span class="text-slate-400">false</span>
}</pre>
                            </div>

                            <!-- Console Footer -->
                            <div class="flex items-center justify-between gap-2 border-t border-white/10 bg-white/[0.02] px-4 py-2.5">
                                <span class="truncate font-mono text-[11px] text-slate-400">
                                    Token scope: <span class="text-slate-200">openid profile email</span>
                                </span>
                                <button
                                    type="button"
                                    @click="copy()"
                                    class="focus-ring shrink-0 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-300 hover:bg-white/10 hover:text-white transition-colors cursor-pointer"
                                    x-text="copied ? 'Copied' : 'Copy'"
                                ></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section B: Spec Strip (4-col Hairline) -->
    <section id="spesifikasi" class="border-b border-[var(--border-hairline)] bg-[var(--bg-surface)]">
        <div class="mx-auto max-w-[1180px] px-5 sm:px-8">
            <div class="grid divide-y divide-[var(--border-hairline)] sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                <div class="py-6 sm:pr-6">
                    <span class="font-mono text-[11px] font-semibold text-[var(--brand-500)]">SPEC 01</span>
                    <p class="mt-1.5 font-mono text-sm font-semibold uppercase tracking-wide text-[var(--text-primary)]">OAuth 2.0</p>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">Authorization Code + PKCE S256 native</p>
                </div>
                <div class="py-6 sm:pl-6 lg:px-6">
                    <span class="font-mono text-[11px] font-semibold text-[var(--brand-500)]">SPEC 02</span>
                    <p class="mt-1.5 font-mono text-sm font-semibold uppercase tracking-wide text-[var(--text-primary)]">RSA 2048-bit</p>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">Access token JWT bertanda tangan RS256</p>
                </div>
                <div class="py-6 sm:pr-6 lg:px-6">
                    <span class="font-mono text-[11px] font-semibold text-[var(--brand-500)]">SPEC 03</span>
                    <p class="mt-1.5 font-mono text-sm font-semibold uppercase tracking-wide text-[var(--text-primary)]">First-Party SSO</p>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">Auto-approve aman untuk aplikasi resmi</p>
                </div>
                <div class="py-6 sm:pl-6">
                    <span class="font-mono text-[11px] font-semibold text-[var(--brand-500)]">SPEC 04</span>
                    <p class="mt-1.5 font-mono text-sm font-semibold uppercase tracking-wide text-[var(--text-primary)]">Google Identity</p>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">Zero password, verifikasi langsung via Google</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section C: Alur OAuth (#oauth-flow) -->
    <section id="oauth-flow" class="border-b border-[var(--border-hairline)] py-16 sm:py-24">
        <div class="mx-auto max-w-[1180px] px-5 sm:px-8">
            <div class="max-w-2xl">
                <p class="font-mono text-xs font-medium uppercase tracking-[0.1em] text-[var(--brand-500)]">02 / AUTHORIZATION PROTOCOL</p>
                <h2 class="mt-2 text-[1.75rem] sm:text-[2.15rem] font-bold tracking-[-0.02em] text-[var(--text-primary)]">
                    Alur OAuth2 Authorization Code + PKCE
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-[var(--text-secondary)]">
                    Kontrak standar RFC 6749 &amp; RFC 7636 untuk seluruh aplikasi SAHAJA Suite maupun klien eksternal.
                </p>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-12">
                <!-- Left: 4 Architectural Steps -->
                <div class="lg:col-span-5 space-y-3">
                    @php
                        $steps = [
                            ['num' => '01', 'title' => 'Redirect ke /oauth/authorize', 'desc' => 'Aplikasi klien mengirim client_id, redirect_uri exact-match, scope, state, dan PKCE code_challenge (S256).'],
                            ['num' => '02', 'title' => 'Verifikasi Client & PKCE', 'desc' => 'SAHAJA ID memvalidasi status client, exact redirect URI, dan scope allowlist. First-party otomatis disetujui.'],
                            ['num' => '03', 'title' => 'Tukar Code di /oauth/token', 'desc' => 'Klien menukar authorization code beserta code_verifier asli untuk memperoleh access_token & refresh_token.'],
                            ['num' => '04', 'title' => 'Ambil Identitas di /api/user', 'desc' => 'Gunakan Bearer token dengan scope openid untuk membaca identitas permanen username@sahaja-ai.my.id.'],
                        ];
                    @endphp

                    @foreach ($steps as $step)
                        <div class="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-4 transition-colors hover:border-[var(--border-strong)]">
                            <div class="flex items-start gap-3.5">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[var(--brand-soft)] font-mono text-xs font-semibold text-[var(--brand-ink)]">
                                    {{ $step['num'] }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ $step['title'] }}</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right: Tabbed Code Blocks -->
                <div class="lg:col-span-7" x-data="{ tab: 'authorize' }">
                    <div class="mb-3 flex items-center gap-2">
                        <button
                            type="button"
                            @click="tab = 'authorize'"
                            class="focus-ring rounded-xl border px-3.5 py-1.5 font-mono text-xs font-medium transition-colors cursor-pointer"
                            :class="tab === 'authorize'
                                ? 'border-[var(--brand-500)]/40 bg-[var(--brand-soft)] text-[var(--brand-ink)]'
                                : 'border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                        >
                            1. Authorize Request
                        </button>
                        <button
                            type="button"
                            @click="tab = 'token'"
                            class="focus-ring rounded-xl border px-3.5 py-1.5 font-mono text-xs font-medium transition-colors cursor-pointer"
                            :class="tab === 'token'
                                ? 'border-[var(--brand-500)]/40 bg-[var(--brand-soft)] text-[var(--brand-ink)]'
                                : 'border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                        >
                            2. Token Exchange
                        </button>
                    </div>

                    <div x-show="tab === 'authorize'">
                        <x-code-block title="GET https://auth.sahaja-ai.my.id/oauth/authorize" badge="PKCE S256">
<pre>GET /oauth/authorize
  ?client_id=1
  &amp;redirect_uri=https://sahaja-ai.my.id/auth/sahaja-id/callback
  &amp;response_type=code
  &amp;scope=openid%20profile%20email
  &amp;state=9f2d8c7a6b5e4d3c
  &amp;code_challenge=E9Melhoa2OwvFrEMTJguCHaoeK1t8URWbuGJSstw-cM
  &amp;code_challenge_method=S256</pre>
                        </x-code-block>
                    </div>

                    <div x-show="tab === 'token'" x-cloak>
                        <x-code-block title="POST https://auth.sahaja-ai.my.id/oauth/token" badge="JSON">
<pre>curl -X POST https://auth.sahaja-ai.my.id/oauth/token \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=authorization_code" \
  -d "client_id=1" \
  -d "client_secret=YOUR_CLIENT_SECRET" \
  -d "redirect_uri=https://sahaja-ai.my.id/auth/sahaja-id/callback" \
  -d "code=AUTH_CODE_FROM_CALLBACK" \
  -d "code_verifier=ORIGINAL_PKCE_VERIFIER"</pre>
                        </x-code-block>
                    </div>

                    <div class="mt-4 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-4 py-3 text-xs text-[var(--text-secondary)]">
                        <span class="font-mono font-medium text-[var(--text-primary)]">Endpoints aktif:</span>
                        <span class="ml-2 font-mono text-[11px]">/oauth/authorize &middot; /oauth/token &middot; /oauth/revoke &middot; /api/user</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section D: Ecosystem Directory Matrix (#ekosistem) -->
    <section id="ekosistem" class="border-b border-[var(--border-hairline)] bg-[var(--bg-surface)]/40 py-16 sm:py-24">
        <div class="mx-auto max-w-[1180px] px-5 sm:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="font-mono text-xs font-medium uppercase tracking-[0.1em] text-[var(--brand-500)]">03 / CONNECTED ECOSYSTEM</p>
                    <h2 class="mt-2 text-[1.75rem] sm:text-[2.15rem] font-bold tracking-[-0.02em] text-[var(--text-primary)]">
                        Ecosystem Directory Matrix
                    </h2>
                </div>
                <p class="font-mono text-xs text-[var(--text-muted)]">4 aplikasi terhubung dalam satu identitas</p>
            </div>

            @php
                $ecosystem = [
                    [
                        'abbr' => 'AI',
                        'name' => 'SAHAJA AI',
                        'domain' => 'sahaja-ai.my.id',
                        'url' => 'https://sahaja-ai.my.id',
                        'desc' => 'Asisten AI & modul SAHAJA Agent untuk alur kerja produktivitas.',
                        'scopes' => ['openid', 'profile', 'email'],
                    ],
                    [
                        'abbr' => 'CL',
                        'name' => 'Cloud Sahaja',
                        'domain' => 'cloud.sahaja-ai.my.id',
                        'url' => 'https://cloud.sahaja-ai.my.id',
                        'desc' => 'Penyimpanan berkas terenkripsi dan sinkronisasi lintas perangkat.',
                        'scopes' => ['openid', 'profile', 'email'],
                    ],
                    [
                        'abbr' => 'ML',
                        'name' => 'SAHAJA Mail',
                        'domain' => 'tempmail.sahaja-ai.my.id',
                        'url' => 'https://tempmail.sahaja-ai.my.id',
                        'desc' => 'Layanan kotak masuk email sementara dan manajemen alias.',
                        'scopes' => ['openid', 'email'],
                    ],
                    [
                        'abbr' => 'ST',
                        'name' => 'SAHAJA Store',
                        'domain' => 'store.sahaja-ai.my.id',
                        'url' => 'https://store.sahaja-ai.my.id',
                        'desc' => 'Katalog produk digital, lisensi, dan riwayat langganan.',
                        'scopes' => ['openid', 'profile', 'email'],
                    ],
                ];
            @endphp

            <div class="mt-8 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
                <div class="divide-y divide-[var(--border-hairline)]">
                    @foreach ($ecosystem as $app)
                        <a
                            href="{{ $app['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group grid items-center gap-4 border-l-2 border-l-transparent px-5 py-4 transition-all duration-150 hover:border-l-[var(--brand-500)] hover:bg-[var(--bg-subtle)]/70 md:grid-cols-12"
                        >
                            <div class="flex items-center gap-3.5 md:col-span-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] font-mono text-xs font-semibold text-[var(--text-primary)] group-hover:border-[var(--brand-500)]/40 group-hover:text-[var(--brand-500)] transition-colors">
                                    {{ $app['abbr'] }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--text-primary)]">{{ $app['name'] }}</p>
                                    <p class="truncate font-mono text-xs text-[var(--text-muted)]">{{ $app['domain'] }}</p>
                                </div>
                            </div>

                            <div class="md:col-span-4">
                                <p class="text-xs leading-relaxed text-[var(--text-secondary)]">{{ $app['desc'] }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 md:col-span-4 md:justify-end">
                                <x-badge variant="first-party">First-Party OAuth</x-badge>
                                @foreach ($app['scopes'] as $sc)
                                    <x-badge variant="scope">{{ $sc }}</x-badge>
                                @endforeach
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Section E: Keamanan (#keamanan) -->
    <section id="keamanan" class="border-b border-[var(--border-hairline)] py-16 sm:py-24">
        <div class="mx-auto max-w-[1180px] px-5 sm:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="lg:sticky lg:top-24">
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.1em] text-[var(--brand-500)]">04 / SECURITY ARCHITECTURE</p>
                        <h2 class="mt-2 text-[1.75rem] sm:text-[2.15rem] font-bold leading-tight tracking-[-0.02em] text-[var(--text-primary)]">
                            Dirancang untuk Kepercayaan, Bukan Sekadar Login.
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--text-secondary)]">
                            Setiap keputusan arsitektur meminimalkan permukaan serangan, mulai dari autentikasi tanpa password hingga isolasi cookie sesi.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-7 divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-6 shadow-console">
                    @php
                        $securityItems = [
                            ['01', 'Google-Only Authentication', 'Tidak ada password, hash kredensial, atau form reset yang berisiko credential stuffing.'],
                            ['02', 'Exact-Match Redirect URI', 'Validasi kesamaan string penuh tanpa wildcard untuk mencegah kebocoran authorization code.'],
                            ['03', 'RS256 Signing Key Berizin Ketat', 'Token ditandatangani kunci RSA-2048 lokal dengan izin berkas 660 khusus runtime PHP-FPM.'],
                            ['04', 'Audit Trail Lengkap', 'Setiap event login, otorisasi, penerbitan token, pencabutan, dan perubahan client tercatat permanen.'],
                            ['05', 'Revoke Per-Aplikasi & Global', 'Cabut akses satu aplikasi atau seluruh sesi aktif lintas perangkat secara instan dari dashboard.'],
                        ];
                    @endphp

                    @foreach ($securityItems as [$num, $title, $desc])
                        <div class="flex items-start gap-4 py-5">
                            <span class="font-mono text-xs font-semibold text-[var(--brand-500)] pt-0.5">{{ $num }}</span>
                            <div>
                                <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ $title }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">{{ $desc }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Section F: Closing CTA Band -->
    <section class="relative overflow-hidden py-16 sm:py-20">
        <x-section-grid-bg :glow="false" />
        <div class="relative mx-auto max-w-[1180px] px-5 sm:px-8">
            <div class="flex flex-col items-start justify-between gap-6 rounded-2xl border border-[var(--border-strong)] bg-[var(--bg-surface)] p-8 sm:flex-row sm:items-center sm:p-10 shadow-console">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[0.1em] text-[var(--brand-500)]">READY TO CONNECT</p>
                    <h2 class="mt-1.5 text-xl sm:text-2xl font-bold tracking-[-0.02em] text-[var(--text-primary)]">
                        Siap menyatukan akun ekosistem Anda?
                    </h2>
                    <p class="mt-1.5 text-sm text-[var(--text-secondary)]">
                        Klaim username permanen Anda dalam hitungan detik menggunakan akun Google.
                    </p>
                </div>

                @auth
                    <x-btn :href="route('dashboard')" variant="primary" size="lg">
                        Buka Dashboard
                    </x-btn>
                @else
                    <x-btn :href="route('auth.google')" variant="primary" size="lg">
                        Masuk dengan Google
                    </x-btn>
                @endauth
            </div>
        </div>
    </section>
@endsection
