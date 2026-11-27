@props(['items' => []])
@if (count($items))
    {{-- Sumário lateral gerado dos blocos `heading`. Acompanha a rolagem e
         destaca o último título que passou pelo topo da janela.
         Espelha wiki/react components/wk/TableOfContents.tsx. --}}
    <nav :aria-label="$t('pageDetail.toc')" class="text-sm"
        x-data="{
            offset: 120,
            ids: @js(array_column($items, 'id')),
            active: @js($items[0]['id']),
            spy() {
                let current = this.ids[0];
                for (const id of this.ids) {
                    const el = document.getElementById(id);
                    if (el && el.getBoundingClientRect().top <= this.offset) current = id;
                }
                this.active = current;
            },
            go(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                window.history.replaceState(null, '', '#' + id);
                this.active = id;
            },
        }"
        x-init="spy()"
        @scroll.window.passive="spy()"
        @resize.window="spy()">
        <p class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-muted">
            <x-icon name="list" :size="14" />
            <span data-i18n="pageDetail.toc" x-text="$t('pageDetail.toc')">Nesta página</span>
        </p>
        <ul class="space-y-1 border-l border-themed">
            @foreach ($items as $item)
                <li>
                    <button type="button" @click="go(@js($item['id']))"
                        class="-ml-px block w-full border-l-2 py-1.5 pl-3 text-left transition"
                        :class="active === @js($item['id'])
                            ? 'border-brand-500 font-medium text-brand-600 dark:text-brand-400'
                            : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'">{{ $item['text'] }}</button>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
