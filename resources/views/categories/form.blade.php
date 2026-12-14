@extends('layouts.app')
@section('title', $category->exists ? 'Modifier la catégorie' : 'Nouvelle catégorie')
@section('content')
<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="card p-6 max-w-xl space-y-4">
    @csrf @if($category->exists) @method('PUT') @endif
    <div><label class="label">Nom *</label><input class="input" name="name" value="{{ old('name', $category->name) }}" required></div>
    <div><label class="label">Description</label><textarea class="input" name="description" rows="3">{{ old('description', $category->description) }}</textarea></div>
    <div class="flex gap-2"><button class="btn-primary">Enregistrer</button><a class="btn-light" href="{{ route('categories.index') }}">Annuler</a></div>
</form>
@endsection
