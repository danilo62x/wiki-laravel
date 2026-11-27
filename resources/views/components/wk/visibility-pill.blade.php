@props(['visibility'])
{{-- Pill de visibilidade do espaço — $visibility é uma expressão Alpine
     (publico | interno). Espelha wiki/react wk/StatusPill.tsx. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="$wkH('badgeClass', ({{ $visibility }}) === 'publico' ? 'brand' : 'gray')">
    <template x-if="({{ $visibility }}) === 'publico'"><x-icon name="globe" :size="12" :strokeWidth="2.2" /></template>
    <template x-if="({{ $visibility }}) !== 'publico'"><x-icon name="lock" :size="12" :strokeWidth="2.2" /></template>
    <span x-text="$t('visibility.' + ({{ $visibility }}))"></span>
</span>
