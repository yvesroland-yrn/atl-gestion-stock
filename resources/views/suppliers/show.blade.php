@extends('layouts.app')
@section('title', $supplier->name)
@section('actions')<a href="{{ route('suppliers.edit', $supplier) }}" class="btn-dark">Modifier</a>@endsection
@section('content')
<div class="card p-6 max-w-3xl grid sm:grid-cols-2 gap-4 text-sm">
    <p><span class="text-slate-500">Contact :</span> {{ $supplier->contact_name ?? '—' }}</p>
    <p><span class="text-slate-500">Téléphone :</span> {{ $supplier->phone ?? '—' }}</p>
    <p><span class="text-slate-500">E-mail :</span> {{ $supplier->email ?? '—' }}</p>
    <p><span class="text-slate-500">Adresse :</span> {{ $supplier->address ?? '—' }}</p>
</div>
<div class="card mt-6 overflow-x-auto">
    <h2 class="font-semibold p-5 pb-3">Historique des livraisons</h2>
    @include('movements.table')
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
