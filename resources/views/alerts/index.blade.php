@extends('layouts.app')
@section('title', 'Alertes de stock')
@section('subtitle', 'Articles dont la quantité est inférieure ou égale au seuil d\'alerte')
@section('content')
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Article</th><th>Fournisseur</th><th class="text-right">Stock</th><th class="text-right">Seuil</th><th class="text-right">À commander*</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td class="min-w-60"><div class="flex items-center gap-3"><x-thumb :product="$p" size="w-10 h-10" /><div class="min-w-0"><a href="{{ route('products.show', $p) }}" class="font-medium hover:text-brand-700">{{ $p->title }}</a><div class="text-xs text-slate-500">{{ $p->reference }}</div></div></div></td>
                <td class="whitespace-nowrap">{{ $p->supplier?->name ?? '—' }}@if($p->supplier?->phone)<div class="text-xs text-slate-500">{{ $p->supplier->phone }}</div>@endif</td>
                <td class="text-right font-bold {{ $p->quantity === 0 ? 'text-red-600' : 'text-amber-700' }}">{{ $p->quantity }}</td>
                <td class="text-right">{{ $p->alert_threshold }}</td>
                <td class="text-right font-medium">{{ max(1, $p->alert_threshold * 2 - $p->quantity) }}</td>
                <td><x-admin.actions :show="route('products.show', $p)">@if(auth()->user()->hasRole('admin', 'gestionnaire'))<a href="{{ route('movements.entry', ['product' => $p->id]) }}" class="act-btn text-brand-700 hover:bg-brand-50">Réapprovisionner</a>@endif</x-admin.actions></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-slate-500 py-10">Aucun article en alerte.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<p class="text-xs text-slate-500 mt-2">* Suggestion : quantité pour remonter à deux fois le seuil.</p>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
