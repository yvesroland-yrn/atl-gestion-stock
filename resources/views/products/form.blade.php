@extends('layouts.app')
@section('title', $product->exists ? 'Modifier l\'article' : 'Nouvel article')
@if($product->exists)@section('subtitle', $product->title)@endif
@section('content')
<form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="max-w-5xl space-y-5" x-data="{ img: @js(old('image_url', $product->image_url)) }">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <section class="panel">
        <h2 class="section-title mb-4">Identification</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="sm:col-span-2 lg:col-span-3"><label class="label" for="title">Désignation *</label><input class="input" id="title" name="title" value="{{ old('title', $product->title) }}" placeholder="ex. Climatiseur split 1,5 CV Inverter" required></div>
            <div>
                <label class="label" for="brand">Marque</label>
                <input class="input" id="brand" name="brand" list="brands" value="{{ old('brand', $product->brand) }}">
                <datalist id="brands">@foreach($brands as $b)<option value="{{ $b }}">@endforeach</datalist>
            </div>
            <div><label class="label" for="model">Modèle</label><input class="input" id="model" name="model" value="{{ old('model', $product->model) }}" placeholder="ex. AC12-INV"></div>
            <div><label class="label" for="reference">Référence interne *</label><input class="input font-mono" id="reference" name="reference" value="{{ old('reference', $product->reference) }}" placeholder="ex. ATL-AC12INV" required></div>
            <div><label class="label" for="barcode">Code-barres (EAN)</label><input class="input font-mono" id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}" inputmode="numeric"></div>
            <div>
                <label class="label" for="category_id">Catégorie</label>
                <select class="input" id="category_id" name="category_id"><option value="">—</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="label" for="supplier_id">Fournisseur</label>
                <select class="input" id="supplier_id" name="supplier_id"><option value="">—</option>
                    @foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id) == $s->id)>{{ $s->name }}</option>@endforeach
                </select>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2 class="section-title mb-4">Prix, stock et garantie</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @if(auth()->user()->isAdmin())
                <div><label class="label" for="purchase_price">Prix d'achat (FCFA) *</label><input class="input" id="purchase_price" type="number" min="0" step="500" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" required></div>
            @endif
            <div><label class="label" for="sale_price">Prix de vente (FCFA) *</label><input class="input" id="sale_price" type="number" min="0" step="500" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" required></div>
            <div><label class="label" for="alert_threshold">Seuil d'alerte *</label><input class="input" id="alert_threshold" type="number" min="0" name="alert_threshold" value="{{ old('alert_threshold', $product->alert_threshold) }}" required></div>
            <div>
                <label class="label" for="warranty_months">Garantie</label>
                <select class="input" id="warranty_months" name="warranty_months">
                    @foreach([0 => 'Sans garantie', 3 => '3 mois', 6 => '6 mois', 12 => '1 an', 24 => '2 ans', 36 => '3 ans', 60 => '5 ans', 120 => '10 ans'] as $m => $label)
                        <option value="{{ $m }}" @selected((int) old('warranty_months', $product->warranty_months) === $m)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="label" for="location">Emplacement (entrepôt / rayon)</label><input class="input" id="location" name="location" value="{{ old('location', $product->location) }}" placeholder="ex. Dépôt A – allée 3"></div>
            @unless($product->exists)
                <div><label class="label" for="initial_quantity">Stock initial</label><input class="input" id="initial_quantity" type="number" min="0" name="initial_quantity" value="{{ old('initial_quantity', 0) }}"><p class="text-xs text-slate-500 mt-1">Enregistré comme une entrée de stock.</p></div>
            @endunless
            <label class="sm:col-span-2 lg:col-span-3 flex items-start gap-3 rounded-lg border border-slate-200 p-3 cursor-pointer hover:bg-slate-50">
                <input type="hidden" name="track_serial" value="0">
                <input type="checkbox" name="track_serial" value="1" class="mt-0.5 w-4 h-4 accent-brand-700" @checked(old('track_serial', $product->track_serial))>
                <span class="text-sm"><span class="font-medium text-slate-900">Suivre les numéros de série</span><span class="block text-slate-500">Le caissier saisit le n° de série de chaque appareil vendu (climatiseurs, TV, réfrigérateurs…). Il sert ensuite pour la garantie et le SAV.</span></span>
            </label>
        </div>
        @if($product->exists)<p class="text-xs text-slate-500 mt-4">La quantité en stock ({{ $product->quantity }}) se modifie uniquement par une entrée, une sortie ou un inventaire.</p>@endif
    </section>

    <section class="panel">
        <h2 class="section-title mb-4">Fiche technique</h2>
        <div class="grid lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 space-y-4">
                <div><label class="label" for="specs">Caractéristiques <span class="font-normal text-slate-500">(une par ligne, « Libellé : valeur »)</span></label><textarea class="input font-mono text-xs" id="specs" rows="6" name="specs" placeholder="Puissance : 12 000 BTU (1,5 CV)&#10;Surface : jusqu'à 25 m²&#10;Gaz : R32">{{ old('specs', $product->specs) }}</textarea></div>
                <div><label class="label" for="description">Description</label><textarea class="input" id="description" rows="3" name="description">{{ old('description', $product->description) }}</textarea></div>
            </div>
            <div>
                <label class="label" for="image_url">Photo (lien https)</label>
                <input class="input" id="image_url" name="image_url" x-model="img" placeholder="https://…">
                <div class="mt-3 aspect-[4/3] rounded-lg bg-slate-100 ring-1 ring-slate-200 overflow-hidden grid place-items-center text-xs text-slate-400">
                    <template x-if="img"><img :src="img" alt="Aperçu" class="w-full h-full object-cover"></template>
                    <span x-show="!img">Aperçu de la photo</span>
                </div>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap gap-2">
        <button class="btn-primary">Enregistrer</button>
        <a href="{{ $product->exists ? route('products.show', $product) : route('products.index') }}" class="btn-light">Annuler</a>
    </div>
</form>
@endsection
