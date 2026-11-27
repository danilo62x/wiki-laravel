<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4"
            x-data="{ loading: false }" @submit="loading = true">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="name" data-i18n="auth.name" x-text="$t('auth.name')">Nome</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Helena Prado"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                @error('name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="organization" data-i18n="auth.organization" x-text="$t('auth.organization')">Organização</label>
                <input id="organization" name="organization" type="text" value="{{ old('organization') }}" placeholder="Compêndio"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="email" data-i18n="auth.email" x-text="$t('auth.email')">E-mail</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="voce@empresa.com"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                @error('email')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="password" data-i18n="auth.password" x-text="$t('auth.password')">Senha</label>
                <input id="password" name="password" type="password" required placeholder="••••••••"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                @error('password')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-body">
                <input type="checkbox" required class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span data-i18n="auth.terms" x-text="$t('auth.terms')">Aceito os termos de uso e a política de privacidade.</span>
            </label>

            <button type="submit" :disabled="loading"
                class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring disabled:opacity-60">
                <template x-if="loading">
                    <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>
                </template>
                <template x-if="!loading">
                    <span class="flex items-center gap-2">
                        <x-icon name="check" :size="18" />
                        <span data-i18n="auth.registerCta" x-text="$t('auth.registerCta')">Criar conta</span>
                    </span>
                </template>
            </button>
        </form>

        <x-slot:footer>
            <span><span data-i18n="auth.hasAccount" x-text="$t('auth.hasAccount')">Já tem conta?</span>
                <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" data-i18n="auth.loginLink" x-text="$t('auth.loginLink')">Entrar</a>
            </span>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
