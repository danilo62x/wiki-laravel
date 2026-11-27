@props([
    'src' => null,
    'name' => null,
    'size' => 'sm',
])
@php($sizes = ['xs' => 'h-6 w-6 text-[10px]', 'sm' => 'h-9 w-9 text-xs', 'md' => 'h-11 w-11 text-sm', 'lg' => 'h-14 w-14 text-base'])
{{-- Mirrors wiki/react ui/Avatar.tsx. $src / $name are Alpine expressions. --}}
<span x-data class="relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-50 font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400 {{ $sizes[$size] ?? $sizes['sm'] }}">
    <template x-if="{{ $src }}">
        <img :src="{{ $src }}" :alt="{{ $name ?? "''" }}" loading="lazy" class="h-full w-full object-cover" />
    </template>
    <template x-if="!({{ $src }})">
        <span x-text="(({{ $name ?? "''" }}) || '?').split(' ').slice(0, 2).map(w => (w[0] || '').toUpperCase()).join('')"></span>
    </template>
</span>
