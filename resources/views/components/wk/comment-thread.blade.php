@props(['threadId' => 'thread.comment.id'])
@once
    @push('scripts')
        <script>
            /**
             * Um comentário de primeiro nível com as respostas e as ações do time
             * (mirror de wiki/react components/wk/CommentThread.tsx).
             */
            function wkCommentThread(threadId) {
                return {
                    threadId,
                    replying: false,
                    body: '',

                    get thread() {
                        return (
                            window.wkHelpers
                                .commentThreads(this.$store.wiki.comments)
                                .find((t) => t.comment.id === this.threadId) ?? null
                        );
                    },
                    get comment() {
                        return this.thread?.comment ?? null;
                    },
                    get replies() {
                        return this.thread?.replies ?? [];
                    },
                    get page() {
                        return this.comment ? this.$store.wiki.pageById(this.comment.pageId) : null;
                    },
                    author(id) {
                        return this.$store.wiki.memberById(id);
                    },

                    send() {
                        const value = this.body.trim();
                        if (!value || !this.comment) return;
                        this.$store.wiki.addComment({
                            pageId: this.comment.pageId,
                            authorId: 1,
                            body: value,
                            parentId: this.comment.id,
                            anchorBlock: null,
                        });
                        this.body = '';
                        this.replying = false;
                        this.$store.ui.notifySuccess(this.$t('comments.replied'));
                    },
                    toggleResolved() {
                        if (!this.comment) return;
                        const wasResolved = this.comment.resolved;
                        this.$store.wiki.toggleResolved(this.comment.id);
                        this.$store.ui.notifySuccess(
                            this.$t(wasResolved ? 'comments.reopened' : 'comments.resolvedMsg')
                        );
                    },
                    remove() {
                        if (!this.comment) return;
                        this.$store.wiki.removeComment(this.comment.id);
                        this.$store.ui.notifySuccess(this.$t('comments.removed'));
                    },
                };
            }
        </script>
    @endpush
@endonce
<div class="rounded-2xl border border-themed surface-card p-5" x-data="wkCommentThread({{ $threadId }})">
    <template x-if="comment">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <x-ui.avatar src="author(comment.authorId)?.avatar" name="author(comment.authorId)?.name" size="sm" />
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-heading" x-text="author(comment.authorId)?.name ?? '—'"></p>
                    <p class="text-xs text-muted" x-text="$datetime(comment.at)"></p>
                </div>
                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <template x-if="comment.anchorBlock !== null">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="$wkH('badgeClass', 'gray')">
                            <x-icon name="link" :size="12" :strokeWidth="2.2" />
                            <span x-text="$t('comments.anchor', { index: comment.anchorBlock + 1 })"></span>
                        </span>
                    </template>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                        :class="$wkH('badgeClass', comment.resolved ? 'success' : 'warning')">
                        <span class="h-1.5 w-1.5 rounded-full" :class="$wkH('badgeDotClass', comment.resolved ? 'success' : 'warning')"></span>
                        <span x-text="$t(comment.resolved ? 'comments.resolved' : 'comments.open')"></span>
                    </span>
                </div>
            </div>

            <template x-if="page">
                <p class="mt-3 text-xs text-muted">
                    <span x-text="$t('comments.onPage')"></span>
                    <a :href="'{{ url('/app/paginas') }}/' + page.id" class="font-medium text-brand-600 dark:text-brand-400" x-text="page.title"></a>
                </p>
            </template>

            <p class="mt-3 text-sm leading-relaxed text-body" x-text="comment.body"></p>

            <template x-if="replies.length > 0">
                <ul class="mt-4 space-y-3 border-l-2 border-themed pl-4">
                    <template x-for="reply in replies" :key="reply.id">
                        <li>
                            <div class="flex items-center gap-2">
                                <x-ui.avatar src="author(reply.authorId)?.avatar" name="author(reply.authorId)?.name" size="xs" />
                                <span class="text-sm font-medium text-heading" x-text="author(reply.authorId)?.name ?? '—'"></span>
                                <span class="text-xs text-muted" x-text="$datetime(reply.at)"></span>
                            </div>
                            <p class="mt-1.5 text-sm text-body" x-text="reply.body"></p>
                        </li>
                    </template>
                </ul>
            </template>

            <div x-show="replying" x-cloak class="mt-4 space-y-2">
                <textarea x-model="body" rows="3" :placeholder="$t('comments.replyPlaceholder')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body"></textarea>
                <div class="flex gap-2">
                    <button type="button" @click="send()"
                        class="inline-flex h-9 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="check" :size="15" />
                        <span x-text="$t('comments.send')">Enviar</span>
                    </button>
                    <button type="button" @click="replying = false"
                        class="inline-flex h-9 items-center rounded-lg border border-themed px-4 text-sm font-medium text-body"
                        x-text="$t('common.cancel')">Cancelar</button>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-themed pt-4">
                <button type="button" @click="replying = !replying"
                    class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="message-circle" :size="13" />
                    <span x-text="$t('comments.reply')">Responder</span>
                </button>
                <button type="button" @click="toggleResolved()"
                    class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <template x-if="comment.resolved"><x-icon name="refresh-cw" :size="13" /></template>
                    <template x-if="!comment.resolved"><x-icon name="check-circle" :size="13" /></template>
                    <span x-text="$t(comment.resolved ? 'comments.reopen' : 'comments.resolve')"></span>
                </button>
                <button type="button" @click="remove()"
                    class="ml-auto inline-flex h-8 items-center gap-1.5 rounded-lg px-3 text-xs font-medium text-muted transition hover:text-error-500">
                    <x-icon name="trash" :size="13" />
                    <span x-text="$t('common.remove')">Remover</span>
                </button>
            </div>
        </div>
    </template>
</div>
