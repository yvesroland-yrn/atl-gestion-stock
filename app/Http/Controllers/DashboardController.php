<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $valid = Sale::where('status', 'validee');

        $stats = [
            'today_revenue' => (clone $valid)->whereDate('created_at', today())->sum('total'),
            'today_count' => (clone $valid)->whereDate('created_at', today())->count(),
            'month_revenue' => (clone $valid)->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total'),
            'products' => Product::count(),
            'stock_units' => Product::sum('quantity'),
            'stock_value' => Product::sum(DB::raw('quantity * sale_price')),
            'low_stock' => Product::lowStock()->count(),
        ];

        $lowStock = Product::lowStock()->orderBy('quantity')->limit(6)->get();
        $latestSales = Sale::with('user')->latest()->limit(5)->get();
        $topProducts = SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->where('sales.status', 'validee')
            ->groupBy('sale_items.product_id', 'products.title')
            ->selectRaw('products.title, SUM(sale_items.quantity) as qty, SUM(sale_items.line_total) as revenue')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        $last7 = collect(range(6, 0))->map(function ($daysAgo) {
            $day = today()->subDays($daysAgo);

            return [
                'label' => $day->translatedFormat('D d'),
                'total' => (int) Sale::where('status', 'validee')->whereDate('created_at', $day)->sum('total'),
            ];
        });

        return view('dashboard', compact('stats', 'lowStock', 'latestSales', 'topProducts', 'last7'));
    }
}
