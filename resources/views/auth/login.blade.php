<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · ATL Stock</title>
    @include('partials.assets')
</head>
<body class="min-h-screen bg-slate-900 grid place-items-center p-4">
<div class="w-full max-w-sm">
    <div class="text-center mb-6">
        <span class="inline-grid place-items-center w-14 h-14 rounded-2xl bg-amber-500 text-slate-900 text-2xl font-black">A</span>
        <h1 class="text-white text-2xl font-bold mt-3">Librairie ATL</h1>
        <p class="text-slate-400 text-sm">Gestion de stock et caisse</p>
    </div>
    <form method="POST" action="{{ url('/login') }}" class="card p-6 space-y-4">
        @csrf
        @include('partials.flash')
        <div>
            <label class="label" for="email">Adresse e-mail</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div>
            <label class="label" for="password">Mot de passe</label>
            <input class="input" id="password" type="password" name="password" required>
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Rester connecté</label>
        <button class="btn-primary w-full">Se connecter</button>
    </form>
    @if(config('app.demo'))
    <div class="mt-4 text-xs text-slate-300 bg-slate-800 rounded-lg p-4">
        <p class="font-semibold text-white mb-1">Comptes de démonstration (mot de passe : <code>password</code>)</p>
        <p>admin@atl.test · gestionnaire@atl.test · caissier@atl.test</p>
    </div>
    @endif
</div>
</body>
</html>
