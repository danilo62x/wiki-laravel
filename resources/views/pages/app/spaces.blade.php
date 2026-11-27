@php($icons = ['package', 'help', 'layers', 'users', 'folder', 'shield', 'rocket', 'store', 'globe', 'zap'])
@php($colors = ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec', '#7592ff', '#9333ea', '#0f766e'])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="spacesPage()">
        <x-app.page-header title="spaces.title" subtitle="spaces.subtitle"
            :crumbs="[
                ['labelKey' => 'appNav.dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard'],
                ['labelKey' => 'spaces.title'],
            ]">
            <x-slot:action>
                <button type="button" @click="openNew()"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('spaces.new')">Novo espaço</span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <template x-if="$store.wiki.spaces.length === 0">
            <div><x-ui.empty-state icon="folder" titleKey="spaces.emptyTitle" descKey="spaces.emptyDesc" /></div>
        </template>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" x-show="$store.wiki.spaces.length > 0">
            <template x-for="space in $store.wiki.spaces" :key="space.id">
                <div class="flex flex-col rounded-2xl border border-themed surface-card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl text-white" :style="`background-color: ${space.color}`">
                            <x-wk.space-icon icon="space.icon" :size="22" />
                        </span>
                        <x-wk.visibility-pill visibility="space.visibility" />
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-heading" x-text="space.name"></h3>
                    <p class="mt-1 text-xs text-muted" x-text="'/espaco/' + space.slug"></p>
                    <p class="mt-3 line-clamp-3 flex-1 text-sm text-muted" x-text="space.description"></p>

                    <dl class="mt-4 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-lg border border-themed py-2">
                            <dt class="text-[11px] tracking-wider text-muted uppercase" x-text="$t('spaces.pages')">Páginas</dt>
                            <dd class="text-sm font-semibold text-heading" x-text="pagesOf(space.id).length"></dd>
                        </div>
                        <div class="rounded-lg border border-themed py-2">
                            <dt class="text-[11px] tracking-wider text-muted uppercase" x-text="$t('spaces.views')">Leituras</dt>
                            <dd class="text-sm font-semibold text-heading" x-text="$number($wkH('totalViews', pagesOf(space.id)))"></dd>
                        </div>
                        <div class="rounded-lg border border-themed py-2">
                            <dt class="text-[11px] tracking-wider text-muted uppercase" x-text="$t('spaces.stale')">Vencidas</dt>
                            <dd class="text-sm font-semibold"
                                :class="staleOf(space.id) > 0 ? 'text-error-500' : 'text-heading'" x-text="staleOf(space.id)"></dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex items-center gap-2 border-t border-themed pt-4">
                        <button type="button" @click="openEdit(space)"
                            class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="edit" :size="13" />
                            <span x-text="$t('common.edit')">Editar</span>
                        </button>
                        <a :href="'{{ url('/espaco') }}/' + space.slug"
                            class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="eye" :size="13" />
                            <span x-text="$t('spaces.view')">Ver na central</span>
                        </a>
                        <button type="button" @click="remove(space)"
                            class="ml-auto inline-flex h-9 items-center gap-1.5 rounded-lg px-3 text-xs font-medium text-muted transition hover:text-error-500">
                            <x-icon name="trash" :size="13" />
                            <span x-text="$t('common.remove')">Remover</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <x-ui.modal open="open" close="open = false" title="editing ? $t('spaces.editTitle') : $t('spaces.newTitle')"
            subtitle="$t('spaces.formHint')" size="lg">
            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('spaces.form.name')">Nome</label>
                        <input x-model="form.name" @input="form.slug = form.slug || $wkH('slugify', form.name)"
                            class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('spaces.form.slug')">Endereço</label>
                        <input :value="form.slug" @input="form.slug = $wkH('slugify', $event.target.value)"
                            class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('spaces.form.description')">Descrição</label>
                    <textarea x-model="form.description" rows="3"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body"></textarea>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('spaces.form.icon')">Ícone</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($icons as $icon)
                            <button type="button" @click="form.icon = '{{ $icon }}'"
                                class="flex h-10 w-10 items-center justify-center rounded-lg border transition"
                                :class="form.icon === '{{ $icon }}' ? 'border-brand-500 text-brand-500' : 'border-themed text-muted hover:text-body'">
                                <x-icon name="{{ $icon }}" :size="18" />
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('spaces.form.color')">Cor</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($colors as $color)
                            <button type="button" @click="form.color = '{{ $color }}'" aria-label="{{ $color }}"
                                class="h-9 w-9 rounded-lg border-2 transition" style="background-color: {{ $color }}"
                                :class="form.color === '{{ $color }}' ? 'border-heading' : 'border-transparent'"></button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('spaces.form.visibility')">Visibilidade</label>
                    <select x-model="form.visibility"
                        class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                        <option value="publico" x-text="$t('visibility.publico')">Público</option>
                        <option value="interno" x-text="$t('visibility.interno')">Interno</option>
                    </select>
                    <p class="mt-1.5 text-xs text-muted" x-text="$t('spaces.form.visibilityHint')"></p>
                </div>
            </div>

            <x-slot:footer>
                <button type="button" @click="open = false"
                    class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.cancel')">Cancelar</button>
                <button type="button" @click="submit()"
                    class="h-10 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')">Salvar</button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function spacesPage() {
                const EMPTY = {
                    name: '',
                    slug: '',
                    description: '',
                    icon: 'folder',
                    color: '#465fff',
                    visibility: 'interno',
                };
                return {
                    open: false,
                    editing: null,
                    form: { ...EMPTY },

                    pagesOf(spaceId) {
                        return this.$store.wiki.pages.filter((p) => p.spaceId === spaceId);
                    },
                    staleOf(spaceId) {
                        return window.wkHelpers.staleCount(this.pagesOf(spaceId));
                    },

                    openNew() {
                        this.editing = null;
                        this.form = { ...EMPTY };
                        this.open = true;
                    },
                    openEdit(space) {
                        this.editing = space;
                        this.form = {
                            name: space.name,
                            slug: space.slug,
                            description: space.description,
                            icon: space.icon,
                            color: space.color,
                            visibility: space.visibility,
                        };
                        this.open = true;
                    },
                    submit() {
                        const payload = { ...this.form, slug: this.form.slug || window.wkHelpers.slugify(this.form.name) };
                        if (this.editing) {
                            this.$store.wiki.updateSpace(this.editing.id, payload);
                            this.$store.ui.notifySuccess(this.$t('spaces.updated'));
                        } else {
                            this.$store.wiki.addSpace(payload);
                            this.$store.ui.notifySuccess(this.$t('spaces.created'));
                        }
                        this.open = false;
                    },
                    remove(space) {
                        this.$store.wiki.removeSpace(space.id);
                        this.$store.ui.notifySuccess(this.$t('spaces.removed'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
