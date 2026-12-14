@extends('layouts.app')
@section('title', 'Alertes de stock')
@section('content')
<p class="text-sm text-slate-600 mb-4">Articles dont la quantité est inférieure ou égale au seuil d'alerte. Pensez à recommander auprès du fournisseur.</p>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Article</th><th>Fournisseur</th><th class="text-right">Stock</th><th class="text-right">Seuil</th><th class="text-right">À commander*</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr class="{{ $p->quantity === 0 ? 'bg-red-50' : '' }}">
                <td><a href="{{ route('products.show', $p) }}" class="font-medium hover:underline">{{ $p->title }}</a><div class="text-xs text-slate-500">{{ $p->reference }}</div></td>
                <td>{{ $p->supplier?->name ?? '—' }}@if($p->supplier?->phone)<div class="text-xs text-slate-500">{{ $p->supplier->phone }}</div>@endif</td>
                <td class="text-right font-bold {{ $p->quantity === 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $p->quantity }}</td>
                <td class="text-right">{{ $p->alert_threshold }}</td>
                <td class="text-right">{{ max(0, $p->alert_threshold * 2 - $p->quantity) }}</td>
                <td class="text-right">@if(auth()->user()->hasRole('admin', 'gestionnaire'))<a href="{{ route('movements.entry', ['product' => $p->id]) }}" class="btn-light py-1!">📥 Réapprovisionner</a>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-slate-500 py-8">Aucun article en alerte 🎉</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<p class="text-xs text-slate-500 mt-2">* Suggestion : quantité pour remonter à deux fois le seuil.</p>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
