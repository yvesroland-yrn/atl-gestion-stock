@extends('layouts.app')
@section('title', 'Inventaire')
@section('subtitle', 'Saisissez les quantités comptées : chaque écart crée un ajustement tracé')
@section('content')
<form class="card p-3 sm:p-4 mb-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <input class="input sm:col-span-2" name="q" value="{{ request('q') }}" placeholder="Rechercher un article…" aria-label="Rechercher">
    <select class="input" name="category" aria-label="Catégorie"><option value="">Toutes les catégories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="btn-dark">Filtrer</button>
</form>
<form method="POST" action="{{ route('inventory.store') }}">
    @csrf
    <div class="card overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Article</th><th>Emplacement</th><th class="text-right">Théorique</th><th class="w-36">Compté</th></tr></thead>
            <tbody>
            @foreach($products as $p)
                <tr x-data="{ v: '' }">
                    <td class="min-w-52"><span class="font-medium">{{ $p->title }}</span><div class="text-xs text-slate-500">{{ $p->reference }}</div></td>
                    <td class="whitespace-nowrap">{{ $p->location ?? '—' }}</td>
                    <td class="text-right">{{ $p->quantity }}</td>
                    <td><input class="input w-28" type="number" min="0" name="counts[{{ $p->id }}]" x-model="v" aria-label="Quantité comptée" :class="v !== '' && v != {{ $p->quantity }} ? 'border-amber-500! bg-amber-50' : ''"></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex flex-col sm:flex-row gap-3 sm:justify-between sm:items-center"><div>{{ $products->links() }}</div><button class="btn-primary">Valider l'inventaire</button></div>
</form>
@endsection
