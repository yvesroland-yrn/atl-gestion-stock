@props(['label', 'value', 'hint' => null, 'tone' => 'slate'])
<div class="card p-5">
    <p class="text-xs uppercase tracking-wide text-slate-500">{{ $label }}</p>
    <p class="text-2xl font-bold mt-1 {{ $tone === 'red' ? 'text-red-600' : 'text-slate-900' }}">{{ $value }}</p>
    @if($hint)<p class="text-xs text-slate-500 mt-1">{{ $hint }}</p>@endif
</div>
