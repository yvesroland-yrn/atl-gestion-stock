@extends('layouts.app')
@section('title', 'Rapports')
@section('actions')<a href="{{ route('reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="btn-light">⬇️ Export CSV</a>@endsection
@section('content')
<form class="card p-4 mb-6 flex flex-wrap items-end gap-3">
    <div><label class="label">Du</label><input class="input" type="date" name="from" value="{{ $from->toDateString() }}"></div>
    <div><label class="label">Au</label><input class="input" type="date" name="to" value="{{ $to->toDateString() }}"></div>
    <button class="btn-dark">Afficher</button>
</form>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-stat label="Chiffre d'affaires" :value="fcfa($summary['revenue'])" />
    <x-stat label="Nombre de ventes" :value="$summary['count']" />
    <x-stat label="Panier moyen" :value="fcfa($summary['average'])" />
    <x-stat label="Remises accordées" :value="fcfa($summary['discount'])" />
</div>
<div class="grid lg:grid-cols-3 gap-6 mt-6">
    <div class="card overflow-x-auto lg:col-span-2">
        <h2 class="font-semibold p-5 pb-3">Ventes par article (top 20)</h2>
        <table class="tbl">
            <thead><tr><th>Article</th><th class="text-right">Qté</th><th class="text-right">CA</th>@if(auth()->user()->isAdmin())<th class="text-right">Marge</th>@endif</tr></thead>
            <tbody>
            @forelse($byProduct as $r)
                <tr><td>{{ $r->title }}</td><td class="text-right">{{ $r->qty }}</td><td class="text-right">{{ fcfa($r->revenue) }}</td>@if(auth()->user()->isAdmin())<td class="text-right">{{ fcfa($r->revenue - $r->cost) }}</td>@endif</tr>
            @empty
                <tr><td colspan="4" class="text-slate-500">Aucune vente sur la période.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="space-y-6">
        <div class="card overflow-hidden">
            <h2 class="font-semibold p-5 pb-3">Par caissier</h2>
            <table class="tbl"><tbody>
            @foreach($byCashier as $r)<tr><td>{{ $r->name }} <span class="text-xs text-slate-500">({{ $r->count }})</span></td><td class="text-right">{{ fcfa($r->revenue) }}</td></tr>@endforeach
            </tbody></table>
        </div>
        <div class="card overflow-hidden">
            <h2 class="font-semibold p-5 pb-3">Par mode de paiement</h2>
            <table class="tbl"><tbody>
            @foreach($byPayment as $r)<tr><td>{{ \App\Models\Sale::PAYMENT_METHODS[$r->payment_method] ?? $r->payment_method }}</td><td class="text-right">{{ fcfa($r->revenue) }}</td></tr>@endforeach
            </tbody></table>
        </div>
        <div class="card p-5 text-sm space-y-1">
            <h2 class="font-semibold mb-2">Valeur du stock actuel</h2>
            <p class="flex justify-between"><span>Au prix de vente</span><strong>{{ fcfa($stockValue['sale']) }}</strong></p>
            @if(auth()->user()->isAdmin())<p class="flex justify-between"><span>Au prix d'achat</span><strong>{{ fcfa($stockValue['purchase']) }}</strong></p>@endif
        </div>
    </div>
</div>
@endsection
