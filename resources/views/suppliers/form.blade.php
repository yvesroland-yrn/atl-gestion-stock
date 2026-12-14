@extends('layouts.app')
@section('title', $supplier->exists ? 'Modifier le fournisseur' : 'Nouveau fournisseur')
@section('content')
<form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}" class="panel max-w-2xl grid sm:grid-cols-2 gap-4">
    @csrf @if($supplier->exists) @method('PUT') @endif
    <div class="sm:col-span-2"><label class="label" for="name">Nom *</label><input class="input" id="name" name="name" value="{{ old('name', $supplier->name) }}" required></div>
    <div><label class="label" for="contact_name">Personne de contact</label><input class="input" id="contact_name" name="contact_name" value="{{ old('contact_name', $supplier->contact_name) }}"></div>
    <div><label class="label" for="phone">Téléphone</label><input class="input" id="phone" name="phone" inputmode="tel" value="{{ old('phone', $supplier->phone) }}"></div>
    <div><label class="label" for="email">E-mail</label><input class="input" id="email" type="email" name="email" value="{{ old('email', $supplier->email) }}"></div>
    <div><label class="label" for="country">Pays</label><input class="input" id="country" name="country" value="{{ old('country', $supplier->country) }}" placeholder="ex. Chine, Côte d'Ivoire"></div>
    <div class="sm:col-span-2"><label class="label" for="address">Adresse</label><input class="input" id="address" name="address" value="{{ old('address', $supplier->address) }}"></div>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a class="btn-light" href="{{ route('suppliers.index') }}">Annuler</a></div>
</form>
@endsection
