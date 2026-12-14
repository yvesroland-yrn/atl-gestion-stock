@extends('layouts.app')
@section('title', 'Articles')
@section('subtitle', $products->total().' article(s) au catalogue')
@section('actions')
    @if(auth()->user()->hasRole('admin', 'gestionnaire'))<a href="{{ route('products.create') }}" class="btn-primary">@include('partials.plus')Nouvel article</a>@endif
@endsection
@section('content')
@php($manager = auth()->user()->hasRole('admin', 'gestionnaire'))
<form class="card p-3 sm:p-4 mb-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3">
    <input class="input sm:col-span-2" name="q" value="{{ request('q') }}" placeholder="Désignation, marque, modèle, référence ou code-barres" aria-label="Rechercher">
    <select class="input" name="category" aria-label="Catégorie">
        <option value="">Toutes les catégories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <select class="input" name="brand" aria-label="Marque">
        <option value="">Toutes les marques</option>
        @foreach($brands as $b)<option @selected(request('brand') === $b)>{{ $b }}</option>@endforeach
    </select>
    <select class="input" name="stock" aria-label="État du stock">
        <option value="">Tout le stock</option>
        <option value="alerte" @selected(request('stock') === 'alerte')>En alerte</option>
        <option value="rupture" @selected(request('stock') === 'rupture')>En rupture</option>
    </select>
    <button class="btn-dark">Filtrer</button>
</form>
<div class="sm:hidden space-y-2">
    @forelse($products as $p)
        <div class="card p-3">
            <a href="{{ route('products.show', $p) }}" class="flex items-center gap-3">
                <x-thumb :product="$p" size="w-14 h-14" />
                <div class="min-w-0 flex-1">
                    <p class="font-medium text-slate-900 leading-snug">{{ $p->title }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $p->subtitle() }} · <span class="font-mono">{{ $p->reference }}</span></p>
                    <div class="flex items-center justify-between mt-1"><span class="text-sm font-semibold text-brand-800">{{ fcfa($p->sale_price) }}</span><span class="text-xs text-slate-600">Stock <b>{{ $p->quantity }}</b></span></div>
                </div>
            </a>
            <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-100">
                @include('partials.stock-badge', ['product' => $p])
                <x-admin.actions :edit="$manager ? route('products.edit', $p) : null" :delete="$manager ? route('products.destroy', $p) : null" :name="$p->title" warning="Un article déjà vendu ne peut pas être supprimé." />
            </div>
        </div>
    @empty
        <p class="card p-6 text-center text-slate-500">Aucun article trouvé.</p>
    @endforelse
</div>
<div class="card overflow-x-auto hidden sm:block">
    <table class="tbl">
        <thead><tr><th>Article</th><th>Référence</th><th>Catégorie</th><th class="text-right">Prix de vente</th><th class="text-right">Stock</th><th>État</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td class="min-w-64">
                    <div class="flex items-center gap-3">
                        <x-thumb :product="$p" />
                        <div class="min-w-0">
                            <a href="{{ route('products.show', $p) }}" class="font-medium text-slate-900 hover:text-brand-700">{{ $p->title }}</a>
                            <div class="text-xs text-slate-500">{{ $p->subtitle() ?: '—' }}</div>
                        </div>
                    </div>
                </td>
                <td class="font-mono text-xs text-slate-600 whitespace-nowrap">{{ $p->reference }}</td>
                <td class="whitespace-nowrap">{{ $p->category?->name ?? '—' }}</td>
                <td class="text-right">{{ fcfa($p->sale_price) }}</td>
                <td class="text-right font-semibold">{{ $p->quantity }}</td>
                <td>@include('partials.stock-badge', ['product' => $p])</td>
                <td>
                    <x-admin.actions :show="route('products.show', $p)"
                        :edit="$manager ? route('products.edit', $p) : null"
                        :delete="$manager ? route('products.destroy', $p) : null"
                        :name="$p->title" warning="Un article déjà vendu ne peut pas être supprimé." />
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-slate-500 py-10">Aucun article trouvé.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
