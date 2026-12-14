<?php

namespace App\Http\Controllers;

use App\Models\Product;

class AlertController extends Controller
{
    public function __invoke()
    {
        $products = Product::with('supplier', 'category')->lowStock()
            ->orderBy('quantity')->orderBy('title')->paginate(30);

        return view('alerts.index', compact('products'));
    }
}
