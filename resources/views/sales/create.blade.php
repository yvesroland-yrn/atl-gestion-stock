@extends('layouts.app')
@section('title', 'Caisse')
@section('subtitle', 'Nouvelle vente au comptoir')
@section('content')
<div x-data="pos(@js($products))" class="grid grid-cols-1 lg:grid-cols-5 gap-4 sm:gap-6 items-start">
    <section class="lg:col-span-3 card p-3 sm:p-4 min-w-0">
        <div class="relative">
            <svg viewBox="0 0 24 24" class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input x-model="search" x-ref="search" @keydown.enter.prevent="addFirst()" class="input h-12! pl-10 text-base" placeholder="Article, marque, modèle, référence ou code-barres puis Entrée" aria-label="Rechercher un article" autofocus>
        </div>
        <div class="mt-3 flex gap-2 overflow-x-auto no-scrollbar">
            <button type="button" class="badge h-8 px-3 ring-1" :class="cat === '' ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white text-slate-700 ring-slate-200 hover:ring-brand-300'" @click="cat = ''">Tout</button>
            <template x-for="c in cats" :key="c">
                <button type="button" class="badge h-8 px-3 ring-1"  :class="cat === c ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white text-slate-700 ring-slate-200 hover:ring-brand-300'" @click="cat = c" x-text="c"></button>
            </template>
        </div>
        <div class="mt-3 max-h-[65vh] overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-2">
            <template x-for="p in filtered" :key="p.id">
                <button type="button" @click="add(p)" class="min-w-0 flex items-center gap-3 p-2.5 text-left rounded-lg border border-slate-200 hover:border-brand-300 hover:bg-brand-50/50 transition-colors">
                    <span class="w-12 h-12 shrink-0 rounded-lg bg-slate-100 overflow-hidden grid place-items-center">
                        <template x-if="p.image_url"><img :src="p.image_url" alt="" class="w-full h-full object-cover" loading="lazy"></template>
                        <svg x-show="!p.image_url" viewBox="0 0 24 24" class="w-6 h-6 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-medium text-slate-900 truncate" x-text="p.title"></span>
                        <span class="block text-xs text-slate-500 truncate" x-text="[p.brand, p.reference].filter(Boolean).join(' · ')"></span>
                        <span class="flex items-center justify-between gap-2 mt-0.5"><span class="text-sm font-semibold text-brand-800" x-text="money(p.sale_price)"></span><span class="text-xs text-slate-500 whitespace-nowrap" x-text="'Stock ' + p.quantity"></span></span>
                    </span>
                </button>
            </template>
            <p x-show="filtered.length === 0" class="sm:col-span-2 text-sm text-slate-500 p-6 text-center">Aucun article disponible.</p>
        </div>
    </section>

    <form method="POST" action="{{ route('sales.store') }}" class="lg:col-span-2 card p-4 sm:p-5 flex flex-col gap-4 lg:sticky lg:top-24" @submit="submitting = true">
        @csrf
        <div class="flex items-center justify-between"><h2 class="section-title">Panier</h2><span class="count-badge" x-text="cart.length + ' article(s)'"></span></div>
        <div class="divide-y divide-slate-100 -mx-1" x-show="cart.length">
            <template x-for="(line, i) in cart" :key="line.id">
                <div class="py-3 px-1">
                    <input type="hidden" :name="`items[${i}][product_id]`" :value="line.id">
                    <div class="flex items-start gap-2">
                        <div class="flex-1 min-w-0"><p class="text-sm font-medium truncate" x-text="line.title"></p><p class="text-xs text-slate-500" x-text="money(line.sale_price) + (line.warranty_months ? ' · garantie ' + line.warranty_months + ' mois' : '')"></p></div>
                        <button type="button" class="p-1 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50" @click="cart.splice(i, 1)" aria-label="Retirer"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
                    </div>
                    <div class="flex items-center justify-between gap-2 mt-2">
                        <div class="inline-flex items-center rounded-lg border border-slate-300">
                            <button type="button" class="w-9 h-9 text-lg text-slate-600 hover:bg-slate-50 rounded-l-lg" @click="line.qty = Math.max(1, line.qty - 1)" aria-label="Moins">−</button>
                            <input type="number" min="1" :max="line.quantity" class="w-12 h-9 text-center text-sm border-x border-slate-300 focus:outline-none" :name="`items[${i}][quantity]`" x-model.number="line.qty" aria-label="Quantité">
                            <button type="button" class="w-9 h-9 text-lg text-slate-600 hover:bg-slate-50 rounded-r-lg" @click="line.qty = Math.min(line.quantity, line.qty + 1)" aria-label="Plus">+</button>
                        </div>
                        <span class="text-sm font-semibold tabular-nums" x-text="money(line.sale_price * line.qty)"></span>
                    </div>
                    <template x-if="line.track_serial">
                        <div class="mt-2">
                            <label class="text-xs font-medium text-slate-600" :for="`serials-${i}`">N° de série (<span x-text="line.qty"></span>, séparés par une virgule ou un espace) *</label>
                            <textarea :id="`serials-${i}`" rows="1" class="input h-auto! py-2 mt-1 font-mono text-xs uppercase" :name="`items[${i}][serials]`" x-model="line.serials" required placeholder="SN123456…"></textarea>
                            <p class="text-xs mt-1" :class="serialCount(line) === line.qty ? 'text-emerald-700' : 'text-amber-700'" x-text="serialCount(line) + ' / ' + line.qty + ' saisi(s)'"></p>
                        </div>
                    </template>
                </div>
            </template>
        </div>
        <p x-show="!cart.length" class="text-sm text-slate-500 rounded-lg border border-dashed border-slate-300 p-6 text-center">Touchez un article pour l'ajouter au panier.</p>

        <div class="grid grid-cols-2 gap-3">
            <div><label class="label" for="customer_name">Client</label><input class="input" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Facultatif"></div>
            <div><label class="label" for="customer_phone">Téléphone</label><input class="input" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" inputmode="tel" placeholder="07 00 00 00 00"></div>
            <div><label class="label" for="discount">Remise (FCFA)</label><input class="input" id="discount" type="number" min="0" step="500" name="discount" x-model.number="discount"></div>
            <div>
                <label class="label" for="payment_method">Paiement</label>
                <select class="input" id="payment_method" name="payment_method" x-model="method">
                    @foreach($paymentMethods as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
                </select>
            </div>
            <div class="col-span-2" x-show="method === 'especes'"><label class="label" for="amount_paid">Montant reçu (FCFA)</label><input class="input" id="amount_paid" type="number" min="0" name="amount_paid" x-model.number="paid"></div>
        </div>
        <p class="text-xs text-slate-500 -mt-2">Le téléphone permet de retrouver la vente pour la garantie.</p>

        <div class="bg-slate-50 rounded-lg p-4 space-y-1.5 text-sm tabular-nums">
            <div class="flex justify-between"><span class="text-slate-600">Sous-total</span><span x-text="money(subtotal)"></span></div>
            <div class="flex justify-between"><span class="text-slate-600">Remise</span><span x-text="'− ' + money(Math.min(discount || 0, subtotal))"></span></div>
            <div class="flex justify-between text-lg font-bold pt-2 border-t border-slate-200"><span>Total</span><span x-text="money(total)"></span></div>
            <div class="flex justify-between text-emerald-700 font-medium" x-show="method === 'especes' && paid >= total && cart.length"><span>Monnaie à rendre</span><span x-text="money(paid - total)"></span></div>
        </div>
        <button class="btn-primary h-12! text-base" :disabled="!cart.length || submitting || (method === 'especes' && paid < total) || !serialsOk">Valider la vente</button>
    </form>
</div>
<script>
function pos(products) {
    return {
        products, search: '', cat: '', cart: [], discount: 0, method: 'especes', paid: 0, submitting: false,
        get cats() { return [...new Set(this.products.map(p => p.cat).filter(Boolean))]; },
        get filtered() {
            const q = this.search.toLowerCase().trim();
            return this.products
                .filter(p => !this.cat || p.cat === this.cat)
                .filter(p => !q || [p.title, p.brand, p.model, p.reference, p.barcode].some(v => (v || '').toLowerCase().includes(q)))
                .slice(0, 60);
        },
        add(p) {
            const line = this.cart.find(l => l.id === p.id);
            if (line) { if (line.qty < p.quantity) line.qty++; } else { this.cart.push({ ...p, qty: 1, serials: '' }); }
            this.search = ''; this.$refs.search.focus(); this.paid = this.total;
        },
        addFirst() {
            const q = this.search.trim();
            const exact = this.products.find(p => p.barcode && p.barcode === q);
            if (exact) return this.add(exact);
            if (this.filtered.length) this.add(this.filtered[0]);
        },
        serialCount(l) { return (l.serials || '').split(/[\s,;]+/).filter(Boolean).length; },
        get serialsOk() { return this.cart.every(l => !l.track_serial || this.serialCount(l) === l.qty); },
        get subtotal() { return this.cart.reduce((s, l) => s + l.sale_price * (l.qty || 0), 0); },
        get total() { return Math.max(0, this.subtotal - Math.min(this.discount || 0, this.subtotal)); },
        money(v) { return new Intl.NumberFormat('fr-FR').format(v || 0).replace(/ | /g, ' ') + ' FCFA'; },
    };
}
</script>
@endsection
