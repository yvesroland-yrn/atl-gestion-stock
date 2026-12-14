@extends('layouts.app')
@section('title', 'Ventes')
@section('actions')<a href="{{ route('sales.create') }}" class="btn-primary">+ Nouvelle vente</a>@endsection
@section('content')
<form class="card p-4 mb-4 grid sm:grid-cols-5 gap-3">
    <input class="input sm:col-span-2" name="q" value="{{ request('q') }}" placeholder="N° de vente ou client">
    <input class="input" type="date" name="from" value="{{ request('from') }}">
    <input class="input" type="date" name="to" value="{{ request('to') }}">
    <div class="flex gap-2">
        <select class="input" name="status"><option value="">Tous</option><option value="validee" @selected(request('status')==='validee')>Validées</option><option value="annulee" @selected(request('status')==='annulee')>Annulées</option></select>
        <button class="btn-dark">OK</button>
    </div>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>N°</th><th>Date</th><th>Caissier</th><th>Client</th><th class="text-right">Articles</th><th>Paiement</th><th class="text-right">Total</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($sales as $s)
            <tr class="hover:bg-slate-50">
                <td><a href="{{ route('sales.show', $s) }}" class="font-mono text-amber-700 hover:underline">{{ $s->number }}</a></td>
                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $s->user->name }}</td>
                <td>{{ $s->customer_name ?? '—' }}</td>
                <td class="text-right">{{ $s->items_count }}</td>
                <td>{{ $s->paymentLabel() }}</td>
                <td class="text-right font-semibold">{{ fcfa($s->total) }}</td>
                <td>@if($s->isCancelled())<span class="badge bg-red-100 text-red-700">Annulée</span>@else<span class="badge bg-emerald-100 text-emerald-700">Validée</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-slate-500 py-8">Aucune vente.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $sales->links() }}</div>
@endsection
