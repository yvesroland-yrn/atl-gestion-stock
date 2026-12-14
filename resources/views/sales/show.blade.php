@extends('layouts.app')
@section('title', 'Vente '.$sale->number)
@section('actions')
    <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="btn-dark">🖨️ Ticket</a>
    @if(!$sale->isCancelled() && auth()->user()->hasRole('admin', 'gestionnaire'))
        <form method="POST" action="{{ route('sales.cancel', $sale) }}" onsubmit="return confirm('Annuler cette vente et remettre les articles en stock ?')">@csrf<button class="btn-danger">Annuler la vente</button></form>
    @endif
@endsection
@section('content')
<div class="card p-6 max-w-3xl">
    <div class="flex flex-wrap justify-between gap-4 text-sm">
        <div>
            <p><span class="text-slate-500">Date :</span> {{ $sale->created_at->format('d/m/Y à H:i') }}</p>
            <p><span class="text-slate-500">Caissier :</span> {{ $sale->user->name }}</p>
            <p><span class="text-slate-500">Client :</span> {{ $sale->customer_name ?? '—' }}</p>
        </div>
        <div class="text-right">
            @if($sale->isCancelled())<span class="badge bg-red-100 text-red-700">Annulée le {{ $sale->cancelled_at?->format('d/m/Y H:i') }}</span>@else<span class="badge bg-emerald-100 text-emerald-700">Validée</span>@endif
            <p class="mt-1">{{ $sale->paymentLabel() }}</p>
        </div>
    </div>
    <table class="tbl mt-6">
        <thead><tr><th>Article</th><th class="text-right">Prix</th><th class="text-right">Qté</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        @foreach($sale->items as $item)
            <tr><td>{{ $item->product->title }}</td><td class="text-right">{{ fcfa($item->unit_price) }}</td><td class="text-right">{{ $item->quantity }}</td><td class="text-right">{{ fcfa($item->line_total) }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <div class="ml-auto max-w-xs mt-4 space-y-1 text-sm">
        <div class="flex justify-between"><span>Sous-total</span><span>{{ fcfa($sale->subtotal) }}</span></div>
        <div class="flex justify-between"><span>Remise</span><span>- {{ fcfa($sale->discount) }}</span></div>
        <div class="flex justify-between text-lg font-bold border-t pt-1"><span>Total</span><span>{{ fcfa($sale->total) }}</span></div>
        <div class="flex justify-between text-slate-600"><span>Reçu</span><span>{{ fcfa($sale->amount_paid) }}</span></div>
        <div class="flex justify-between text-slate-600"><span>Rendu</span><span>{{ fcfa($sale->change_due) }}</span></div>
    </div>
</div>
@endsection
