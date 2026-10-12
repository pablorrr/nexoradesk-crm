<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->
            <div class="mb-10 animate-fade-up">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Reports & Analytics
                        </h1>

                        <p class="mt-3 text-slate-500 text-lg">
                            Overview of your sales performance and tasks.
                        </p>
                    </div>

                    <div class="hidden md:block glass rounded-2xl px-5 py-3">
                        <p class="text-sm text-slate-500">
                            Reporting period
                        </p>

                        <p class="font-semibold text-indigo-600">
                            {{ currentYear }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Loading -->
            <div
                v-if="reportsStore.loading"
                class="crm-card p-10 text-center"
            >
                <p class="text-slate-500">
                    Loading reports...
                </p>
            </div>

            <!-- Error -->
            <div
                v-else-if="reportsStore.error"
                class="rounded-2xl border border-red-200 bg-red-50 p-6"
            >
                <h2 class="font-semibold text-red-800">
                    Unable to load reports
                </h2>

                <p class="mt-2 text-sm text-red-700">
                    {{ reportsStore.error }}
                </p>

                <button
                    type="button"
                    class="mt-4 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
                    @click="loadReports"
                >
                    Try again
                </button>
            </div>

            <template v-else-if="reportsStore.reports">

                <!-- Sales overview -->
                <section class="animate-fade-up">
                    <div class="mb-5">
                        <h2 class="text-2xl font-bold text-slate-900">
                            Sales Overview
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Summary of your deals and won sales.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                        <!-- Total deals -->
                        <div class="crm-card p-6">
                            <p class="text-sm font-medium text-slate-500">
                                Total Deals
                            </p>

                            <p class="mt-3 text-4xl font-bold text-slate-900">
                                {{ sales.total_deals }}
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                All deals
                            </p>
                        </div>

                        <!-- Won deals -->
                        <div class="crm-card p-6">
                            <p class="text-sm font-medium text-slate-500">
                                Won Deals
                            </p>

                            <p class="mt-3 text-4xl font-bold text-emerald-600">
                                {{ sales.won_deals }}
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                Successfully closed
                            </p>
                        </div>

                        <!-- Lost deals -->
                        <div class="crm-card p-6">
                            <p class="text-sm font-medium text-slate-500">
                                Lost Deals
                            </p>

                            <p class="mt-3 text-4xl font-bold text-rose-600">
                                {{ sales.lost_deals }}
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                Unsuccessful deals
                            </p>
                        </div>

                        <!-- Won sales value -->
                        <div class="crm-card p-6">
                            <p class="text-sm font-medium text-slate-500">
                                Won Sales Value
                            </p>

                            <div
                                v-if="sales.won_value_by_currency.length"
                                class="mt-3 space-y-2"
                            >
                                <p
                                    v-for="item in sales.won_value_by_currency"
                                    :key="item.currency"
                                    class="text-2xl font-bold text-indigo-600"
                                >
                                    {{ formatCurrency(item.total, item.currency) }}
                                </p>
                            </div>

                            <p
                                v-else
                                class="mt-3 text-3xl font-bold text-indigo-600"
                            >
                                —
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                Grouped by currency
                            </p>
                        </div>

                    </div>
                </section>

                <!-- Deal status chart -->
                <section class="mt-10 animate-fade-up">
                    <div class="mb-5">
                        <h2 class="text-2xl font-bold text-slate-900">
                            Deal Status
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Distribution of active, won and lost deals.
                        </p>
                    </div>

                    <div class="crm-card p-6 sm:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                            <!-- Doughnut chart -->
                            <div class="flex justify-center">
                                <div class="relative w-64 h-64 sm:w-72 sm:h-72">

                                    <svg
                                        viewBox="0 0 240 240"
                                        class="w-full h-full -rotate-90"
                                        role="img"
                                        aria-label="Deal status doughnut chart"
                                    >
                                        <circle
                                            cx="120"
                                            cy="120"
                                            r="82"
                                            fill="none"
                                            stroke="#e2e8f0"
                                            stroke-width="28"
                                        />

                                        <circle
                                            v-for="segment in dealStatusSegments"
                                            :key="segment.key"
                                            cx="120"
                                            cy="120"
                                            r="82"
                                            fill="none"
                                            :stroke="segment.color"
                                            stroke-width="28"
                                            stroke-linecap="butt"
                                            :stroke-dasharray="`${segment.length} ${circumference - segment.length}`"
                                            :stroke-dashoffset="-segment.offset"
                                            class="transition-all duration-700"
                                        />
                                    </svg>

                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <span class="text-sm font-medium text-slate-500">
                                            Total Deals
                                        </span>

                                        <span class="mt-1 text-4xl font-bold text-slate-900">
                                            {{ dealStatus.total }}
                                        </span>

                                        <span class="mt-1 text-xs text-slate-400">
                                            All statuses
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Legend -->
                            <div class="space-y-5">
                                <div
                                    v-for="item in dealStatus.items"
                                    :key="item.key"
                                    class="rounded-2xl border border-slate-100 p-4 transition hover:border-slate-200 hover:bg-slate-50"
                                >
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="h-3 w-3 shrink-0 rounded-full"
                                                :style="{ backgroundColor: item.color }"
                                            ></span>

                                            <span class="font-medium text-slate-700">
                                                {{ item.label }}
                                            </span>
                                        </div>

                                        <span class="text-lg font-bold text-slate-900">
                                            {{ item.count }}
                                        </span>
                                    </div>

                                    <div class="mt-3 flex items-center gap-3">
                                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                                            <div
                                                class="h-full rounded-full transition-all duration-500"
                                                :style="{
                                                    width: `${item.percentage}%`,
                                                    backgroundColor: item.color,
                                                }"
                                            ></div>
                                        </div>

                                        <span class="w-12 text-right text-sm font-semibold text-slate-500">
                                            {{ item.percentage }}%
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <!-- Monthly sales line chart -->
                <section class="mt-10 animate-fade-up">
                    <div class="mb-5">
                        <h2 class="text-2xl font-bold text-slate-900">
                            Monthly Sales
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Value of won deals by closing month in {{ reportYear }}.
                        </p>
                    </div>

                    <div class="crm-card p-6 sm:p-8">

                        <!-- Chart header -->
                        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-500">
                                    Total won sales
                                </p>

                                <p class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">
                                    {{ availableCurrencies.length
                                    ? formatCurrency(selectedCurrencyTotal, selectedCurrency)
                                    : '—'
                                    }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ reportYear }}
                                </p>
                            </div>

                            <div
                                v-if="availableCurrencies.length"
                                class="flex items-center gap-3"
                            >
                                <label
                                    for="sales-currency"
                                    class="text-sm text-slate-500"
                                >
                                    Currency
                                </label>

                                <select
                                    id="sales-currency"
                                    v-model="selectedCurrency"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                                >
                                    <option
                                        v-for="currency in availableCurrencies"
                                        :key="currency"
                                        :value="currency"
                                    >
                                        {{ currency }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- SVG line chart -->
                        <div
                            v-if="availableCurrencies.length"
                            class="w-full"
                        >
                            <div class="relative w-full">
                                <svg
                                    viewBox="0 0 720 300"
                                    preserveAspectRatio="xMidYMid meet"
                                    class="w-full overflow-visible"
                                    role="img"
                                    aria-label="Monthly won sales line chart"
                                >
                                    <defs>
                                        <linearGradient
                                            id="sales-area-gradient"
                                            x1="0"
                                            y1="0"
                                            x2="0"
                                            y2="1"
                                        >
                                            <stop
                                                offset="0%"
                                                stop-color="#6366f1"
                                                stop-opacity="0.24"
                                            />

                                            <stop
                                                offset="100%"
                                                stop-color="#6366f1"
                                                stop-opacity="0.01"
                                            />
                                        </linearGradient>
                                    </defs>

                                    <!-- Horizontal grid -->
                                    <g
                                        v-for="line in chartGrid"
                                        :key="line.y"
                                    >
                                        <line
                                            x1="48"
                                            :y1="line.y"
                                            x2="700"
                                            :y2="line.y"
                                            stroke="#e2e8f0"
                                            stroke-dasharray="4 5"
                                        />

                                        <text
                                            x="38"
                                            :y="line.y + 4"
                                            text-anchor="end"
                                            font-size="10"
                                            fill="#94a3b8"
                                        >
                                            {{ formatCompactCurrency(line.value) }}
                                        </text>
                                    </g>

                                    <!-- Filled area -->
                                    <path
                                        v-if="hasMonthlySales"
                                        :d="salesAreaPath"
                                        fill="url(#sales-area-gradient)"
                                    />

                                    <!-- Sales line -->
                                    <path
                                        v-if="hasMonthlySales"
                                        :d="salesLinePath"
                                        fill="none"
                                        stroke="#6366f1"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    <!-- Month points -->
                                    <g
                                        v-for="point in chartPoints"
                                        :key="point.number"
                                    >
                                        <circle
                                            :cx="point.x"
                                            :cy="point.y"
                                            r="5"
                                            fill="#ffffff"
                                            stroke="#6366f1"
                                            stroke-width="3"
                                        >
                                            <title>
                                                {{ point.label }}:
                                                {{ formatCurrency(point.value, selectedCurrency) }}
                                            </title>
                                        </circle>

                                        <text
                                            :x="point.x"
                                            y="280"
                                            text-anchor="middle"
                                            font-size="11"
                                            fill="#64748b"
                                        >
                                            {{ point.label }}
                                        </text>
                                    </g>
                                </svg>
                            </div>

                            <!-- Monthly details -->
                            <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                                <div
                                    v-for="month in monthlyChart"
                                    :key="month.number"
                                    class="rounded-xl border border-slate-100 bg-slate-50/70 p-3"
                                >
                                    <p class="text-xs font-medium text-slate-500">
                                        {{ month.label }}
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-slate-800">
                                        {{ formatCurrency(month.value, selectedCurrency) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- No data -->
                        <div
                            v-else
                            class="py-12 text-center"
                        >
                            <div class="mb-4 text-4xl">
                                📊
                            </div>

                            <h3 class="text-lg font-semibold text-slate-800">
                                No sales data yet
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                Won deals with a closing date will appear here.
                            </p>
                        </div>

                    </div>
                </section>

                <!-- Tasks overview -->
                <section class="mt-10 animate-fade-up">
                    <div class="mb-5">
                        <h2 class="text-2xl font-bold text-slate-900">
                            Tasks Overview
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Current status of your tasks.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                        <!-- Completed -->
                        <div class="crm-card p-6">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-slate-500">
                                    Completed
                                </p>

                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                    ✓
                                </span>
                            </div>

                            <p class="mt-4 text-4xl font-bold text-emerald-600">
                                {{ taskStats.completed }}
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                Finished tasks
                            </p>
                        </div>

                        <!-- Pending -->
                        <div class="crm-card p-6">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-slate-500">
                                    Pending
                                </p>

                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                    …
                                </span>
                            </div>

                            <p class="mt-4 text-4xl font-bold text-amber-600">
                                {{ taskStats.pending }}
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                Tasks not yet completed
                            </p>
                        </div>

                        <!-- Overdue -->
                        <div class="crm-card p-6">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-slate-500">
                                    Overdue
                                </p>

                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                                    !
                                </span>
                            </div>

                            <p class="mt-4 text-4xl font-bold text-rose-600">
                                {{ taskStats.overdue }}
                            </p>

                            <p class="mt-2 text-sm text-slate-400">
                                Tasks past their due date
                            </p>
                        </div>

                    </div>
                </section>

            </template>

        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';

import Navigation from '../../components/Navigation.vue';
import { useReportsStore } from '../../stores/reports';

const reportsStore = useReportsStore();

const currentYear = new Date().getFullYear();
const selectedCurrency = ref('');

const circumference = 2 * Math.PI * 82;

const sales = computed(() => {
    return reportsStore.reports?.sales ?? {
        total_deals: 0,
        won_deals: 0,
        lost_deals: 0,
        won_value_by_currency: [],
    };
});

const taskStats = computed(() => {
    return reportsStore.reports?.tasks ?? {
        completed: 0,
        pending: 0,
        overdue: 0,
    };
});

const reportYear = computed(() => {
    return reportsStore.reports?.monthly_sales?.year ?? currentYear;
});

const monthlyItems = computed(() => {
    return reportsStore.reports?.monthly_sales?.items ?? [];
});

/*
|--------------------------------------------------------------------------
| Deal status chart
|--------------------------------------------------------------------------
*/

const dealStatus = computed(() => {
    const total = Math.max(0, Number(sales.value.total_deals) || 0);
    const won = Math.max(0, Number(sales.value.won_deals) || 0);
    const lost = Math.max(0, Number(sales.value.lost_deals) || 0);

    const active = Math.max(0, total - won - lost);

    const items = [
        {
            key: 'active',
            label: 'Active Deals',
            count: active,
            color: '#6366f1',
        },
        {
            key: 'won',
            label: 'Won Deals',
            count: won,
            color: '#10b981',
        },
        {
            key: 'lost',
            label: 'Lost Deals',
            count: lost,
            color: '#f43f5e',
        },
    ].map(item => ({
        ...item,
        percentage: total > 0
            ? Math.round((item.count / total) * 100)
            : 0,
    }));

    return {
        total,
        items,
    };
});

const dealStatusSegments = computed(() => {
    let offset = 0;

    return dealStatus.value.items.map(item => {
        const length = dealStatus.value.total > 0
            ? (item.count / dealStatus.value.total) * circumference
            : 0;

        const segment = {
            ...item,
            length,
            offset,
        };

        offset += length;

        return segment;
    });
});

/*
|--------------------------------------------------------------------------
| Monthly sales chart
|--------------------------------------------------------------------------
*/

const availableCurrencies = computed(() => {
    return [
        ...new Set(
            monthlyItems.value
                .map(item => item.currency)
                .filter(Boolean)
        ),
    ];
});

watch(
    availableCurrencies,
    currencies => {
        if (!currencies.length) {
            selectedCurrency.value = '';
            return;
        }

        if (!currencies.includes(selectedCurrency.value)) {
            selectedCurrency.value = currencies[0];
        }
    },
    { immediate: true }
);

const monthlyChart = computed(() => {
    const items = monthlyItems.value.filter(
        item => item.currency === selectedCurrency.value
    );

    const valuesByMonth = new Map(
        items.map(item => [
            Number(item.month),
            Number(item.total) || 0,
        ])
    );

    const formatter = new Intl.DateTimeFormat('en', {
        month: 'short',
    });

    return Array.from({ length: 12 }, (_, index) => {
        const number = index + 1;

        return {
            number,
            label: formatter.format(new Date(reportYear.value, index, 1)),
            value: valuesByMonth.get(number) ?? 0,
        };
    });
});

const selectedCurrencyTotal = computed(() => {
    return monthlyChart.value.reduce(
        (total, month) => total + month.value,
        0
    );
});

const hasMonthlySales = computed(() => {
    return monthlyChart.value.some(month => month.value > 0);
});

const chartMaximum = computed(() => {
    const max = Math.max(
        ...monthlyChart.value.map(month => month.value),
        0
    );

    // Keep a useful vertical scale even when sales values are zero.
    return max > 0 ? max * 1.15 : 1;
});

const chartPoints = computed(() => {
    const left = 48;
    const right = 700;
    const top = 24;
    const bottom = 250;

    const width = right - left;
    const height = bottom - top;

    return monthlyChart.value.map((month, index) => {
        const x = left + (width / 11) * index;
        const y = bottom - (month.value / chartMaximum.value) * height;

        return {
            ...month,
            x,
            y,
        };
    });
});

const chartGrid = computed(() => {
    const top = 24;
    const bottom = 250;
    const height = bottom - top;

    return Array.from({ length: 5 }, (_, index) => {
        const ratio = index / 4;

        return {
            y: top + height * ratio,
            value: chartMaximum.value * (1 - ratio),
        };
    });
});

const salesLinePath = computed(() => {
    return chartPoints.value
        .map((point, index) => {
            return `${index === 0 ? 'M' : 'L'} ${point.x} ${point.y}`;
        })
        .join(' ');
});

const salesAreaPath = computed(() => {
    const points = chartPoints.value;

    if (!points.length) {
        return '';
    }

    const first = points[0];
    const last = points[points.length - 1];

    return [
        `M ${first.x} 250`,
        ...points.map(point => `L ${point.x} ${point.y}`),
        `L ${last.x} 250`,
        'Z',
    ].join(' ');
});

/*
|--------------------------------------------------------------------------
| Formatting and loading
|--------------------------------------------------------------------------
*/

function formatCurrency(value, currency) {
    const amount = Number(value) || 0;

    try {
        return new Intl.NumberFormat('pl-PL', {
            style: 'currency',
            currency: currency || 'PLN',
            maximumFractionDigits: 2,
        }).format(amount);
    } catch {
        return `${amount.toLocaleString('pl-PL')} ${currency || ''}`.trim();
    }
}

function formatCompactCurrency(value) {
    const amount = Number(value) || 0;

    try {
        return new Intl.NumberFormat('pl-PL', {
            notation: 'compact',
            maximumFractionDigits: 1,
        }).format(amount);
    } catch {
        return amount.toLocaleString('pl-PL');
    }
}

async function loadReports() {
    try {
        await reportsStore.fetchReports();
    } catch (error) {
        console.error('Reports loading error:', error);
    }
}

onMounted(loadReports);
</script>
