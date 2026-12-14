@extends('layouts.app')
@section('title', $user->exists ? 'Modifier l\'utilisateur' : 'Nouvel utilisateur')
@section('content')
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="panel max-w-2xl grid sm:grid-cols-2 gap-4">
    @csrf @if($user->exists) @method('PUT') @endif
    <div><label class="label" for="name">Nom *</label><input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
    <div><label class="label" for="email">E-mail *</label><input class="input" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
    <div><label class="label" for="phone">Téléphone</label><input class="input" id="phone" name="phone" inputmode="tel" value="{{ old('phone', $user->phone) }}"></div>
    <div>
        <label class="label" for="role">Rôle *</label>
        <select class="input" id="role" name="role">@foreach(\App\Models\User::ROLES as $k => $label)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $label }}</option>@endforeach</select>
    </div>
    <div><label class="label" for="password">Mot de passe {{ $user->exists ? '(laisser vide pour ne pas changer)' : '*' }}</label><input class="input" id="password" type="password" name="password" autocomplete="new-password"></div>
    <div><label class="label" for="password_confirmation">Confirmation</label><input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"></div>
    <label class="sm:col-span-2 flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="w-4 h-4 accent-brand-700" @checked(old('is_active', $user->is_active))> Compte actif</label>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a class="btn-light" href="{{ route('users.index') }}">Annuler</a></div>
</form>
@endsection
