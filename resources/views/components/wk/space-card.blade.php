@props([
    'space' => [],
    'pages' => null,
])
@php($count = $pages ?? $space['pageCount'])
{{-- Espelha wiki/react components/wk/SpaceCard.tsx (server-side). --}}
<a href="{{ route('space', $space['slug']) }}" x-data
    class="group flex h-full flex-col rounded-2xl border border-themed surface-card p-5 shadow-theme-sm transition hover:-translate-y-0.5 hover:shadow-theme-md md:p-6">
    <div class="flex items-start justify-between gap-3">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl text-white" style="background-color: {{ $space['color'] }}">
            <x-icon :name="$space['icon']" :size="22" />
        </span>
        <x-wk.visibility-pill :visibility="'\'' . $space['visibility'] . '\''" />
    </div>
    <h3 class="mt-5 text-lg font-semibold text-heading group-hover:text-brand-600 dark:group-hover:text-brand-400">{{ $space['name'] }}</h3>
    <p class="mt-2 line-clamp-3 flex-1 text-sm text-muted">{{ $space['description'] }}</p>
    <p class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-brand-600 dark:text-brand-400">
        <span x-text="$t('spaces.pageCount', { count: {{ $count }} })">{{ $count }} páginas</span>
        <x-icon name="arrow-right" :size="14" />
    </p>
</a>
