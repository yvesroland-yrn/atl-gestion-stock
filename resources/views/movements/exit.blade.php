@extends('layouts.app')
@section('title', 'Sortie de stock')
@section('subtitle', 'Sortie hors vente : casse, retour fournisseur, échange SAV…')
@section('content')
<form method="POST" action="{{ route('movements.exit.store') }}" class="panel max-w-2xl space-y-4">
    @csrf
    <p class="text-sm text-slate-600 bg-slate-50 rounded-lg px-3 py-2">Pour une vente, utilisez la <a href="{{ route('sales.create') }}" class="font-medium text-brand-700 hover:underline">caisse</a>.</p>
    <div>
        <label class="label" for="product_id">Article *</label>
        <select class="input" id="product_id" name="product_id" required>
            <option value="">— Choisir un article —</option>
            @foreach($products as $p)<option value="{{ $p->id }}" @selected(old('product_id', $selected) == $p->id)>{{ $p->title }} ({{ $p->reference }}) — stock {{ $p->quantity }}</option>@endforeach
        </select>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="label" for="quantity">Quantité *</label><input class="input" id="quantity" type="number" min="1" name="quantity" value="{{ old('quantity') }}" required></div>
        <div>
            <label class="label" for="reason">Motif *</label>
            <select class="input" id="reason" name="reason" required>
                @foreach($reasons as $r)<option @selected(old('reason') === $r)>{{ $r }}</option>@endforeach
            </select>
        </div>
    </div>
    <div><label class="label" for="note">Précision</label><input class="input" id="note" name="note" value="{{ old('note') }}" placeholder="ex. N° de série, n° de ticket SAV…"></div>
    <div class="flex gap-2"><button class="btn-dark">Enregistrer la sortie</button><a href="{{ route('movements.index') }}" class="btn-light">Annuler</a></div>
</form>
@endsection
