@extends('layouts.auth')

@section('title', $client ? 'Masuk ke '.$client->name.' — SAHAJA ID' : 'Masuk — SAHAJA ID')
@section('back_url', $backUrl)
@section('back_aria', $client ? 'Kembali ke '.$client->name : 'Kembali ke beranda')

@php
    $domain = config('sahaja.domain', 'sahaja-ai.my.id');
@endphp

@section('content')
    <div class="w-full max-w-[448px] rounded-[28px] border border-[#DADCE0] bg-white p-7 sm:p-10 shadow-[0_1px_2px_rgba(60,64,67,0.08),0_4px_16px_rgba(60,64,67,0.06)] dark:border-white/15 dark:bg-[#0D1424] dark:shadow-console">
        <div class="text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-[#E8EAED] bg-[#F8FAFD] p-2 dark:border-white/10 dark:bg-[#131C31]">
                <img src="{{ asset('images/sahaja-id-logo.png') }}" alt="SAHAJA ID" class="h-full w-full object-contain">
            </div>

            <h1 class="mt-5 text-[26px] font-semibold leading-tight tracking-[-0.02em] text-[#1F1F1F] dark:text-white">
                Masuk
            </h1>

            @if ($client)
                <p class="mt-2 text-[15px] text-[#5F6368] dark:text-slate-300">
                    untuk melanjutkan ke <span class="font-semibold text-[#1A73E8] dark:text-[#60A5FA]">{{ $client->name }}</span>
                </p>
                @if ($clientDomain)
                    <p class="mt-1 font-mono text-xs text-[#5F6368] dark:text-slate-400">{{ $clientDomain }}</p>
                @endif
            @else
                <p class="mt-2 text-[15px] text-[#5F6368] dark:text-slate-300">
                    Gunakan akun Google Anda untuk melanjutkan ke SAHAJA ID.
                </p>
            @endif
        </div>

        @if (session('error'))
            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs leading-relaxed text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-8">
            <a
                href="{{ route('auth.google') }}"
                class="focus-ring flex w-full items-center justify-center gap-3 rounded-full border border-[#DADCE0] bg-white px-5 py-3.5 text-[15px] font-medium text-[#1F1F1F] hover:bg-[#F8F9FA] hover:border-[#C6C9CE] active:bg-[#F1F3F4] dark:border-white/15 dark:bg-[#131C31] dark:text-white dark:hover:bg-[#1B2742] transition-colors duration-150"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.64Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.44 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.57.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1Z"/>
                    <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.59 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95Z"/>
                </svg>
                <span>Lanjutkan dengan Google</span>
            </a>
        </div>

        <p class="mt-7 text-center text-xs leading-relaxed text-[#5F6368] dark:text-slate-400">
            Kami hanya membaca nama, alamat email, dan foto profil dari Google. Tidak ada password yang disimpan.
        </p>

        <div class="mt-6 flex items-center justify-between border-t border-[#E8EAED] pt-4 text-xs dark:border-white/10">
            <a
                href="{{ $backUrl }}"
                class="font-medium text-[#1A73E8] hover:underline dark:text-[#60A5FA]"
            >
                &larr; {{ $client ? 'Kembali ke '.$client->name : 'Kembali' }}
            </a>
            <span class="font-mono text-[11px] text-[#5F6368] dark:text-slate-400">{{ '@' . $domain }}</span>
        </div>
    </div>
@endsection
