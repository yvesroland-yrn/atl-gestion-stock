@extends('layouts.app')
@section('title', $product->title)
@section('subtitle', $product->reference.($product->subtitle() ? ' · '.$product->subtitle() : ''))
@section('actions')
    @if(auth()->user()->hasRole('admin', 'gestionnaire'))
        <a href="{{ route('movements.entry', ['product' => $product->id]) }}" class="btn-light">Entrée</a>
        <a href="{{ route('movements.exit', ['product' => $product->id]) }}" class="btn-light">Sortie</a>
        <a href="{{ route('products.edit', $product) }}" class="btn-primary">Modifier</a>
    @endif
@endsection
@section('content')
@php($admin = auth()->user()->isAdmin())
<div class="grid lg:grid-cols-3 gap-4 sm:gap-6">
    <section class="panel lg:col-span-2">
        <div class="flex flex-col sm:flex-row gap-5">
            <x-thumb :product="$product" size="w-full sm:w-44 aspect-[4/3] sm:aspect-square" />
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    @include('partials.stock-badge')
                    @if($product->category)<span class="badge bg-brand-50 text-brand-800">{{ $product->category->name }}</span>@endif
                    @if($product->track_serial)<span class="badge bg-slate-100 text-slate-700">N° de série suivi</span>@endif
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight mt-2">{{ $product->title }}</h2>
                <p class="text-slate-600">{{ $product->subtitle() }}</p>
                @if($product->description)<p class="mt-3 text-sm text-slate-700">{{ $product->description }}</p>@endif
            </div>
        </div>
        <dl class="grid grid-cols-2 sm:grid-cols-3 gap-x-4 gap-y-4 mt-6 pt-5 border-t border-slate-100 text-sm">
            <div><dt class="text-slate-500">Prix de vente</dt><dd class="font-semibold text-slate-900">{{ fcfa($product->sale_price) }}</dd></div>
            @if($admin)
                <div><dt class="text-slate-500">Prix d'achat</dt><dd class="font-medium">{{ fcfa($product->purchase_price) }}</dd></div>
                <div><dt class="text-slate-500">Marge unitaire</dt><dd class="font-medium">{{ fcfa($product->sale_price - $product->purchase_price) }}</dd></div>
            @endif
            <div><dt class="text-slate-500">Garantie</dt><dd class="font-medium">{{ $product->warrantyLabel() }}</dd></div>
            <div><dt class="text-slate-500">Fournisseur</dt><dd class="font-medium">@if($product->supplier)<a href="{{ route('suppliers.show', $product->supplier) }}" class="hover:text-brand-700">{{ $product->supplier->name }}</a>@else — @endif</dd></div>
            <div><dt class="text-slate-500">Emplacement</dt><dd class="font-medium">{{ $product->location ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Code-barres</dt><dd class="font-mono text-xs">{{ $product->barcode ?? '—' }}</dd></div>
        </dl>
        @if($specs = $product->specList())
            <h3 class="font-semibold mt-6 mb-2">Caractéristiques</h3>
            <dl class="rounded-lg border border-slate-200 divide-y divide-slate-100 text-sm">
                @foreach($specs as [$k, $v])
                    <div class="grid grid-cols-5 gap-3 px-4 py-2"><dt class="col-span-2 text-slate-500">{{ $k }}</dt><dd class="col-span-3 font-medium">{{ $v }}</dd></div>
                @endforeach
            </dl>
        @endif
    </section>
    <div class="space-y-4">
        <section class="panel text-center">
            <p class="text-sm text-slate-500">Quantité en stock</p>
            <p class="text-5xl font-bold tracking-tight tabular-nums my-2 {{ $product->isLow() ? 'text-red-600' : 'text-slate-900' }}">{{ $product->quantity }}</p>
            <p class="text-sm text-slate-500">Seuil d'alerte : {{ $product->alert_threshold }}</p>
            <p class="text-sm text-slate-500 mt-1">Valeur : {{ fcfa($product->quantity * $product->sale_price) }}</p>
        </section>
        @if(auth()->user()->hasRole('admin', 'gestionnaire'))
            <section class="panel">
                <x-admin.actions class="justify-center!" :edit="route('products.edit', $product)" :delete="route('products.destroy', $product)" :name="$product->title" warning="Un article déjà vendu ne peut pas être supprimé." />
            </section>
        @endif
    </div>
</div>
<section class="card mt-4 sm:mt-6 overflow-hidden">
    <h2 class="section-title px-5 pt-5 pb-3">Historique des mouvements</h2>
    <div class="overflow-x-auto">@include('movements.table', ['movements' => $movements, 'showProduct' => false])</div>
</section>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
