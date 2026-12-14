<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') · ATL Stock</title>
    @include('partials.assets')
</head>
<body class="bg-page text-slate-800 min-h-screen" x-data="{ side: false }">
@php
    $u = auth()->user();
    $lowCount = \App\Models\Product::lowStock()->count();
    $store = $u->currentStore();
    $manager = $u->hasRole('admin', 'gestionnaire');
    $I = [
        'dash' => '<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>',
        'pos' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M7 20h10M12 16v4M7 8h4M7 12h2"/>',
        'sales' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>',
        'shield' => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'box' => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
        'bell' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/>',
        'in' => '<path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>',
        'out' => '<path d="M12 15V3M7 8l5-5 5 5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>',
        'swap' => '<path d="M7 4 3 8l4 4M3 8h14M17 20l4-4-4-4M21 16H7"/>',
        'check' => '<path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'truck' => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'chart' => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
        'print' => '<path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/>',
        'users' => '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M17 11a3 3 0 1 0 0-6M22 21a6 6 0 0 0-5-5.9"/>',
    ];
    $menu = [
        [null, 'Ventes'],
        ['dashboard', 'Tableau de bord', 'dashboard', 'dash', 0],
        ['sales.create', 'Caisse', 'sales.create', 'pos', 0],
        ['sales.index', 'Ventes', 'sales.index|sales.show', 'sales', 0],
        ['warranty.index', 'Garanties & SAV', 'warranty.*', 'shield', 0],
        [null, 'Stock'],
        ['products.index', 'Articles', 'products.*', 'box', 0],
        ['alerts.index', 'Alertes de stock', 'alerts.*', 'bell', $lowCount],
    ];
    if ($manager) {
        array_push($menu,
            ['movements.entry', 'Entrée de stock', 'movements.entry', 'in', 0],
            ['movements.exit', 'Sortie de stock', 'movements.exit', 'out', 0],
            ['movements.index', 'Mouvements', 'movements.index', 'swap', 0],
            ['inventory.index', 'Inventaire', 'inventory.*', 'check', 0],
            [null, 'Catalogue'],
            ['categories.index', 'Catégories', 'categories.*', 'grid', 0],
            ['suppliers.index', 'Fournisseurs', 'suppliers.*', 'truck', 0],
            ['reports.index', 'Rapports', 'reports.*', 'chart', 0],
            ['editions.index', 'Éditions & bilans', 'editions.*', 'print', 0],
        );
    }
    if ($u->isAdmin()) {
        array_push($menu, [null, 'Administration'], ['users.index', 'Utilisateurs', 'users.*', 'users', 0]);
    }
@endphp

<div x-show="side" x-cloak x-transition.opacity class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden print:hidden" @click="side = false"></div>
<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-950 text-slate-300 flex flex-col transition-transform -translate-x-full lg:translate-x-0 print:hidden" :class="side ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
    <div class="px-5 pt-6 pb-5 border-b border-white/10 flex items-start justify-between">
        <a href="{{ route('dashboard') }}" class="block" aria-label="Tableau de bord">
            <x-logo tone="white" class="h-11 w-auto" />
            <span class="mt-2 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300">Gestion de stock</span>
        </a>
        <button class="lg:hidden p-1.5 rounded-lg hover:bg-white/10 text-slate-400" @click="side = false" aria-label="Fermer le menu"><svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-0.5 text-sm">
        @foreach($menu as $item)
            @if($item[0] === null)
                <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500 first:pt-1">{{ $item[1] }}</p>
                @continue
            @endif
            @php([$route, $label, $pattern, $icon, $count] = $item)
            @php($active = request()->routeIs(...explode('|', $pattern)))
            <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors {{ $active ? 'bg-white text-brand-800 font-semibold' : 'hover:bg-white/10 hover:text-white' }}">
                <svg viewBox="0 0 24 24" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $I[$icon] !!}</svg>
                <span class="flex-1">{{ $label }}</span>
                @if($count)<span class="min-w-6 h-6 px-1.5 grid place-items-center rounded-full bg-amber-400 text-slate-900 text-xs font-bold">{{ $count }}</span>@endif
            </a>
        @endforeach
    </nav>
    <div class="p-4 border-t border-white/10 text-sm">
        <div class="flex items-center gap-3 px-1">
            <span class="w-9 h-9 shrink-0 rounded-full bg-white/10 grid place-items-center font-bold text-white">{{ mb_substr($u->name, 0, 1) }}</span>
            <div class="min-w-0 flex-1"><p class="text-white font-medium truncate">{{ $u->name }}</p><p class="text-xs text-slate-400 truncate">{{ $u->roleLabel() }}</p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="p-2 rounded-lg hover:bg-white/10 hover:text-white" title="Se déconnecter" aria-label="Se déconnecter"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg></button></form>
        </div>
    </div>
</aside>

<div class="lg:pl-64 min-h-screen flex flex-col">
    <header class="sticky top-0 z-30 bg-white border-b border-slate-200 print:hidden">
        <div class="px-4 sm:px-8 py-3 flex flex-wrap items-center gap-x-3 gap-y-2">
            <button class="lg:hidden icon-btn" @click="side = true" aria-label="Ouvrir le menu"><svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <div class="flex-1 min-w-0">
                <h1 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900 truncate">@yield('title', 'Tableau de bord')</h1>
                @hasSection('subtitle')<p class="text-xs text-slate-500 truncate">@yield('subtitle')</p>@endif
            </div>
            <span class="hidden md:inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-brand-50 text-brand-800 text-xs font-semibold" title="Point de vente">
                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V10l7-5 7 5v11"/><path d="M10 21v-6h4v6"/></svg>{{ $store->name }}
            </span>
            @hasSection('actions')<div class="w-full sm:w-auto flex flex-wrap gap-2">@yield('actions')</div>@endif
        </div>
    </header>
    <main class="flex-1 px-4 sm:px-8 py-6">
        @include('partials.flash')
        @yield('content')
    </main>
    @include('partials.footer')
</div>

{{-- Confirmation avant suppression / annulation (déclenchée par x-admin.actions) --}}
<div x-data="{ open: false, url: '', name: '', warning: '', label: 'Supprimer', method: 'DELETE' }"
     @confirm-action.window="Object.assign($data, $event.detail, { open: true }); $nextTick(() => $refs.cancel.focus())"
     @keydown.escape.window="open = false" x-show="open" x-cloak class="fixed inset-0 z-[60] grid place-items-center p-4 print:hidden">
    <div class="absolute inset-0 bg-slate-900/50" @click="open = false"></div>
    <div class="relative w-full max-w-md bg-white rounded-xl shadow-xl p-6" x-show="open" x-transition role="dialog" aria-modal="true">
        <div class="flex gap-4">
            <span class="w-11 h-11 shrink-0 grid place-items-center rounded-full bg-red-100 text-red-600">
                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg>
            </span>
            <div class="min-w-0">
                <h2 class="text-lg font-bold" x-text="label + ' ?'"></h2>
                <p class="text-sm text-slate-600 mt-1">Vous allez <span x-text="label.toLowerCase()"></span> <b x-text="name"></b>.</p>
                <p class="text-sm text-amber-800 bg-amber-50 rounded-lg px-3 py-2 mt-3" x-show="warning" x-text="warning"></p>
                <p class="text-xs text-slate-500 mt-3" x-show="label === 'Supprimer'">Cette action est définitive.</p>
            </div>
        </div>
        <form method="POST" :action="url" class="mt-6 flex justify-end gap-2">
            @csrf
            <input type="hidden" name="_method" :value="method">
            <button type="button" class="btn-light" x-ref="cancel" @click="open = false">Retour</button>
            <button class="btn-danger" x-text="label"></button>
        </form>
    </div>
</div>
</body>
</html>
