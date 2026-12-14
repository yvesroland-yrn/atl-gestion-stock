@extends('layouts.app')
@section('title', 'Ventes')
@section('subtitle', $sales->total().' vente(s)')
@section('actions')<a href="{{ route('sales.create') }}" class="btn-primary">@include('partials.plus')Nouvelle vente</a>@endsection
@section('content')
@php($manager = auth()->user()->hasRole('admin', 'gestionnaire'))
<form class="card p-3 sm:p-4 mb-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3">
    <input class="input sm:col-span-2" name="q" value="{{ request('q') }}" placeholder="N° de vente, client, téléphone ou n° de série" aria-label="Rechercher">
    <input class="input" type="date" name="from" value="{{ request('from') }}" aria-label="Du">
    <input class="input" type="date" name="to" value="{{ request('to') }}" aria-label="Au">
    <select class="input" name="status" aria-label="Statut"><option value="">Tous les statuts</option><option value="validee" @selected(request('status')==='validee')>Validées</option><option value="annulee" @selected(request('status')==='annulee')>Annulées</option></select>
    <button class="btn-dark">Filtrer</button>
</form>
<div class="sm:hidden space-y-2">
    @forelse($sales as $s)
        <a href="{{ route('sales.show', $s) }}" class="card p-3 block">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-xs font-semibold text-brand-700">{{ $s->number }}</span>
                @if($s->isCancelled())<span class="badge bg-red-50 text-red-700 ring-1 ring-red-200">Annulée</span>@else<span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">Validée</span>@endif
            </div>
            <div class="flex items-end justify-between gap-2 mt-1.5">
                <div class="min-w-0"><p class="font-medium truncate">{{ $s->customer_name ?? 'Client comptoir' }}</p><p class="text-xs text-slate-500">{{ $s->created_at->format('d/m/Y H:i') }} · {{ $s->paymentLabel() }} · {{ $s->items_count }} art.</p></div>
                <span class="font-semibold tabular-nums whitespace-nowrap">{{ fcfa($s->total) }}</span>
            </div>
        </a>
    @empty
        <p class="card p-6 text-center text-slate-500">Aucune vente.</p>
    @endforelse
</div>
<div class="card overflow-x-auto hidden sm:block">
    <table class="tbl">
        <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Caissier</th><th class="text-right">Articles</th><th>Paiement</th><th class="text-right">Total</th><th>Statut</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        @forelse($sales as $s)
            <tr>
                <td><a href="{{ route('sales.show', $s) }}" class="font-mono text-xs font-semibold text-brand-700 hover:underline whitespace-nowrap">{{ $s->number }}</a></td>
                <td class="whitespace-nowrap">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                <td class="whitespace-nowrap">{{ $s->customer_name ?? 'Client comptoir' }}@if($s->customer_phone)<div class="text-xs text-slate-500">{{ $s->customer_phone }}</div>@endif</td>
                <td class="whitespace-nowrap">{{ $s->user->name }}</td>
                <td class="text-right">{{ $s->items_count }}</td>
                <td class="whitespace-nowrap">{{ $s->paymentLabel() }}</td>
                <td class="text-right font-semibold">{{ fcfa($s->total) }}</td>
                <td>@if($s->isCancelled())<span class="badge bg-red-50 text-red-700 ring-1 ring-red-200">Annulée</span>@else<span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">Validée</span>@endif</td>
                <td>
                    <x-admin.actions :show="route('sales.show', $s)"
                        :delete="$manager && ! $s->isCancelled() ? route('sales.cancel', $s) : null" delete-label="Annuler" delete-method="POST"
                        :name="'la vente '.$s->number" warning="Les articles seront remis en stock." >
                        <a href="{{ route('sales.receipt', $s) }}" target="_blank" class="act-btn text-slate-600 hover:bg-slate-100" title="Ticket">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg><span>Ticket</span>
                        </a>
                    </x-admin.actions>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-slate-500 py-10">Aucune vente.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $sales->links() }}</div>
@endsection
