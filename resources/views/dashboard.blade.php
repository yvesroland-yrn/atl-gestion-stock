@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('subtitle', 'Bonjour '.auth()->user()->name.' · '.now()->translatedFormat('l d F Y'))
@section('actions')<a href="{{ route('sales.create') }}" class="btn-primary"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>Nouvelle vente</a>@endsection
@section('content')
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
    <x-stat label="Ventes du jour" :value="fcfa($stats['today_revenue'])" :hint="$stats['today_count'].' vente(s)'" icon='<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>' />
    <x-stat label="Chiffre du mois" :value="fcfa($stats['month_revenue'])" :hint="ucfirst(now()->translatedFormat('F Y'))" icon='<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>' />
    <x-stat label="Valeur du stock" :value="fcfa($stats['stock_value'])" :hint="$stats['stock_units'].' unités · '.$stats['products'].' articles'" icon='<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>' />
    <x-stat label="Articles en alerte" :value="$stats['low_stock']" hint="quantité ≤ seuil d'alerte" :tone="$stats['low_stock'] ? 'red' : 'slate'" icon='<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/>' />
</div>

<div class="grid lg:grid-cols-3 gap-4 sm:gap-6 mt-4 sm:mt-6">
    <section class="panel lg:col-span-2">
        <div class="flex flex-wrap items-baseline justify-between gap-x-3 mb-5">
            <h2 class="section-title">Ventes des 7 derniers jours</h2>
            <span class="count-badge">{{ fcfa($last7->sum('total')) }}</span>
        </div>
        @php($max = max(1, $last7->max('total')))
        <div class="flex items-end gap-2 sm:gap-4 h-52">
            @foreach($last7 as $d)
                <div class="flex-1 min-w-0 h-full flex flex-col justify-end items-center gap-1.5 group">
                    <span class="text-[10px] sm:text-xs font-medium tabular-nums whitespace-nowrap text-slate-500 group-hover:text-brand-700">{{ $d['total'] ? ($d['total'] >= 1000000 ? number_format($d['total'] / 1000000, 1, ',', ' ').' M' : number_format($d['total'] / 1000, 0, ',', ' ').' k') : '–' }}</span>
                    <div class="w-full max-w-12 rounded-md {{ $loop->last ? 'bg-brand-700' : 'bg-brand-200 group-hover:bg-brand-300' }} transition-colors" style="height: {{ max(3, round($d['total'] / $max * 100)) }}%"></div>
                    <span class="text-[10px] sm:text-xs text-slate-500 truncate">{{ $d['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
    <section class="panel">
        <div class="flex justify-between items-center mb-3">
            <h2 class="section-title">Stock bas</h2>
            <a href="{{ route('alerts.index') }}" class="text-sm font-medium text-brand-700 hover:underline">Tout voir</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse($lowStock as $p)
                <li class="py-2.5 flex items-center gap-3 text-sm">
                    <x-thumb :product="$p" size="w-9 h-9" />
                    <a href="{{ route('products.show', $p) }}" class="flex-1 min-w-0 truncate font-medium hover:text-brand-700">{{ $p->title }}</a>
                    <span class="tabular-nums font-semibold {{ $p->quantity === 0 ? 'text-red-600' : 'text-amber-700' }}">{{ $p->quantity }}<span class="text-slate-400 font-normal"> / {{ $p->alert_threshold }}</span></span>
                </li>
            @empty
                <li class="py-6 text-sm text-slate-500 text-center">Aucun article en alerte.</li>
            @endforelse
        </ul>
    </section>
</div>

<div class="grid lg:grid-cols-3 gap-4 sm:gap-6 mt-4 sm:mt-6">
    <section class="card overflow-hidden lg:col-span-2">
        <div class="flex items-center justify-between px-5 pt-5 pb-3">
            <h2 class="section-title">Dernières ventes</h2>
            <a href="{{ route('sales.index') }}" class="text-sm font-medium text-brand-700 hover:underline">Toutes les ventes</a>
        </div>
        <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>N°</th><th>Client</th><th>Heure</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($latestSales as $s)
                <tr class="{{ $s->isCancelled() ? 'text-slate-400' : '' }}">
                    <td><a class="font-mono text-xs font-semibold text-brand-700 hover:underline" href="{{ route('sales.show', $s) }}">{{ $s->number }}</a>@if($s->isCancelled())<span class="badge bg-red-50 text-red-700 ml-1">Annulée</span>@endif</td>
                    <td class="whitespace-nowrap">{{ $s->customer_name ?? 'Client comptoir' }}</td>
                    <td class="whitespace-nowrap">{{ $s->created_at->format('d/m H:i') }}</td>
                    <td class="text-right font-semibold">{{ fcfa($s->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-slate-500 text-center py-6">Aucune vente.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </section>
    <section class="panel">
        <h2 class="section-title mb-4">Stock par catégorie</h2>
        @php($maxCat = max(1, $byCategory->max('value')))
        <ul class="space-y-3.5">
            @foreach($byCategory as $c)
                <li>
                    <div class="flex items-center gap-2 text-sm">
                        <x-cat-icon :slug="$c->slug" class="w-4 h-4 text-brand-700" />
                        <span class="flex-1 truncate font-medium">{{ $c->name ?? 'Sans catégorie' }}</span>
                        <span class="tabular-nums text-slate-600">{{ fcfa($c->value) }}</span>
                    </div>
                    <div class="mt-1.5 h-1.5 rounded-full bg-slate-100"><div class="h-full rounded-full bg-brand-600" style="width: {{ max(2, round($c->value / $maxCat * 100)) }}%"></div></div>
                    <p class="text-xs text-slate-500 mt-1">{{ $c->units }} unités · {{ $c->items }} article(s)</p>
                </li>
            @endforeach
        </ul>
    </section>
</div>

<section class="card overflow-hidden mt-4 sm:mt-6">
    <h2 class="section-title px-5 pt-5 pb-3">Meilleures ventes</h2>
    <div class="overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Article</th><th>Marque</th><th class="text-right">Qté vendue</th><th class="text-right">Chiffre d'affaires</th></tr></thead>
        <tbody>
        @forelse($topProducts as $t)
            <tr><td><a href="{{ route('products.show', $t->product_id) }}" class="font-medium hover:text-brand-700">{{ $t->title }}</a></td><td class="text-slate-600">{{ $t->brand ?? '—' }}</td><td class="text-right">{{ $t->qty }}</td><td class="text-right font-semibold">{{ fcfa($t->revenue) }}</td></tr>
        @empty
            <tr><td colspan="4" class="text-slate-500 text-center py-6">Pas encore de données.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</section>
@endsection
