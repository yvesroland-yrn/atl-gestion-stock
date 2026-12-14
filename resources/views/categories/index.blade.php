@extends('layouts.app')
@section('title', 'Catégories')
@section('subtitle', 'Les mêmes familles que sur le site ATL Electronics')
@section('actions')<a href="{{ route('categories.create') }}" class="btn-primary">@include('partials.plus')Nouvelle catégorie</a>@endsection
@section('content')
<div class="card overflow-x-auto max-w-4xl">
    <table class="tbl">
        <thead><tr><th>Catégorie</th><th>Description</th><th class="text-right">Articles</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        @forelse($categories as $c)
            <tr>
                <td class="whitespace-nowrap"><div class="flex items-center gap-3"><span class="w-9 h-9 grid place-items-center rounded-lg bg-brand-50 text-brand-700"><x-cat-icon :slug="$c->slug" class="w-5 h-5" /></span><span class="font-medium">{{ $c->name }}</span></div></td>
                <td class="text-slate-600 min-w-48">{{ $c->description }}</td>
                <td class="text-right">{{ $c->products_count }}</td>
                <td><x-admin.actions :show="route('products.index', ['category' => $c->id])" :edit="route('categories.edit', $c)" :delete="route('categories.destroy', $c)" :name="$c->name" :warning="$c->products_count ? 'Cette catégorie contient des articles : la suppression sera refusée.' : null" /></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-slate-500 text-center py-8">Aucune catégorie.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
