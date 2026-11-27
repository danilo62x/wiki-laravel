<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($select = 'focus-ring h-11 rounded-lg border border-themed bg-transparent px-3 text-sm text-body')
    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <header>
            <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" data-i18n="search.eyebrow" x-text="$t('search.eyebrow')"></p>
            <h1 class="mt-2 font-bold text-heading text-title-sm" data-i18n="search.title" x-text="$t('search.title')"></h1>
            <p class="mt-3 text-muted" data-i18n="search.subtitle" x-text="$t('search.subtitle')"></p>
        </header>

        <form method="GET" action="{{ route('search') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="18" />
                </span>
                <input name="q" value="{{ $query }}" data-i18n-ph="search.placeholder" :placeholder="$t('search.placeholder')"
                    placeholder="Ex.: recuperar senha, deploy, férias"
                    class="focus-ring h-11 w-full rounded-lg border border-themed surface-card pr-4 pl-11 text-sm text-body" />
            </div>
            <select name="espaco" onchange="this.form.submit()" class="{{ $select }}">
                <option value="all" @selected($spaceParam === 'all') x-text="$t('search.allSpaces')">Todos os espaços</option>
                @foreach ($spaces as $space)
                    <option value="{{ $space['id'] }}" @selected((string) $space['id'] === $spaceParam)>{{ $space['name'] }}</option>
                @endforeach
            </select>
            <select name="tag" onchange="this.form.submit()" class="{{ $select }}">
                <option value="all" @selected($tagParam === 'all') x-text="$t('search.allTags')">Todas as tags</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag }}" @selected($tag === $tagParam)>{{ $tag }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-11 shrink-0 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('common.search')">Buscar</button>
        </form>

        <p class="mt-6 text-sm text-muted"
            x-text="{{ $query !== '' ? "\$t('search.resultsFor', { count: " . count($hits) . ", term: " . json_encode($query) . " })" : "\$t('search.allResults', { count: " . count($hits) . " })" }}"></p>

        @if (count($hits) === 0)
            <x-ui.empty-state icon="search" titleKey="search.emptyTitle" descKey="search.emptyDesc" />
        @else
            <ul class="mt-4 space-y-4">
                @foreach ($hits as $hit)
                    <x-wk.search-hit-row :hit="$hit"
                        :space="\App\Support\WkData::spaceById($hit['page']['spaceId'])"
                        :parent="$hit['page']['parentId'] !== null ? \App\Support\WkData::pageById($hit['page']['parentId']) : null" />
                @endforeach
            </ul>
        @endif
    </div>
</x-layout.public>
