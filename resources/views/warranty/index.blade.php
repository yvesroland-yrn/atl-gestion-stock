@extends('layouts.app')
@section('title', 'Garanties & SAV')
@section('subtitle', 'Retrouvez un appareil vendu et vérifiez sa garantie')
@section('content')
<form class="panel max-w-3xl">
    <label class="label" for="q">Numéro de série, téléphone du client ou n° de vente</label>
    <div class="flex flex-col sm:flex-row gap-2">
        <input class="input h-12! text-base font-mono" id="q" name="q" value="{{ $term }}" placeholder="ex. ATL24A0012 ou 07 01 02 03 04" autofocus>
        <button class="btn-primary h-12!">Rechercher</button>
    </div>
</form>

@if($term !== '')
    <h2 class="section-title mt-6 mb-3">{{ $items->count() }} résultat(s) pour « {{ $term }} »</h2>
    <div class="grid md:grid-cols-2 gap-4">
        @forelse($items as $item)
            <article class="panel">
                <div class="flex items-start gap-3">
                    <x-thumb :product="$item->product" size="w-14 h-14" />
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('products.show', $item->product) }}" class="font-semibold hover:text-brand-700">{{ $item->product->title }}</a>
                        <p class="text-xs text-slate-500">{{ $item->product->subtitle() }}</p>
                    </div>
                    @if(! $item->warranty_until)
                        <span class="badge bg-slate-100 text-slate-600 ring-1 ring-slate-200">Sans garantie</span>
                    @elseif($item->underWarranty())
                        <span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">Sous garantie</span>
                    @else
                        <span class="badge bg-red-50 text-red-700 ring-1 ring-red-200">Garantie expirée</span>
                    @endif
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div><dt class="text-slate-500">Vente</dt><dd><a href="{{ route('sales.show', $item->sale) }}" class="font-mono text-xs font-semibold text-brand-700 hover:underline">{{ $item->sale->number }}</a></dd></div>
                    <div><dt class="text-slate-500">Date d'achat</dt><dd class="font-medium">{{ $item->sale->created_at->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $item->sale->customer_name ?? 'Client comptoir' }}@if($item->sale->customer_phone)<span class="block text-xs text-slate-500">{{ $item->sale->customer_phone }}</span>@endif</dd></div>
                    <div><dt class="text-slate-500">Fin de garantie</dt><dd class="font-medium">{{ $item->warranty_until?->format('d/m/Y') ?? '—' }}@if($item->underWarranty())<span class="block text-xs text-emerald-700">encore {{ (int) now()->diffInDays($item->warranty_until) }} jour(s)</span>@endif</dd></div>
                    @if($item->serials())
                        <div class="col-span-2"><dt class="text-slate-500">N° de série</dt><dd class="font-mono text-xs flex flex-wrap gap-1.5 mt-1">@foreach($item->serials() as $sn)<span class="px-2 py-1 rounded-md {{ str_contains($sn, mb_strtoupper($term)) ? 'bg-amber-100 text-amber-900' : 'bg-slate-100' }}">{{ $sn }}</span>@endforeach</dd></div>
                    @endif
                </dl>
            </article>
        @empty
            <p class="md:col-span-2 panel text-center text-slate-500">Aucun appareil trouvé. Vérifiez le numéro saisi.</p>
        @endforelse
    </div>
@else
    <section class="card overflow-hidden mt-6 max-w-5xl">
        <h2 class="section-title px-5 pt-5 pb-3">Derniers appareils vendus avec n° de série</h2>
        <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Article</th><th>N° de série</th><th>Vente</th><th>Garantie</th></tr></thead>
            <tbody>
            @forelse($recent as $item)
                <tr>
                    <td class="min-w-48 font-medium">{{ $item->product->title }}</td>
                    <td class="font-mono text-xs">@foreach($item->serials() as $sn)<a href="{{ route('warranty.index', ['q' => $sn]) }}" class="hover:text-brand-700 block">{{ $sn }}</a>@endforeach</td>
                    <td class="whitespace-nowrap"><a href="{{ route('sales.show', $item->sale) }}" class="font-mono text-xs text-brand-700 hover:underline">{{ $item->sale->number }}</a></td>
                    <td class="whitespace-nowrap">{{ $item->warranty_until ? 'jusqu\'au '.$item->warranty_until->format('d/m/Y') : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-slate-500 py-8">Aucun appareil suivi pour l'instant.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </section>
@endif
@endsection
