<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="commentsPage()">
        <x-app.page-header title="comments.title"
            subtitleText="$t('comments.subtitle', { count: openCount })"
            :crumbs="[
                ['labelKey' => 'appNav.dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard'],
                ['labelKey' => 'comments.title'],
            ]" />

        <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center">
            <label class="relative w-full lg:max-w-xs">
                <x-icon name="search" :size="18" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted" />
                <input x-model="search" data-i18n-ph="comments.searchPlaceholder" :placeholder="$t('comments.searchPlaceholder')"
                    placeholder="Buscar no texto do comentário ou no título da página"
                    class="h-10 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body focus-ring" />
            </label>

            <select x-model="status" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('common.status') + ': ' + $t('common.all')"></option>
                <option value="open" x-text="$t('comments.open')">Aberto</option>
                <option value="resolved" x-text="$t('comments.resolved')">Resolvido</option>
            </select>

            <select x-model="pageFilter" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="all" x-text="$t('comments.page') + ': ' + $t('common.all')"></option>
                <template x-for="page in commented" :key="page.id">
                    <option :value="page.id" x-text="page.title"></option>
                </template>
            </select>
        </div>

        <template x-if="threads.length === 0">
            <div><x-ui.empty-state icon="message-circle" titleKey="comments.emptyTitle" descKey="comments.emptyDesc" /></div>
        </template>

        <div class="space-y-4" x-show="threads.length > 0">
            <template x-for="thread in threads" :key="thread.comment.id">
                <div><x-wk.comment-thread threadId="thread.comment.id" /></div>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            function commentsPage() {
                return {
                    search: '',
                    status: 'open',
                    pageFilter: 'all',

                    get openCount() {
                        return window.wkHelpers.openComments(this.$store.wiki.comments).length;
                    },
                    get threads() {
                        const term = this.search.trim().toLowerCase();
                        return window.wkHelpers.commentThreads(this.$store.wiki.comments).filter((thread) => {
                            if (this.status === 'open' && thread.comment.resolved) return false;
                            if (this.status === 'resolved' && !thread.comment.resolved) return false;
                            if (this.pageFilter !== 'all' && thread.comment.pageId !== Number(this.pageFilter)) return false;
                            if (!term) return true;
                            const body = [thread.comment.body, ...thread.replies.map((r) => r.body)]
                                .join(' ')
                                .toLowerCase();
                            const title = this.$store.wiki.pageById(thread.comment.pageId)?.title.toLowerCase() ?? '';
                            return body.includes(term) || title.includes(term);
                        });
                    },
                    get commented() {
                        const ids = [...new Set(this.$store.wiki.comments.map((c) => c.pageId))];
                        return ids.map((id) => this.$store.wiki.pageById(id)).filter(Boolean);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
