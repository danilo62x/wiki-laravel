@props([
    'page' => 'page',
    'showFresh' => false,
])
{{-- Badge de página desatualizada — derivado de lastReviewedAt + reviewEveryDays.
     É o mesmo cálculo usado pela fila de revisões. $page é uma expressão Alpine. --}}
<span x-data class="contents">
    <template x-if="$wkH('isStale', {{ $page }})">
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="$wkH('badgeClass', 'error')">
            <x-icon name="alert-triangle" :size="12" :strokeWidth="2.2" />
            <span x-text="$t('review.staleBy', { count: $wkH('daysOverdue', {{ $page }}) })"></span>
        </span>
    </template>
    @if ($showFresh)
        <template x-if="!$wkH('isStale', {{ $page }})">
            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="$wkH('badgeClass', 'success')">
                <x-icon name="check-circle" :size="12" :strokeWidth="2.2" />
                <span x-text="$t('review.upToDate')"></span>
            </span>
        </template>
    @endif
</span>
