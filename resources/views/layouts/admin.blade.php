<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <title>@yield('title', 'Admin Console — SAHAJA ID')</title>
    @include('partials.head-meta')
</head>
<body
    x-data="{ collapsed: false, mobileOpen: false }"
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

        <!-- Admin Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-40 flex flex-col border-r border-[var(--border-hairline)] bg-[var(--bg-surface)] transition-all duration-200 lg:static"
            :class="[
                collapsed ? 'lg:w-[74px]' : 'lg:w-64',
                mobileOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0'
            ]"
        >
            <div class="flex h-16 items-center justify-between border-b border-[var(--border-hairline)] px-4">
                <a href="{{ route('admin.dashboard') }}" class="focus-ring overflow-hidden rounded-xl">
                    <x-sahaja-logo size="sm" subtitle="ADMIN CONSOLE" x-bind:class="collapsed ? 'justify-center' : ''" />
                </a>
                <button
                    type="button"
                    @click="collapsed = !collapsed"
                    class="hidden lg:flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[var(--text-muted)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)] cursor-pointer"
                    title="Ciutkan sidebar"
                    aria-label="Ciutkan sidebar"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 p-3">
                @php
                    $navItems = [
                        [
                            'label' => 'Overview',
                            'route' => 'admin.dashboard',
                            'active' => request()->routeIs('admin.dashboard'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />',
                        ],
                        [
                            'label' => 'OAuth Clients',
                            'route' => 'admin.clients.index',
                            'active' => request()->routeIs('admin.clients.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />',
                        ],
                        [
                            'label' => 'Users',
                            'route' => 'admin.users.index',
                            'active' => request()->routeIs('admin.users.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
                        ],
                        [
                            'label' => 'Audit Logs',
                            'route' => 'admin.audit-logs.index',
                            'active' => request()->routeIs('admin.audit-logs.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                        ],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors duration-150 {{ $item['active']
                            ? 'bg-[var(--brand-soft)] text-[var(--brand-ink)] border border-[var(--brand-500)]/20'
                            : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)] border border-transparent' }}"
                        title="{{ $item['label'] }}"
                    >
                        <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            {!! $item['icon'] !!}
                        </svg>
                        <span x-show="!collapsed" class="whitespace-nowrap">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-[var(--border-hairline)] p-3">
                <a
                    href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)] transition-colors"
                    title="Dashboard Pengguna"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Dashboard User</span>
                </a>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-[var(--border-hairline)] bg-[var(--bg-canvas)]/85 backdrop-blur-md px-4 sm:px-8">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileOpen = true"
                        class="focus-ring flex lg:hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] cursor-pointer"
                        aria-label="Buka menu"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <x-back-button
                        :href="View::getSection('back_url', route('dashboard'))"
                        :label="View::getSection('back_label', 'Dashboard')"
                        :compactMobile="true"
                    />

                    <span class="hidden sm:inline-block font-mono text-xs text-[var(--text-muted)] truncate">
                        / admin @hasSection('breadcrumb') / @yield('breadcrumb') @endif
                    </span>
                </div>

                <div class="flex items-center gap-2.5">
                    <x-theme-toggle />

                    <div class="hidden md:flex items-center gap-2 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-3 py-1.5 text-xs">
                        <span class="font-medium text-[var(--text-primary)]">{{ auth()->user()->name }}</span>
                        <x-badge variant="first-party">ADMIN</x-badge>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-btn type="submit" variant="secondary" size="sm">Keluar</x-btn>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-5 py-8 sm:px-8">
                <div class="mx-auto max-w-[1180px]">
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
