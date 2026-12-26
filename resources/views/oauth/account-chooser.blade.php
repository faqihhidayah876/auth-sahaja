@extends('layouts.auth')

@section('title', 'Pilih Akun — SAHAJA ID')
@section('back_url', $backUrl)
@section('back_aria', 'Kembali ke '.$client->name)

@section('content')
    <div
        x-data="accountChooser(@js(['clientName' => $client->name]))"
        class="relative w-full max-w-[450px] overflow-hidden rounded-[28px] border border-[#DADCE0] bg-white shadow-[0_1px_2px_rgba(60,64,67,0.08),0_4px_16px_rgba(60,64,67,0.06)] dark:border-white/15 dark:bg-[#0D1424] dark:shadow-console"
    >
        <!-- Header -->
        <div class="px-7 pt-8 pb-5 text-center sm:px-9">
            <div class="mx-auto flex items-center justify-center gap-2.5">
                @if ($client->logo_url)
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl border border-[#E8EAED] bg-[#F8FAFD] p-1.5 dark:border-white/10 dark:bg-[#131C31]">
                        <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="h-full w-full object-contain">
                    </div>
                @else
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl border border-[#E8EAED] bg-[#F8FAFD] p-2 dark:border-white/10 dark:bg-[#131C31]">
                        <img src="{{ asset('images/sahaja-id-logo.png') }}" alt="SAHAJA ID" class="h-full w-full object-contain">
                    </div>
                @endif
            </div>

            <h1 class="mt-4 text-[24px] font-semibold leading-tight tracking-[-0.02em] text-[#1F1F1F] dark:text-white">
                Pilih akun
            </h1>
            <p class="mt-1.5 text-[15px] text-[#5F6368] dark:text-slate-300">
                untuk melanjutkan ke <span class="font-semibold text-[#1A73E8] dark:text-[#60A5FA]">{{ $client->name }}</span>
            </p>
            @if ($clientDomain)
                <p class="mt-0.5 font-mono text-xs text-[#5F6368] dark:text-slate-400">{{ $clientDomain }}</p>
            @endif
        </div>

        <!-- Account List -->
        <div class="border-t border-[#E8EAED] dark:border-white/10">
            <ul class="divide-y divide-[#E8EAED] dark:divide-white/10">
                @foreach ($accounts as $account)
                    @php
                        $displaySubtitle = $account['sahaja_email'] ?: $account['email'];
                        $initials = strtoupper(substr($account['name'] ?: $account['email'], 0, 2));
                    @endphp
                    <li>
                        <button
                            type="button"
                            :disabled="loading"
                            @click="selectAccount(@js($account['target_url']), @js($account['current'] ? 'Mengalihkan ke '.$client->name.'...' : 'Beralih ke '.$account['name'].'...'))"
                            class="focus-ring group flex w-full items-center gap-3.5 px-7 py-3.5 text-left hover:bg-[#F8F9FA] active:bg-[#F1F3F4] dark:hover:bg-[#131C31] transition-colors duration-150 cursor-pointer disabled:opacity-60 sm:px-9"
                        >
                            @if (! empty($account['avatar']))
                                <img
                                    src="{{ $account['avatar'] }}"
                                    alt="{{ $account['name'] }}"
                                    referrerpolicy="no-referrer"
                                    class="h-10 w-10 shrink-0 rounded-full object-cover {{ $account['current'] ? 'ring-2 ring-[#2563EB]/50 ring-offset-2 ring-offset-white dark:ring-offset-[#0D1424]' : 'border border-[#E8EAED] dark:border-white/15' }}"
                                >
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#DBEAFE] font-mono text-xs font-semibold text-[#1E3A8A] dark:bg-blue-500/20 dark:text-blue-300 {{ $account['current'] ? 'ring-2 ring-[#2563EB]/50 ring-offset-2 ring-offset-white dark:ring-offset-[#0D1424]' : '' }}">
                                    {{ $initials }}
                                </span>
                            @endif

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="truncate text-sm font-semibold text-[#1F1F1F] dark:text-white">{{ $account['name'] }}</p>
                                    @if ($account['current'])
                                        <span class="shrink-0 rounded-full bg-[#E8F0FE] px-2 py-0.5 text-[10px] font-medium text-[#1A73E8] dark:bg-blue-500/15 dark:text-blue-300">
                                            Akun saat ini
                                        </span>
                                    @endif
                                </div>
                                <p class="truncate font-mono text-xs text-[#5F6368] dark:text-slate-400">{{ $displaySubtitle }}</p>
                            </div>

                            <svg class="h-4 w-4 shrink-0 text-[#9AA0A6] group-hover:text-[#1F1F1F] dark:group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </li>
                @endforeach

                <!-- Use Another Account / Add Account -->
                <li>
                    <button
                        type="button"
                        :disabled="loading"
                        @click="selectAccount(@js($switchBaseUrl), 'Membuka pilihan akun Google...')"
                        class="focus-ring group flex w-full items-center gap-3.5 px-7 py-3.5 text-left hover:bg-[#F8F9FA] active:bg-[#F1F3F4] dark:hover:bg-[#131C31] transition-colors duration-150 cursor-pointer disabled:opacity-60 sm:px-9"
                    >
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#DADCE0] bg-[#F8FAFD] text-[#5F6368] group-hover:border-[#2563EB]/40 group-hover:text-[#1A73E8] dark:border-white/15 dark:bg-[#131C31] dark:text-slate-300 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                            </svg>
                        </span>
                        <span class="flex-1 text-sm font-medium text-[#1F1F1F] dark:text-slate-100">Gunakan akun lain</span>
                        <svg class="h-4 w-4 shrink-0 text-[#9AA0A6] group-hover:text-[#1F1F1F] dark:group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </li>
            </ul>
        </div>

        <!-- Consent Note & Cancel -->
        <div class="border-t border-[#E8EAED] bg-[#F8FAFD]/70 px-7 py-5 dark:border-white/10 dark:bg-[#0A101D] sm:px-9">
            <p class="text-xs leading-relaxed text-[#5F6368] dark:text-slate-400">
                Sebelum melanjutkan, SAHAJA ID akan membagikan nama, alamat email, dan foto profil Anda kepada
                <strong class="font-medium text-[#1F1F1F] dark:text-slate-200">{{ $client->name }}</strong>.
            </p>

            <div class="mt-4 flex items-center justify-end">
                <a
                    href="{{ $backUrl }}"
                    class="focus-ring rounded-full px-4 py-2 text-xs font-medium text-[#1A73E8] hover:bg-[#E8F0FE] dark:text-[#60A5FA] dark:hover:bg-blue-500/15 transition-colors"
                >
                    Batal
                </a>
            </div>
        </div>

        <!-- Loading Overlay -->
        <div
            x-show="loading"
            x-cloak
            x-transition.opacity.duration.150ms
            class="absolute inset-0 z-20 flex flex-col items-center justify-center gap-4 bg-white/95 backdrop-blur-xs dark:bg-[#0D1424]/95"
            role="status"
            aria-live="polite"
        >
            <svg class="h-9 w-9 animate-spin text-[#2563EB] motion-reduce:animate-none" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V1a11 11 0 0 0-11 11h3Z"></path>
            </svg>
            <p class="px-6 text-center text-sm font-medium text-[#1F1F1F] dark:text-slate-100" x-text="statusText"></p>
        </div>
    </div>
@endsection

