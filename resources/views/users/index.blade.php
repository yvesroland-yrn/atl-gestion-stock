@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('actions')<a href="{{ route('users.create') }}" class="btn-primary">+ Nouvel utilisateur</a>@endsection
@section('content')
<div class="card overflow-x-auto max-w-4xl">
    <table class="tbl">
        <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td class="font-medium">{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->roleLabel() }}</td>
                <td>@if($user->is_active)<span class="badge bg-emerald-100 text-emerald-700">Actif</span>@else<span class="badge bg-slate-200 text-slate-600">Désactivé</span>@endif</td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('users.edit', $user) }}" class="text-amber-700 hover:underline">Modifier</a>
                    @unless($user->is(auth()->user()))
                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline ml-2">Supprimer</button></form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
