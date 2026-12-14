<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $movements = StockMovement::with('product', 'user', 'supplier')
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->product, fn ($q, $id) => $q->where('product_id', $id))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()->paginate(25)->withQueryString();

        return view('movements.index', compact('movements'));
    }

    public function createEntry(Request $request)
    {
        return view('movements.entry', [
            'products' => Product::orderBy('title')->get(['id', 'title', 'reference', 'quantity', 'purchase_price']),
            'suppliers' => Supplier::orderBy('name')->get(),
            'selected' => $request->integer('product'),
        ]);
    }

    public function storeEntry(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'unit_price' => ['nullable', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $stock->entry($product, $data['quantity'], $request->user(), [
            'supplier_id' => $data['supplier_id'] ?? null,
            'unit_price' => $data['unit_price'] ?? null,
            'reason' => $data['reason'] ?: 'Livraison fournisseur',
        ]);

        return redirect()->route('movements.index')
            ->with('success', "Entrée enregistrée : +{$data['quantity']} « {$product->title} » (stock : {$product->quantity}).");
    }

    public function createExit(Request $request)
    {
        return view('movements.exit', [
            'products' => Product::where('quantity', '>', 0)->orderBy('title')->get(['id', 'title', 'reference', 'quantity']),
            'reasons' => StockMovement::EXIT_REASONS,
            'selected' => $request->integer('product'),
        ]);
    }

    public function storeExit(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', Rule::in(StockMovement::EXIT_REASONS)],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $reason = $data['reason'].(! empty($data['note']) ? ' – '.$data['note'] : '');
        $stock->exit($product, $data['quantity'], $request->user(), $reason);

        return redirect()->route('movements.index')
            ->with('success', "Sortie enregistrée : -{$data['quantity']} « {$product->title} » (stock : {$product->quantity}).");
    }
}
