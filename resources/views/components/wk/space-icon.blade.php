@props([
    'icon' => "'folder'",
    'size' => 20,
])
{{-- Ícone de espaço escolhido em tempo de execução. `$icon` é uma expressão
     Alpine; a lista é a mesma oferecida no formulário de espaço. --}}
<span x-data class="contents">
    @foreach (['package', 'help', 'layers', 'users', 'folder', 'shield', 'rocket', 'store', 'globe', 'zap'] as $name)
        <template x-if="({{ $icon }}) === '{{ $name }}'"><x-icon name="{{ $name }}" :size="$size" /></template>
    @endforeach
</span>
