<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Point de vente ou de stockage. Aujourd'hui : le siège uniquement.
 * Les types « boutique », « depot » et « partenaire » préparent le réseau multi-boutiques.
 */
class Store extends Model
{
    public const TYPES = [
        'siege' => 'Siège',
        'boutique' => 'Boutique ATL',
        'depot' => 'Dépôt',
        'partenaire' => 'Boutique partenaire',
    ];

    protected $fillable = ['name', 'code', 'type', 'city', 'address', 'phone', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** Point de vente par défaut : le siège (créé à la volée si la base est vide). */
    public static function main(): self
    {
        return static::where('type', 'siege')->orderBy('id')->first()
            ?? static::create(['name' => 'Siège ATL Electronics', 'code' => 'SIEGE', 'type' => 'siege', 'city' => 'Abidjan']);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
