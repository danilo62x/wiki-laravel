@props(['status'])
{{-- Pill de status da página — $status é uma expressão Alpine que resolve para
     rascunho | publicada | revisar. Espelha wiki/react wk/StatusPill.tsx. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="$wkH('badgeClass', $wkH('pageColor', {{ $status }}))">
    <span class="h-1.5 w-1.5 rounded-full" :class="$wkH('badgeDotClass', $wkH('pageColor', {{ $status }}))"></span>
    <span x-text="$t('pageStatuses.' + ({{ $status }}))"></span>
</span>
