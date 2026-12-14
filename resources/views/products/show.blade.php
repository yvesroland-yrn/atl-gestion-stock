@extends('layouts.app')
@section('title', $product->title)
@section('actions')
    @if(auth()->user()->hasRole('admin', 'gestionnaire'))
        <a href="{{ route('movements.entry', ['product' => $product->id]) }}" class="btn-light">📥 Entrée</a>
        <a href="{{ route('movements.exit', ['product' => $product->id]) }}" class="btn-light">📤 Sortie</a>
        <a href="{{ route('products.edit', $product) }}" class="btn-dark">Modifier</a>
    @endif
@endsection
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-6 lg:col-span-2">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-mono text-slate-500">{{ $product->reference }} @if($product->isbn)· ISBN {{ $product->isbn }}@endif</p>
                <h2 class="text-2xl font-bold">{{ $product->title }}</h2>
                <p class="text-slate-600">{{ $product->author }} @if($product->publisher)· {{ $product->publisher }}@endif</p>
            </div>
            @include('partials.stock-badge')
        </div>
        @if($product->description)<p class="mt-4 text-sm text-slate-700">{{ $product->description }}</p>@endif
        <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6 text-sm">
            <div><dt class="text-slate-500">Catégorie</dt><dd class="font-medium">{{ $product->category?->name ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Fournisseur</dt><dd class="font-medium">{{ $product->supplier?->name ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Emplacement</dt><dd class="font-medium">{{ $product->location ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Prix de vente</dt><dd class="font-medium">{{ fcfa($product->sale_price) }}</dd></div>
            @if(auth()->user()->isAdmin())
                <div><dt class="text-slate-500">Prix d'achat</dt><dd class="font-medium">{{ fcfa($product->purchase_price) }}</dd></div>
                <div><dt class="text-slate-500">Marge unitaire</dt><dd class="font-medium">{{ fcfa($product->sale_price - $product->purchase_price) }}</dd></div>
            @endif
        </dl>
    </div>
    <div class="card p-6 text-center">
        <p class="text-sm text-slate-500">Quantité en stock</p>
        <p class="text-5xl font-black my-2 {{ $product->isLow() ? 'text-red-600' : 'text-slate-900' }}">{{ $product->quantity }}</p>
        <p class="text-sm text-slate-500">Seuil d'alerte : {{ $product->alert_threshold }}</p>
        @if(auth()->user()->hasRole('admin', 'gestionnaire'))
            <form method="POST" action="{{ route('products.destroy', $product) }}" class="mt-6" onsubmit="return confirm('Supprimer cet article ?')">
                @csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Supprimer l'article</button>
            </form>
        @endif
    </div>
</div>
<div class="card mt-6 overflow-x-auto">
    <h2 class="font-semibold p-5 pb-3">Historique des mouvements</h2>
    @include('movements.table', ['movements' => $movements, 'showProduct' => false])
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
