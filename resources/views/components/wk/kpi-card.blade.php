@props([
    'titleKey' => '',
    'value' => "''",
    'icon' => 'activity',
    'accent' => 'brand',
    'hint' => null,
])
@php($bg = [
    'brand' => 'bg-brand-50 dark:bg-brand-500/15',
    'success' => 'bg-success-50 dark:bg-success-500/15',
    'warning' => 'bg-warning-50 dark:bg-warning-500/15',
    'error' => 'bg-error-50 dark:bg-error-500/15',
    'info' => 'bg-blue-light-50 dark:bg-blue-light-500/15',
])
@php($fg = [
    'brand' => 'text-brand-500',
    'success' => 'text-success-600',
    'warning' => 'text-warning-600',
    'error' => 'text-error-500',
    'info' => 'text-blue-light-500',
])
{{-- KPI do painel. $value e $hint são expressões Alpine.
     Espelha wiki/react components/wk/KpiCard.tsx. --}}
<div class="rounded-2xl border border-themed bg-card-bg p-5 shadow-theme-sm surface-card md:p-6" x-data>
    <div class="flex items-start justify-between">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $bg[$accent] ?? $bg['brand'] }}">
            <x-icon name="{{ $icon }}" :size="22" class="{{ $fg[$accent] ?? $fg['brand'] }}" />
        </div>
    </div>
    <div class="mt-5">
        <span class="text-sm text-muted" data-i18n="{{ $titleKey }}" x-text="$t('{{ $titleKey }}')"></span>
        <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="{{ $value }}"></h4>
        @if ($hint)
            <p class="mt-1 text-xs text-muted" x-text="{{ $hint }}"></p>
        @endif
    </div>
</div>
