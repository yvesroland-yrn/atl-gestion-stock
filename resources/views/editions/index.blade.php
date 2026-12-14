@extends('layouts.app')
@section('title', 'Éditions & bilans')
@section('subtitle', 'Documents à imprimer, enregistrer en PDF ou ouvrir dans Excel')
@section('content')
<div x-data="{ from: @js(now()->startOfMonth()->toDateString()), to: @js(now()->toDateString()), category: '', inStock: false,
    url(type, csv) { const q = new URLSearchParams({ from: this.from, to: this.to }); if (this.category) q.set('category', this.category); if (this.inStock) q.set('in_stock', 1); if (csv) q.set('format', 'csv'); return @js(url('/editions')) + '/' + type + '?' + q; },
    preset(p) { const d = new Date(), iso = x => x.toISOString().slice(0, 10);
        if (p === 'today') { this.from = this.to = iso(d); }
        if (p === 'month') { this.from = iso(new Date(Date.UTC(d.getFullYear(), d.getMonth(), 1))); this.to = iso(d); }
        if (p === 'last') { this.from = iso(new Date(Date.UTC(d.getFullYear(), d.getMonth() - 1, 1))); this.to = iso(new Date(Date.UTC(d.getFullYear(), d.getMonth(), 0))); }
        if (p === 'year') { this.from = iso(new Date(Date.UTC(d.getFullYear(), 0, 1))); this.to = iso(d); } } }">
    <section class="panel mb-4 sm:mb-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div><label class="label" for="from">Du</label><input class="input" type="date" id="from" x-model="from"></div>
            <div><label class="label" for="to">Au</label><input class="input" type="date" id="to" x-model="to"></div>
            <div>
                <label class="label" for="category">Catégorie</label>
                <select class="input" id="category" x-model="category"><option value="">Toutes les catégories</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach(['today' => "Aujourd'hui", 'month' => 'Ce mois', 'last' => 'Mois dernier', 'year' => 'Cette année'] as $k => $l)
                    <button type="button" class="badge h-8 px-3 bg-white ring-1 ring-slate-200 text-slate-700 hover:ring-brand-300 hover:text-brand-700" @click="preset('{{ $k }}')">{{ $l }}</button>
                @endforeach
            </div>
        </div>
    </section>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($types as $key => [$title, $description, $usesPeriod])
            <article class="panel flex flex-col">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 shrink-0 grid place-items-center rounded-lg bg-brand-50 text-brand-700">
                        <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h4"/></svg>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-semibold text-slate-900">{{ $title }}</h2>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $description }}</p>
                    </div>
                </div>
                <p class="text-xs mt-3 {{ $usesPeriod ? 'text-brand-700' : 'text-slate-500' }}">{{ $usesPeriod ? 'Sur la période choisie' : 'À la date du jour, quelle que soit la période' }}</p>
                @if($key === 'etat-du-stock')
                    <label class="flex items-center gap-2 text-sm mt-3"><input type="checkbox" x-model="inStock" class="w-4 h-4 accent-brand-700"> Seulement les articles en stock</label>
                @endif
                <div class="mt-auto pt-4 flex flex-wrap gap-2">
                    <a :href="url('{{ $key }}')" target="_blank" class="btn-primary flex-1"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>Imprimer / PDF</a>
                    <a :href="url('{{ $key }}', true)" class="btn-light flex-1"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12M7 10l5 5 5-5M4 19h16"/></svg>Excel</a>
                </div>
            </article>
        @endforeach
    </div>
    <p class="text-xs text-slate-500 mt-4">Pour obtenir un PDF : cliquez sur « Imprimer / PDF », puis choisissez « Enregistrer au format PDF » comme imprimante.</p>
</div>
@endsection
