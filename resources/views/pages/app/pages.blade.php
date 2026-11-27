<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="pagesPage()">
        <x-app.page-header title="pagesAdmin.title" subtitle="pagesAdmin.subtitle"
            :crumbs="[
                ['labelKey' => 'appNav.dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard'],
                ['labelKey' => 'pagesAdmin.title'],
            ]">
            <x-slot:action>
                <a href="{{ route('app.page-editor', 'nova') }}"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('pagesAdmin.new')">Nova página</span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center">
            <label class="relative w-full lg:max-w-xs">
                <x-icon name="search" :size="18" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted" />
                <input x-model="search" data-i18n-ph="pagesAdmin.searchPlaceholder" :placeholder="$t('pagesAdmin.searchPlaceholder')"
                    placeholder="Buscar por título, resumo ou conteúdo"
                    class="h-10 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body focus-ring" />
            </label>

            <select x-model="spaceId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('pagesAdmin.space') + ': ' + $t('common.all')"></option>
                <template x-for="space in $store.wiki.spaces" :key="space.id">
                    <option :value="space.id" x-text="space.name"></option>
                </template>
            </select>

            <select x-model="status" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('common.status') + ': ' + $t('common.all')"></option>
                @foreach (['rascunho', 'publicada', 'revisar'] as $s)
                    <option value="{{ $s }}" x-text="$t('pageStatuses.{{ $s }}')">{{ $s }}</option>
                @endforeach
            </select>

            <select x-model="authorId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('pagesAdmin.author') + ': ' + $t('common.all')"></option>
                <template x-for="m in $store.wiki.members" :key="m.id">
                    <option :value="m.id" x-text="m.name"></option>
                </template>
            </select>

            <span class="text-sm text-muted lg:ml-auto" x-text="$t('pagesAdmin.count', { count: results.length })"></span>
        </div>

        {{-- Com filtro ativo a hierarquia não ajuda: mostramos a lista achatada. --}}
        <template x-if="filtering">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="border-b border-themed px-5 py-3 text-sm text-muted" x-text="$t('pagesAdmin.count', { count: results.length })"></div>
                <template x-if="results.length === 0">
                    <div><x-ui.empty-state icon="search" titleKey="pagesAdmin.emptyTitle" descKey="pagesAdmin.emptyDesc" /></div>
                </template>
                <template x-if="results.length > 0">
                    <ul class="divide-y divide-[color:var(--tx-border)]">
                        <template x-for="page in results" :key="page.id">
                            <li class="flex flex-wrap items-center gap-3 px-5 py-3">
                                <a :href="'{{ url('/app/paginas') }}/' + page.id" class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="page.title"></p>
                                    <p class="truncate text-xs text-muted" x-text="subtitle(page)"></p>
                                </a>
                                <x-wk.stale-badge page="page" />
                                <x-wk.page-pill status="page.status" />
                            </li>
                        </template>
                    </ul>
                </template>
            </div>
        </template>

        {{-- Sem filtro: uma árvore arrastável por espaço. --}}
        <template x-if="!filtering">
            <div class="space-y-6">
                <template x-for="space in visibleSpaces" :key="space.id">
                    <section class="surface-card rounded-2xl border p-5">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <h2 class="inline-flex items-center gap-2 text-base font-semibold text-heading">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg text-white"
                                    :style="`background-color: ${space.color}`">
                                    <x-wk.space-icon icon="space.icon" :size="16" />
                                </span>
                                <span x-text="space.name"></span>
                            </h2>
                            <span class="text-xs text-muted" x-text="$t('spaces.pageCount', { count: countOf(space.id) })"></span>
                        </div>
                        <x-wk.page-tree-live spaceId="space.id" emptyKey="pagesAdmin.emptySpace" />
                    </section>
                </template>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function pagesPage() {
                return {
                    search: '',
                    spaceId: 'all',
                    status: 'all',
                    authorId: 'all',

                    get filtering() {
                        return this.search.trim() !== '' || this.status !== 'all' || this.authorId !== 'all';
                    },
                    get results() {
                        return window.wkHelpers.filterPages(this.$store.wiki.pages, {
                            search: this.search,
                            spaceId: this.spaceId,
                            status: this.status,
                            authorId: this.authorId,
                        });
                    },
                    get visibleSpaces() {
                        return this.spaceId === 'all'
                            ? this.$store.wiki.spaces
                            : this.$store.wiki.spaces.filter((s) => s.id === Number(this.spaceId));
                    },
                    countOf(spaceId) {
                        return this.$store.wiki.pages.filter((p) => p.spaceId === spaceId).length;
                    },
                    subtitle(page) {
                        const space = this.$store.wiki.spaceById(page.spaceId);
                        const parent = page.parentId !== null ? this.$store.wiki.pageById(page.parentId) : null;
                        const author = this.$store.wiki.memberById(page.authorId);
                        return [space?.name, parent?.title, author?.name, this.$wkH('formatDate', page.updatedAt)]
                            .filter(Boolean)
                            .join(' · ');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
