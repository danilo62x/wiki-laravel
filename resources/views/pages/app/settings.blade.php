@php($tabs = [
    ['labelKey' => 'settings.tabs.profile', 'icon' => 'user'],
    ['labelKey' => 'settings.tabs.org', 'icon' => 'layers'],
    ['labelKey' => 'settings.tabs.notifications', 'icon' => 'bell'],
    ['labelKey' => 'settings.tabs.appearance', 'icon' => 'moon'],
])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle"
            :crumbs="[
                ['labelKey' => 'appNav.dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard'],
                ['labelKey' => 'settings.title'],
            ]" />

        <div class="surface-card rounded-2xl border p-5 md:p-6">
            <x-ui.tabs :tabs="$tabs" model="tab" />

            <div class="pt-5 text-sm text-body">
                {{-- ── Perfil ──────────────────────────────────────────── --}}
                <form x-show="tab === 0" @submit.prevent="saveProfile()" class="max-w-lg space-y-4">
                    <h3 class="font-semibold text-heading" x-text="$t('settings.profile.title')">Dados do perfil</h3>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')">Nome</label>
                        <input x-model="name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')">E-mail</label>
                        <input type="email" x-model="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')">Função</label>
                        <input :value="$store.auth.user?.role ?? ''" disabled
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body opacity-60" />
                    </div>
                    <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('common.save')">Salvar</button>
                </form>

                {{-- ── Organização ─────────────────────────────────────── --}}
                <div x-show="tab === 1" x-cloak class="space-y-8">
                    <form @submit.prevent="saveOrg()" class="max-w-lg space-y-4">
                        <h3 class="font-semibold text-heading" x-text="$t('settings.org.title')">Dados da organização</h3>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.org.name')">Nome</label>
                            <input x-model="organization" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.org.domain')">Endereço da central de ajuda</label>
                                <input value="ajuda.compendio.com" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.org.plan')">Plano</label>
                                <input value="Empresa" disabled
                                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body opacity-60" />
                            </div>
                        </div>
                        <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                            x-text="$t('common.save')">Salvar</button>
                    </form>

                    <div class="max-w-lg">
                        <h3 class="font-semibold text-heading" x-text="$t('settings.org.team')">Time</h3>
                        <ul class="mt-3 divide-y divide-[color:var(--tx-border)]">
                            <template x-for="member in $store.wiki.members" :key="member.id">
                                <li class="flex items-center gap-3 py-3">
                                    <x-ui.avatar src="member.avatar" name="member.name" size="sm" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="member.name"></p>
                                        <p class="truncate text-xs text-muted" x-text="member.role"></p>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                {{-- ── Notificações ────────────────────────────────────── --}}
                <div x-show="tab === 2" x-cloak class="max-w-lg space-y-1">
                    <h3 class="mb-4 font-semibold text-heading" x-text="$t('settings.notifications.title')">Notificações</h3>
                    @foreach (['newComment', 'staleReminder', 'weeklyDigest'] as $key)
                        <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                            <div class="pr-4">
                                <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $key }}')"></p>
                                <p class="text-xs text-muted" x-text="$t('settings.notifications.{{ $key }}Desc')"></p>
                            </div>
                            <x-ui.switch-toggle checked="notifs.{{ $key }}"
                                toggle="notifs.{{ $key }} = !notifs.{{ $key }}; $store.ui.notifySuccess($t('settings.saved'))" />
                        </div>
                    @endforeach
                </div>

                {{-- ── Aparência ───────────────────────────────────────── --}}
                <div x-show="tab === 3" x-cloak class="max-w-lg space-y-6">
                    <div class="flex items-center justify-between border-b border-themed py-4">
                        <div class="pr-4">
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.appearance.dark')">Tema escuro</p>
                            <p class="text-xs text-muted" x-text="$t('settings.appearance.darkDesc')"></p>
                        </div>
                        <x-ui.switch-toggle checked="$store.ui.darkMode"
                            toggle="$store.ui.toggleDarkMode(); $store.ui.notifySuccess($t('settings.saved'))" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.appearance.language')">Idioma</label>
                        <select :value="$store.ui.lang" @change="$store.ui.setLang($event.target.value); $store.ui.notifySuccess($t('settings.saved'))"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                            <template x-for="lang in $store.ui.languages" :key="lang.code">
                                <option :value="lang.code" :selected="lang.code === $store.ui.lang" x-text="lang.flag + ' ' + lang.label"></option>
                            </template>
                        </select>
                        <p class="mt-1.5 text-xs text-muted" x-text="$t('settings.appearance.languageHint')"></p>
                    </div>

                    <div class="rounded-xl border border-dashed border-themed p-4">
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.reset.title')">Restaurar os dados de demonstração</p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('settings.reset.desc')"></p>
                        <button type="button" @click="resetData()"
                            class="mt-3 inline-flex h-9 items-center gap-2 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="refresh-cw" :size="14" />
                            <span x-text="$t('settings.reset.action')">Restaurar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-4 inline-flex items-center gap-2 text-xs text-muted">
            <x-icon name="info" :size="14" />
            <span x-text="$t('auth.demoHint')"></span>
        </p>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function settingsPage() {
                return {
                    tab: 0,
                    name: '',
                    email: '',
                    organization: '',
                    notifs: { newComment: true, staleReminder: true, weeklyDigest: false },

                    init() {
                        const user = this.$store.auth.user;
                        this.name = user?.name ?? '';
                        this.email = user?.email ?? '';
                        this.organization = user?.organization || 'Compêndio';
                    },
                    saveProfile() {
                        this.$store.auth.updateProfile({ name: this.name, email: this.email });
                        this.$store.ui.notifySuccess(this.$t('settings.profile.saved'));
                    },
                    saveOrg() {
                        this.$store.auth.updateProfile({ organization: this.organization });
                        this.$store.ui.notifySuccess(this.$t('settings.org.saved'));
                    },
                    resetData() {
                        this.$store.wiki.reset();
                        this.$store.ui.notifySuccess(this.$t('settings.reset.done'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
