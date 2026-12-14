@extends('layouts.app')
@section('title', 'Mouvements de stock')
@section('subtitle', 'Historique complet : qui, quand, combien')
@section('actions')
    <a href="{{ route('movements.entry') }}" class="btn-primary">Entrée</a>
    <a href="{{ route('movements.exit') }}" class="btn-light">Sortie</a>
@endsection
@section('content')
<form class="card p-3 sm:p-4 mb-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <select class="input" name="type" aria-label="Type"><option value="">Tous les types</option>
        @foreach(\App\Models\StockMovement::TYPES as $k => $label)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $label }}</option>@endforeach
    </select>
    <input class="input" type="date" name="from" value="{{ request('from') }}" aria-label="Du">
    <input class="input" type="date" name="to" value="{{ request('to') }}" aria-label="Au">
    <button class="btn-dark">Filtrer</button>
</form>
<div class="card overflow-x-auto">@include('movements.table')</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
