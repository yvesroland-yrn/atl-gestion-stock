<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Éditions imprimables (A4 / PDF) et exportables (CSV pour Excel) :
 * état du stock, synthèse des mouvements, bilan des entrées, des sorties et des inventaires.
 */
class EditionController extends Controller
{
    public const TYPES = [
        'etat-du-stock' => ['État du stock', 'Quantités, prix et valeur de chaque article à ce jour, par catégorie.', false],
        'synthese' => ['Synthèse des mouvements', 'Par article : stock de début, entrées, ventes, sorties, ajustements et stock de fin.', true],
        'sorties' => ['Bilan des sorties', 'Articles sortis sur la période : ventes et sorties hors vente (casse, retour, SAV…).', true],
        'entrees' => ['Bilan des entrées', 'Arrivages et livraisons fournisseurs reçus sur la période.', true],
        'inventaires' => ['Bilan des inventaires', 'Écarts constatés lors des inventaires : manquants, excédents et leur valeur.', true],
    ];

    public function index()
    {
        return view('editions.index', [
            'types' => self::TYPES,
            'categories' => Category::orderBy('position')->orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, string $type)
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        [$from, $to] = $this->period($request);
        $category = $request->integer('category') ? Category::find($request->integer('category')) : null;
        $admin = $request->user()->isAdmin();

        $report = match ($type) {
            'etat-du-stock' => $this->stockState($category, $request->boolean('in_stock'), $admin),
            'synthese' => $this->summary($from, $to, $category),
            'sorties' => $this->exits($from, $to, $category),
            'entrees' => $this->entries($from, $to, $category, $admin),
            'inventaires' => $this->inventories($from, $to, $category, $admin),
        };

        [$title, $description, $usesPeriod] = self::TYPES[$type];
        $meta = compact('type', 'title', 'usesPeriod', 'from', 'to', 'category');

        if ($request->query('format') === 'csv') {
            return $this->csv($meta, $report);
        }

        return view('editions.show', $meta + ['report' => $report, 'user' => $request->user()]);
    }

    /** État du stock à date, groupé par catégorie. */
    private function stockState(?Category $category, bool $inStockOnly, bool $admin): array
    {
        $products = Product::with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($inStockOnly, fn ($q) => $q->where('quantity', '>', 0))
            ->get()
            ->sortBy([fn ($a, $b) => ($a->category?->position ?? 99) <=> ($b->category?->position ?? 99), ['title', 'asc']]);

        $columns = ['Référence', 'Désignation', 'Marque', 'Emplacement', 'Qté'];
        if ($admin) {
            array_push($columns, 'P.U. achat', 'Valeur achat');
        }
        array_push($columns, 'P.U. vente', 'Valeur vente');

        $groups = $products->groupBy(fn ($p) => $p->category?->name ?? 'Sans catégorie')->map(function (Collection $items) use ($admin) {
            $rows = $items->map(function (Product $p) use ($admin) {
                $row = [$p->reference, $p->title, $p->brand, $p->location, $p->quantity];
                if ($admin) {
                    array_push($row, $p->purchase_price, $p->quantity * $p->purchase_price);
                }
                array_push($row, $p->sale_price, $p->quantity * $p->sale_price);

                return $row;
            })->values()->all();

            return ['rows' => $rows, 'totals' => $this->sumColumns($rows, $admin ? [4, 6, 8] : [4, 6])];
        });

        $all = $groups->flatMap(fn ($g) => $g['rows'])->all();

        return [
            'columns' => $columns,
            'money' => $admin ? [5, 6, 7, 8] : [5, 6],
            'groups' => $groups->all(),
            'totals' => $this->sumColumns($all, $admin ? [4, 6, 8] : [4, 6]),
            'summary' => array_filter([
                'Articles' => count($all),
                'Unités en stock' => array_sum(array_column($all, 4)),
                'Valeur au prix d\'achat' => $admin ? fcfa(array_sum(array_column($all, 6))) : null,
                'Valeur au prix de vente' => fcfa(array_sum(array_column($all, $admin ? 8 : 6))),
                'Articles en rupture' => $products->where('quantity', 0)->count(),
            ], fn ($v) => $v !== null),
        ];
    }

    /** Par article : stock début, entrées, ventes, sorties, ajustements, stock fin. */
    private function summary(Carbon $from, Carbon $to, ?Category $category): array
    {
        $products = Product::when($category, fn ($q) => $q->where('category_id', $category->id))->orderBy('title')->get();
        $moves = StockMovement::whereBetween('created_at', [$from, $to])->whereIn('product_id', $products->pluck('id'))
            ->get()->groupBy('product_id');

        $rows = [];
        foreach ($products as $p) {
            $m = $moves->get($p->id, collect());
            $before = StockMovement::where('product_id', $p->id)->where('created_at', '<', $from)->orderByDesc('created_at')->orderByDesc('id')->value('stock_after') ?? 0;
            $entries = (int) $m->where('type', 'entree')->sum('quantity');
            $sales = -(int) $m->whereIn('type', ['vente', 'annulation'])->sum('quantity');
            $exits = -(int) $m->where('type', 'sortie')->sum('quantity');
            $adjust = (int) $m->where('type', 'ajustement')->sum('quantity');
            $end = $before + $entries - $sales - $exits + $adjust;
            if ($m->isEmpty() && $before === 0) {
                continue;
            }
            $rows[] = [$p->reference, $p->title, $before, $entries, $sales, $exits, $adjust, $end, $end * $p->sale_price];
        }

        return [
            'columns' => ['Référence', 'Désignation', 'Stock début', 'Entrées', 'Ventes', 'Sorties', 'Ajust.', 'Stock fin', 'Valeur fin (vente)'],
            'money' => [8],
            'signed' => [6],
            'groups' => ['' => ['rows' => $rows, 'totals' => null]],
            'totals' => $this->sumColumns($rows, [2, 3, 4, 5, 6, 7, 8]),
            'summary' => [
                'Articles' => count($rows),
                'Unités entrées' => array_sum(array_column($rows, 3)),
                'Unités vendues' => array_sum(array_column($rows, 4)),
                'Sorties hors vente' => array_sum(array_column($rows, 5)),
            ],
        ];
    }

    /** Ventes nettes et sorties hors vente par article, puis le détail des sorties hors vente. */
    private function exits(Carbon $from, Carbon $to, ?Category $category): array
    {
        $moves = StockMovement::with('product', 'user')
            ->whereIn('type', ['vente', 'annulation', 'sortie'])
            ->whereBetween('created_at', [$from, $to])
            ->when($category, fn ($q) => $q->whereHas('product', fn ($p) => $p->where('category_id', $category->id)))
            ->orderBy('created_at')->get();

        $rows = $moves->groupBy('product_id')->map(function (Collection $m) {
            $p = $m->first()->product;
            $sold = -(int) $m->whereIn('type', ['vente', 'annulation'])->sum('quantity');
            $revenue = (int) $m->where('type', 'vente')->sum(fn ($x) => -$x->quantity * ($x->unit_price ?? $p->sale_price))
                - (int) $m->where('type', 'annulation')->sum(fn ($x) => $x->quantity * $p->sale_price);
            $other = -(int) $m->where('type', 'sortie')->sum('quantity');

            return [$p->reference, $p->title, $sold, $revenue, $other, $sold + $other, $other * $p->purchase_price];
        })->filter(fn ($r) => $r[5] !== 0)->sortByDesc(5)->values()->all();

        $details = $moves->where('type', 'sortie')->map(fn ($x) => [
            $x->created_at->format('d/m/Y H:i'), $x->product->title, -$x->quantity, $x->reason, $x->user?->name,
        ])->values()->all();

        return [
            'columns' => ['Référence', 'Désignation', 'Qté vendue', 'Chiffre d\'affaires', 'Sorties hors vente', 'Total sorti', 'Perte (prix d\'achat)'],
            'money' => [3, 6],
            'groups' => ['Récapitulatif par article' => ['rows' => $rows, 'totals' => null]],
            'totals' => $this->sumColumns($rows, [2, 3, 4, 5, 6]),
            'detail' => ['title' => 'Détail des sorties hors vente', 'columns' => ['Date', 'Article', 'Qté', 'Motif', 'Par'], 'rows' => $details],
            'summary' => [
                'Unités vendues' => array_sum(array_column($rows, 2)),
                'Chiffre d\'affaires' => fcfa(array_sum(array_column($rows, 3))),
                'Sorties hors vente' => array_sum(array_column($rows, 4)),
                'Valeur des pertes' => fcfa(array_sum(array_column($rows, 6))),
            ],
        ];
    }

    private function entries(Carbon $from, Carbon $to, ?Category $category, bool $admin): array
    {
        $rows = StockMovement::with('product', 'supplier', 'user')->where('type', 'entree')
            ->whereBetween('created_at', [$from, $to])
            ->when($category, fn ($q) => $q->whereHas('product', fn ($p) => $p->where('category_id', $category->id)))
            ->orderBy('created_at')->get()
            ->map(function ($x) use ($admin) {
                $row = [$x->created_at->format('d/m/Y'), $x->product->title, $x->supplier?->name, $x->reason, $x->quantity];
                if ($admin) {
                    $price = $x->unit_price ?? $x->product->purchase_price;
                    array_push($row, $price, $x->quantity * $price);
                }

                return $row;
            })->all();

        return [
            'columns' => array_merge(['Date', 'Article', 'Fournisseur', 'Bon / conteneur', 'Qté'], $admin ? ['P.U. achat', 'Valeur'] : []),
            'money' => $admin ? [5, 6] : [],
            'groups' => ['' => ['rows' => $rows, 'totals' => null]],
            'totals' => $this->sumColumns($rows, $admin ? [4, 6] : [4]),
            'summary' => array_filter([
                'Réceptions' => count($rows),
                'Unités reçues' => array_sum(array_column($rows, 4)),
                'Valeur reçue (achat)' => $admin ? fcfa(array_sum(array_column($rows, 6))) : null,
            ], fn ($v) => $v !== null),
        ];
    }

    private function inventories(Carbon $from, Carbon $to, ?Category $category, bool $admin): array
    {
        $moves = StockMovement::with('product', 'user')->where('type', 'ajustement')
            ->whereBetween('created_at', [$from, $to])
            ->when($category, fn ($q) => $q->whereHas('product', fn ($p) => $p->where('category_id', $category->id)))
            ->orderBy('created_at')->get();

        $price = fn ($x) => $admin ? $x->product->purchase_price : $x->product->sale_price;
        $rows = $moves->map(fn ($x) => [
            $x->created_at->format('d/m/Y H:i'), $x->product->reference, $x->product->title,
            $x->stock_after - $x->quantity, $x->stock_after, $x->quantity, $x->quantity * $price($x), $x->user?->name,
        ])->all();

        $missing = $moves->where('quantity', '<', 0);
        $surplus = $moves->where('quantity', '>', 0);

        return [
            'columns' => ['Date', 'Référence', 'Article', 'Théorique', 'Compté', 'Écart', 'Valeur écart', 'Par'],
            'money' => [6],
            'signed' => [5, 6],
            'groups' => ['' => ['rows' => $rows, 'totals' => null]],
            'totals' => $this->sumColumns($rows, [5, 6]),
            'summary' => [
                'Articles ajustés' => count($rows),
                'Unités manquantes' => -$missing->sum('quantity'),
                'Unités en excédent' => $surplus->sum('quantity'),
                'Écart net ('.($admin ? 'prix d\'achat' : 'prix de vente').')' => fcfa($moves->sum(fn ($x) => $x->quantity * $price($x))),
            ],
        ];
    }

    /** @return array<int, int|null> */
    private function sumColumns(array $rows, array $indexes): array
    {
        $totals = [];
        foreach ($indexes as $i) {
            $totals[$i] = array_sum(array_map(fn ($r) => (int) ($r[$i] ?? 0), $rows));
        }

        return $totals;
    }

    private function csv(array $meta, array $report)
    {
        $name = $meta['type'].'_'.($meta['usesPeriod'] ? $meta['from']->format('Ymd').'_'.$meta['to']->format('Ymd') : now()->format('Ymd')).'.csv';

        return response()->streamDownload(function () use ($meta, $report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ATL Electronics – '.$meta['title']], ';');
            fputcsv($out, [$meta['usesPeriod'] ? 'Du '.$meta['from']->format('d/m/Y').' au '.$meta['to']->format('d/m/Y') : 'Au '.now()->format('d/m/Y H:i')], ';');
            if ($meta['category']) {
                fputcsv($out, ['Catégorie : '.$meta['category']->name], ';');
            }
            fputcsv($out, [], ';');
            fputcsv($out, array_merge(count($report['groups']) > 1 ? ['Catégorie'] : [], $report['columns']), ';');
            foreach ($report['groups'] as $group => $g) {
                foreach ($g['rows'] as $row) {
                    fputcsv($out, array_merge(count($report['groups']) > 1 ? [$group] : [], $row), ';');
                }
            }
            $total = array_fill(0, count($report['columns']), '');
            $total[0] = 'TOTAL';
            foreach ($report['totals'] as $i => $v) {
                $total[$i] = $v;
            }
            fputcsv($out, array_merge(count($report['groups']) > 1 ? [''] : [], $total), ';');
            if (! empty($report['detail']['rows'])) {
                fputcsv($out, [], ';');
                fputcsv($out, [$report['detail']['title']], ';');
                fputcsv($out, $report['detail']['columns'], ';');
                foreach ($report['detail']['rows'] as $row) {
                    fputcsv($out, $row, ';');
                }
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: Carbon, 1: Carbon} */
    private function period(Request $request): array
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now();

        return [Carbon::parse($from)->startOfDay(), Carbon::parse($to)->endOfDay()];
    }
}
