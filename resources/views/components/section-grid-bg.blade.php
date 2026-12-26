@props([
    'glow' => true,
])

<div {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-0 overflow-hidden']) }} aria-hidden="true">
    <div class="absolute inset-0 bg-arch-grid opacity-55 [mask-image:radial-gradient(ellipse_at_center,black_40%,transparent_85%)]"></div>
    @if ($glow)
        <div class="absolute -top-24 right-1/4 h-72 w-72 rounded-full bg-[var(--brand-500)] opacity-[0.08] blur-3xl"></div>
    @endif
</div>

