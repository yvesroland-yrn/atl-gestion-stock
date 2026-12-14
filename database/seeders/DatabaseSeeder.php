<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de démonstration ATL Electronics : 3 comptes, le siège, 6 catégories (comme le site),
 * 4 fournisseurs, 20 articles et une semaine de ventes. Mot de passe de tous les comptes : password
 */
class DatabaseSeeder extends Seeder
{
    public function run(StockService $stock): void
    {
        mt_srand(2026);

        $siege = Store::create([
            'name' => 'Siège ATL Electronics', 'code' => 'SIEGE', 'type' => 'siege', 'city' => 'Abidjan',
            'address' => 'Abidjan, Côte d\'Ivoire',
        ]);

        $admin = User::create(['name' => 'Gérant ATL', 'email' => 'admin@atl.test', 'password' => 'password', 'role' => 'admin', 'store_id' => $siege->id]);
        User::create(['name' => 'Awa Koné', 'email' => 'gestionnaire@atl.test', 'password' => 'password', 'role' => 'gestionnaire', 'store_id' => $siege->id]);
        $cashier = User::create(['name' => 'Yao Kouassi', 'email' => 'caissier@atl.test', 'password' => 'password', 'role' => 'caissier', 'store_id' => $siege->id]);

        $cats = collect([
            'Climatisation' => 'Climatiseurs split, cassettes et armoires',
            'TV & audio' => 'Téléviseurs, Smart TV et barres de son',
            'Électroménager' => 'Réfrigérateurs, congélateurs, lave-linge, ventilateurs',
            'Informatique' => 'Ordinateurs, imprimantes et onduleurs',
            'Énergie solaire' => 'Panneaux, onduleurs hybrides et batteries',
            'Sécurité & réseau' => 'Vidéosurveillance et Wi-Fi professionnel',
        ])->keys()->mapWithKeys(fn ($name, $i) => [$name => Category::create([
            'name' => $name, 'slug' => Str::slug($name), 'position' => $i + 1,
            'description' => [
                'Climatiseurs split, cassettes et armoires', 'Téléviseurs, Smart TV et barres de son',
                'Réfrigérateurs, congélateurs, lave-linge, ventilateurs', 'Ordinateurs, imprimantes et onduleurs',
                'Panneaux, onduleurs hybrides et batteries', 'Vidéosurveillance et Wi-Fi professionnel',
            ][$i],
        ])]);

        $sup = collect([
            'froid' => ['name' => 'Guangdong Cooling Tech (usine)', 'contact_name' => 'M. Chen', 'phone' => '+86 20 0000 0000', 'email' => 'export@cooling.example', 'country' => 'Chine', 'address' => 'Guangzhou'],
            'electro' => ['name' => 'Ouest Afrique Import', 'contact_name' => 'M. Diallo', 'phone' => '+225 27 20 21 22 23', 'email' => 'commandes@oai.example', 'country' => 'Côte d\'Ivoire', 'address' => 'Abidjan, Zone 4'],
            'it' => ['name' => 'Bureau & Informatique Distribution', 'contact_name' => 'Mme Bamba', 'phone' => '+225 07 08 09 10 11', 'email' => 'ventes@bid.example', 'country' => 'Côte d\'Ivoire', 'address' => 'Abidjan Plateau'],
            'solaire' => ['name' => 'Soleil & Sécurité Pro', 'contact_name' => 'M. Touré', 'phone' => '+225 05 06 07 08 09', 'email' => 'pro@soleil-securite.example', 'country' => 'Côte d\'Ivoire', 'address' => 'Abidjan Marcory'],
        ])->map(fn ($s) => Supplier::create($s));

        $img = fn (string $id) => "https://images.unsplash.com/photo-{$id}?w=800&q=80&auto=format&fit=crop";

        // [catégorie, désignation, marque, modèle, réf., prix de vente, stock, seuil, garantie (mois), n° série, fournisseur, photo, caractéristiques]
        $items = [
            ['Climatisation', 'Climatiseur split 1 CV', 'ATL Electronics', 'AC09', 'ATL-AC09', 185000, 15, 4, 24, true, 'froid', '1762341123870-d706f257a12e', "Puissance : 9 000 BTU (1 CV)\nSurface : jusqu'à 15 m²\nGaz : R410A\nTélécommande : oui"],
            ['Climatisation', 'Climatiseur split 1,5 CV Inverter', 'ATL Electronics', 'AC12-INV', 'ATL-AC12INV', 265000, 10, 4, 24, true, 'froid', '1718203862467-c33159fdc504', "Puissance : 12 000 BTU (1,5 CV)\nSurface : jusqu'à 25 m²\nGaz : R32\nTechnologie : Inverter"],
            ['Climatisation', 'Climatiseur split 2 CV', 'ATL Electronics', 'AC18', 'ATL-AC18', 345000, 6, 3, 24, true, 'froid', '1776860150250-757406c52438', "Puissance : 18 000 BTU (2 CV)\nSurface : jusqu'à 35 m²\nGaz : R410A"],
            ['Climatisation', 'Climatiseur split 3 CV Inverter', 'ATL Electronics', 'AC24-INV', 'ATL-AC24INV', 465000, 3, 3, 24, true, 'froid', '1718203862467-c33159fdc504', "Puissance : 24 000 BTU (3 CV)\nSurface : jusqu'à 45 m²\nGaz : R32\nTechnologie : Inverter"],
            ['TV & audio', 'Téléviseur LED 43" Full HD', 'ATL Electronics', 'TV43', 'ATL-TV43', 175000, 12, 4, 12, true, 'electro', '1567690187548-f07b1d7bf5a9', "Taille : 43 pouces\nRésolution : 1920 × 1080\nTNT : DVB-T2\nPorts : 2 HDMI, 2 USB"],
            ['TV & audio', 'Smart TV 55" 4K UHD', 'ATL Electronics', 'TV55S', 'ATL-TV55S', 395000, 5, 3, 12, true, 'electro', '1646861039459-fd9e3aabf3fb', "Taille : 55 pouces\nRésolution : 3840 × 2160\nSystème : Android TV\nWi-Fi : oui"],
            ['TV & audio', 'Barre de son 2.1 Bluetooth', 'ATL Electronics', 'SB21', 'ATL-SB21', 85000, 9, 3, 12, false, 'electro', '1604914416956-38b08c516877', "Puissance : 120 W\nCaisson de basses : sans fil\nConnexions : Bluetooth, HDMI ARC"],
            ['Électroménager', 'Réfrigérateur américain 500 L', 'ATL Electronics', 'RF500', 'ATL-RF500', 520000, 4, 2, 24, true, 'electro', '1721613877687-c9099b698faa', "Volume : 500 L\nClasse énergie : A+\nFroid : No Frost"],
            ['Électroménager', 'Congélateur coffre 300 L', 'ATL Electronics', 'CF300', 'ATL-CF300', 215000, 7, 3, 24, true, 'electro', '1487560227971-981afbe1c020', "Volume : 300 L\nAutonomie en cas de coupure : 30 h"],
            ['Électroménager', 'Machine à laver 7 kg', 'ATL Electronics', 'WM7', 'ATL-WM7', 235000, 0, 2, 24, true, 'electro', '1626806819282-2c1dc01a5e0c', "Capacité : 7 kg\nEssorage : 1200 tr/min\nProgrammes : 15"],
            ['Électroménager', 'Ventilateur sur pied 16"', 'ATL Electronics', 'FN16', 'ATL-FN16', 22000, 40, 10, 6, false, 'electro', '1665298455913-dd43714f5ad1', "Diamètre : 40 cm\nVitesses : 3\nPuissance : 45 W"],
            ['Informatique', 'Ordinateur portable 15,6" Core i5', 'HP', '250 G10', 'HP-250-G10', 425000, 8, 3, 12, true, 'it', '1496181133206-80ce9b88a853', "Processeur : Intel Core i5 13e gén.\nMémoire : 8 Go\nStockage : SSD 512 Go\nÉcran : 15,6\" Full HD"],
            ['Informatique', 'Imprimante multifonction laser', 'Canon', 'MF3010', 'CAN-MF3010', 145000, 5, 2, 12, true, 'it', '1612815154858-60aa4c59eaa6', "Vitesse : 18 pages/min\nConnexion : USB"],
            ['Informatique', 'Onduleur 1500 VA', 'APC', 'BX1500MI', 'APC-BX1500', 98000, 12, 4, 24, false, 'it', '1716062890647-60feae0609d0', "Puissance : 1500 VA / 900 W\nPrises : 4"],
            ['Énergie solaire', 'Panneau solaire 450 W monocristallin', 'Jinko', 'JKM450M', 'JKO-450M', 115000, 30, 10, 120, false, 'solaire', '1558449028-b53a39d100fc', "Puissance : 450 Wc\nRendement : 20,8 %"],
            ['Énergie solaire', 'Onduleur hybride 5 kW', 'Growatt', 'SPF 5000 ES', 'GRW-SPF5000', 650000, 4, 2, 24, true, 'solaire', '1780445392417-68b9dccc45f2', "Puissance : 5 kW\nTension batterie : 48 V"],
            ['Énergie solaire', 'Batterie lithium 48 V 100 Ah', 'Pylontech', 'US5000', 'PYL-US5000', 1150000, 2, 2, 60, true, 'solaire', '1592318348310-f31b61a931c8', "Capacité : 4,8 kWh\nCycles : 6000"],
            ['Sécurité & réseau', 'Kit vidéosurveillance 4 caméras', 'Hikvision', 'KIT-4CH', 'HIK-KIT4CH', 285000, 7, 3, 12, false, 'solaire', '1496368077930-c1e31b4e5b44', "Caméras : 4 × 2 MP\nEnregistreur : 4 voies\nDisque : 1 To"],
            ['Sécurité & réseau', 'Caméra IP dôme 4 MP', 'Dahua', 'IPC-HDW1431', 'DAH-HDW1431', 45000, 20, 6, 12, false, 'solaire', '1528312635006-8ea0bc49ec63', "Résolution : 4 MP\nVision nocturne : 30 m"],
            ['Sécurité & réseau', 'Point d\'accès Wi-Fi 6 plafonnier', 'Ubiquiti', 'U6-Lite', 'UBI-U6LITE', 89000, 14, 4, 12, false, 'it', '1606904825846-647eb07f5be2', "Norme : Wi-Fi 6\nAlimentation : PoE"],
        ];

        foreach ($items as $i => [$cat, $title, $brand, $model, $ref, $price, $qty, $threshold, $warranty, $serial, $supKey, $photo, $specs]) {
            $buy = (int) (round($price * 0.74 / 500) * 500);
            $product = Product::create([
                'reference' => $ref, 'title' => $title, 'brand' => $brand, 'model' => $model,
                'barcode' => '61'.str_pad((string) (100000000 + $i * 7919), 11, '0', STR_PAD_LEFT),
                'category_id' => $cats[$cat]->id, 'supplier_id' => $sup[$supKey]->id,
                'purchase_price' => $buy, 'sale_price' => $price, 'alert_threshold' => $threshold,
                'warranty_months' => $warranty, 'track_serial' => $serial, 'specs' => $specs,
                'image_url' => $img($photo), 'location' => 'Dépôt A – allée '.$cats[$cat]->position,
            ]);
            if ($ref === 'ATL-TV43') {
                // Un téléviseur vendu il y a 14 mois (garantie expirée) pour montrer la vérification SAV
                $old = now()->subMonths(14);
                $stock->entry($product, 1, $admin, ['store_id' => $siege->id, 'supplier_id' => $sup[$supKey]->id, 'unit_price' => $buy, 'reason' => 'Arrivage'])
                    ->forceFill(['created_at' => $old->copy()->subMonth()])->save();
                $sale = $stock->sell([['product_id' => $product->id, 'quantity' => 1, 'serials' => 'ATL2400017']], $cashier, [
                    'payment_method' => 'especes', 'amount_paid' => $price, 'customer_name' => 'Fatou Diabaté', 'customer_phone' => phone_ci('0701020304'),
                ]);
                $sale->forceFill(['created_at' => $old, 'updated_at' => $old])->save();
                $sale->items()->update(['created_at' => $old, 'warranty_until' => $old->copy()->addMonths(12)->toDateString()]);
                StockMovement::where('sale_id', $sale->id)->update(['created_at' => $old]);
            }
            $initial = $qty;
            if ($initial === 0) {
                continue;
            }
            $stock->entry($product, $initial, $admin, [
                'store_id' => $siege->id, 'supplier_id' => $sup[$supKey]->id, 'unit_price' => $buy, 'reason' => 'Stock initial – arrivage conteneur',
            ]);
        }

        StockMovement::where('created_at', '>', now()->subDay())->update(['created_at' => now()->subDays(8)->setTime(9, 0)]);

        // Une semaine de ventes pour alimenter le tableau de bord, les rapports et la page Garanties
        $clients = [['Fatou Diabaté', '0701020304'], ['Jean-Marc N\'Dri', '0505060708'], ['Hôtel Les Palmiers', '0707080910'], [null, null], [null, null], ['Koffi Yao', '0102030405']];
        $seq = 0;
        foreach (range(6, 0) as $daysAgo) {
            foreach (range(1, mt_rand(2, 4)) as $n) {
                $sellable = Product::where('quantity', '>', 4)->get();
                $lines = $sellable->shuffle()->take(mt_rand(1, 2))->map(function (Product $p) use (&$seq) {
                    $q = $p->sale_price > 200000 ? 1 : mt_rand(1, 2);
                    $serials = $p->track_serial ? collect(range(1, $q))->map(function () use ($p, &$seq) {
                        return strtoupper(Str::before($p->reference, '-')).'26'.str_pad((string) ++$seq, 5, '0', STR_PAD_LEFT);
                    })->implode(' ') : null;

                    return ['product_id' => $p->id, 'quantity' => $q, 'serials' => $serials];
                })->values()->all();
                [$name, $phone] = $clients[array_rand($clients)];
                $sale = $stock->sell($lines, $cashier, [
                    'payment_method' => collect(['especes', 'mobile_money', 'especes', 'carte'])->random(),
                    'discount' => 0, 'customer_name' => $name, 'customer_phone' => phone_ci($phone),
                ]);
                $at = now()->subDays($daysAgo)->setTime(mt_rand(8, 18), mt_rand(0, 59));
                $sale->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
                $sale->items()->update(['created_at' => $at]);
                StockMovement::where('sale_id', $sale->id)->update(['created_at' => $at]);
            }
        }

        // Quelques sorties hors vente et un inventaire pour alimenter les bilans
        $manager = User::where('role', 'gestionnaire')->first();
        $at = fn ($d, $h) => now()->subDays($d)->setTime($h, 15);
        $byRef = fn ($ref) => Product::where('reference', $ref)->first();
        foreach ([['ATL-FN16', 2, 'Casse / produit endommagé – carton écrasé', 5], ['DAH-HDW1431', 1, 'Échange SAV – ticket SAV-0042', 3], ['ATL-SB21', 1, 'Démonstration / exposition – showroom', 2]] as [$ref, $q, $reason, $d]) {
            $m = $stock->exit($byRef($ref), $q, $manager, $reason);
            $m->forceFill(['created_at' => $at($d, 16)])->save();
        }
        foreach ([['ATL-FN16', -1], ['UBI-U6LITE', -1], ['JKO-450M', 2]] as [$ref, $delta]) {
            $p = $byRef($ref)->fresh();
            $m = $stock->adjust($p, $p->quantity + $delta, $manager, 'Inventaire du '.now()->subDay()->format('d/m/Y'));
            $m?->forceFill(['created_at' => $at(1, 18)])->save();
        }

    }
}
