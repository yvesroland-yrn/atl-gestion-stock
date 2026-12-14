<?php

namespace App\Http\Controllers;

use App\Models\SaleItem;
use Illuminate\Http\Request;

/**
 * Garanties & SAV : retrouver un appareil vendu par son numéro de série ou le téléphone du client,
 * et savoir s'il est encore sous garantie.
 */
class WarrantyController extends Controller
{
    public function __invoke(Request $request)
    {
        $term = trim((string) $request->q);
        $digits = preg_replace('/\D/', '', $term);

        $items = collect();
        if (mb_strlen($term) >= 3) {
            $items = SaleItem::with('product', 'sale.user', 'sale.store')
                ->whereHas('sale', fn ($q) => $q->where('status', 'validee'))
                ->where(function ($q) use ($term, $digits) {
                    $q->where('serial_numbers', 'like', '%'.mb_strtoupper($term).'%')
                        ->orWhereHas('sale', fn ($s) => $s->where('number', $term)
                            ->when(strlen($digits) >= 8, fn ($p) => $p->orWhere('customer_phone', 'like', '%'.implode('%', str_split(substr($digits, -8))).'%')));
                })
                ->latest()->limit(50)->get();
        }

        $recent = SaleItem::with('product', 'sale')->whereNotNull('serial_numbers')
            ->whereHas('sale', fn ($q) => $q->where('status', 'validee'))
            ->latest()->limit(8)->get();

        return view('warranty.index', compact('term', 'items', 'recent'));
    }
}
