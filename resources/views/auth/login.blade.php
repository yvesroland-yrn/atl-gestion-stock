<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · ATL Stock</title>
    @include('partials.assets')
</head>
<body class="min-h-screen bg-page flex flex-col">
<div class="flex-1 grid lg:grid-cols-2">
    <div class="hidden lg:flex flex-col justify-between bg-brand-950 text-white p-12">
        <x-logo tone="white" class="h-14 w-auto self-start" />
        <div>
            <p class="eyebrow text-amber-300">Gestion de stock & caisse</p>
            <h1 class="text-4xl font-bold tracking-tight mt-3 leading-tight">Chaque climatiseur, chaque téléviseur, suivi de l'arrivage à la garantie.</h1>
            <ul class="mt-8 space-y-3 text-slate-300">
                @foreach(['Stock en temps réel et alertes de rupture', 'Caisse avec ticket et numéros de série', 'Garanties et SAV retrouvés en un instant', 'Rapports par période, article et caissier'] as $f)
                    <li class="flex items-center gap-3"><span class="w-6 h-6 grid place-items-center rounded-full bg-white/10 text-amber-300"><svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 5 5 9-10"/></svg></span>{{ $f }}</li>
                @endforeach
            </ul>
        </div>
        <p class="text-xs text-slate-400">© {{ date('Y') }} ATL Electronics</p>
    </div>
    <div class="grid place-items-center p-4 sm:p-8">
        <div class="w-full max-w-sm">
            <div class="lg:hidden mb-8 flex flex-col items-center text-center">
                <x-logo class="h-14 w-auto" />
                <p class="text-sm text-slate-500 mt-2">Gestion de stock & caisse</p>
            </div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Connexion</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Accédez à l'espace de gestion ATL Stock.</p>
            <form method="POST" action="{{ url('/login') }}" class="space-y-4">
                @csrf
                @include('partials.flash')
                <div><label class="label" for="email">Adresse e-mail</label><input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></div>
                <div><label class="label" for="password">Mot de passe</label><input class="input" id="password" type="password" name="password" autocomplete="current-password" required></div>
                <label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="remember" class="w-4 h-4 accent-brand-700"> Rester connecté</label>
                <button class="btn-primary w-full h-11!">Se connecter</button>
            </form>
            @if(config('app.demo'))
                <div class="mt-6 rounded-lg border border-slate-200 bg-white p-4 text-sm">
                    <p class="font-semibold text-slate-900">Comptes de démonstration</p>
                    <p class="text-slate-500 text-xs mb-3">Mot de passe : <code class="font-mono text-slate-800">password</code></p>
                    <div class="grid gap-2" x-data>
                        @foreach(['admin@atl.test' => 'Administrateur', 'gestionnaire@atl.test' => 'Gestionnaire', 'caissier@atl.test' => 'Caissier'] as $mail => $role)
                            <button type="button" class="flex items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-left hover:border-brand-300 hover:bg-brand-50" @click="document.getElementById('email').value = @js($mail); document.getElementById('password').value = 'password'">
                                <span class="font-mono text-xs">{{ $mail }}</span><span class="text-xs text-slate-500">{{ $role }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@include('partials.footer')
</body>
</html>
