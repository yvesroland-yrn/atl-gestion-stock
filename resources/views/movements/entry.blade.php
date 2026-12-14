@extends('layouts.app')
@section('title', 'Entrée de stock')
@section('subtitle', 'Réception d\'un arrivage ou d\'une livraison fournisseur')
@section('content')
<form method="POST" action="{{ route('movements.entry.store') }}" class="panel max-w-2xl space-y-4">
    @csrf
    <div>
        <label class="label" for="product_id">Article *</label>
        <select class="input" id="product_id" name="product_id" required>
            <option value="">— Choisir un article —</option>
            @foreach($products as $p)<option value="{{ $p->id }}" @selected(old('product_id', $selected) == $p->id)>{{ $p->title }} ({{ $p->reference }}) — stock {{ $p->quantity }}</option>@endforeach
        </select>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="label" for="quantity">Quantité reçue *</label><input class="input" id="quantity" type="number" min="1" name="quantity" value="{{ old('quantity') }}" required></div>
        <div><label class="label" for="unit_price">Prix d'achat unitaire (FCFA)</label><input class="input" id="unit_price" type="number" min="0" name="unit_price" value="{{ old('unit_price') }}"></div>
    </div>
    <div>
        <label class="label" for="supplier_id">Fournisseur</label>
        <select class="input" id="supplier_id" name="supplier_id"><option value="">—</option>
            @foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id') == $s->id)>{{ $s->name }}</option>@endforeach
        </select>
    </div>
    <div><label class="label" for="reason">N° de bon de livraison / conteneur</label><input class="input" id="reason" name="reason" value="{{ old('reason') }}" placeholder="ex. BL-2026-118 ou conteneur MSCU1234567"></div>
    <div class="flex gap-2"><button class="btn-primary">Enregistrer l'entrée</button><a href="{{ route('movements.index') }}" class="btn-light">Annuler</a></div>
</form>
@endsection
