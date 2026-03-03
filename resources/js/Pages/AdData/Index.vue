<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    metrics: Object,
    campaignCount: Number,
    meta: Object,
    error: Object,
});

const metricLabels = {
    budget: { label: 'Budget', icon: '💰', unit: '$' },
    impressions: { label: 'Impressions', icon: '👁', unit: '' },
    clicks: { label: 'Clicks', icon: '🖱', unit: '' },
    conversions: { label: 'Conversions', icon: '✅', unit: '' },
    users: { label: 'Users', icon: '👤', unit: '' },
    sessions: { label: 'Sessions', icon: '📊', unit: '' },
};
</script>

<template>
    <Head title="Campaign Metrics" />

    <div class="min-h-screen bg-slate-950 text-slate-100 font-sans">
        <!-- Gradient ambient background -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl" />
            <div class="absolute top-1/2 -left-40 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl" />
        </div>

        <div class="relative max-w-6xl mx-auto px-6 py-16">
            <!-- Header -->
            <header class="mb-16">
                <h1 class="text-4xl font-bold tracking-tight text-white mb-2">
                    Campaign Metrics
                </h1>
                <p class="text-slate-400 text-lg">
                    Aggregated performance across {{ campaignCount }} digital marketing campaigns
                </p>
            </header>

            <!-- Error state -->
            <div
                v-if="error"
                class="mb-12 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-8 backdrop-blur-sm"
            >
                <div class="flex items-start gap-4">
                    <span class="text-3xl" aria-hidden="true">⚠️</span>
                    <div>
                        <h2 class="text-xl font-semibold text-rose-200 mb-2">
                            Unable to load campaign data
                        </h2>
                        <p class="text-rose-200/90 mb-4">
                            {{ error.message }}
                        </p>
                        <p class="text-sm text-slate-400">
                            The API may be temporarily unavailable. Please try again in a moment.
                            {{ error.statusCode ? ` (HTTP ${error.statusCode})` : '' }}
                        </p>
                        <a
                            href="/"
                            class="inline-block mt-4 px-5 py-2.5 rounded-lg bg-rose-500/20 text-rose-200 font-medium hover:bg-rose-500/30 transition-colors"
                        >
                            Retry
                        </a>
                    </div>
                </div>
            </div>

            <!-- Metrics grid -->
            <div
                v-else-if="metrics"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"
            >
                <article
                    v-for="(data, key) in metrics"
                    :key="key"
                    class="group rounded-2xl border border-slate-700/50 bg-slate-900/50 backdrop-blur-sm p-6 hover:border-emerald-500/30 hover:bg-slate-800/50 transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-2xl" aria-hidden="true">
                            {{ metricLabels[key]?.icon ?? '📈' }}
                        </span>
                        <span class="text-xs font-medium uppercase tracking-wider text-slate-500">
                            {{ metricLabels[key]?.label ?? key }}
                        </span>
                    </div>
                    <p class="text-3xl font-bold tabular-nums text-white">
                        {{ metricLabels[key]?.unit }}{{ data.formatted }}
                    </p>
                </article>
            </div>

            <!-- Meta / timestamp -->
            <footer v-if="meta?.timestamp && !error" class="mt-12 flex flex-wrap items-center gap-4 text-sm text-slate-500">
                <span>Last updated: {{ new Date(meta.timestamp).toLocaleString() }}</span>
                <a
                    href="/"
                    class="text-emerald-400 hover:text-emerald-300 transition-colors"
                >
                    Refresh data
                </a>
            </footer>
        </div>
    </div>
</template>
