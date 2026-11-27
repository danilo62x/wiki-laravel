<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="reviewsPage()">
        <x-app.page-header title="reviews.title" subtitle="reviews.subtitle"
            :crumbs="[
                ['labelKey' => 'appNav.dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard'],
                ['labelKey' => 'reviews.title'],
            ]" />

        <div class="grid gap-4 sm:grid-cols-3">
            <x-wk.kpi-card titleKey="reviews.kpi.stale" value="stale" icon="alert-triangle" accent="error"
                hint="$t('reviews.kpi.staleHint')" />
            <x-wk.kpi-card titleKey="reviews.kpi.queue" value="queue.length" icon="clock" accent="warning"
                hint="$t('reviews.kpi.queueHint')" />
            <x-wk.kpi-card titleKey="reviews.kpi.worst"
                value="worst ? $t('reviews.days', { count: worst.daysOverdue }) : '—'" icon="trending-down" accent="info"
                hint="worst ? worst.page.title : $t('reviews.kpi.worstEmpty')" />
        </div>

        <div class="mt-6 mb-4 flex flex-col gap-3 lg:flex-row lg:items-center">
            <select x-model="ownerId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('reviews.owner') + ': ' + $t('common.all')"></option>
                <template x-for="m in $store.wiki.members" :key="m.id">
                    <option :value="m.id" x-text="m.name"></option>
                </template>
            </select>
            <select x-model="spaceId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('reviews.space') + ': ' + $t('common.all')"></option>
                <template x-for="s in $store.wiki.spaces" :key="s.id">
                    <option :value="s.id" x-text="s.name"></option>
                </template>
            </select>
        </div>

        <template x-if="queue.length === 0">
            <div><x-ui.empty-state icon="check-circle" titleKey="reviews.emptyTitle" descKey="reviews.emptyDesc" /></div>
        </template>

        <div class="surface-card overflow-hidden rounded-2xl border" x-show="queue.length > 0">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-xs tracking-wider text-muted uppercase">
                            <th class="px-5 py-3 font-medium" x-text="$t('reviews.page')">Página</th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reviews.space')">Espaço</th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reviews.owner')">Responsável</th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reviews.due')">Vencimento</th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reviews.status')">Situação</th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[color:var(--tx-border)]">
                        <template x-for="row in queue" :key="row.page.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3">
                                    <a :href="'{{ url('/app/paginas') }}/' + row.page.id"
                                        class="font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400" x-text="row.page.title"></a>
                                    <p class="mt-0.5 text-xs text-muted" x-text="$t('reviews.everyDays', { count: row.page.reviewEveryDays })"></p>
                                </td>
                                <td class="px-5 py-3">
                                    <template x-if="space(row.page.spaceId)">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium" :style="`color: ${space(row.page.spaceId).color}`">
                                            <x-wk.space-icon icon="space(row.page.spaceId).icon" :size="13" />
                                            <span x-text="space(row.page.spaceId).name"></span>
                                        </span>
                                    </template>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-2">
                                        <x-ui.avatar src="owner(row.page.authorId)?.avatar" name="owner(row.page.authorId)?.name" size="xs" />
                                        <span class="text-body" x-text="owner(row.page.authorId)?.name ?? '—'"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$date(row.dueAt)"></td>
                                <td class="px-5 py-3">
                                    <span class="flex flex-wrap items-center gap-1.5">
                                        <x-wk.stale-badge page="row.page" :showFresh="true" />
                                        <x-wk.page-pill status="row.page.status" />
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="markReviewed(row.page.id)"
                                        class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                        <x-icon name="check-circle" :size="13" />
                                        <span x-text="$t('reviews.markReviewed')">Marcar como revisada</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <p class="mt-4 inline-flex items-center gap-2 text-xs text-muted">
            <x-icon name="info" :size="14" />
            <span x-text="$t('reviews.formulaHint')"></span>
        </p>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function reviewsPage() {
                return {
                    ownerId: 'all',
                    spaceId: 'all',

                    get queue() {
                        return window.wkHelpers.reviewQueue(this.$store.wiki.pages).filter((row) => {
                            if (this.ownerId !== 'all' && row.page.authorId !== Number(this.ownerId)) return false;
                            if (this.spaceId !== 'all' && row.page.spaceId !== Number(this.spaceId)) return false;
                            return true;
                        });
                    },
                    get overdue() {
                        return this.queue.filter((row) => row.daysOverdue > 0);
                    },
                    get worst() {
                        return this.overdue[0] ?? null;
                    },
                    get stale() {
                        return window.wkHelpers.staleCount(this.$store.wiki.pages);
                    },
                    space(id) {
                        return this.$store.wiki.spaceById(id);
                    },
                    owner(id) {
                        return this.$store.wiki.memberById(id);
                    },
                    markReviewed(id) {
                        this.$store.wiki.markReviewed(id);
                        this.$store.ui.notifySuccess(this.$t('reviews.marked'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
