@extends('layouts.app')
@section('title', $product->exists ? 'Modifier l\'article' : 'Nouvel article')
@section('content')
<form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="card p-6 max-w-4xl space-y-6">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <div class="grid md:grid-cols-3 gap-4">
        <div><label class="label">Référence *</label><input class="input" name="reference" value="{{ old('reference', $product->reference) }}" required></div>
        <div><label class="label">ISBN</label><input class="input" name="isbn" value="{{ old('isbn', $product->isbn) }}"></div>
        <div><label class="label">Emplacement (rayon)</label><input class="input" name="location" value="{{ old('location', $product->location) }}" placeholder="ex. A3"></div>
        <div class="md:col-span-3"><label class="label">Titre *</label><input class="input" name="title" value="{{ old('title', $product->title) }}" required></div>
        <div><label class="label">Auteur</label><input class="input" name="author" value="{{ old('author', $product->author) }}"></div>
        <div><label class="label">Éditeur</label><input class="input" name="publisher" value="{{ old('publisher', $product->publisher) }}"></div>
        <div>
            <label class="label">Catégorie</label>
            <select class="input" name="category_id"><option value="">—</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="label">Fournisseur</label>
            <select class="input" name="supplier_id"><option value="">—</option>
                @foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id) == $s->id)>{{ $s->name }}</option>@endforeach
            </select>
        </div>
        @if(auth()->user()->isAdmin())
            <div><label class="label">Prix d'achat (FCFA) *</label><input class="input" type="number" min="0" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" required></div>
        @endif
        <div><label class="label">Prix de vente (FCFA) *</label><input class="input" type="number" min="0" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" required></div>
        <div><label class="label">Seuil d'alerte *</label><input class="input" type="number" min="0" name="alert_threshold" value="{{ old('alert_threshold', $product->alert_threshold) }}" required></div>
        @unless($product->exists)
            <div><label class="label">Stock initial</label><input class="input" type="number" min="0" name="initial_quantity" value="{{ old('initial_quantity', 0) }}"><p class="text-xs text-slate-500 mt-1">Enregistré comme une entrée de stock.</p></div>
        @endunless
        <div class="md:col-span-3"><label class="label">Description</label><textarea class="input" rows="3" name="description">{{ old('description', $product->description) }}</textarea></div>
    </div>
    @if($product->exists)<p class="text-xs text-slate-500">La quantité en stock ({{ $product->quantity }}) se modifie uniquement par une entrée, une sortie ou un inventaire.</p>@endif
    <div class="flex gap-2">
        <button class="btn-primary">Enregistrer</button>
        <a href="{{ $product->exists ? route('products.show', $product) : route('products.index') }}" class="btn-light">Annuler</a>
    </div>
</form>
@endsection
