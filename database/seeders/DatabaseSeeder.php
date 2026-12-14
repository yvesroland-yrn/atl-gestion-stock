<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de démonstration : 3 comptes, catégories, fournisseurs, ~30 articles et quelques ventes.
 * Mot de passe de tous les comptes : password
 */
class DatabaseSeeder extends Seeder
{
    public function run(StockService $stock): void
    {
        $admin = User::create(['name' => 'Gérant ATL', 'email' => 'admin@atl.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Awa Koné', 'email' => 'gestionnaire@atl.test', 'password' => 'password', 'role' => 'gestionnaire']);
        $cashier = User::create(['name' => 'Yao Kouassi', 'email' => 'caissier@atl.test', 'password' => 'password', 'role' => 'caissier']);

        $categories = collect([
            'Romans africains' => 'Littérature africaine et francophone',
            'Scolaire' => 'Manuels du primaire au lycée',
            'Jeunesse' => 'Albums, contes et BD',
            'Religion' => 'Bibles, Corans et spiritualité',
            'Développement personnel' => 'Business, motivation, efficacité',
            'Papeterie' => 'Cahiers, stylos, fournitures',
        ])->map(fn ($desc, $name) => Category::create(['name' => $name, 'slug' => Str::slug($name), 'description' => $desc]));

        $suppliers = collect([
            ['name' => 'Éditions CEDA', 'contact_name' => 'M. Diallo', 'phone' => '+225 27 20 21 22 23', 'email' => 'commandes@ceda.example', 'address' => 'Abidjan Plateau'],
            ['name' => 'NEI-CEDA Distribution', 'contact_name' => 'Mme Bamba', 'phone' => '+225 27 20 30 40 50', 'email' => 'ventes@nei.example', 'address' => 'Abidjan Treichville'],
            ['name' => 'Papeterie du Golfe', 'contact_name' => 'M. Touré', 'phone' => '+225 07 08 09 10 11', 'email' => 'contact@golfe.example', 'address' => 'Abidjan Adjamé'],
        ])->map(fn ($s) => Supplier::create($s));

        $items = [
            ['Romans africains', 'L\'Aventure ambiguë', 'Cheikh Hamidou Kane', 'Julliard', 3500, 5000, 12],
            ['Romans africains', 'Une si longue lettre', 'Mariama Bâ', 'NEA', 2500, 4000, 15],
            ['Romans africains', 'Allah n\'est pas obligé', 'Ahmadou Kourouma', 'Seuil', 4500, 6500, 8],
            ['Romans africains', 'Les Soleils des indépendances', 'Ahmadou Kourouma', 'Seuil', 4000, 6000, 3],
            ['Romans africains', 'Le Monde s\'effondre', 'Chinua Achebe', 'Présence Africaine', 3800, 5500, 10],
            ['Romans africains', 'L\'Enfant noir', 'Camara Laye', 'Plon', 3000, 4500, 0],
            ['Romans africains', 'Le Vieux Nègre et la Médaille', 'Ferdinand Oyono', 'Julliard', 3200, 4800, 6],
            ['Scolaire', 'Mathématiques CM2', 'Collectif', 'NEI-CEDA', 2800, 3900, 40],
            ['Scolaire', 'Français 6e', 'Collectif', 'NEI-CEDA', 3500, 4900, 25],
            ['Scolaire', 'Physique-Chimie Terminale D', 'Collectif', 'Hachette', 6000, 8500, 4],
            ['Scolaire', 'Dictionnaire Le Robert Junior', 'Le Robert', 'Le Robert', 9000, 12500, 7],
            ['Scolaire', 'Anglais Seconde – Go for English', 'Collectif', 'EDICEF', 4200, 5900, 18],
            ['Jeunesse', 'Aya de Yopougon – Tome 1', 'Marguerite Abouet', 'Gallimard', 7000, 9500, 9],
            ['Jeunesse', 'Contes d\'Afrique', 'Collectif', 'Flammarion', 3000, 4500, 11],
            ['Jeunesse', 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Gallimard', 2500, 3800, 2],
            ['Religion', 'La Bible – Louis Segond', '—', 'Alliance biblique', 5000, 7000, 14],
            ['Religion', 'Le Saint Coran (arabe-français)', '—', 'Al Bouraq', 6000, 8500, 10],
            ['Développement personnel', 'Père riche, père pauvre', 'Robert Kiyosaki', 'Un monde différent', 6500, 9000, 6],
            ['Développement personnel', 'Les 7 habitudes', 'Stephen Covey', 'J\'ai lu', 4500, 6500, 5],
            ['Développement personnel', 'L\'Alchimiste', 'Paulo Coelho', 'J\'ai lu', 3000, 4500, 13],
            ['Papeterie', 'Cahier 200 pages grands carreaux', null, 'Clairefontaine', 600, 1000, 120],
            ['Papeterie', 'Cahier 100 pages petits carreaux', null, 'Selecta', 300, 500, 200],
            ['Papeterie', 'Stylo à bille bleu (boîte de 50)', null, 'Bic', 4000, 6000, 8],
            ['Papeterie', 'Calculatrice scientifique fx-92', null, 'Casio', 9000, 13500, 4],
            ['Papeterie', 'Ardoise + craies', null, 'Maped', 700, 1200, 35],
            ['Papeterie', 'Règle 30 cm', null, 'Maped', 200, 400, 60],
        ];

        foreach ($items as $i => [$cat, $title, $author, $publisher, $buy, $sell, $qty]) {
            $category = $categories[$cat];
            $supplier = $cat === 'Papeterie' ? $suppliers[2] : $suppliers[$i % 2];
            $product = Product::create([
                'reference' => strtoupper(substr(Str::slug($cat), 0, 3)).'-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'isbn' => $cat === 'Papeterie' ? null : '978'.str_pad((string) (2070000000 + $i * 7919), 10, '0', STR_PAD_LEFT),
                'title' => $title,
                'author' => $author,
                'publisher' => $publisher,
                'category_id' => $category->id,
                'supplier_id' => $supplier->id,
                'purchase_price' => $buy,
                'sale_price' => $sell,
                'alert_threshold' => $cat === 'Papeterie' ? 20 : 5,
                'location' => chr(65 + $category->id - 1).(($i % 4) + 1),
            ]);
            if ($qty > 0) {
                $stock->entry($product, $qty + 4, $admin, ['supplier_id' => $supplier->id, 'unit_price' => $buy, 'reason' => 'Stock initial']);
            }
        }

        // Quelques ventes sur les 7 derniers jours pour alimenter le tableau de bord
        foreach (range(6, 0) as $daysAgo) {
            foreach (range(1, rand(2, 4)) as $n) {
                $sellable = Product::where('quantity', '>', 4)->get();
                $lines = $sellable->random(rand(1, 3))->map(fn ($p) => ['product_id' => $p->id, 'quantity' => rand(1, 2)])->values()->all();
                $sale = $stock->sell($lines, $cashier, ['payment_method' => collect(['especes', 'mobile_money', 'especes'])->random(), 'discount' => 0]);
                $at = now()->subDays($daysAgo)->setTime(rand(8, 18), rand(0, 59));
                $sale->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
                $sale->items()->update(['created_at' => $at]);
                \App\Models\StockMovement::where('sale_id', $sale->id)->update(['created_at' => $at]);
            }
        }
    }
}
