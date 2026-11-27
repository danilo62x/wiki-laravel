@php($tabs = [
    ['labelKey' => 'editor.tabs.content', 'icon' => 'file-text'],
    ['labelKey' => 'editor.tabs.publish', 'icon' => 'settings'],
    ['labelKey' => 'editor.tabs.history', 'icon' => 'clock'],
])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="pageEditorPage({{ $pageId ?? 'null' }})">
        <x-app.page-header
            titleText="existing ? existing.title : $t('editor.newTitle')"
            subtitleText="existing ? '/pagina/' + existing.slug : $t('editor.newSubtitle')"
            :crumbs="[
                ['labelKey' => 'appNav.pages', 'href' => route('app.pages'), 'icon' => 'file-text'],
                ['labelKey' => $pageId ? 'editor.editTitle' : 'editor.newTitle'],
            ]">
            <x-slot:action>
                <div class="flex flex-wrap items-center gap-2">
                    <template x-if="$store.editor.dirty">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                            :class="$wkH('badgeClass', 'warning')" x-text="$t('editor.unsaved')"></span>
                    </template>
                    <template x-if="existing">
                        <span><x-wk.stale-badge page="existing" /></span>
                    </template>
                    <x-wk.page-pill status="$store.editor.draft.status" />
                    <button type="button" @click="save()"
                        class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="check" :size="16" />
                        <span x-text="$t('common.save')">Salvar</span>
                    </button>
                    <button type="button" @click="save('publicada')"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="rocket" :size="16" />
                        <span x-text="$t('editor.publish')">Publicar</span>
                    </button>
                </div>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card rounded-2xl border p-5 md:p-6">
            <x-ui.tabs :tabs="$tabs" model="tab" />

            <div class="pt-5 text-sm text-body">
                {{-- ── Conteúdo ────────────────────────────────────────── --}}
                <div x-show="tab === 0" class="space-y-5">
                    <label class="block space-y-1.5">
                        <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.title')">Título</span>
                        <input :value="$store.editor.draft.title"
                            @input="$store.editor.patch({ title: $event.target.value, slug: $store.editor.draft.slug || $wkH('slugify', $event.target.value) })"
                            :placeholder="$t('editor.fields.titlePlaceholder')"
                            class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-base font-semibold text-body" />
                    </label>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.slug')">Endereço</span>
                            <input :value="$store.editor.draft.slug"
                                @input="$store.editor.patch({ slug: $wkH('slugify', $event.target.value) })"
                                placeholder="minha-pagina"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        </label>
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.summary')">Resumo da edição</span>
                            <input :value="$store.editor.draft.summary"
                                @input="$store.editor.patch({ summary: $event.target.value })"
                                :placeholder="$t('editor.fields.summaryPlaceholder')"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        </label>
                    </div>

                    <label class="block space-y-1.5">
                        <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.excerpt')">Resumo</span>
                        <textarea rows="2" :value="$store.editor.draft.excerpt"
                            @input="$store.editor.patch({ excerpt: $event.target.value })"
                            :placeholder="$t('editor.fields.excerptPlaceholder')"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body"></textarea>
                    </label>

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="block text-sm font-medium text-heading" x-text="$t('editor.fields.body')">Corpo em blocos</p>
                            <button type="button" @click="preview = !preview"
                                class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body">
                                <template x-if="preview"><x-icon name="edit" :size="13" /></template>
                                <template x-if="!preview"><x-icon name="eye" :size="13" /></template>
                                <span x-text="$t(preview ? 'editor.backToEdit' : 'editor.preview')"></span>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-muted"
                            x-text="$t('editor.bodyHint', { blocks: $store.editor.draft.blocks.length, headings: toc.length, minutes: readingMinutes })"></p>
                        <div class="mt-3">
                            <template x-if="preview">
                                <div class="rounded-xl border border-themed p-5">
                                    <x-wk.page-body-live blocks="$store.editor.draft.blocks" />
                                </div>
                            </template>
                            <template x-if="!preview">
                                <div><x-wk.block-editor /></div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- ── Publicação ──────────────────────────────────────── --}}
                <div x-show="tab === 1" x-cloak class="max-w-xl space-y-5">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.space')">Espaço</span>
                            <select :value="$store.editor.draft.spaceId"
                                @change="$store.editor.patch({ spaceId: Number($event.target.value), parentId: null })"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                <template x-for="space in $store.wiki.spaces" :key="space.id">
                                    <option :value="space.id" :selected="space.id === $store.editor.draft.spaceId" x-text="space.name"></option>
                                </template>
                            </select>
                        </label>
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.parent')">Página-pai</span>
                            <select :value="$store.editor.draft.parentId ?? ''"
                                @change="$store.editor.patch({ parentId: $event.target.value ? Number($event.target.value) : null })"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                <option value="" x-text="$t('editor.fields.noParent')">Primeiro nível</option>
                                <template x-for="p in parents" :key="p.id">
                                    <option :value="p.id" :selected="p.id === $store.editor.draft.parentId" x-text="p.title"></option>
                                </template>
                            </select>
                        </label>
                    </div>

                    <div class="space-y-1.5">
                        <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.tags')">Tags</span>
                        <div class="flex gap-2">
                            <input x-model="tagInput" @keydown.enter.prevent="pushTag()"
                                :placeholder="$t('editor.fields.tagsPlaceholder')"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                            <button type="button" @click="pushTag()"
                                class="h-10 shrink-0 rounded-lg border border-themed px-4 text-sm font-medium text-body"
                                x-text="$t('common.add')">Adicionar</button>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-2">
                            <template x-for="tag in $store.editor.draft.tags" :key="tag">
                                <button type="button" @click="$store.editor.removeTag(tag)"
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="$wkH('badgeClass', 'gray')">
                                    <x-icon name="x" :size="12" :strokeWidth="2.2" />
                                    <span x-text="tag"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.status')">Status</span>
                            <select :value="$store.editor.draft.status" @change="$store.editor.patch({ status: $event.target.value })"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                @foreach (['rascunho', 'publicada', 'revisar'] as $s)
                                    <option value="{{ $s }}" :selected="$store.editor.draft.status === '{{ $s }}'"
                                        x-text="$t('pageStatuses.{{ $s }}')">{{ $s }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.owner')">Responsável</span>
                            <select :value="$store.editor.draft.authorId" @change="$store.editor.patch({ authorId: Number($event.target.value) })"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                <template x-for="m in $store.wiki.members" :key="m.id">
                                    <option :value="m.id" :selected="m.id === $store.editor.draft.authorId" x-text="m.name"></option>
                                </template>
                            </select>
                        </label>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.reviewEvery')">Revisar a cada</span>
                            <select :value="$store.editor.draft.reviewEveryDays"
                                @change="$store.editor.patch({ reviewEveryDays: Number($event.target.value) })"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                @foreach ([30, 60, 90, 120, 180, 365] as $days)
                                    <option value="{{ $days }}" :selected="$store.editor.draft.reviewEveryDays === {{ $days }}"
                                        x-text="$t('editor.fields.everyDays', { count: {{ $days }} })">{{ $days }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('editor.fields.lastReviewed')">Última revisão</span>
                            <input type="date" :value="$store.editor.draft.lastReviewedAt.slice(0, 10)"
                                @change="$store.editor.patch({ lastReviewedAt: new Date($event.target.value).toISOString() })"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        </label>
                    </div>

                    <template x-if="existing">
                        <div class="rounded-xl border border-themed p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-medium text-heading" x-text="$t('editor.reviewBox')">Revisão desta página</p>
                                    <p class="mt-1 text-xs text-muted"
                                        x-text="$t('editor.reviewNext', { days: $wkH('daysUntilReview', existing), date: $date(existing.lastReviewedAt) })"></p>
                                </div>
                                <button type="button" @click="markReviewed()"
                                    class="inline-flex h-9 items-center gap-2 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="check-circle" :size="15" />
                                    <span x-text="$t('reviews.markReviewed')">Marcar como revisada</span>
                                </button>
                            </div>
                        </div>
                    </template>

                    <template x-if="existing">
                        <button type="button" @click="remove()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-error-200 px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/30 dark:hover:bg-error-500/10">
                            <x-icon name="trash" :size="15" />
                            <span x-text="$t('pagesAdmin.remove')">Excluir página</span>
                        </button>
                    </template>
                </div>

                {{-- ── Histórico ───────────────────────────────────────── --}}
                <div x-show="tab === 2" x-cloak>
                    @if ($pageId)
                        <x-wk.version-history :pageId="$pageId" />
                    @else
                        <p class="text-sm text-muted" x-data x-text="$t('history.newPage')"></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function pageEditorPage(pageId) {
                return {
                    pageId,
                    tab: 0,
                    preview: false,
                    tagInput: '',

                    init() {
                        // Carrega uma vez por página aberta, como o useEffect([id]) do React.
                        if (this.existing) this.$store.editor.loadFrom(this.existing);
                        else this.$store.editor.startNew(this.$store.wiki.spaces[0]?.id);
                    },
                    get existing() {
                        return this.pageId === null ? null : this.$store.wiki.pageById(this.pageId);
                    },
                    get parents() {
                        return window.wkHelpers.possibleParents(this.$store.wiki.pages, {
                            id: this.existing?.id ?? null,
                            spaceId: this.$store.editor.draft.spaceId,
                        });
                    },
                    get toc() {
                        return window.wkHelpers.tocFromBlocks(this.$store.editor.draft.blocks);
                    },
                    get readingMinutes() {
                        return window.wkHelpers.readingMinutes(this.$store.editor.draft.blocks);
                    },

                    pushTag() {
                        if (this.$store.editor.addTag(this.tagInput)) this.tagInput = '';
                    },

                    save(status) {
                        const draft = this.$store.editor.draft;
                        const slug = draft.slug || window.wkHelpers.slugify(draft.title) || `pagina-${Date.now()}`;
                        const nextStatus = status ?? draft.status;
                        const payload = {
                            title: draft.title || this.$t('editor.untitled'),
                            slug,
                            spaceId: draft.spaceId,
                            parentId: draft.parentId,
                            blocks: JSON.parse(JSON.stringify(draft.blocks)),
                            excerpt: draft.excerpt,
                            tags: [...draft.tags],
                            status: nextStatus,
                            authorId: draft.authorId,
                            reviewEveryDays: draft.reviewEveryDays,
                            lastReviewedAt: draft.lastReviewedAt,
                        };

                        if (this.existing) {
                            this.$store.wiki.updatePage(
                                this.existing.id,
                                payload,
                                draft.summary || this.$t('editor.defaultSummary')
                            );
                            this.$store.editor.patch({ status: nextStatus, summary: '' });
                            this.$store.ui.notifySuccess(this.$t('editor.saved'));
                            this.$store.editor.markClean();
                        } else {
                            // A página nasce no store; trocamos a URL sem recarregar,
                            // porque o servidor só conhece os dados fictícios iniciais.
                            const created = this.$store.wiki.addPage(payload);
                            this.pageId = created.id;
                            this.$store.editor.patch({ id: created.id, status: nextStatus, slug, summary: '' });
                            this.$store.ui.notifySuccess(this.$t('editor.created'));
                            this.$store.editor.markClean();
                            window.history.replaceState({}, '', `{{ url('/app/paginas') }}/${created.id}`);
                        }
                    },
                    markReviewed() {
                        if (!this.existing) return;
                        this.$store.wiki.markReviewed(this.existing.id);
                        this.$store.editor.patch({ lastReviewedAt: new Date().toISOString() });
                        this.$store.ui.notifySuccess(this.$t('reviews.marked'));
                    },
                    remove() {
                        if (!this.existing) return;
                        this.$store.wiki.removePage(this.existing.id);
                        this.$store.ui.notifySuccess(this.$t('pagesAdmin.removed'));
                        window.location.assign('{{ route('app.pages') }}');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
