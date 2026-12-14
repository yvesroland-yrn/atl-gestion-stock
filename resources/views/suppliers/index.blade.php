@extends('layouts.app')
@section('title', 'Fournisseurs')
@section('actions')<a href="{{ route('suppliers.create') }}" class="btn-primary">+ Nouveau fournisseur</a>@endsection
@section('content')
<form class="card p-4 mb-4 flex gap-3 max-w-xl"><input class="input" name="q" value="{{ request('q') }}" placeholder="Rechercher un fournisseur"><button class="btn-dark">OK</button></form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Nom</th><th>Contact</th><th>Téléphone</th><th>E-mail</th><th class="text-right">Articles</th><th></th></tr></thead>
        <tbody>
        @forelse($suppliers as $s)
            <tr>
                <td><a href="{{ route('suppliers.show', $s) }}" class="font-medium hover:underline">{{ $s->name }}</a></td>
                <td>{{ $s->contact_name ?? '—' }}</td><td>{{ $s->phone ?? '—' }}</td><td>{{ $s->email ?? '—' }}</td>
                <td class="text-right">{{ $s->products_count }}</td>
                <td class="text-right"><a href="{{ route('suppliers.edit', $s) }}" class="text-amber-700 hover:underline">Modifier</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-slate-500">Aucun fournisseur.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $suppliers->links() }}</div>
@endsection
