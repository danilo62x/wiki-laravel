<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- Busca em destaque --}}
    <section class="relative overflow-hidden border-b border-themed" x-data>
        <div class="pointer-events-none absolute inset-x-0 -top-40 h-96 bg-brand-500/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:py-24">
            <span class="inline-flex items-center gap-2 rounded-full border border-themed px-3 py-1 text-xs font-medium text-muted">
                <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                <span x-text="$t('home.hero.badge', { count: {{ count($pages) }} })">{{ count($pages) }} páginas publicadas</span>
            </span>
            <h1 class="mt-5 font-bold text-heading text-title-sm sm:text-title-md" data-i18n="home.hero.title" x-text="$t('home.hero.title')"></h1>
            <p class="mx-auto mt-4 max-w-xl text-base text-muted sm:text-lg" data-i18n="home.hero.subtitle" x-text="$t('home.hero.subtitle')"></p>

            <form method="GET" action="{{ route('search') }}" class="mx-auto mt-8 flex max-w-xl gap-2">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-muted">
                        <x-icon name="search" :size="18" />
                    </span>
                    <input name="q" data-i18n-ph="home.hero.searchPlaceholder" :placeholder="$t('home.hero.searchPlaceholder')"
                        placeholder="Busque por assunto, erro ou procedimento"
                        class="focus-ring h-12 w-full rounded-xl border border-themed surface-card pr-4 pl-11 text-sm text-body" />
                </div>
                <button type="submit"
                    class="h-12 shrink-0 rounded-xl bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.search')">Buscar</button>
            </form>

            @if (count($tags))
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                    <span class="text-xs text-muted" data-i18n="home.hero.popularTags" x-text="$t('home.hero.popularTags')"></span>
                    @foreach ($tags as $tag)
                        <a href="{{ route('search', ['tag' => $tag]) }}"
                            class="rounded-full border border-themed px-3 py-1 text-xs text-body transition hover:border-brand-300 hover:text-brand-600">{{ $tag }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Espaços --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="max-w-2xl">
            <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" data-i18n="home.spaces.eyebrow" x-text="$t('home.spaces.eyebrow')"></p>
            <h2 class="mt-2 font-bold text-heading text-title-sm" data-i18n="home.spaces.title" x-text="$t('home.spaces.title')"></h2>
            <p class="mt-3 text-muted" data-i18n="home.spaces.subtitle" x-text="$t('home.spaces.subtitle')"></p>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($spaces as $space)
                <x-wk.space-card :space="$space" :pages="count(array_filter($pages, fn ($p) => $p['spaceId'] === $space['id']))" />
            @endforeach
        </div>
    </section>

    {{-- Mais lidas --}}
    <section class="border-y border-themed bg-gray-50 dark:bg-gray-900/40" x-data>
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" data-i18n="home.popular.eyebrow" x-text="$t('home.popular.eyebrow')"></p>
                    <h2 class="mt-2 font-bold text-heading text-title-sm" data-i18n="home.popular.title" x-text="$t('home.popular.title')"></h2>
                </div>
                <a href="{{ route('search') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 dark:text-brand-400">
                    <span data-i18n="home.popular.all" x-text="$t('home.popular.all')"></span>
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($popular as $page)
                    <x-wk.page-card :page="$page" :space="\App\Support\WkData::spaceById($page['spaceId'])" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Novidades --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-10 lg:grid-cols-3">
            <div>
                <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" data-i18n="home.latest.eyebrow" x-text="$t('home.latest.eyebrow')"></p>
                <h2 class="mt-2 font-bold text-heading text-title-sm" data-i18n="home.latest.title" x-text="$t('home.latest.title')"></h2>
                <p class="mt-3 text-sm text-muted" data-i18n="home.latest.subtitle" x-text="$t('home.latest.subtitle')"></p>
                <a href="{{ route('contact') }}"
                    class="mt-6 inline-flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="mail" :size="16" />
                    <span x-text="$t('nav.requestArticle')">Pedir um artigo</span>
                </a>
            </div>

            <ul class="divide-y divide-[color:var(--tx-border)] lg:col-span-2">
                @foreach ($latest as $page)
                    @php($space = \App\Support\WkData::spaceById($page['spaceId']))
                    <li class="py-4 first:pt-0">
                        <a href="{{ route('page', $page['slug']) }}" class="group flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-heading group-hover:text-brand-600 dark:group-hover:text-brand-400">{{ $page['title'] }}</p>
                                <p class="mt-1 line-clamp-2 text-sm text-muted">{{ $page['excerpt'] }}</p>
                                <p class="mt-2 flex flex-wrap items-center gap-3 text-xs text-muted">
                                    @if ($space)
                                        <span class="inline-flex items-center gap-1 font-medium" style="color: {{ $space['color'] }}">
                                            <x-icon :name="$space['icon']" :size="12" />
                                            {{ $space['name'] }}
                                        </span>
                                    @endif
                                    <span x-text="$t('home.latest.updatedAt', { date: $date(@js($page['updatedAt'])) })"></span>
                                    <span class="inline-flex items-center gap-1">
                                        <x-icon name="eye" :size="12" />
                                        <span x-text="$number({{ $page['views'] }})">{{ $page['views'] }}</span>
                                    </span>
                                </p>
                            </div>
                            <x-icon name="arrow-right" :size="16" class="mt-1 shrink-0 text-muted" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Chamada final --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8" x-data>
        <div class="overflow-hidden rounded-3xl bg-brand-500 px-6 py-14 text-center sm:px-12">
            <h2 class="mx-auto max-w-2xl font-bold text-white text-title-sm" data-i18n="home.cta.title" x-text="$t('home.cta.title')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-brand-100" data-i18n="home.cta.subtitle" x-text="$t('home.cta.subtitle')"></p>
            <a href="{{ route('contact') }}"
                class="mt-8 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-25">
                <span data-i18n="home.cta.button" x-text="$t('home.cta.button')"></span>
                <x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </section>
</x-layout.public>
