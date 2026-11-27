@php($types = [
    ['type' => 'paragraph', 'icon' => 'file-text'],
    ['type' => 'heading', 'icon' => 'list'],
    ['type' => 'list', 'icon' => 'list'],
    ['type' => 'quote', 'icon' => 'message-circle'],
    ['type' => 'code', 'icon' => 'copy'],
    ['type' => 'callout', 'icon' => 'info'],
    ['type' => 'table', 'icon' => 'grid'],
])
@php($tones = ['info', 'sucesso', 'aviso', 'perigo'])
{{-- Editor de corpo em blocos: tipo, conteúdo e ordem de cada bloco.
     Totalmente Alpine, sobre $store.editor.draft.blocks.
     Espelha wiki/react components/wk/BlockEditor.tsx. --}}
<div class="space-y-4"
    x-data="{ control: 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted' }">
    <template x-for="(block, index) in $store.editor.draft.blocks" :key="index">
        <div class="rounded-xl border border-themed p-4">
            <div class="mb-3 flex items-center justify-between gap-2">
                <select :value="block.type" @change="$store.editor.setBlockType(index, $event.target.value)"
                    class="h-8 rounded-lg border border-themed bg-transparent px-2 text-xs font-medium text-body focus-ring">
                    @foreach ($types as $tp)
                        <option value="{{ $tp['type'] }}" :selected="block.type === '{{ $tp['type'] }}'"
                            x-text="$t('editor.blocks.{{ $tp['type'] }}')">{{ $tp['type'] }}</option>
                    @endforeach
                </select>
                <div class="flex items-center gap-1">
                    <button type="button" @click="$store.editor.moveBlock(index, -1)" :disabled="index === 0"
                        :aria-label="$t('editor.moveUp')"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:text-heading disabled:opacity-30">
                        <x-icon name="arrow-up" :size="15" />
                    </button>
                    <button type="button" @click="$store.editor.moveBlock(index, 1)"
                        :disabled="index === $store.editor.draft.blocks.length - 1" :aria-label="$t('editor.moveDown')"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:text-heading disabled:opacity-30">
                        <x-icon name="arrow-down" :size="15" />
                    </button>
                    <button type="button" @click="$store.editor.removeBlock(index)" :aria-label="$t('common.remove')"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:text-error-500">
                        <x-icon name="trash" :size="15" />
                    </button>
                </div>
            </div>

            {{-- Lista --}}
            <template x-if="block.type === 'list'">
                <div class="space-y-2">
                    <template x-for="(item, j) in (block.items || [])" :key="j">
                        <div class="flex gap-2">
                            <input :value="item" @input="block.items[j] = $event.target.value; $store.editor.touch()"
                                :class="control" :placeholder="$t('editor.listItem')" />
                            <button type="button" @click="$store.editor.removeListItem(index, j)" :aria-label="$t('common.remove')"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                <x-icon name="x" :size="15" />
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="$store.editor.addListItem(index)"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body">
                        <x-icon name="plus" :size="13" />
                        <span x-text="$t('editor.addListItem')"></span>
                    </button>
                </div>
            </template>

            {{-- Tabela — a primeira linha é o cabeçalho --}}
            <template x-if="block.type === 'table'">
                <div class="space-y-3">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <tbody>
                                <template x-for="(row, j) in (block.rows || [])" :key="j">
                                    <tr>
                                        <template x-for="(cell, k) in row" :key="k">
                                            <td class="p-1">
                                                <input :value="cell" @input="$store.editor.setCell(index, j, k, $event.target.value)"
                                                    :class="control + (j === 0 ? ' font-semibold' : '')"
                                                    :placeholder="j === 0 ? $t('editor.tableHeader') : $t('editor.tableCell')" />
                                            </td>
                                        </template>
                                        <td class="p-1">
                                            <button type="button" @click="$store.editor.removeRow(index, j)" :aria-label="$t('editor.removeRow')"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                                <x-icon name="minus" :size="15" />
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="$store.editor.addRow(index)"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body">
                            <x-icon name="plus" :size="13" />
                            <span x-text="$t('editor.addRow')"></span>
                        </button>
                        <button type="button" @click="$store.editor.addColumn(index)"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body">
                            <x-icon name="plus" :size="13" />
                            <span x-text="$t('editor.addColumn')"></span>
                        </button>
                        <button type="button" @click="$store.editor.removeColumn(index)"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body">
                            <x-icon name="minus" :size="13" />
                            <span x-text="$t('editor.removeColumn')"></span>
                        </button>
                    </div>
                </div>
            </template>

            {{-- Destaque, com os quatro tons --}}
            <template x-if="block.type === 'callout'">
                <div class="space-y-3">
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tones as $tone)
                            <button type="button" @click="block.tone = '{{ $tone }}'; $store.editor.touch()"
                                class="inline-flex h-8 items-center gap-1.5 rounded-lg border px-3 text-xs font-medium transition"
                                :class="(block.tone || 'info') === '{{ $tone }}' ? $wkH('toneClass', '{{ $tone }}') : 'border-themed text-muted hover:text-body'"
                                x-text="$t('callout.{{ $tone }}')">{{ $tone }}</button>
                        @endforeach
                    </div>
                    <textarea :value="block.text || ''" @input="block.text = $event.target.value; $store.editor.touch()"
                        rows="3" :class="control" :placeholder="$t('editor.placeholders.callout')"></textarea>
                </div>
            </template>

            {{-- Título --}}
            <template x-if="block.type === 'heading'">
                <input :value="block.text || ''" @input="block.text = $event.target.value; $store.editor.touch()"
                    :class="control + ' font-semibold'" :placeholder="$t('editor.placeholders.heading')" />
            </template>

            {{-- Parágrafo / citação / código --}}
            <template x-if="['paragraph', 'quote', 'code'].includes(block.type)">
                <div class="space-y-2">
                    <template x-if="block.type === 'code'">
                        <input :value="block.lang || ''" @input="block.lang = $event.target.value; $store.editor.touch()"
                            :class="control" :placeholder="$t('editor.codeLang')" />
                    </template>
                    <textarea :value="block.text || ''" @input="block.text = $event.target.value; $store.editor.touch()"
                        :rows="block.type === 'code' ? 6 : 4"
                        :class="control + (block.type === 'code' ? ' font-mono' : '')"
                        :placeholder="$t('editor.placeholders.' + block.type)"></textarea>
                </div>
            </template>
        </div>
    </template>

    <div class="flex flex-wrap gap-2 border-t border-themed pt-4">
        <span class="self-center text-xs uppercase tracking-wider text-muted" data-i18n="editor.addBlock" x-text="$t('editor.addBlock')"></span>
        @foreach ($types as $tp)
            <button type="button" @click="$store.editor.addBlock('{{ $tp['type'] }}')"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="{{ $tp['icon'] }}" :size="14" />
                <span x-text="$t('editor.blocks.{{ $tp['type'] }}')"></span>
            </button>
        @endforeach
    </div>
</div>
