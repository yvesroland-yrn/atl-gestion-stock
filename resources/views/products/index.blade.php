@extends('layouts.app')
@section('title', 'Articles')
@section('actions')
    @if(auth()->user()->hasRole('admin', 'gestionnaire'))<a href="{{ route('products.create') }}" class="btn-primary">+ Nouvel article</a>@endif
@endsection
@section('content')
<form class="card p-4 mb-4 grid sm:grid-cols-4 gap-3">
    <input class="input sm:col-span-2" name="q" value="{{ request('q') }}" placeholder="Titre, auteur, ISBN ou référence…">
    <select class="input" name="category">
        <option value="">Toutes les catégories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <div class="flex gap-2">
        <select class="input" name="stock">
            <option value="">Tout le stock</option>
            <option value="alerte" @selected(request('stock') === 'alerte')>En alerte</option>
            <option value="rupture" @selected(request('stock') === 'rupture')>En rupture</option>
        </select>
        <button class="btn-dark">Filtrer</button>
    </div>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Référence</th><th>Titre</th><th>Catégorie</th><th class="text-right">Prix de vente</th><th class="text-right">Stock</th><th>État</th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr class="hover:bg-slate-50">
                <td class="font-mono text-xs">{{ $p->reference }}</td>
                <td><a href="{{ route('products.show', $p) }}" class="font-medium hover:underline">{{ $p->title }}</a><div class="text-xs text-slate-500">{{ $p->author }}</div></td>
                <td>{{ $p->category?->name ?? '—' }}</td>
                <td class="text-right">{{ fcfa($p->sale_price) }}</td>
                <td class="text-right font-semibold">{{ $p->quantity }}</td>
                <td>@include('partials.stock-badge', ['product' => $p])</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-slate-500 py-8">Aucun article trouvé.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
