@extends('layouts.app')
@section('title', $supplier->name)
@section('subtitle', $supplier->country ?? 'Fournisseur')
@section('actions')
    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn-primary">Modifier</a>
    <button type="button" class="btn-light text-red-600!" @click="$dispatch('confirm-action', { url: @js(route('suppliers.destroy', $supplier)), name: @js($supplier->name), warning: null, label: 'Supprimer', method: 'DELETE' })">Supprimer</button>
@endsection
@section('content')
<section class="panel max-w-3xl grid sm:grid-cols-2 gap-4 text-sm">
    <div><p class="text-slate-500">Contact</p><p class="font-medium">{{ $supplier->contact_name ?? '—' }}</p></div>
    <div><p class="text-slate-500">Téléphone</p><p class="font-medium">@if($supplier->phone)<a class="hover:text-brand-700" href="tel:{{ preg_replace('/\s/', '', $supplier->phone) }}">{{ $supplier->phone }}</a> · <a href="{{ wa_link($supplier->phone) }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">WhatsApp</a>@else — @endif</p></div>
    <div><p class="text-slate-500">E-mail</p><p class="font-medium break-all">{{ $supplier->email ?? '—' }}</p></div>
    <div><p class="text-slate-500">Adresse</p><p class="font-medium">{{ $supplier->address ?? '—' }}</p></div>
</section>
<section class="card mt-4 sm:mt-6 overflow-hidden">
    <h2 class="section-title px-5 pt-5 pb-3">Historique des livraisons</h2>
    <div class="overflow-x-auto">@include('movements.table')</div>
</section>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
