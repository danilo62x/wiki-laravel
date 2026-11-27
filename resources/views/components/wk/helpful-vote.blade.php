@props(['pageId' => 0])
{{-- Bloco "isso foi útil?" do rodapé das páginas públicas. O voto entra no
     store Alpine, como no React (wk/HelpfulVote.tsx). --}}
<div class="rounded-2xl border border-themed surface-card p-5 md:p-6"
    x-data="{
        choice: null,
        get page() { return this.$store.wiki.pageById({{ $pageId }}) },
        send(helpful) {
            this.$store.wiki.vote({{ $pageId }}, helpful);
            this.choice = helpful ? 'yes' : 'no';
        },
    }">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="font-semibold text-heading" data-i18n="pageDetail.helpfulTitle" x-text="$t('pageDetail.helpfulTitle')">Isso foi útil?</p>
            <p class="mt-1 text-sm text-muted"
                x-text="choice
                    ? (choice === 'yes' ? $t('pageDetail.helpfulThanks') : $t('pageDetail.helpfulSorry'))
                    : (page ? $t('pageDetail.helpfulRate', { rate: $wkH('helpfulRate', page), count: page.helpful + page.notHelpful }) : '')"></p>
        </div>
        <div x-show="!choice" class="flex shrink-0 gap-2">
            <button type="button" @click="send(true)"
                class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="check-circle" :size="16" />
                <span x-text="$t('pageDetail.helpfulYes')">Sim, resolveu</span>
            </button>
            <button type="button" @click="send(false)"
                class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="x" :size="16" />
                <span x-text="$t('pageDetail.helpfulNo')">Não resolveu</span>
            </button>
        </div>
    </div>
</div>
