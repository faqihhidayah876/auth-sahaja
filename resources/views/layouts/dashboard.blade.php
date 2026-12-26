<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <title>@yield('title', 'Dashboard — SAHAJA ID')</title>
    @include('partials.head-meta')
</head>
<body
    x-data="{ mobileOpen: false }"
    class="min-h-full bg-[var(--bg-canvas)] text-[var(--text-primary)] transition-colors duration-150"
>
    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div
            x-show="mobileOpen"
            x-cloak
            @click="mobileOpen = false"
            class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-xs lg:hidden"
        ></div>

        <!-- User Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-[var(--border-hairline)] bg-[var(--bg-surface)] transition-transform duration-200 lg:static lg:translate-x-0"
            :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-16 items-center justify-between border-b border-[var(--border-hairline)] px-5">
                <a href="{{ route('landing') }}" class="focus-ring rounded-xl">
                    <x-sahaja-logo size="sm" subtitle="ACCOUNT" />
                </a>
                <button
                    type="button"
                    @click="mobileOpen = false"
                    class="lg:hidden rounded-lg p-1 text-[var(--text-muted)] hover:text-[var(--text-primary)] cursor-pointer"
                    aria-label="Tutup menu"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 p-3.5">
                @php
                    $userNav = [
                        [
                            'label' => 'Overview',
                            'href' => route('dashboard'),
                            'active' => request()->routeIs('dashboard'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />',
                        ],
                        [
                            'label' => 'Aplikasi Terhubung',
                            'href' => route('dashboard').'#aplikasi',
                            'active' => false,
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />',
                        ],
                        [
                            'label' => 'Sesi & Token',
                            'href' => route('dashboard.sessions'),
                            'active' => request()->routeIs('dashboard.sessions*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />',
                        ],
                        [
                            'label' => 'Profil',
                            'href' => route('dashboard.profile'),
                            'active' => request()->routeIs('dashboard.profile*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />',
                        ],
                    ];
                @endphp

                @foreach ($userNav as $item)
                    <a
                        href="{{ $item['href'] }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors duration-150 {{ $item['active']
                            ? 'bg-[var(--brand-soft)] text-[var(--brand-ink)] border border-[var(--brand-500)]/20'
                            : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)] border border-transparent' }}"
                    >
                        <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            {!! $item['icon'] !!}
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                @if (auth()->user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-[var(--border-hairline)]">
                        <p class="px-3 pb-1.5 font-mono text-[10px] font-medium uppercase tracking-[0.1em] text-[var(--text-muted)]">Developer</p>
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-[var(--brand-500)] hover:bg-[var(--brand-soft)] transition-colors"
                        >
                            <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                            <span>Admin Console</span>
                        </a>
                    </div>
                @endif
            </nav>

            <div class="border-t border-[var(--border-hairline)] p-3.5">
                <div class="flex items-center gap-2.5 rounded-xl bg-[var(--bg-subtle)] p-2.5">
                    @if (auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-8 w-8 rounded-lg object-cover">
                    @else
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--brand-soft)] font-mono text-xs font-semibold text-[var(--brand-ink)]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-[var(--text-primary)]">{{ auth()->user()->name }}</p>
                        <p class="truncate font-mono text-[10px] text-[var(--text-muted)]">{{ auth()->user()->username }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-[var(--border-hairline)] bg-[var(--bg-canvas)]/85 backdrop-blur-md px-4 sm:px-8">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileOpen = true"
                        class="focus-ring flex lg:hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] cursor-pointer"
                        aria-label="Buka sidebar"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <x-back-button
                        :href="View::getSection('back_url', route('landing'))"
                        :label="View::getSection('back_label', 'Beranda')"
                        :compactMobile="true"
                    />

                    <span class="hidden sm:inline-block font-mono text-xs text-[var(--text-muted)] truncate">
                        / dashboard @hasSection('breadcrumb') / @yield('breadcrumb') @endif
                    </span>
                </div>

                <div class="flex items-center gap-2.5">
                    <x-theme-toggle />
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-btn type="submit" variant="secondary" size="sm">Keluar</x-btn>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-5 py-8 sm:px-8">
                <div class="mx-auto max-w-5xl">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <x-confirm-modal />
    <x-toast />
    @stack('scripts')
</body>
</html>

