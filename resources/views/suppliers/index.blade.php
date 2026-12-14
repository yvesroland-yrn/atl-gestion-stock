@extends('layouts.app')
@section('title', 'Fournisseurs')
@section('subtitle', 'Usines, importateurs et grossistes')
@section('actions')<a href="{{ route('suppliers.create') }}" class="btn-primary">@include('partials.plus')Nouveau fournisseur</a>@endsection
@section('content')
<form class="card p-3 sm:p-4 mb-4 flex gap-3 max-w-xl"><input class="input" name="q" value="{{ request('q') }}" placeholder="Rechercher un fournisseur" aria-label="Rechercher"><button class="btn-dark">Filtrer</button></form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Fournisseur</th><th>Pays</th><th>Contact</th><th>Téléphone</th><th class="text-right">Articles</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        @forelse($suppliers as $s)
            <tr>
                <td class="min-w-48"><a href="{{ route('suppliers.show', $s) }}" class="font-medium hover:text-brand-700">{{ $s->name }}</a>@if($s->email)<div class="text-xs text-slate-500">{{ $s->email }}</div>@endif</td>
                <td class="whitespace-nowrap">{{ $s->country ?? '—' }}</td>
                <td class="whitespace-nowrap">{{ $s->contact_name ?? '—' }}</td>
                <td class="whitespace-nowrap">@if($s->phone)<a href="tel:{{ preg_replace('/\s/', '', $s->phone) }}" class="hover:text-brand-700">{{ $s->phone }}</a>@else — @endif</td>
                <td class="text-right">{{ $s->products_count }}</td>
                <td><x-admin.actions :show="route('suppliers.show', $s)" :edit="route('suppliers.edit', $s)" :delete="route('suppliers.destroy', $s)" :name="$s->name" :warning="$s->products_count ? 'Ses '.$s->products_count.' article(s) resteront au catalogue, sans fournisseur.' : null" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-slate-500 text-center py-8">Aucun fournisseur.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $suppliers->links() }}</div>
@endsection
