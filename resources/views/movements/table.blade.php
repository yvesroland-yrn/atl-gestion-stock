<table class="tbl">
    <thead><tr><th>Date</th>@if($showProduct ?? true)<th>Article</th>@endif<th>Type</th><th class="text-right">Quantité</th><th class="text-right">Stock après</th><th>Motif</th><th>Par</th></tr></thead>
    <tbody>
    @forelse($movements as $m)
        <tr>
            <td class="whitespace-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
            @if($showProduct ?? true)<td><a href="{{ route('products.show', $m->product_id) }}" class="hover:underline">{{ $m->product?->title }}</a></td>@endif
            <td><span class="badge {{ $m->quantity > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $m->typeLabel() }}</span></td>
            <td class="text-right font-semibold {{ $m->quantity > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
            <td class="text-right">{{ $m->stock_after }}</td>
            <td class="text-slate-600">
                @if($m->sale_id)<a href="{{ route('sales.show', $m->sale_id) }}" class="hover:underline">{{ $m->reason }}</a>@else{{ $m->reason }}@endif
                @if($m->supplier)<span class="text-xs text-slate-400">· {{ $m->supplier->name }}</span>@endif
            </td>
            <td>{{ $m->user?->name ?? '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-slate-500 py-6">Aucun mouvement.</td></tr>
    @endforelse
    </tbody>
</table>
