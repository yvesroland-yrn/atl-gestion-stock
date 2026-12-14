@extends('layouts.app')
@section('title', 'Inventaire')
@section('content')
<form class="card p-4 mb-4 grid sm:grid-cols-4 gap-3">
    <input class="input sm:col-span-2" name="q" value="{{ request('q') }}" placeholder="Rechercher…">
    <select class="input" name="category"><option value="">Toutes les catégories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="btn-dark">Filtrer</button>
</form>
<form method="POST" action="{{ route('inventory.store') }}" x-data>
    @csrf
    <p class="text-sm text-slate-600 mb-3">Saisissez la quantité comptée en rayon. Laissez vide les articles non comptés. Chaque écart crée un mouvement « Ajustement ».</p>
    <div class="card overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Article</th><th>Emplacement</th><th class="text-right">Stock théorique</th><th class="w-40">Compté</th></tr></thead>
            <tbody>
            @foreach($products as $p)
                <tr x-data="{ v: '' }">
                    <td>{{ $p->title }}<div class="text-xs text-slate-500">{{ $p->reference }}</div></td>
                    <td>{{ $p->location ?? '—' }}</td>
                    <td class="text-right">{{ $p->quantity }}</td>
                    <td><input class="input" type="number" min="0" name="counts[{{ $p->id }}]" x-model="v" :class="v !== '' && v != {{ $p->quantity }} ? 'border-amber-500! bg-amber-50' : ''"></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex justify-between items-center">{{ $products->links() }}<button class="btn-primary">Valider l'inventaire</button></div>
</form>
@endsection
