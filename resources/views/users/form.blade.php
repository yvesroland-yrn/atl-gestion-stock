@extends('layouts.app')
@section('title', $user->exists ? 'Modifier l\'utilisateur' : 'Nouvel utilisateur')
@section('content')
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card p-6 max-w-2xl grid sm:grid-cols-2 gap-4">
    @csrf @if($user->exists) @method('PUT') @endif
    <div><label class="label">Nom *</label><input class="input" name="name" value="{{ old('name', $user->name) }}" required></div>
    <div><label class="label">E-mail *</label><input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
    <div>
        <label class="label">Rôle *</label>
        <select class="input" name="role">@foreach(\App\Models\User::ROLES as $k => $label)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $label }}</option>@endforeach</select>
    </div>
    <label class="flex items-center gap-2 text-sm mt-6"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> Compte actif</label>
    <div><label class="label">Mot de passe {{ $user->exists ? '(laisser vide pour ne pas changer)' : '*' }}</label><input class="input" type="password" name="password" autocomplete="new-password"></div>
    <div><label class="label">Confirmation</label><input class="input" type="password" name="password_confirmation" autocomplete="new-password"></div>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a class="btn-light" href="{{ route('users.index') }}">Annuler</a></div>
</form>
@endsection
