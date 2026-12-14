<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Seul point d'entrée pour modifier le stock : chaque changement crée un mouvement tracé.
 */
class StockService
{
    /**
     * Applique un mouvement signé (+ entrée, - sortie) sur un article, dans la transaction courante.
     */
    public function move(Product $product, string $type, int $delta, ?User $user, array $attributes = []): StockMovement
    {
        $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

        $newQuantity = $locked->quantity + $delta;
        if ($newQuantity < 0) {
            throw ValidationException::withMessages([
                'quantity' => "Stock insuffisant pour « {$locked->title} » : {$locked->quantity} disponible(s).",
            ]);
        }

        $locked->quantity = $newQuantity;
        $locked->save();
        $product->quantity = $newQuantity;

        return StockMovement::create(array_merge($attributes, [
            'product_id' => $locked->id,
            'store_id' => $attributes['store_id'] ?? $user?->currentStore()->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $delta,
            'stock_after' => $newQuantity,
        ]));
    }

    public function entry(Product $product, int $quantity, ?User $user, array $attributes = []): StockMovement
    {
        return DB::transaction(fn () => $this->move($product, 'entree', abs($quantity), $user, $attributes));
    }

    public function exit(Product $product, int $quantity, ?User $user, string $reason): StockMovement
    {
        return DB::transaction(fn () => $this->move($product, 'sortie', -abs($quantity), $user, ['reason' => $reason]));
    }

    public function adjust(Product $product, int $countedQuantity, ?User $user, ?string $reason = null): ?StockMovement
    {
        return DB::transaction(function () use ($product, $countedQuantity, $user, $reason) {
            $current = Product::whereKey($product->id)->lockForUpdate()->value('quantity');
            $delta = $countedQuantity - $current;
            if ($delta === 0) {
                return null;
            }

            return $this->move($product, 'ajustement', $delta, $user, ['reason' => $reason ?: 'Inventaire']);
        });
    }

    /**
     * @param  array<int, array{product_id:int, quantity:int, serials?:string|null}>  $lines
     */
    public function sell(array $lines, User $user, array $data): Sale
    {
        return DB::transaction(function () use ($lines, $user, $data) {
            $merged = [];
            $serials = [];
            foreach ($lines as $line) {
                $id = (int) $line['product_id'];
                $merged[$id] = ($merged[$id] ?? 0) + (int) $line['quantity'];
                $serials[$id] = array_merge($serials[$id] ?? [], $this->parseSerials($line['serials'] ?? null));
            }

            $products = Product::whereIn('id', array_keys($merged))->get()->keyBy('id');
            foreach ($merged as $id => $qty) {
                $this->checkSerials($products[$id], $qty, $serials[$id]);
            }
            $subtotal = 0;
            foreach ($merged as $id => $qty) {
                $subtotal += $products[$id]->sale_price * $qty;
            }

            $discount = min((int) ($data['discount'] ?? 0), $subtotal);
            $total = $subtotal - $discount;
            $paid = (int) ($data['amount_paid'] ?? $total);
            if ($data['payment_method'] !== 'especes') {
                $paid = $total;
            }
            if ($paid < $total) {
                throw ValidationException::withMessages(['amount_paid' => 'Le montant reçu est inférieur au total à payer.']);
            }

            $store = $user->currentStore();
            $sale = Sale::create([
                'number' => $this->nextNumber(),
                'store_id' => $store->id,
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'amount_paid' => $paid,
                'change_due' => $paid - $total,
                'status' => 'validee',
            ]);

            foreach ($merged as $id => $qty) {
                $product = $products[$id];
                $sale->items()->create([
                    'product_id' => $id,
                    'quantity' => $qty,
                    'unit_price' => $product->sale_price,
                    'line_total' => $product->sale_price * $qty,
                    'serial_numbers' => $serials[$id] ? implode("\n", $serials[$id]) : null,
                    'warranty_until' => $product->warranty_months ? today()->addMonthsNoOverflow($product->warranty_months) : null,
                ]);
                $this->move($product, 'vente', -$qty, $user, [
                    'store_id' => $store->id,
                    'sale_id' => $sale->id,
                    'unit_price' => $product->sale_price,
                    'reason' => 'Vente '.$sale->number,
                ]);
            }

            return $sale->load('items.product');
        });
    }

    public function cancelSale(Sale $sale, User $user): Sale
    {
        return DB::transaction(function () use ($sale, $user) {
            $sale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();
            if ($sale->isCancelled()) {
                throw ValidationException::withMessages(['sale' => 'Cette vente est déjà annulée.']);
            }

            foreach ($sale->items()->with('product')->get() as $item) {
                $this->move($item->product, 'annulation', $item->quantity, $user, [
                    'sale_id' => $sale->id,
                    'reason' => 'Annulation '.$sale->number,
                ]);
            }

            $sale->update(['status' => 'annulee', 'cancelled_at' => now()]);

            return $sale;
        });
    }

    /** @return list<string> */
    private function parseSerials(?string $raw): array
    {
        return array_values(array_filter(array_map(
            fn ($s) => mb_strtoupper(trim($s)),
            preg_split('/[\s,;]+/', (string) $raw)
        )));
    }

    /**
     * Articles suivis par numéro de série (climatiseurs, TV…) : un numéro par unité vendue,
     * sans doublon et jamais déjà vendu dans une vente valide.
     *
     * @param  list<string>  $serials
     */
    private function checkSerials(Product $product, int $qty, array $serials): void
    {
        if (! $product->track_serial) {
            return;
        }
        $fail = fn (string $msg) => throw ValidationException::withMessages(['serials' => $msg]);

        if (count($serials) !== $qty) {
            $fail("« {$product->title} » : saisissez {$qty} numéro(s) de série (".count($serials).' saisi(s)).');
        }
        if (count(array_unique($serials)) !== count($serials)) {
            $fail("« {$product->title} » : un numéro de série est saisi deux fois.");
        }

        $alreadySold = SaleItem::where('product_id', $product->id)->whereNotNull('serial_numbers')
            ->whereHas('sale', fn ($q) => $q->where('status', 'validee'))
            ->pluck('serial_numbers')
            ->flatMap(fn ($list) => preg_split('/\R/', $list))
            ->intersect($serials);
        if ($alreadySold->isNotEmpty()) {
            $fail("« {$product->title} » : le numéro de série {$alreadySold->first()} a déjà été vendu.");
        }
    }

    private function nextNumber(): string
    {
        $prefix = 'V-'.now()->format('Ymd').'-';
        $last = Sale::where('number', 'like', $prefix.'%')->lockForUpdate()->orderByDesc('number')->value('number');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
