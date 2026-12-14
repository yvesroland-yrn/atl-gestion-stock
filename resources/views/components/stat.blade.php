@props(['label', 'value', 'hint' => null, 'tone' => 'slate', 'icon' => null])
<div class="card p-4 sm:p-5">
    <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $label }}</p>
        @if($icon)<span class="w-9 h-9 shrink-0 grid place-items-center rounded-lg {{ $tone === 'red' ? 'bg-red-50 text-red-600' : 'bg-brand-50 text-brand-700' }}"><svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg></span>@endif
    </div>
    <p class="text-lg sm:text-2xl font-bold tracking-tight tabular-nums mt-1 {{ $tone === 'red' ? 'text-red-600' : 'text-slate-900' }}">{{ $value }}</p>
    @if($hint)<p class="text-xs text-slate-500 mt-1">{{ $hint }}</p>@endif
</div>
