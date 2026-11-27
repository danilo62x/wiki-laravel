@props(['pageId' => 'null'])
@once
    @push('scripts')
        <script>
            /**
             * Histórico com comparação bloco a bloco entre uma versão e o corpo atual
             * (mirror de wiki/react components/wk/VersionHistory.tsx).
             *
             * Cada bloco da comparação sai como igual / alterado / removido / novo, e
             * "Restaurar" guarda o corpo atual no histórico antes de trocar.
             */
            function wkVersionHistory(pageId) {
                return {
                    pageId,
                    selectedId: null,

                    init() {
                        this.selectedId = this.ordered[0]?.id ?? null;
                    },
                    get page() {
                        return this.$store.wiki.pageById(this.pageId);
                    },
                    get ordered() {
                        return window.wkHelpers.revisionsOfPage(this.$store.wiki.revisions, this.pageId);
                    },
                    get selected() {
                        return this.ordered.find((r) => r.id === this.selectedId) ?? null;
                    },
                    get rows() {
                        if (!this.selected || !this.page) return [];
                        return window.wkHelpers.diffBlocks(this.selected.blocksBefore, this.page.blocks);
                    },
                    get summary() {
                        return window.wkHelpers.diffSummary(this.rows);
                    },
                    author(id) {
                        return this.$store.wiki.memberById(id);
                    },
                    text(block) {
                        return window.wkHelpers.blockText(block);
                    },
                    restore() {
                        if (!this.selected) return;
                        this.$store.wiki.restoreRevision(this.selected.id);
                        const page = this.$store.wiki.pageById(this.pageId);
                        if (page) this.$store.editor.loadFrom(page);
                        this.selectedId = this.ordered[0]?.id ?? null;
                        this.$store.ui.notifySuccess(this.$t('history.restored'));
                    },
                };
            }
        </script>
    @endpush
@endonce
<div x-data="wkVersionHistory({{ $pageId }})">
    <template x-if="ordered.length === 0">
        <div><x-ui.empty-state icon="clock" titleKey="history.emptyTitle" descKey="history.emptyDesc" /></div>
    </template>

    <div x-show="ordered.length > 0" class="grid gap-6 lg:grid-cols-5">
        {{-- Lista de versões --}}
        <div class="lg:col-span-2">
            <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted" x-text="$t('history.versions')"></p>
            <ul class="space-y-2">
                <template x-for="revision in ordered" :key="revision.id">
                    <li>
                        <button type="button" @click="selectedId = revision.id"
                            class="w-full rounded-xl border p-3 text-left transition"
                            :class="revision.id === selectedId
                                ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10'
                                : 'border-themed hover:bg-gray-50 dark:hover:bg-white/5'">
                            <div class="flex items-center gap-2">
                                <x-ui.avatar src="author(revision.authorId)?.avatar" name="author(revision.authorId)?.name" size="xs" />
                                <span class="truncate text-sm font-medium text-heading" x-text="author(revision.authorId)?.name ?? '—'"></span>
                                <span class="ml-auto shrink-0 text-xs text-muted" x-text="$datetime(revision.at)"></span>
                            </div>
                            <p class="mt-1.5 text-sm text-body" x-text="revision.summary"></p>
                        </button>
                    </li>
                </template>
            </ul>
        </div>

        {{-- Comparação --}}
        <div class="lg:col-span-3">
            <template x-if="selected">
                <div>
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-muted" x-text="$t('history.compare')"></span>
                            @foreach (['igual' => 'gray', 'alterado' => 'warning', 'removido' => 'error', 'novo' => 'success'] as $kind => $color)
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="$wkH('badgeClass', '{{ $color }}')"
                                    x-text="$t('history.kind.{{ $kind }}') + ': ' + summary.{{ $kind }}"></span>
                            @endforeach
                        </div>
                        <button type="button" @click="restore()"
                            class="inline-flex h-9 items-center gap-2 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="refresh-cw" :size="15" />
                            <span x-text="$t('history.restore')">Restaurar esta versão</span>
                        </button>
                    </div>

                    <p class="mb-3 text-xs text-muted" x-text="$t('history.compareHint')"></p>

                    <ul class="space-y-2">
                        <template x-for="(row, i) in rows" :key="i">
                            <li class="rounded-xl border p-3" :class="$wkH('diffBorder', row.kind)">
                                <div class="mb-2 flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="$wkH('badgeClass', $wkH('diffColor', row.kind))">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="$wkH('badgeDotClass', $wkH('diffColor', row.kind))"></span>
                                        <span x-text="$t('history.kind.' + row.kind)"></span>
                                    </span>
                                    <span class="text-[11px] uppercase tracking-wider text-muted"
                                        x-text="$t('editor.blocks.' + ((row.after ?? row.before)?.type ?? 'paragraph'))"></span>
                                </div>
                                <template x-if="row.kind === 'alterado'">
                                    <div class="space-y-2 text-sm">
                                        <p class="line-clamp-3 text-muted line-through decoration-error-400/60" x-text="text(row.before)"></p>
                                        <p class="line-clamp-4 text-body" x-text="text(row.after)"></p>
                                    </div>
                                </template>
                                <template x-if="row.kind !== 'alterado'">
                                    <p class="line-clamp-4 text-sm"
                                        :class="row.kind === 'removido' ? 'text-muted line-through decoration-error-400/60' : 'text-body'"
                                        x-text="text(row.after ?? row.before)"></p>
                                </template>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>
        </div>
    </div>
</div>
