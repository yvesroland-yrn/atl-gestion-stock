<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'reference', 'title', 'brand', 'model', 'barcode', 'category_id', 'supplier_id',
        'purchase_price', 'sale_price', 'alert_threshold', 'warranty_months', 'track_serial',
        'specs', 'image_url', 'location', 'description',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'integer',
            'sale_price' => 'integer',
            'quantity' => 'integer',
            'alert_threshold' => 'integer',
            'warranty_months' => 'integer',
            'track_serial' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /** Articles dont la quantité est inférieure ou égale au seuil d'alerte. */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('quantity', '<=', 'alert_threshold');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('brand', 'like', "%{$term}%")
                ->orWhere('model', 'like', "%{$term}%")
                ->orWhere('barcode', $term)
                ->orWhere('reference', 'like', "%{$term}%");
        });
    }

    /** Caractéristiques sous forme de paires [libellé, valeur] (une par ligne « Libellé : valeur »). */
    public function specList(): array
    {
        return collect(preg_split('/\R/', (string) $this->specs))
            ->map(fn ($line) => trim($line))->filter()
            ->map(fn ($line) => str_contains($line, ':') ? array_map('trim', explode(':', $line, 2)) : [$line, ''])
            ->values()->all();
    }

    public function warrantyLabel(): string
    {
        $m = $this->warranty_months;
        if (! $m) {
            return 'Sans garantie';
        }

        return $m % 12 === 0 ? ($m / 12).' an'.($m > 12 ? 's' : '') : $m.' mois';
    }

    public function subtitle(): string
    {
        return collect([$this->brand, $this->model])->filter()->implode(' · ');
    }

    public function isLow(): bool
    {
        return $this->quantity <= $this->alert_threshold;
    }

    public function stockStatus(): string
    {
        if ($this->quantity === 0) {
            return 'rupture';
        }

        return $this->isLow() ? 'alerte' : 'ok';
    }
}
