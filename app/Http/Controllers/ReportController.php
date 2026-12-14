<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->period($request);

        $sales = Sale::where('sales.status', 'validee')->whereBetween('sales.created_at', [$from, $to]);
        $summary = [
            'count' => (clone $sales)->count(),
            'revenue' => (clone $sales)->sum('total'),
            'discount' => (clone $sales)->sum('discount'),
        ];
        $summary['average'] = $summary['count'] ? intdiv($summary['revenue'], $summary['count']) : 0;

        $byProduct = $this->itemsQuery($from, $to)
            ->groupBy('sale_items.product_id', 'products.title', 'products.purchase_price')
            ->selectRaw('products.title, SUM(sale_items.quantity) as qty, SUM(sale_items.line_total) as revenue, SUM(sale_items.quantity * products.purchase_price) as cost')
            ->orderByDesc('revenue')->limit(20)->get();

        $byCashier = (clone $sales)->join('users', 'users.id', '=', 'sales.user_id')
            ->groupBy('users.name')->selectRaw('users.name, COUNT(*) as count, SUM(sales.total) as revenue')
            ->orderByDesc('revenue')->get();

        $byPayment = (clone $sales)->groupBy('payment_method')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as revenue')->get();

        $stockValue = [
            'sale' => Product::sum(DB::raw('quantity * sale_price')),
            'purchase' => Product::sum(DB::raw('quantity * purchase_price')),
        ];

        return view('reports.index', compact('from', 'to', 'summary', 'byProduct', 'byCashier', 'byPayment', 'stockValue'));
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->period($request);
        $rows = Sale::with('user')->whereBetween('created_at', [$from, $to])->orderBy('created_at')->get();
        $filename = 'ventes_'.$from->format('Ymd').'_'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Numéro', 'Date', 'Caissier', 'Client', 'Sous-total', 'Remise', 'Total', 'Paiement', 'Statut'], ';');
            foreach ($rows as $s) {
                fputcsv($out, [
                    $s->number, $s->created_at->format('d/m/Y H:i'), $s->user->name, $s->customer_name,
                    $s->subtotal, $s->discount, $s->total, $s->paymentLabel(), $s->status,
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function itemsQuery(Carbon $from, Carbon $to)
    {
        return SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->where('sales.status', 'validee')
            ->whereBetween('sales.created_at', [$from, $to]);
    }

    /** @return array{0: Carbon, 1: Carbon} */
    private function period(Request $request): array
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now();

        return [Carbon::parse($from)->startOfDay(), Carbon::parse($to)->endOfDay()];
    }
}
