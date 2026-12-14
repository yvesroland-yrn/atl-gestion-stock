@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('subtitle', 'Comptes et rôles du personnel')
@section('actions')<a href="{{ route('users.create') }}" class="btn-primary">@include('partials.plus')Nouvel utilisateur</a>@endsection
@section('content')
<div class="card overflow-x-auto max-w-5xl">
    <table class="tbl">
        <thead><tr><th>Nom</th><th>Rôle</th><th>Point de vente</th><th>Statut</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td class="min-w-52"><div class="flex items-center gap-3"><span class="w-9 h-9 shrink-0 rounded-full bg-brand-50 text-brand-800 grid place-items-center font-semibold">{{ mb_substr($user->name, 0, 1) }}</span><div class="min-w-0"><p class="font-medium">{{ $user->name }}</p><p class="text-xs text-slate-500 truncate">{{ $user->email }}@if($user->phone) · {{ $user->phone }}@endif</p></div></div></td>
                <td class="whitespace-nowrap">{{ $user->roleLabel() }}</td>
                <td class="whitespace-nowrap">{{ $user->currentStore()->name }}</td>
                <td>@if($user->is_active)<span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">Actif</span>@else<span class="badge bg-slate-100 text-slate-600 ring-1 ring-slate-200">Désactivé</span>@endif</td>
                <td><x-admin.actions :edit="route('users.edit', $user)" :delete="$user->is(auth()->user()) ? null : route('users.destroy', $user)" :name="$user->name" warning="Si cet utilisateur a déjà encaissé des ventes, son compte sera seulement désactivé." /></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
