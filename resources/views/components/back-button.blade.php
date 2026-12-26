@props([
    'href' => null,
    'label' => 'Kembali',
    'compactMobile' => false,
])

@php
    $classes = 'focus-ring inline-flex items-center justify-center gap-1.5 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-xs font-medium text-[var(--text-secondary)] hover:border-[var(--border-strong)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors duration-150 cursor-pointer shrink-0 '
        .($compactMobile ? 'h-9 w-9 sm:w-auto sm:px-3 sm:py-1.5' : 'px-2.5 py-1.5 sm:px-3');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} aria-label="{{ $label }}" title="{{ $label }}">
        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        <span class="{{ $compactMobile ? 'hidden sm:inline' : 'max-w-[92px] truncate sm:max-w-none' }}">{{ $label }}</span>
    </a>
@else
    <button
        type="button"
        onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ route('landing') }}')"
        {{ $attributes->merge(['class' => $classes]) }}
        aria-label="{{ $label }}"
        title="{{ $label }}"
    >
        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        <span class="{{ $compactMobile ? 'hidden sm:inline' : 'max-w-[92px] truncate sm:max-w-none' }}">{{ $label }}</span>
    </button>
@endif
