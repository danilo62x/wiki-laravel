@props([
    'blocks' => [],
    'anchors' => true,
])
@php
    $callout = [
        'info' => ['wrap' => 'border-blue-light-200 bg-blue-light-50 dark:border-blue-light-500/30 dark:bg-blue-light-500/10', 'icon' => 'info', 'color' => 'text-blue-light-500'],
        'sucesso' => ['wrap' => 'border-success-200 bg-success-50 dark:border-success-500/30 dark:bg-success-500/10', 'icon' => 'check-circle', 'color' => 'text-success-600'],
        'aviso' => ['wrap' => 'border-warning-200 bg-warning-50 dark:border-warning-500/30 dark:bg-warning-500/10', 'icon' => 'alert-triangle', 'color' => 'text-warning-600'],
        'perigo' => ['wrap' => 'border-error-200 bg-error-50 dark:border-error-500/30 dark:bg-error-500/10', 'icon' => 'shield', 'color' => 'text-error-500'],
    ];
    // Âncoras dos títulos: o mesmo id gerado pelo sumário lateral.
    $anchorById = [];
    foreach (\App\Support\WkData::tocFromBlocks($blocks) as $item) {
        $anchorById[$item['blockIndex']] = $item['id'];
    }
@endphp
{{-- Renderiza o corpo de uma página a partir dos blocos (server-side).
     Espelha wiki/react components/wk/PageBody.tsx — os sete tipos de bloco. --}}
<div class="space-y-6" x-data>
    @foreach ($blocks as $i => $block)
        @switch($block['type'])
            @case('heading')
                <h2 @if ($anchors && isset($anchorById[$i])) id="{{ $anchorById[$i] }}" @endif
                    class="scroll-mt-24 pt-2 text-xl font-bold text-heading sm:text-2xl">{{ $block['text'] ?? '' }}</h2>
                @break

            @case('quote')
                <blockquote class="border-l-4 border-brand-500 py-1 pl-5 text-lg italic leading-relaxed text-heading">
                    {{ $block['text'] ?? '' }}
                </blockquote>
                @break

            @case('list')
                <ul class="space-y-2 pl-5">
                    @foreach ($block['items'] ?? [] as $item)
                        <li class="list-disc text-base leading-relaxed text-body marker:text-brand-500">{{ $item }}</li>
                    @endforeach
                </ul>
                @break

            @case('code')
                <div class="overflow-hidden rounded-xl border border-themed">
                    @if (!empty($block['lang']))
                        <div class="border-b border-themed bg-gray-50 px-4 py-1.5 text-[11px] uppercase tracking-wider text-muted dark:bg-gray-900">{{ $block['lang'] }}</div>
                    @endif
                    <pre class="overflow-x-auto bg-gray-50 p-4 text-sm leading-relaxed text-body dark:bg-gray-900"><code>{{ $block['text'] ?? '' }}</code></pre>
                </div>
                @break

            @case('callout')
                @php($tone = $callout[$block['tone'] ?? 'info'] ?? $callout['info'])
                <div class="flex gap-3 rounded-xl border p-4 {{ $tone['wrap'] }}">
                    <x-icon name="{{ $tone['icon'] }}" :size="20" class="mt-0.5 {{ $tone['color'] }}" />
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider {{ $tone['color'] }}"
                            data-i18n="callout.{{ $block['tone'] ?? 'info' }}" x-text="$t('callout.{{ $block['tone'] ?? 'info' }}')"></p>
                        <p class="mt-1 text-sm leading-relaxed text-body">{{ $block['text'] ?? '' }}</p>
                    </div>
                </div>
                @break

            @case('table')
                @php($rows = $block['rows'] ?? [])
                @php($head = $rows[0] ?? null)
                @php($body = array_slice($rows, 1))
                <div class="overflow-x-auto rounded-xl border border-themed">
                    <table class="w-full min-w-[420px] text-left text-sm">
                        @if ($head)
                            <thead>
                                <tr class="border-b border-themed bg-gray-50 dark:bg-gray-900">
                                    @foreach ($head as $cell)
                                        <th class="px-4 py-2.5 font-semibold text-heading">{{ $cell }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        @endif
                        <tbody class="divide-y divide-[color:var(--tx-border)]">
                            @foreach ($body as $row)
                                <tr>
                                    @foreach ($row as $cell)
                                        <td class="px-4 py-2.5 align-top text-body">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @break

            @default
                <p class="text-base leading-relaxed text-body">{{ $block['text'] ?? '' }}</p>
        @endswitch
    @endforeach
</div>
