@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('actions')<a href="{{ route('sales.create') }}" class="btn-primary">+ Nouvelle vente</a>@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-stat label="Ventes du jour" :value="fcfa($stats['today_revenue'])" :hint="$stats['today_count'].' vente(s)'" />
    <x-stat label="Chiffre du mois" :value="fcfa($stats['month_revenue'])" :hint="now()->translatedFormat('F Y')" />
    <x-stat label="Valeur du stock" :value="fcfa($stats['stock_value'])" :hint="$stats['stock_units'].' exemplaires · '.$stats['products'].' articles'" />
    <x-stat label="Articles en alerte" :value="$stats['low_stock']" hint="quantité ≤ seuil" :tone="$stats['low_stock'] ? 'red' : 'slate'" />
</div>

<div class="grid lg:grid-cols-3 gap-6 mt-6">
    <div class="card p-5 lg:col-span-2">
        <h2 class="font-semibold mb-4">Ventes des 7 derniers jours</h2>
        @php($max = max(1, $last7->max('total')))
        <div class="flex items-end gap-3 h-48">
            @foreach($last7 as $d)
                <div class="flex-1 flex flex-col items-center gap-1">
                    <span class="text-[10px] text-slate-500">{{ $d['total'] ? number_format($d['total'] / 1000, 0, ',', ' ').'k' : '' }}</span>
                    <div class="w-full rounded-t bg-amber-400" style="height: {{ max(2, round($d['total'] / $max * 150)) }}px"></div>
                    <span class="text-xs text-slate-500">{{ $d['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card p-5">
        <div class="flex justify-between items-center mb-3">
            <h2 class="font-semibold">Stock bas</h2>
            <a href="{{ route('alerts.index') }}" class="text-sm text-amber-600 hover:underline">Tout voir</a>
        </div>
        <ul class="divide-y">
            @forelse($lowStock as $p)
                <li class="py-2 flex justify-between gap-2 text-sm">
                    <a href="{{ route('products.show', $p) }}" class="truncate hover:underline">{{ $p->title }}</a>
                    <span class="font-semibold {{ $p->quantity === 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $p->quantity }} / {{ $p->alert_threshold }}</span>
                </li>
            @empty
                <li class="py-2 text-sm text-slate-500">Aucun article en alerte 🎉</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mt-6">
    <div class="card overflow-hidden">
        <h2 class="font-semibold p-5 pb-3">Dernières ventes</h2>
        <table class="tbl">
            <thead><tr><th>N°</th><th>Caissier</th><th>Heure</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($latestSales as $s)
                <tr class="{{ $s->isCancelled() ? 'opacity-50 line-through' : '' }}">
                    <td><a class="text-amber-700 hover:underline" href="{{ route('sales.show', $s) }}">{{ $s->number }}</a></td>
                    <td>{{ $s->user->name }}</td>
                    <td>{{ $s->created_at->format('d/m H:i') }}</td>
                    <td class="text-right font-medium">{{ fcfa($s->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-slate-500">Aucune vente.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card overflow-hidden">
        <h2 class="font-semibold p-5 pb-3">Meilleures ventes</h2>
        <table class="tbl">
            <thead><tr><th>Article</th><th class="text-right">Qté</th><th class="text-right">CA</th></tr></thead>
            <tbody>
            @forelse($topProducts as $t)
                <tr><td>{{ $t->title }}</td><td class="text-right">{{ $t->qty }}</td><td class="text-right">{{ fcfa($t->revenue) }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-slate-500">Pas encore de données.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
