@extends('layouts.app')
@section('title', 'Entrée de stock')
@section('content')
<form method="POST" action="{{ route('movements.entry.store') }}" class="card p-6 max-w-2xl space-y-4">
    @csrf
    <p class="text-sm text-slate-600">Enregistrez une livraison fournisseur : la quantité est ajoutée au stock et tracée dans l'historique.</p>
    <div>
        <label class="label">Article *</label>
        <select class="input" name="product_id" required>
            <option value="">— Choisir un article —</option>
            @foreach($products as $p)<option value="{{ $p->id }}" @selected(old('product_id', $selected) == $p->id)>{{ $p->title }} ({{ $p->reference }}) — stock {{ $p->quantity }}</option>@endforeach
        </select>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="label">Quantité reçue *</label><input class="input" type="number" min="1" name="quantity" value="{{ old('quantity') }}" required></div>
        <div><label class="label">Prix d'achat unitaire (FCFA)</label><input class="input" type="number" min="0" name="unit_price" value="{{ old('unit_price') }}"></div>
    </div>
    <div>
        <label class="label">Fournisseur</label>
        <select class="input" name="supplier_id"><option value="">—</option>
            @foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id') == $s->id)>{{ $s->name }}</option>@endforeach
        </select>
    </div>
    <div><label class="label">Motif / n° de bon de livraison</label><input class="input" name="reason" value="{{ old('reason') }}" placeholder="Livraison fournisseur"></div>
    <button class="btn-primary">Enregistrer l'entrée</button>
</form>
@endsection
