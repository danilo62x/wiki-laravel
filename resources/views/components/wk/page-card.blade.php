@props([
    'page' => [],
    'space' => null,
    'showViews' => true,
])
{{-- Espelha wiki/react components/wk/PageCard.tsx (server-side). --}}
<a href="{{ route('page', $page['slug']) }}" x-data
    class="group flex h-full flex-col rounded-2xl border border-themed surface-card p-5 transition hover:-translate-y-0.5 hover:shadow-theme-md">
    @if ($space)
        <span class="inline-flex items-center gap-1.5 text-xs font-medium" style="color: {{ $space['color'] }}">
            <x-icon :name="$space['icon']" :size="13" />
            {{ $space['name'] }}
        </span>
    @endif
    <h3 class="mt-2 font-semibold text-heading group-hover:text-brand-600 dark:group-hover:text-brand-400">{{ $page['title'] }}</h3>
    <p class="mt-2 line-clamp-3 flex-1 text-sm text-muted">{{ $page['excerpt'] }}</p>
    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
        <span class="inline-flex items-center gap-1">
            <x-icon name="clock" :size="13" />
            <span x-text="$t('common.readingMinutes', { count: {{ \App\Support\WkData::readingMinutes($page['blocks']) }} })"></span>
        </span>
        @if ($showViews)
            <span class="inline-flex items-center gap-1">
                <x-icon name="eye" :size="13" />
                <span x-text="$number({{ $page['views'] }})">{{ $page['views'] }}</span>
            </span>
        @endif
    </div>
</a>
