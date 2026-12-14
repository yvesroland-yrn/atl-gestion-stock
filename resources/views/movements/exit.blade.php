@extends('layouts.app')
@section('title', 'Sortie de stock')
@section('content')
<form method="POST" action="{{ route('movements.exit.store') }}" class="card p-6 max-w-2xl space-y-4">
    @csrf
    <p class="text-sm text-slate-600">Sortie hors vente (perte, casse, don, retour fournisseur). Pour une vente, utilisez « Nouvelle vente ».</p>
    <div>
        <label class="label">Article *</label>
        <select class="input" name="product_id" required>
            <option value="">— Choisir un article —</option>
            @foreach($products as $p)<option value="{{ $p->id }}" @selected(old('product_id', $selected) == $p->id)>{{ $p->title }} ({{ $p->reference }}) — stock {{ $p->quantity }}</option>@endforeach
        </select>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="label">Quantité *</label><input class="input" type="number" min="1" name="quantity" value="{{ old('quantity') }}" required></div>
        <div>
            <label class="label">Motif *</label>
            <select class="input" name="reason" required>
                @foreach($reasons as $r)<option @selected(old('reason') === $r)>{{ $r }}</option>@endforeach
            </select>
        </div>
    </div>
    <div><label class="label">Précision</label><input class="input" name="note" value="{{ old('note') }}"></div>
    <button class="btn-dark">Enregistrer la sortie</button>
</form>
@endsection
