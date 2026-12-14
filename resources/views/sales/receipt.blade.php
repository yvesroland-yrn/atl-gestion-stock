<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Ticket {{ $sale->number }}</title>
<style>
    body { font-family: 'Courier New', monospace; font-size: 12px; width: 72mm; margin: 0 auto; padding: 4mm 0; color: #000; }
    h1 { font-size: 16px; text-align: center; margin: 0; }
    .c { text-align: center; } .r { text-align: right; }
    hr { border: 0; border-top: 1px dashed #000; margin: 6px 0; }
    table { width: 100%; border-collapse: collapse; } td { vertical-align: top; padding: 1px 0; }
    .tot td { font-weight: bold; font-size: 14px; }
    @media print { .no-print { display: none; } }
</style>
</head>
<body onload="window.print()">
<h1>LIBRAIRIE ATL</h1>
<p class="c">{{ config('app.shop_address', 'Abidjan, Côte d\'Ivoire') }}</p>
<hr>
<p>Ticket : {{ $sale->number }}<br>Date : {{ $sale->created_at->format('d/m/Y H:i') }}<br>Caissier : {{ $sale->user->name }}@if($sale->customer_name)<br>Client : {{ $sale->customer_name }}@endif</p>
@if($sale->isCancelled())<p class="c"><strong>*** VENTE ANNULÉE ***</strong></p>@endif
<hr>
<table>
@foreach($sale->items as $item)
    <tr><td colspan="2">{{ $item->product->title }}</td></tr>
    <tr><td>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', ' ') }}</td><td class="r">{{ number_format($item->line_total, 0, ',', ' ') }}</td></tr>
@endforeach
</table>
<hr>
<table>
    <tr><td>Sous-total</td><td class="r">{{ number_format($sale->subtotal, 0, ',', ' ') }}</td></tr>
    @if($sale->discount)<tr><td>Remise</td><td class="r">-{{ number_format($sale->discount, 0, ',', ' ') }}</td></tr>@endif
    <tr class="tot"><td>TOTAL FCFA</td><td class="r">{{ number_format($sale->total, 0, ',', ' ') }}</td></tr>
    <tr><td>{{ $sale->paymentLabel() }}</td><td class="r">{{ number_format($sale->amount_paid, 0, ',', ' ') }}</td></tr>
    <tr><td>Rendu</td><td class="r">{{ number_format($sale->change_due, 0, ',', ' ') }}</td></tr>
</table>
<hr>
<p class="c">Merci de votre visite !<br>Les articles ne sont ni repris ni échangés sans ce ticket.</p>
<p class="c no-print"><button onclick="window.print()">Imprimer</button></p>
</body>
</html>
