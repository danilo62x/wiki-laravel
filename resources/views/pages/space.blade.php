<x-layout.public :pageTitle="$pageTitle ?? null">
    @if (! $space)
        <div class="mx-auto max-w-3xl px-4 py-20" x-data>
            <x-ui.empty-state icon="folder" titleKey="space.notFoundTitle" descKey="space.notFoundDesc">
                <x-slot:action>
                    <a href="{{ route('home') }}" class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white">
                        <x-icon name="arrow-right" :size="16" />
                        <span x-text="$t('space.backHome')">Voltar para a central</span>
                    </a>
                </x-slot:action>
            </x-ui.empty-state>
        </div>
    @else
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data>
            <x-ui.breadcrumb :items="[
                ['labelKey' => 'nav.home', 'href' => route('home')],
                ['label' => $space['name']],
            ]" />

            <img src="{{ \App\Support\WkData::image('capa-' . $space['slug'], 1440, 360) }}" alt="" loading="lazy"
                class="mt-6 h-40 w-full rounded-2xl object-cover sm:h-48" />

            <header class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-start">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl text-white" style="background-color: {{ $space['color'] }}">
                    <x-icon :name="$space['icon']" :size="30" />
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="font-bold text-heading text-title-sm">{{ $space['name'] }}</h1>
                        <x-wk.visibility-pill :visibility="'\'' . $space['visibility'] . '\''" />
                    </div>
                    <p class="mt-3 max-w-3xl text-muted">{{ $space['description'] }}</p>
                    <p class="mt-3 flex flex-wrap items-center gap-4 text-xs text-muted">
                        <span class="inline-flex items-center gap-1">
                            <x-icon name="file-text" :size="13" />
                            <span x-text="$t('spaces.pageCount', { count: {{ count($spacePages) }} })">{{ count($spacePages) }} páginas</span>
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <x-icon name="eye" :size="13" />
                            <span x-text="$t('space.totalViews', { count: {{ $totalViews }}, formatted: $number({{ $totalViews }}) })"></span>
                        </span>
                    </p>
                </div>
            </header>

            <div class="mt-10 grid gap-8 lg:grid-cols-3">
                {{-- Árvore do espaço --}}
                <section class="lg:col-span-2">
                    <h2 class="text-base font-semibold text-heading" data-i18n="space.tree" x-text="$t('space.tree')"></h2>
                    <p class="mt-1 text-sm text-muted" data-i18n="space.treeHint" x-text="$t('space.treeHint')"></p>
                    <div class="mt-4 rounded-2xl border border-themed surface-card p-4">
                        <x-wk.page-tree :tree="$tree" :emptyLabel="'Este espaço ainda não tem páginas publicadas.'" />
                    </div>
                </section>

                {{-- Laterais --}}
                <aside class="space-y-8">
                    <div>
                        <h2 class="text-base font-semibold text-heading" data-i18n="space.recent" x-text="$t('space.recent')"></h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($recent as $page)
                                <li><x-wk.page-card :page="$page" :showViews="false" /></li>
                            @endforeach
                        </ul>
                    </div>

                    @if (count($popular))
                        <div class="rounded-2xl border border-themed surface-card p-5">
                            <h2 class="text-base font-semibold text-heading" data-i18n="space.popular" x-text="$t('space.popular')"></h2>
                            <ul class="mt-3 space-y-2">
                                @foreach ($popular as $page)
                                    <li>
                                        <a href="{{ route('page', $page['slug']) }}"
                                            class="flex items-center justify-between gap-3 py-1.5 text-sm text-body hover:text-brand-600 dark:hover:text-brand-400">
                                            <span class="truncate">{{ $page['title'] }}</span>
                                            <span class="shrink-0 text-xs text-muted" x-text="$number({{ $page['views'] }})">{{ $page['views'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    @endif
</x-layout.public>
