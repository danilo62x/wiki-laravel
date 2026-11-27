@props([
    'hit' => [],
    'space' => null,
    'parent' => null,
])
@php($page = $hit['page'])
@php($snippet = $hit['snippet'])
{{-- Uma linha de resultado da busca, com o trecho e o termo destacado.
     Espelha wiki/react components/wk/SearchHitRow.tsx. --}}
<li class="rounded-2xl border border-themed surface-card p-5 transition hover:shadow-theme-sm" x-data>
    <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
        @if ($space)
            <span class="inline-flex items-center gap-1.5 font-medium" style="color: {{ $space['color'] }}">
                <x-icon :name="$space['icon']" :size="13" />
                {{ $space['name'] }}
            </span>
        @endif
        @if ($parent)
            <x-icon name="chevron-right" :size="12" />
            <span>{{ $parent['title'] }}</span>
        @endif
    </div>

    <h3 class="mt-1.5 text-lg font-semibold text-heading">
        <a href="{{ route('page', $page['slug']) }}" class="hover:text-brand-600 dark:hover:text-brand-400">{{ $page['title'] }}</a>
    </h3>

    <p class="mt-2 text-sm leading-relaxed text-muted">
        @if ($snippet['match'] !== '')
            {{ $snippet['before'] }}<mark class="rounded bg-brand-100 px-0.5 text-brand-700 dark:bg-brand-500/25 dark:text-brand-300">{{ $snippet['match'] }}</mark>{{ $snippet['after'] }}
        @else
            {{ $page['excerpt'] }}
        @endif
    </p>

    <div class="mt-3 flex flex-wrap items-center gap-2">
        @foreach ($page['tags'] as $tag)
            <x-ui.badge color="gray">{{ $tag }}</x-ui.badge>
        @endforeach
        <span class="inline-flex items-center gap-1 text-xs text-muted">
            <x-icon name="clock" :size="13" />
            <span x-text="$t('common.readingMinutes', { count: {{ \App\Support\WkData::readingMinutes($page['blocks']) }} })"></span>
        </span>
    </div>
</li>
