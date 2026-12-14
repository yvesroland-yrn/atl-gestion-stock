<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
            ->search($request->q)
            ->orderBy('title')->paginate(50)->withQueryString();

        return view('inventory.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'counts' => ['required', 'array'],
            'counts.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $adjusted = 0;
        foreach ($data['counts'] as $productId => $counted) {
            if ($counted === null || $counted === '') {
                continue;
            }
            $product = Product::find($productId);
            if ($product && $stock->adjust($product, (int) $counted, $request->user(), 'Inventaire du '.now()->format('d/m/Y'))) {
                $adjusted++;
            }
        }

        return back()->with('success', $adjusted ? "{$adjusted} article(s) ajusté(s) après inventaire." : 'Aucun écart constaté.');
    }
}
