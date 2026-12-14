@extends('layouts.app')
@section('title', 'Catégories')
@section('actions')<a href="{{ route('categories.create') }}" class="btn-primary">+ Nouvelle catégorie</a>@endsection
@section('content')
<div class="card overflow-x-auto max-w-3xl">
    <table class="tbl">
        <thead><tr><th>Nom</th><th>Description</th><th class="text-right">Articles</th><th></th></tr></thead>
        <tbody>
        @forelse($categories as $c)
            <tr>
                <td class="font-medium">{{ $c->name }}</td>
                <td class="text-slate-600">{{ $c->description }}</td>
                <td class="text-right"><a class="hover:underline" href="{{ route('products.index', ['category' => $c->id]) }}">{{ $c->products_count }}</a></td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('categories.edit', $c) }}" class="text-amber-700 hover:underline">Modifier</a>
                    <form method="POST" action="{{ route('categories.destroy', $c) }}" class="inline" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline ml-2">Supprimer</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-slate-500">Aucune catégorie.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
