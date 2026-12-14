<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const TYPES = [
        'entree' => 'Entrée',
        'sortie' => 'Sortie',
        'vente' => 'Vente',
        'ajustement' => 'Ajustement',
        'annulation' => 'Annulation de vente',
    ];

    public const EXIT_REASONS = ['Casse / produit endommagé', 'Retour fournisseur (défaut)', 'Échange SAV', 'Perte / vol', 'Démonstration / exposition', 'Usage interne'];

    protected $fillable = [
        'product_id', 'store_id', 'user_id', 'supplier_id', 'sale_id', 'type', 'quantity', 'stock_after', 'unit_price', 'reason',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
