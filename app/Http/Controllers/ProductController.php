<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->search($request->q)
            ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->brand, fn ($q, $b) => $q->where('brand', $b))
            ->when($request->stock === 'alerte', fn ($q) => $q->lowStock())
            ->when($request->stock === 'rupture', fn ($q) => $q->where('quantity', 0))
            ->orderBy('title')
            ->paginate(20)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('position')->orderBy('name')->get(),
            'brands' => Product::whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
        ]);
    }

    public function create()
    {
        return view('products.form', $this->formData(new Product(['alert_threshold' => 3, 'warranty_months' => 12, 'brand' => 'ATL Electronics'])));
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $this->validated($request);
        $initial = (int) $request->input('initial_quantity', 0);

        $product = Product::create($data);
        if ($initial > 0) {
            $stock->entry($product, $initial, $request->user(), [
                'supplier_id' => $product->supplier_id,
                'unit_price' => $product->purchase_price,
                'reason' => 'Stock initial',
            ]);
        }

        return redirect()->route('products.show', $product)->with('success', 'Article créé.');
    }

    public function show(Product $product)
    {
        $product->load('category', 'supplier');
        $movements = $product->movements()->with('user', 'supplier')->latest()->paginate(15);

        return view('products.show', compact('product', 'movements'));
    }

    public function edit(Product $product)
    {
        return view('products.form', $this->formData($product));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('products.show', $product)->with('success', 'Article modifié.');
    }

    public function destroy(Product $product)
    {
        if ($product->movements()->where('type', 'vente')->exists()) {
            return back()->with('error', 'Cet article a déjà été vendu : il ne peut pas être supprimé.');
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Article supprimé.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('position')->orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'brands' => Product::whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
        ];
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $rules = [
            'reference' => ['required', 'string', 'max:40', Rule::unique('products')->ignore($product?->id)],
            'title' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:80'],
            'model' => ['nullable', 'string', 'max:80'],
            'barcode' => ['nullable', 'string', 'max:40'],
            'warranty_months' => ['required', 'integer', 'min:0', 'max:240'],
            'specs' => ['nullable', 'string', 'max:3000'],
            'image_url' => ['nullable', 'url:https', 'max:500'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'sale_price' => ['required', 'integer', 'min:0'],
            'alert_threshold' => ['required', 'integer', 'min:0'],
            'location' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'initial_quantity' => ['nullable', 'integer', 'min:0'],
        ];
        if ($request->user()->isAdmin()) {
            $rules['purchase_price'] = ['required', 'integer', 'min:0'];
        }

        $data = $request->validate($rules, [
            'image_url.url' => 'Le lien de la photo doit commencer par https://',
        ]);
        unset($data['initial_quantity']);
        $data['track_serial'] = $request->boolean('track_serial');

        return $data;
    }
}
