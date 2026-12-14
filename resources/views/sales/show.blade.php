@extends('layouts.app')
@section('title', 'Vente '.$sale->number)
@section('subtitle', $sale->created_at->translatedFormat('d F Y à H:i').' · '.($sale->store?->name ?? 'Siège'))
@section('actions')
    <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="btn-primary">Imprimer le ticket</a>
    @if(!$sale->isCancelled() && auth()->user()->hasRole('admin', 'gestionnaire'))
        <button type="button" class="btn-light text-red-600!" @click="$dispatch('confirm-action', { url: @js(route('sales.cancel', $sale)), name: @js('la vente '.$sale->number), warning: 'Les articles seront remis en stock.', label: 'Annuler', method: 'POST' })">Annuler la vente</button>
    @endif
@endsection
@section('content')
<div class="grid lg:grid-cols-3 gap-4 sm:gap-6 items-start">
    <section class="card overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Article</th><th class="text-right">Prix</th><th class="text-right">Qté</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td class="min-w-56">
                        <a href="{{ route('products.show', $item->product) }}" class="font-medium hover:text-brand-700">{{ $item->product->title }}</a>
                        @if($item->serials())<div class="text-xs text-slate-500 font-mono mt-0.5">S/N : {{ implode(', ', $item->serials()) }}</div>@endif
                        @if($item->warranty_until)<div class="text-xs mt-0.5 {{ $item->underWarranty() ? 'text-emerald-700' : 'text-slate-500' }}">Garantie jusqu'au {{ $item->warranty_until->format('d/m/Y') }}</div>@endif
                    </td>
                    <td class="text-right">{{ fcfa($item->unit_price) }}</td><td class="text-right">{{ $item->quantity }}</td><td class="text-right font-medium">{{ fcfa($item->line_total) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <div class="ml-auto max-w-xs p-5 space-y-1.5 text-sm tabular-nums">
            <div class="flex justify-between"><span class="text-slate-600">Sous-total</span><span>{{ fcfa($sale->subtotal) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-600">Remise</span><span>− {{ fcfa($sale->discount) }}</span></div>
            <div class="flex justify-between text-lg font-bold border-t border-slate-200 pt-2"><span>Total</span><span>{{ fcfa($sale->total) }}</span></div>
            <div class="flex justify-between text-slate-600"><span>Reçu</span><span>{{ fcfa($sale->amount_paid) }}</span></div>
            <div class="flex justify-between text-slate-600"><span>Rendu</span><span>{{ fcfa($sale->change_due) }}</span></div>
        </div>
    </section>
    <section class="panel text-sm space-y-3">
        <div>@if($sale->isCancelled())<span class="badge bg-red-50 text-red-700 ring-1 ring-red-200">Annulée le {{ $sale->cancelled_at?->format('d/m/Y H:i') }}</span>@else<span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">Validée</span>@endif</div>
        <dl class="space-y-2.5">
            <div class="flex justify-between gap-3"><dt class="text-slate-500">Client</dt><dd class="font-medium text-right">{{ $sale->customer_name ?? 'Client comptoir' }}</dd></div>
            @if($sale->customer_phone)
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Téléphone</dt><dd class="text-right"><a href="tel:{{ preg_replace('/\s/', '', $sale->customer_phone) }}" class="font-medium hover:text-brand-700">{{ $sale->customer_phone }}</a> · <a href="{{ wa_link($sale->customer_phone) }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">WhatsApp</a></dd></div>
            @endif
            <div class="flex justify-between gap-3"><dt class="text-slate-500">Paiement</dt><dd class="font-medium">{{ $sale->paymentLabel() }}</dd></div>
            <div class="flex justify-between gap-3"><dt class="text-slate-500">Caissier</dt><dd class="font-medium">{{ $sale->user->name }}</dd></div>
            <div class="flex justify-between gap-3"><dt class="text-slate-500">Point de vente</dt><dd class="font-medium text-right">{{ $sale->store?->name ?? '—' }}</dd></div>
        </dl>
    </section>
</div>
@endsection
