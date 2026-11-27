@props(['blocks' => 'blocks'])
{{-- Mesma renderização de <x-wk.page-body>, porém sobre uma lista de blocos
     reativa do Alpine (usada na prévia do editor). $blocks é uma expressão. --}}
<div class="space-y-6">
    <template x-for="(block, i) in {{ $blocks }}" :key="i">
        <div>
            <template x-if="block.type === 'heading'">
                <h2 class="pt-2 text-xl font-bold text-heading sm:text-2xl" x-text="block.text"></h2>
            </template>

            <template x-if="block.type === 'quote'">
                <blockquote class="border-l-4 border-brand-500 py-1 pl-5 text-lg italic leading-relaxed text-heading" x-text="block.text"></blockquote>
            </template>

            <template x-if="block.type === 'list'">
                <ul class="space-y-2 pl-5">
                    <template x-for="(item, j) in (block.items || [])" :key="j">
                        <li class="list-disc text-base leading-relaxed text-body marker:text-brand-500" x-text="item"></li>
                    </template>
                </ul>
            </template>

            <template x-if="block.type === 'code'">
                <div class="overflow-hidden rounded-xl border border-themed">
                    <template x-if="block.lang">
                        <div class="border-b border-themed bg-gray-50 px-4 py-1.5 text-[11px] uppercase tracking-wider text-muted dark:bg-gray-900" x-text="block.lang"></div>
                    </template>
                    <pre class="overflow-x-auto bg-gray-50 p-4 text-sm leading-relaxed text-body dark:bg-gray-900"><code x-text="block.text"></code></pre>
                </div>
            </template>

            <template x-if="block.type === 'callout'">
                <div class="flex gap-3 rounded-xl border p-4" :class="$wkH('calloutWrap', block.tone || 'info')">
                    <span class="mt-0.5" :class="$wkH('calloutColor', block.tone || 'info')">
                        <x-wk.callout-icon tone="block.tone || 'info'" :size="20" />
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider" :class="$wkH('calloutColor', block.tone || 'info')"
                            x-text="$t('callout.' + (block.tone || 'info'))"></p>
                        <p class="mt-1 text-sm leading-relaxed text-body" x-text="block.text"></p>
                    </div>
                </div>
            </template>

            <template x-if="block.type === 'table'">
                <div class="overflow-x-auto rounded-xl border border-themed">
                    <table class="w-full min-w-[420px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed bg-gray-50 dark:bg-gray-900">
                                <template x-for="(cell, j) in ((block.rows || [])[0] || [])" :key="j">
                                    <th class="px-4 py-2.5 font-semibold text-heading" x-text="cell"></th>
                                </template>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[color:var(--tx-border)]">
                            <template x-for="(row, j) in (block.rows || []).slice(1)" :key="j">
                                <tr>
                                    <template x-for="(cell, k) in row" :key="k">
                                        <td class="px-4 py-2.5 align-top text-body" x-text="cell"></td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </template>

            <template x-if="block.type === 'paragraph'">
                <p class="text-base leading-relaxed text-body" x-text="block.text"></p>
            </template>
        </div>
    </template>
</div>
