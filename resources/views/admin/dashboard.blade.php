@extends('layouts.admin')

@section('title', 'Overview — Admin SAHAJA ID')
@section('back_url', route('dashboard'))
@section('back_label', 'Dashboard User')
@section('breadcrumb', 'overview')

@section('content')
    <x-page-header
        eyebrow="DEVELOPER CONSOLE"
        title="System Overview"
        description="Ringkasan pengguna, OAuth clients, tren login 14 hari, dan aktivitas audit terbaru."
    >
        <x-slot:actions>
            <x-btn :href="route('admin.clients.create')" variant="primary" size="sm">+ Tambah Client</x-btn>
        </x-slot:actions>
    </x-page-header>

    <!-- 5 Stat Cards -->
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-stat-card label="Total Users" :value="number_format($stats['total_users'])" eyebrow="USERS" />
        <x-stat-card label="Active Clients" :value="number_format($stats['active_clients'])" eyebrow="CLIENTS" />
        <x-stat-card label="Logins Today" :value="number_format($stats['logins_today'])" eyebrow="24H" />
        <x-stat-card label="Active Tokens" :value="number_format($stats['active_tokens'])" eyebrow="TOKENS" />
        <x-stat-card
            label="Top Client"
            :value="$stats['top_client']?->name ?? '—'"
            :subtext="$stats['top_client'] ? $stats['top_client']->active_tokens_count.' token aktif' : 'Belum ada token'"
            eyebrow="TOP"
        />
    </div>

    <!-- Chart + Top Clients -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="min-w-0 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-6 shadow-console lg:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.1em] text-[var(--brand-500)]">TELEMETRY</p>
                    <h2 class="mt-0.5 text-sm font-semibold text-[var(--text-primary)]">Tren Login 14 Hari Terakhir</h2>
                </div>
                <x-badge variant="scope">event: login</x-badge>
            </div>
            <div class="mt-5 h-64 w-full min-w-0">
                <canvas id="loginTrendChart"></canvas>
            </div>
        </div>

        <div class="min-w-0 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-6 shadow-console lg:col-span-4">
            <p class="font-mono text-[10px] uppercase tracking-[0.1em] text-[var(--brand-500)]">RANKING</p>
            <h2 class="mt-0.5 text-sm font-semibold text-[var(--text-primary)]">Top OAuth Clients</h2>

            <div class="mt-4 space-y-2.5">
                @forelse ($topClients as $client)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)]/60 px-3.5 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-[var(--text-primary)]">{{ $client->name }}</p>
                            <p class="font-mono text-[10px] text-[var(--text-muted)]">
                                {{ $client->is_first_party ? 'FIRST-PARTY' : 'EXTERNAL' }}
                            </p>
                        </div>
                        <span class="rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-2.5 py-1 font-mono text-xs font-semibold tabular-nums text-[var(--text-primary)]">
                            {{ $client->active_tokens_count }}
                        </span>
                    </div>
                @empty
                    <p class="py-10 text-center text-xs text-[var(--text-muted)]">Belum ada OAuth client terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="mt-6 overflow-hidden rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] shadow-console">
        <div class="flex items-center justify-between border-b border-[var(--border-hairline)] px-6 py-4">
            <div>
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">Recent Activity</h2>
                <p class="text-xs text-[var(--text-secondary)]">10 event audit terakhir</p>
            </div>
            <a href="{{ route('admin.audit-logs.index') }}" class="font-mono text-xs font-medium text-[var(--brand-500)] hover:underline">
                Lihat semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[var(--border-hairline)] text-sm">
                <thead class="bg-[var(--bg-subtle)]/70 text-left font-mono text-[11px] uppercase tracking-[0.08em] text-[var(--text-muted)]">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Event</th>
                        <th class="px-5 py-3">User</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    @forelse ($recentLogs as $log)
                        <tr class="hover:bg-[var(--bg-subtle)]/40 transition-colors">
                            <td class="px-5 py-3 font-mono text-xs text-[var(--text-muted)] whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</td>
                            <td class="px-5 py-3"><x-badge variant="neutral">{{ $log->event_type }}</x-badge></td>
                            <td class="px-5 py-3 font-mono text-xs text-[var(--text-primary)]">{{ $log->user?->sahaja_email ?? $log->user?->email ?? '—' }}</td>
                            <td class="px-5 py-3 text-xs text-[var(--text-secondary)]">{{ $log->client?->name ?? '—' }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-[var(--text-muted)]">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-xs text-[var(--text-muted)]">Belum ada aktivitas tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('loginTrendChart');
        if (!canvas || !window.Chart) return;

        const labels = @js($chartLabels);
        const data = @js($chartData);
        let chartInstance = null;

        function renderChart() {
            if (chartInstance) {
                chartInstance.destroy();
            }

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(15, 23, 42, 0.08)';
            const textColor = isDark ? '#94A3B8' : '#64748B';
            const tooltipBg = isDark ? '#0D1424' : '#0F172A';

            chartInstance = new window.Chart(canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Login',
                        data,
                        borderColor: '#2563EB',
                        backgroundColor: isDark ? 'rgba(37, 99, 235, 0.16)' : 'rgba(37, 99, 235, 0.10)',
                        borderWidth: 2,
                        tension: 0.32,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#2563EB',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: tooltipBg,
                            titleColor: '#F1F5F9',
                            bodyColor: '#CBD5E1',
                            borderColor: 'rgba(148, 163, 184, 0.25)',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            ticks: { precision: 0, color: textColor, font: { family: 'JetBrains Mono', size: 11 } },
                            grid: { color: gridColor },
                        },
                        x: {
                            border: { display: false },
                            ticks: { color: textColor, font: { family: 'JetBrains Mono', size: 11 } },
                            grid: { display: false },
                        }
                    }
                }
            });
        }

        renderChart();
        window.addEventListener('theme-changed', renderChart);
    });
</script>
@endpush
