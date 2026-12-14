<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::with('user')->withCount('items')
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w->where('number', 'like', "%{$term}%")
                ->orWhere('customer_name', 'like', "%{$term}%")
                ->when(strlen(preg_replace('/\D/', '', $term)) >= 4, fn ($p) => $p->orWhere('customer_phone', 'like', '%'.implode('%', str_split(preg_replace('/\D/', '', $term))).'%'))
                ->orWhereHas('items', fn ($i) => $i->where('serial_numbers', 'like', '%'.mb_strtoupper($term).'%'))))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when(! $request->user()->hasRole('admin', 'gestionnaire'), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()->paginate(20)->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::with('category:id,name')->where('quantity', '>', 0)->orderBy('title')
            ->get(['id', 'title', 'brand', 'model', 'reference', 'barcode', 'category_id', 'image_url', 'sale_price', 'quantity', 'track_serial', 'warranty_months'])
            ->map(fn (Product $p) => $p->only(['id', 'title', 'brand', 'model', 'reference', 'barcode', 'image_url', 'sale_price', 'quantity', 'track_serial', 'warranty_months']) + ['cat' => $p->category?->name]);

        return view('sales.create', [
            'products' => $products,
            'paymentMethods' => Sale::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.serials' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', Rule::in(array_keys(Sale::PAYMENT_METHODS))],
            'discount' => ['nullable', 'integer', 'min:0'],
            'amount_paid' => ['nullable', 'integer', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[\d\s.-]{8,20}$/'],
        ], [
            'customer_phone.regex' => 'Le numéro de téléphone du client n\'est pas valide.',
            'items.required' => 'Le panier est vide.',
        ]);

        $data['customer_phone'] = phone_ci($data['customer_phone'] ?? null);
        $sale = $stock->sell($data['items'], $request->user(), $data);

        return redirect()->route('sales.show', $sale)->with('success', "Vente {$sale->number} enregistrée.");
    }

    public function show(Request $request, Sale $sale)
    {
        $this->authorizeView($request->user(), $sale);
        $sale->load('items.product', 'user', 'store');

        return view('sales.show', compact('sale'));
    }

    public function receipt(Request $request, Sale $sale)
    {
        $this->authorizeView($request->user(), $sale);
        $sale->load('items.product', 'user', 'store');

        return view('sales.receipt', compact('sale'));
    }

    public function cancel(Request $request, Sale $sale, StockService $stock)
    {
        $stock->cancelSale($sale, $request->user());

        return redirect()->route('sales.show', $sale)->with('success', 'Vente annulée : les articles sont remis en stock.');
    }

    private function authorizeView(User $user, Sale $sale): void
    {
        abort_unless($user->hasRole('admin', 'gestionnaire') || $sale->user_id === $user->id, 403);
    }
}
