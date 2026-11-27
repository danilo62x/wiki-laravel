@props([
    'spaceId' => 'null',
    'emptyKey' => 'pagesAdmin.emptySpace',
])
@once
    @push('scripts')
        <script>
            /**
             * Árvore de páginas de dois níveis com arrastar (mirror de
             * wiki/react components/wk/PageTree.tsx).
             *
             * Cada linha tem três zonas de soltura: o terço de cima reordena antes,
             * o terço de baixo reordena depois e o meio aninha (só em página de
             * primeiro nível e só se a arrastada não tiver filhos). Soltar dentro do
             * próprio ramo é bloqueado. O expandido vive no store de UI (persistido).
             *
             * Os magics do Alpine são acessados por `this.$store` / `this.$t`: esta
             * fábrica é declarada fora do escopo da expressão x-data.
             */
            function wkPageTree(spaceId) {
                return {
                    spaceId,
                    dragId: null,
                    overId: null,
                    overMode: null,

                    get pages() {
                        return this.$store.wiki.pages.filter((p) => p.spaceId === this.spaceId);
                    },
                    /** Árvore achatada em linhas com profundidade, para uma lista só. */
                    get rows() {
                        const out = [];
                        for (const node of window.wkHelpers.buildTree(this.pages, this.spaceId)) {
                            out.push({ page: node.page, depth: 0, kids: node.children.length });
                            if (node.children.length && this.$store.ui.isExpanded(node.page.id)) {
                                for (const kid of node.children) out.push({ page: kid, depth: 1, kids: 0 });
                            }
                        }
                        return out;
                    },
                    kidsOf(id) {
                        return window.wkHelpers.childrenOf(this.pages, id).length;
                    },

                    modeFor(event, target) {
                        const box = event.currentTarget.getBoundingClientRect();
                        const ratio = (event.clientY - box.top) / box.height;
                        const nestable =
                            target.parentId === null && this.dragId !== null && this.kidsOf(this.dragId) === 0;
                        if (!nestable) return ratio < 0.5 ? 'before' : 'after';
                        if (ratio < 0.3) return 'before';
                        if (ratio > 0.7) return 'after';
                        return 'inside';
                    },
                    canDrop(target, mode) {
                        if (this.dragId === null || this.dragId === target.id) return false;
                        const dragged = this.pages.find((p) => p.id === this.dragId);
                        if (!dragged || dragged.spaceId !== target.spaceId) return false;
                        // Não dá para soltar dentro do próprio ramo.
                        if (target.parentId === this.dragId) return false;
                        if (mode === 'inside') {
                            if (target.parentId !== null) return false;
                            if (this.kidsOf(this.dragId) > 0) return false;
                        }
                        return true;
                    },

                    onDragStart(event, page) {
                        this.dragId = page.id;
                        event.dataTransfer.effectAllowed = 'move';
                        event.dataTransfer.setData('text/plain', String(page.id));
                    },
                    onDragEnd() {
                        this.dragId = null;
                        this.overId = null;
                        this.overMode = null;
                    },
                    onDragOver(event, page) {
                        if (this.dragId === null) return;
                        const next = this.modeFor(event, page);
                        if (!this.canDrop(page, next)) return;
                        event.preventDefault();
                        event.dataTransfer.dropEffect = 'move';
                        this.overId = page.id;
                        this.overMode = next;
                    },
                    onDragLeave(page) {
                        if (this.overId === page.id) {
                            this.overId = null;
                            this.overMode = null;
                        }
                    },
                    onDrop(event, page) {
                        event.preventDefault();
                        const mode = this.modeFor(event, page);
                        if (this.dragId === null || !this.canDrop(page, mode)) {
                            this.onDragEnd();
                            return;
                        }
                        const draggedId = this.dragId;
                        if (mode === 'inside') {
                            this.move(draggedId, page.id, this.kidsOf(page.id));
                            this.$store.ui.expandPage(page.id);
                        } else {
                            const siblings = this.pages
                                .filter(
                                    (p) =>
                                        p.parentId === page.parentId &&
                                        p.spaceId === page.spaceId &&
                                        p.id !== draggedId
                                )
                                .sort((a, b) => a.order - b.order);
                            const idx = siblings.findIndex((p) => p.id === page.id);
                            this.move(draggedId, page.parentId, mode === 'before' ? idx : idx + 1);
                        }
                        this.onDragEnd();
                    },

                    /** Move e avisa, como o handleMove de PagesPage.tsx. */
                    move(id, parentId, index) {
                        this.$store.wiki.movePage(id, parentId, index);
                        const page = this.$store.wiki.pageById(id);
                        const parent = parentId !== null ? this.$store.wiki.pageById(parentId) : null;
                        this.$store.ui.notifySuccess(
                            parent
                                ? this.$t('pagesAdmin.movedInto', { title: page?.title ?? '', parent: parent.title })
                                : this.$t('pagesAdmin.reordered', { title: page?.title ?? '' })
                        );
                    },
                    /** Setas de subir/descer entre irmãos. */
                    nudge(page, direction) {
                        const siblings = this.pages
                            .filter((p) => p.parentId === page.parentId && p.spaceId === page.spaceId)
                            .sort((a, b) => a.order - b.order);
                        const idx = siblings.findIndex((p) => p.id === page.id);
                        const target = idx + direction;
                        if (target < 0 || target >= siblings.length) return;
                        this.move(page.id, page.parentId, target);
                    },

                    indicator(page) {
                        if (this.overId !== page.id) return '';
                        if (this.overMode === 'before') return 'border-t-2 border-t-brand-500';
                        if (this.overMode === 'after') return 'border-b-2 border-b-brand-500';
                        if (this.overMode === 'inside') return 'ring-2 ring-brand-500';
                        return '';
                    },
                };
            }
        </script>
    @endpush
@endonce
<div x-data="wkPageTree({{ $spaceId }})">
    <template x-if="rows.length === 0">
        <p class="px-2 py-6 text-sm text-muted" x-text="$t('{{ $emptyKey }}')"></p>
    </template>

    <ul class="space-y-0.5" x-show="rows.length > 0">
        <template x-for="row in rows" :key="row.page.id">
            <li>
                <div draggable="true"
                    @dragstart="onDragStart($event, row.page)"
                    @dragend="onDragEnd()"
                    @dragover="onDragOver($event, row.page)"
                    @dragleave="onDragLeave(row.page)"
                    @drop="onDrop($event, row.page)"
                    class="group flex items-center gap-1.5 rounded-lg px-2 py-1.5 text-sm transition hover:bg-gray-50 dark:hover:bg-white/5"
                    :class="[indicator(row.page), dragId === row.page.id ? 'opacity-40' : '']"
                    :style="`margin-left: ${row.depth * 18}px`">
                    <template x-if="row.kids > 0">
                        <button type="button" @click="$store.ui.toggleExpanded(row.page.id)"
                            :aria-label="$store.ui.isExpanded(row.page.id) ? $t('tree.collapse') : $t('tree.expand')"
                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-muted hover:text-heading">
                            <x-icon name="chevron-right" :size="14" class="transition"
                                ::class="$store.ui.isExpanded(row.page.id) ? 'rotate-90' : ''" />
                        </button>
                    </template>
                    <template x-if="row.kids === 0">
                        <span class="h-5 w-5 shrink-0"></span>
                    </template>

                    <span class="cursor-grab text-gray-300 opacity-0 transition group-hover:opacity-100 dark:text-gray-600"
                        :title="$t('tree.dragHint')">
                        <x-icon name="dots-vertical" :size="14" />
                    </span>

                    <a :href="'{{ url('/app/paginas') }}/' + row.page.id" class="min-w-0 flex-1 text-body">
                        <span class="flex min-w-0 flex-1 items-center gap-2">
                            <template x-if="row.kids > 0"><x-icon name="folder" :size="16" class="shrink-0 text-muted" /></template>
                            <template x-if="row.kids === 0"><x-icon name="file-text" :size="16" class="shrink-0 text-muted" /></template>
                            <span class="truncate" x-text="row.page.title"></span>
                        </span>
                    </a>

                    <span class="hidden shrink-0 items-center gap-1.5 sm:flex">
                        <x-wk.stale-badge page="row.page" />
                        <x-wk.page-pill status="row.page.status" />
                    </span>

                    <span class="flex shrink-0 items-center opacity-0 transition group-hover:opacity-100">
                        <button type="button" @click="nudge(row.page, -1)" :aria-label="$t('tree.moveUp')"
                            class="flex h-6 w-6 items-center justify-center rounded text-muted hover:text-heading">
                            <x-icon name="arrow-up" :size="13" />
                        </button>
                        <button type="button" @click="nudge(row.page, 1)" :aria-label="$t('tree.moveDown')"
                            class="flex h-6 w-6 items-center justify-center rounded text-muted hover:text-heading">
                            <x-icon name="arrow-down" :size="13" />
                        </button>
                    </span>
                </div>
            </li>
        </template>
    </ul>

    <p class="mt-4 px-2 text-xs text-muted" x-text="$t('tree.dragHint')"></p>
</div>
