@props([
    'tree' => [],
    'emptyLabel' => null,
])
{{-- Árvore de páginas de dois níveis, somente leitura (central de ajuda).
     O estado expandido vem do store de UI, como no React. --}}
@if (count($tree) === 0)
    <p class="px-2 py-6 text-sm text-muted">{{ $emptyLabel }}</p>
@else
    <div x-data>
        <ul class="space-y-0.5">
            @foreach ($tree as $node)
                @php($page = $node['page'])
                @php($kids = $node['children'])
                <li>
                    <div class="group flex items-center gap-1.5 rounded-lg px-2 py-1.5 text-sm transition hover:bg-gray-50 dark:hover:bg-white/5">
                        @if (count($kids))
                            <button type="button" @click="$store.ui.toggleExpanded({{ $page['id'] }})"
                                :aria-label="$store.ui.isExpanded({{ $page['id'] }}) ? $t('tree.collapse') : $t('tree.expand')"
                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-muted hover:text-heading">
                                <x-icon name="chevron-right" :size="14" class="transition"
                                    ::class="$store.ui.isExpanded({{ $page['id'] }}) ? 'rotate-90' : ''" />
                            </button>
                        @else
                            <span class="h-5 w-5 shrink-0"></span>
                        @endif
                        <a href="{{ route('page', $page['slug']) }}" class="min-w-0 flex-1 text-body">
                            <span class="flex min-w-0 flex-1 items-center gap-2">
                                <x-icon :name="count($kids) ? 'folder' : 'file-text'" :size="16" class="shrink-0 text-muted" />
                                <span class="truncate">{{ $page['title'] }}</span>
                            </span>
                        </a>
                    </div>
                    @if (count($kids))
                        <ul class="mt-0.5 space-y-0.5" x-show="$store.ui.isExpanded({{ $page['id'] }})" x-cloak>
                            @foreach ($kids as $kid)
                                <li>
                                    <div class="group flex items-center gap-1.5 rounded-lg px-2 py-1.5 text-sm transition hover:bg-gray-50 dark:hover:bg-white/5" style="margin-left: 18px">
                                        <span class="h-5 w-5 shrink-0"></span>
                                        <a href="{{ route('page', $kid['slug']) }}" class="min-w-0 flex-1 text-body">
                                            <span class="flex min-w-0 flex-1 items-center gap-2">
                                                <x-icon name="file-text" :size="16" class="shrink-0 text-muted" />
                                                <span class="truncate">{{ $kid['title'] }}</span>
                                            </span>
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
