<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle">
            <x-slot:action>
                <a href="{{ route('app.page-editor', 'nova') }}"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('pagesAdmin.new')">Nova página</span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-wk.kpi-card titleKey="dashboard.kpi.pages" value="$store.wiki.pages.length" icon="file-text" accent="brand"
                hint="$t('dashboard.kpi.pagesHint', { count: $store.wiki.spaces.length })" />
            <x-wk.kpi-card titleKey="dashboard.kpi.drafts" value="drafts" icon="edit" accent="warning"
                hint="$t('dashboard.kpi.draftsHint')" />
            <x-wk.kpi-card titleKey="dashboard.kpi.comments" value="openComments" icon="message-circle" accent="info"
                hint="$t('dashboard.kpi.commentsHint')" />
            <x-wk.kpi-card titleKey="dashboard.kpi.stale" value="stale" icon="alert-triangle" accent="error"
                hint="$t('dashboard.kpi.staleHint')" />
        </div>

        {{-- Gráficos --}}
        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.charts.views')">Leituras por mês</h2>
                    <span class="text-xs text-muted" x-text="$t('dashboard.charts.lastMonths', { count: 8 })"></span>
                </div>
                <div class="mt-4" x-ref="viewsChart"></div>
            </div>

            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.charts.edits')">Edições por mês</h2>
                <div class="mt-4" x-ref="editsChart"></div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            {{-- Páginas por espaço --}}
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.bySpace.title')">Páginas por espaço</h2>
                    <a href="{{ route('app.spaces') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400"
                        x-text="$t('common.viewAll')">Ver tudo</a>
                </div>
                <ul class="mt-5 space-y-4">
                    <template x-for="row in stats" :key="row.space.id">
                        <li>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="inline-flex items-center gap-2 truncate text-body">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-white"
                                        :style="`background-color: ${row.space.color}`">
                                        <x-wk.space-icon icon="row.space.icon" :size="13" />
                                    </span>
                                    <span x-text="row.space.name"></span>
                                </span>
                                <span class="shrink-0 font-medium text-heading" x-text="row.pages"></span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full"
                                    :style="`width: ${(row.pages / maxPages) * 100}%; background-color: ${row.space.color}`"></div>
                            </div>
                            <p class="mt-1 text-xs text-muted"
                                x-text="$t('dashboard.bySpace.views', { count: row.views, formatted: $number(row.views) })
                                    + (row.stale > 0 ? ' · ' + $t('dashboard.bySpace.stale', { count: row.stale }) : '')"></p>
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Mais lidas --}}
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.popular')">Páginas mais lidas</h2>
                <ul class="mt-4 divide-y divide-[color:var(--tx-border)]">
                    <template x-for="page in popular" :key="page.id">
                        <li class="flex items-center justify-between gap-3 py-3">
                            <a :href="'{{ url('/app/paginas') }}/' + page.id" class="min-w-0">
                                <p class="truncate text-sm font-medium text-heading" x-text="page.title"></p>
                                <p class="truncate text-xs text-muted" x-text="$store.wiki.spaceById(page.spaceId)?.name"></p>
                            </a>
                            <span class="shrink-0 text-xs text-muted" x-text="$number(page.views)"></span>
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Edições recentes --}}
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.recent')">Edições recentes</h2>
                    <a href="{{ route('app.pages') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400"
                        x-text="$t('common.viewAll')">Ver tudo</a>
                </div>
                <ul class="mt-4 divide-y divide-[color:var(--tx-border)]">
                    <template x-for="page in latest" :key="page.id">
                        <li class="flex items-center gap-3 py-3">
                            <x-ui.avatar src="author(page.authorId)?.avatar" name="author(page.authorId)?.name" size="xs" />
                            <a :href="'{{ url('/app/paginas') }}/' + page.id" class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="page.title"></p>
                                <p class="truncate text-xs text-muted" x-text="$date(page.updatedAt) + ' · ' + (author(page.authorId)?.name ?? '—')"></p>
                            </a>
                            <x-wk.page-pill status="page.status" />
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        {{-- Fila de revisão --}}
        <div class="mt-6 rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.reviewQueue')">Precisa de revisão</h2>
                <a href="{{ route('app.reviews') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400"
                    x-text="$t('common.viewAll')">Ver tudo</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[560px] text-sm">
                    <thead>
                        <tr class="border-b border-themed text-left text-xs tracking-wider text-muted uppercase">
                            <th class="py-2 pr-4 font-medium" x-text="$t('reviews.page')">Página</th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('reviews.space')">Espaço</th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('reviews.owner')">Responsável</th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('reviews.status')">Situação</th>
                            <th class="py-2 text-right font-medium" x-text="$t('reviews.overdue')">Atraso</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[color:var(--tx-border)]">
                        <template x-for="row in queue" :key="row.page.id">
                            <tr>
                                <td class="py-3 pr-4">
                                    <a :href="'{{ url('/app/paginas') }}/' + row.page.id"
                                        class="font-medium text-heading hover:text-brand-600" x-text="row.page.title"></a>
                                </td>
                                <td class="py-3 pr-4 text-muted" x-text="$store.wiki.spaceById(row.page.spaceId)?.name"></td>
                                <td class="py-3 pr-4 text-body" x-text="author(row.page.authorId)?.name ?? '—'"></td>
                                <td class="py-3 pr-4"><x-wk.stale-badge page="row.page" :showFresh="true" /></td>
                                <td class="py-3 text-right text-muted"
                                    x-text="row.daysOverdue > 0 ? $t('reviews.days', { count: row.daysOverdue }) : '—'"></td>
                            </tr>
                        </template>
                        <template x-if="queue.length === 0">
                            <tr>
                                <td colspan="5" class="py-6 text-center text-muted" x-text="$t('reviews.emptyTitle')"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <p class="mt-6 text-xs text-muted" x-text="$t('dashboard.totalViews', { formatted: $number(totalViews) })"></p>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function dashboardPage() {
                return {
                    viewsC: null,
                    editsC: null,

                    get drafts() {
                        return window.wkHelpers.countByStatus(this.$store.wiki.pages, 'rascunho');
                    },
                    get openComments() {
                        return window.wkHelpers.openComments(this.$store.wiki.comments).length;
                    },
                    get stale() {
                        return window.wkHelpers.staleCount(this.$store.wiki.pages);
                    },
                    get queue() {
                        return window.wkHelpers.reviewQueue(this.$store.wiki.pages).slice(0, 5);
                    },
                    get popular() {
                        return window.wkHelpers.popularPages(this.$store.wiki.pages, 5);
                    },
                    get latest() {
                        return window.wkHelpers.recentlyUpdated(this.$store.wiki.pages, 5);
                    },
                    get stats() {
                        return window.wkHelpers.spaceStats(this.$store.wiki.spaces, this.$store.wiki.pages);
                    },
                    get maxPages() {
                        return Math.max(1, ...this.stats.map((s) => s.pages));
                    },
                    get totalViews() {
                        return window.wkHelpers.totalViews(this.$store.wiki.pages);
                    },
                    author(id) {
                        return this.$store.wiki.memberById(id);
                    },

                    chartBase() {
                        const dark = this.$store.ui.darkMode;
                        const fg = dark ? '#98a2b3' : '#667085';
                        const grid = dark ? '#1f2937' : '#e4e7ec';
                        return {
                            chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                            grid: { borderColor: grid, strokeDashArray: 4 },
                            tooltip: { theme: dark ? 'dark' : 'light' },
                            legend: { labels: { colors: fg } },
                            dataLabels: { enabled: false },
                            stroke: { curve: 'smooth', width: 2 },
                        };
                    },
                    init() {
                        const viewsSeries = window.WK.viewsSeries;
                        const editsSeries = window.WK.editsSeries;
                        const base = this.chartBase();

                        this.viewsC = new ApexCharts(this.$refs.viewsChart, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff'],
                            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
                            xaxis: { categories: viewsSeries.map((p) => p.label), tooltip: { enabled: false } },
                            yaxis: { labels: { formatter: (v) => window.wkHelpers.formatCompact(v) } },
                            series: [{ name: this.$t('dashboard.charts.viewsSeries'), data: viewsSeries.map((p) => p.value) }],
                        });
                        this.viewsC.render();

                        this.editsC = new ApexCharts(this.$refs.editsChart, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 300 },
                            colors: ['#12b76a'],
                            plotOptions: { bar: { borderRadius: 6, columnWidth: '55%' } },
                            xaxis: { categories: editsSeries.map((p) => p.label), tooltip: { enabled: false } },
                            series: [{ name: this.$t('dashboard.charts.editsSeries'), data: editsSeries.map((p) => p.value) }],
                        });
                        this.editsC.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
