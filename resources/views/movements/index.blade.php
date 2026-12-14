@extends('layouts.app')
@section('title', 'Mouvements de stock')
@section('actions')
    <a href="{{ route('movements.entry') }}" class="btn-primary">📥 Entrée</a>
    <a href="{{ route('movements.exit') }}" class="btn-light">📤 Sortie</a>
@endsection
@section('content')
<form class="card p-4 mb-4 grid sm:grid-cols-4 gap-3">
    <select class="input" name="type"><option value="">Tous les types</option>
        @foreach(\App\Models\StockMovement::TYPES as $k => $label)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $label }}</option>@endforeach
    </select>
    <input class="input" type="date" name="from" value="{{ request('from') }}" title="Du">
    <input class="input" type="date" name="to" value="{{ request('to') }}" title="Au">
    <button class="btn-dark">Filtrer</button>
</form>
<div class="card overflow-x-auto">@include('movements.table')</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
