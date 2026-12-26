<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <title>@yield('title', 'SAHAJA ID — Identity Provider')</title>
    @include('partials.head-meta')
</head>
<body class="min-h-full flex flex-col bg-[var(--bg-canvas)] text-[var(--text-primary)] transition-colors duration-150">
    <!-- Global Sticky Navbar -->
    <header
        x-data="{ mobileMenu: false, userMenu: false }"
        class="sticky top-0 z-30 h-16 border-b border-[var(--border-hairline)] bg-[var(--bg-canvas)]/85 backdrop-blur-md"
    >
        <div class="mx-auto flex h-full max-w-[1180px] items-center justify-between gap-3 px-4 sm:px-8">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                @hasSection('back_url')
                    <x-back-button
                        :href="View::getSection('back_url')"
                        :label="View::getSection('back_label', 'Kembali')"
                    />
                    <span class="hidden sm:block h-5 w-px bg-[var(--border-hairline)]"></span>
                @endif

                <a href="{{ route('landing') }}" class="focus-ring rounded-xl min-w-0">
                    <x-sahaja-logo size="md" :hideTextOnMobile="View::hasSection('back_url')" />
                </a>
            </div>

            @if (request()->routeIs('landing'))
                <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-[var(--text-secondary)]">
                    <a href="#spesifikasi" class="hover:text-[var(--text-primary)] hover:underline underline-offset-8 decoration-[var(--border-strong)] transition-colors">Fitur</a>
                    <a href="#oauth-flow" class="hover:text-[var(--text-primary)] hover:underline underline-offset-8 decoration-[var(--border-strong)] transition-colors">Alur OAuth</a>
                    <a href="#ekosistem" class="hover:text-[var(--text-primary)] hover:underline underline-offset-8 decoration-[var(--border-strong)] transition-colors">Ekosistem</a>
                    <a href="#keamanan" class="hover:text-[var(--text-primary)] hover:underline underline-offset-8 decoration-[var(--border-strong)] transition-colors">Keamanan</a>
                </nav>
            @endif

            <div class="flex items-center gap-2.5">
                <x-theme-toggle />

                @auth
                    <div class="relative hidden sm:block" @click.outside="userMenu = false">
                        <button
                            type="button"
                            @click="userMenu = !userMenu"
                            class="focus-ring flex items-center gap-2.5 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] py-1 pl-1.5 pr-3 text-xs font-medium text-[var(--text-primary)] hover:border-[var(--border-strong)] transition-colors cursor-pointer"
                        >
                            @if (auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-6 w-6 rounded-lg object-cover">
                            @else
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[var(--brand-soft)] font-mono text-[10px] font-semibold text-[var(--brand-ink)]">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </span>
                            @endif
                            <span class="max-w-[120px] truncate">{{ auth()->user()->username ?? auth()->user()->name }}</span>
                            <svg class="h-3.5 w-3.5 text-[var(--text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div
                            x-show="userMenu"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-[var(--border-strong)] bg-[var(--bg-surface)] p-1.5 shadow-console"
                        >
                            <div class="border-b border-[var(--border-hairline)] px-3 py-2">
                                <p class="truncate text-xs font-semibold text-[var(--text-primary)]">{{ auth()->user()->name }}</p>
                                <p class="truncate font-mono text-[11px] text-[var(--text-muted)]">{{ auth()->user()->sahaja_email ?? auth()->user()->email }}</p>
                            </div>
                            @if (auth()->user()->hasUsername())
                                <a href="{{ route('dashboard') }}" class="mt-1 flex items-center rounded-xl px-3 py-2 text-xs font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]">Dashboard</a>
                                <a href="{{ route('dashboard.profile') }}" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]">Profil</a>
                                <a href="{{ route('dashboard.sessions') }}" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]">Sesi &amp; Token</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-[var(--brand-500)] hover:bg-[var(--brand-soft)]">Admin Console</a>
                                @endif
                            @else
                                <a href="{{ route('onboarding.username') }}" class="mt-1 flex items-center rounded-xl px-3 py-2 text-xs font-medium text-[var(--brand-500)] hover:bg-[var(--brand-soft)]">Klaim Username</a>
                            @endif
                            <div class="mt-1 border-t border-[var(--border-hairline)] pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center rounded-xl px-3 py-2 text-left text-xs font-medium text-[var(--danger)] hover:bg-red-500/10 cursor-pointer">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    @if (! request()->routeIs('login'))
                        <div class="hidden sm:block">
                            <x-btn :href="route('login')" variant="primary" size="sm">
                                Masuk
                            </x-btn>
                        </div>
                    @endif
                @endauth

                @if (request()->routeIs('landing') || auth()->check())
                    <!-- Mobile menu button -->
                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="focus-ring flex sm:hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] cursor-pointer"
                        aria-label="Buka menu navigasi"
                    >
                        <svg x-show="!mobileMenu" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="mobileMenu" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div
            x-show="mobileMenu"
            x-cloak
            x-transition.opacity.duration.150ms
            class="border-b border-[var(--border-hairline)] bg-[var(--bg-surface)] px-5 py-4 sm:hidden"
        >
            <div class="flex flex-col gap-1.5 text-sm">
                @if (request()->routeIs('landing'))
                    <a href="#spesifikasi" @click="mobileMenu = false" class="rounded-xl px-3 py-2 text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Fitur</a>
                    <a href="#oauth-flow" @click="mobileMenu = false" class="rounded-xl px-3 py-2 text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Alur OAuth</a>
                    <a href="#ekosistem" @click="mobileMenu = false" class="rounded-xl px-3 py-2 text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Ekosistem</a>
                    <a href="#keamanan" @click="mobileMenu = false" class="rounded-xl px-3 py-2 text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Keamanan</a>
                @endif

                @auth
                    <div class="my-1 border-t border-[var(--border-hairline)]"></div>
                    @if (auth()->user()->hasUsername())
                        <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2 font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">Dashboard</a>
                        <a href="{{ route('dashboard.profile') }}" class="rounded-xl px-3 py-2 text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Profil</a>
                        <a href="{{ route('dashboard.sessions') }}" class="rounded-xl px-3 py-2 text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Sesi &amp; Token</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2 font-medium text-[var(--brand-500)] hover:bg-[var(--brand-soft)]">Admin Console</a>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-xl px-3 py-2 text-left font-medium text-[var(--danger)] hover:bg-red-500/10 cursor-pointer">Keluar</button>
                    </form>
                @else
                    <div class="pt-2">
                        <x-btn :href="route('login')" variant="primary" size="md" class="w-full">Masuk ke SAHAJA ID</x-btn>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    @if (! View::hasSection('hide_footer'))
        <footer class="border-t border-[var(--border-hairline)] bg-[var(--bg-surface)]/50">
            <div class="mx-auto w-full max-w-[1180px] px-4 py-10 sm:px-8 sm:py-12">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3 md:gap-8">
                    <div class="min-w-0">
                        <x-sahaja-logo size="sm" />
                        <p class="mt-3 max-w-xs text-xs leading-relaxed text-[var(--text-secondary)]">
                            Identity Provider &amp; OAuth2 Server terpusat untuk seluruh ekosistem SAHAJA Suite. Satu akun permanen tanpa password tambahan.
                        </p>
                    </div>

                    <div class="min-w-0">
                        <p class="font-mono text-[11px] font-medium uppercase tracking-[0.1em] text-[var(--text-muted)]">Navigasi</p>
                        <ul class="mt-3 space-y-2 text-xs text-[var(--text-secondary)]">
                            <li><a href="{{ route('landing') }}#ekosistem" class="hover:text-[var(--text-primary)] transition-colors">Ekosistem Terhubung</a></li>
                            <li><a href="{{ route('landing') }}#oauth-flow" class="hover:text-[var(--text-primary)] transition-colors">Alur OAuth2 + PKCE</a></li>
                            <li><a href="{{ route('landing') }}#keamanan" class="hover:text-[var(--text-primary)] transition-colors">Arsitektur Keamanan</a></li>
                        </ul>
                    </div>

                    <div class="min-w-0">
                        <p class="font-mono text-[11px] font-medium uppercase tracking-[0.1em] text-[var(--text-muted)]">Status Sistem</p>
                        <div class="mt-3 inline-flex max-w-full items-center gap-2 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-3 py-2 font-mono text-xs text-[var(--text-primary)]">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-[var(--brand-500)]"></span>
                            <span class="break-all sm:break-normal">auth.sahaja-ai.my.id &middot; Operational</span>
                        </div>
                        <p class="mt-3 font-mono text-[11px] text-[var(--text-muted)]">
                            &copy; 2026 SAHAJA Suite. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    <x-confirm-modal />
    <x-toast />
    @stack('scripts')
</body>
</html>
