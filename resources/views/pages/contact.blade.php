@php($channels = [
    ['icon' => 'mail', 'labelKey' => 'contact.channels.email', 'value' => 'ajuda@compendio.com'],
    ['icon' => 'message-circle', 'labelKey' => 'contact.channels.chat', 'value' => 'Seg a sex, 9h às 18h'],
    ['icon' => 'clock', 'labelKey' => 'contact.channels.sla', 'value' => 'Resposta em até 1 dia útil'],
    ['icon' => 'globe', 'labelKey' => 'contact.channels.status', 'value' => 'status.compendio.com'],
])
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" x-data="contactPage()">
        <header class="max-w-2xl">
            <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" data-i18n="contact.eyebrow" x-text="$t('contact.eyebrow')"></p>
            <h1 class="mt-2 font-bold text-heading text-title-sm sm:text-title-md" data-i18n="contact.title" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" data-i18n="contact.subtitle" x-text="$t('contact.subtitle')"></p>
        </header>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div class="rounded-2xl border border-themed surface-card p-6 shadow-theme-sm md:p-8">
                    <form @submit.prevent="submit()" class="space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="block space-y-1.5">
                                <span class="block text-sm font-medium text-heading" x-text="$t('contact.form.name')">Nome</span>
                                <input x-model="form.name" placeholder="Ana Martins" @blur="touched.name = true"
                                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                                <span x-show="touched.name && !form.name.trim()" x-cloak class="text-xs text-error-500" x-text="$t('validation.required')"></span>
                            </label>
                            <label class="block space-y-1.5">
                                <span class="block text-sm font-medium text-heading" x-text="$t('contact.form.email')">E-mail</span>
                                <input type="email" x-model="form.email" placeholder="ana@empresa.com" @blur="touched.email = true"
                                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                                <span x-show="touched.email && !validEmail" x-cloak class="text-xs text-error-500" x-text="$t('validation.email')"></span>
                            </label>
                        </div>

                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('contact.form.space')">Espaço</span>
                            <select x-model="form.spaceId"
                                class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                                <option value="" x-text="$t('contact.form.spacePlaceholder')">Selecione (opcional)</option>
                                @foreach ($spaces as $space)
                                    <option value="{{ $space['id'] }}">{{ $space['name'] }}</option>
                                @endforeach
                            </select>
                            <span class="block text-xs text-muted" x-text="$t('contact.form.spaceHint')"></span>
                        </label>

                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('contact.form.question')">Qual é a dúvida?</span>
                            <input x-model="form.question" @blur="touched.question = true"
                                data-i18n-ph="contact.form.questionPlaceholder" :placeholder="$t('contact.form.questionPlaceholder')"
                                class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            <span x-show="touched.question && form.question.trim().length < 10" x-cloak class="text-xs text-error-500"
                                x-text="$t('validation.min', { count: 10 })"></span>
                        </label>

                        <label class="block space-y-1.5">
                            <span class="block text-sm font-medium text-heading" x-text="$t('contact.form.context')">Contexto</span>
                            <textarea x-model="form.context" rows="5"
                                data-i18n-ph="contact.form.contextPlaceholder" :placeholder="$t('contact.form.contextPlaceholder')"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                            <span class="block text-xs text-muted" x-text="$t('contact.form.contextHint')"></span>
                        </label>

                        <button type="submit"
                            class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                            <span x-text="$t('contact.form.submit')">Enviar pedido</span>
                            <x-icon name="arrow-right" :size="18" />
                        </button>
                    </form>
                </div>
            </div>

            <aside class="space-y-4 lg:col-span-2">
                @foreach ($channels as $channel)
                    <div class="flex gap-4 rounded-2xl border border-themed surface-card p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $channel['icon'] }}" :size="20" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs tracking-wider text-muted uppercase" data-i18n="{{ $channel['labelKey'] }}" x-text="$t('{{ $channel['labelKey'] }}')"></p>
                            <p class="mt-1 text-sm font-medium text-heading">{{ $channel['value'] }}</p>
                        </div>
                    </div>
                @endforeach

                <div class="rounded-2xl border border-dashed border-themed p-5">
                    <p class="text-sm font-semibold text-heading" data-i18n="contact.tipTitle" x-text="$t('contact.tipTitle')"></p>
                    <p class="mt-2 text-sm text-muted" data-i18n="contact.tipDesc" x-text="$t('contact.tipDesc')"></p>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function contactPage() {
                return {
                    form: { name: '', email: '', spaceId: '', question: '', context: '' },
                    touched: { name: false, email: false, question: false },
                    get validEmail() {
                        return /.+@.+\..+/.test(this.form.email);
                    },
                    get valid() {
                        return (
                            this.form.name.trim() !== '' && this.validEmail && this.form.question.trim().length >= 10
                        );
                    },
                    submit() {
                        this.touched = { name: true, email: true, question: true };
                        if (!this.valid) return;
                        this.$store.ui.notifySuccess(this.$t('contact.success'));
                        this.form = { name: '', email: '', spaceId: '', question: '', context: '' };
                        this.touched = { name: false, email: false, question: false };
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
