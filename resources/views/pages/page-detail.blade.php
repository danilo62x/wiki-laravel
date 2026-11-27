<x-layout.public :pageTitle="$pageTitle ?? null">
    @if (! $page)
        <div class="mx-auto max-w-3xl px-4 py-20" x-data>
            <x-ui.empty-state icon="file-text" titleKey="pageDetail.notFoundTitle" descKey="pageDetail.notFoundDesc">
                <x-slot:action>
                    <a href="{{ route('search') }}" class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white">
                        <x-icon name="search" :size="16" />
                        <span x-text="$t('pageDetail.backToSearch')">Ir para a busca</span>
                    </a>
                </x-slot:action>
            </x-ui.empty-state>
        </div>
    @else
        @php($crumbs = array_merge(
            [['labelKey' => 'nav.home', 'href' => route('home')]],
            $space ? [['label' => $space['name'], 'href' => route('space', $space['slug'])]] : [],
            $parent ? [['label' => $parent['title'], 'href' => route('page', $parent['slug'])]] : [],
            [['label' => $page['title']]]
        ))
        {{-- O badge de desatualizada é calculado no cliente, com os mesmos campos do React. --}}
        @php($staleRef = json_encode(['lastReviewedAt' => $page['lastReviewedAt'], 'reviewEveryDays' => $page['reviewEveryDays']]))
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data>
            <x-ui.breadcrumb :items="$crumbs" />

            <div class="mt-6 grid gap-10 lg:grid-cols-4">
                <article class="min-w-0 lg:col-span-3">
                    <header>
                        <h1 class="font-bold text-heading text-title-sm sm:text-title-md">{{ $page['title'] }}</h1>
                        <p class="mt-3 text-lg text-muted">{{ $page['excerpt'] }}</p>

                        <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-3 text-sm text-muted">
                            @if ($author)
                                <span class="inline-flex items-center gap-2">
                                    <img src="{{ $author['avatar'] }}" alt="{{ $author['name'] }}" loading="lazy" class="h-6 w-6 rounded-full object-cover" />
                                    <span class="text-body">{{ $author['name'] }}</span>
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="refresh-cw" :size="14" />
                                <span x-text="$t('pageDetail.updatedAt', { date: $date(@js($page['updatedAt'])) })"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="clock" :size="14" />
                                <span x-text="$t('common.readingMinutes', { count: {{ \App\Support\WkData::readingMinutes($page['blocks']) }} })"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="eye" :size="14" />
                                <span x-text="$number({{ $page['views'] }})">{{ $page['views'] }}</span>
                            </span>
                            <x-wk.stale-badge :page="$staleRef" />
                        </div>

                        @if (count($page['tags']))
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($page['tags'] as $tag)
                                    <a href="{{ route('search', ['tag' => $tag]) }}">
                                        <x-ui.badge color="gray" icon="tag">{{ $tag }}</x-ui.badge>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </header>

                    {{-- Sumário no topo, só no celular --}}
                    @if (count($toc))
                        <div class="mt-8 rounded-2xl border border-themed surface-card p-5 lg:hidden">
                            <x-wk.toc :items="$toc" />
                        </div>
                    @endif

                    <div class="mt-8">
                        <x-wk.page-body :blocks="$page['blocks']" />
                    </div>

                    @if (count($children))
                        <section class="mt-12">
                            <h2 class="text-base font-semibold text-heading" data-i18n="pageDetail.children" x-text="$t('pageDetail.children')"></h2>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                @foreach ($children as $child)
                                    <x-wk.page-card :page="$child" :showViews="false" />
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <div class="mt-12">
                        <x-wk.helpful-vote :pageId="$page['id']" />
                    </div>

                    @if (count($related))
                        <section class="mt-12">
                            <h2 class="text-base font-semibold text-heading" data-i18n="pageDetail.related" x-text="$t('pageDetail.related')"></h2>
                            <div class="mt-4 grid gap-5 sm:grid-cols-3">
                                @foreach ($related as $item)
                                    <x-wk.page-card :page="$item" :space="\App\Support\WkData::spaceById($item['spaceId'])" :showViews="false" />
                                @endforeach
                            </div>
                        </section>
                    @endif
                </article>

                {{-- Sumário lateral --}}
                <aside class="hidden lg:block">
                    <div class="sticky top-24 space-y-6">
                        <x-wk.toc :items="$toc" />
                        @if ($space)
                            <div class="rounded-2xl border border-themed surface-card p-4">
                                <p class="text-xs font-semibold tracking-wider text-muted uppercase" data-i18n="pageDetail.inSpace" x-text="$t('pageDetail.inSpace')"></p>
                                <a href="{{ route('space', $space['slug']) }}"
                                    class="mt-2 flex items-center gap-2 text-sm font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg text-white" style="background-color: {{ $space['color'] }}">
                                        <x-icon :name="$space['icon']" :size="14" />
                                    </span>
                                    {{ $space['name'] }}
                                </a>
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    @endif
</x-layout.public>
