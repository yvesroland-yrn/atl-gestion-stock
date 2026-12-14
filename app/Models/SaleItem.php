<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = ['sale_id', 'product_id', 'quantity', 'unit_price', 'line_total', 'serial_numbers', 'warranty_until'];

    protected function casts(): array
    {
        return ['warranty_until' => 'date'];
    }

    /** @return list<string> */
    public function serials(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->serial_numbers))));
    }

    public function underWarranty(): bool
    {
        return $this->warranty_until !== null && $this->warranty_until->endOfDay()->isFuture();
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
