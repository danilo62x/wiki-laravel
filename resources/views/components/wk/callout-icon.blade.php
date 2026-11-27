@props([
    'tone' => "'info'",
    'size' => 20,
])
{{-- Ícone do bloco de destaque escolhido pelo tom. `$tone` é uma expressão Alpine. --}}
<span x-data class="contents">
    <template x-if="({{ $tone }}) === 'info'"><x-icon name="info" :size="$size" /></template>
    <template x-if="({{ $tone }}) === 'sucesso'"><x-icon name="check-circle" :size="$size" /></template>
    <template x-if="({{ $tone }}) === 'aviso'"><x-icon name="alert-triangle" :size="$size" /></template>
    <template x-if="({{ $tone }}) === 'perigo'"><x-icon name="shield" :size="$size" /></template>
</span>
