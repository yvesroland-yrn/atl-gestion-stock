@props(['show' => null, 'edit' => null, 'delete' => null, 'name' => 'cet élément', 'warning' => null, 'deleteLabel' => 'Supprimer', 'deleteMethod' => 'DELETE'])
<div {{ $attributes->merge(['class' => 'flex items-center justify-end gap-1.5 whitespace-nowrap']) }}>
    @if($show)
        <a href="{{ $show }}" class="act-btn text-slate-600 hover:text-brand-700 hover:bg-brand-50" title="Voir">
            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><span>Voir</span>
        </a>
    @endif
    @if($edit)
        <a href="{{ $edit }}" class="act-btn text-brand-700 hover:bg-brand-50" title="Modifier">
            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg><span>Modifier</span>
        </a>
    @endif
    @if($delete)
        <button type="button" class="act-btn text-red-600 hover:bg-red-50" title="{{ $deleteLabel }}"
                @click="$dispatch('confirm-action', { url: @js($delete), name: @js($name), warning: @js($warning), label: @js($deleteLabel), method: @js($deleteMethod) })">
            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg><span>{{ $deleteLabel }}</span>
        </button>
    @endif
    {{ $slot }}
</div>
