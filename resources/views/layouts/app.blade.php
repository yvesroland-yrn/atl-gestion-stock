<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') · ATL Stock</title>
    @include('partials.assets')
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen" x-data="{ menu: false }">
@php($lowCount = \App\Models\Product::lowStock()->count())
<div class="flex min-h-screen">
    <aside :class="menu ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-200 transform transition md:translate-x-0 md:static flex flex-col print:hidden">
        <div class="px-6 py-5 border-b border-slate-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-lg bg-amber-500 text-slate-900 font-black grid place-items-center">A</span>
                <span><span class="block font-bold text-white leading-tight">Librairie ATL</span><span class="text-xs text-slate-400">Gestion de stock</span></span>
            </a>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            @php($u = auth()->user())
            <x-nav-link route="dashboard" icon="📊">Tableau de bord</x-nav-link>
            <x-nav-link route="sales.create" icon="🧾">Nouvelle vente</x-nav-link>
            <x-nav-link route="sales.index" icon="💰" pattern="sales.index|sales.show">Ventes</x-nav-link>
            <x-nav-link route="products.index" icon="📚" pattern="products.*">Articles</x-nav-link>
            <x-nav-link route="alerts.index" icon="⚠️" :badge="$lowCount">Alertes de stock</x-nav-link>
            @if($u->hasRole('admin', 'gestionnaire'))
                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider text-slate-500">Stock</p>
                <x-nav-link route="movements.entry" icon="📥">Entrée de stock</x-nav-link>
                <x-nav-link route="movements.exit" icon="📤">Sortie de stock</x-nav-link>
                <x-nav-link route="movements.index" icon="🔁">Mouvements</x-nav-link>
                <x-nav-link route="inventory.index" icon="📋">Inventaire</x-nav-link>
                <x-nav-link route="categories.index" icon="🏷️" pattern="categories.*">Catégories</x-nav-link>
                <x-nav-link route="suppliers.index" icon="🚚" pattern="suppliers.*">Fournisseurs</x-nav-link>
                <x-nav-link route="reports.index" icon="📈">Rapports</x-nav-link>
            @endif
            @if($u->isAdmin())
                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider text-slate-500">Administration</p>
                <x-nav-link route="users.index" icon="👤" pattern="users.*">Utilisateurs</x-nav-link>
            @endif
        </nav>
        <div class="px-6 py-4 border-t border-slate-800 text-sm">
            <p class="font-medium text-white">{{ $u->name }}</p>
            <p class="text-xs text-slate-400">{{ $u->roleLabel() }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf<button class="text-amber-400 hover:underline text-xs">Se déconnecter</button></form>
        </div>
    </aside>
    <div x-show="menu" @click="menu=false" class="fixed inset-0 bg-black/40 z-20 md:hidden" x-cloak></div>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-white border-b px-4 md:px-8 py-4 flex items-center gap-3 print:hidden">
            <button class="md:hidden text-2xl" @click="menu=true" aria-label="Menu">☰</button>
            <h1 class="text-xl font-semibold flex-1">@yield('title', 'Tableau de bord')</h1>
            @yield('actions')
        </header>
        <main class="p-4 md:p-8 flex-1">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
