<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <title>@yield('title', 'Masuk — SAHAJA ID')</title>
    @include('partials.head-meta')
</head>
<body class="min-h-full flex flex-col bg-[#F0F4F9] text-[#1F1F1F] dark:bg-[#070B14] dark:text-[#F1F5F9] transition-colors duration-150">
    <!-- Minimal Auth Header -->
    <header class="w-full">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-3 min-w-0">
                @php
                    $resolvedBackUrl = View::getSection('back_url', url('/'));
                    $resolvedBackAria = View::getSection('back_aria', 'Kembali ke aplikasi asal');
                @endphp
                <a
                    href="{{ $resolvedBackUrl }}"
                    aria-label="{{ $resolvedBackAria }}"
                    title="{{ $resolvedBackAria }}"
                    class="focus-ring inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#DADCE0] bg-white text-[#5F6368] hover:bg-[#F8F9FA] hover:text-[#1F1F1F] dark:border-white/15 dark:bg-[#0D1424] dark:text-slate-300 dark:hover:bg-[#131C31] dark:hover:text-white transition-colors"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>

                <div class="flex items-center gap-2 min-w-0">
                    <img src="{{ asset('images/sahaja-id-logo.png') }}" alt="SAHAJA ID" class="h-7 w-7 shrink-0 object-contain">
                    <span class="truncate text-sm font-semibold tracking-tight text-[#1F1F1F] dark:text-white">SAHAJA ID</span>
                </div>
            </div>

            <x-theme-toggle class="rounded-full border-[#DADCE0] dark:border-white/15" />
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-6 sm:px-6 sm:py-10">
        @yield('content')
    </main>

    <footer class="py-5">
        <div class="mx-auto flex max-w-[450px] flex-wrap items-center justify-between gap-2 px-4 text-xs text-[#5F6368] dark:text-slate-400">
            <span>&copy; {{ date('Y') }} SAHAJA Suite</span>
            <span class="font-mono text-[11px]">auth.sahaja-ai.my.id</span>
        </div>
    </footer>

    <x-toast />
    @stack('scripts')
</body>
</html>

