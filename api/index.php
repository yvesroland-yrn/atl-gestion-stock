<?php

// Point d'entrée Vercel (runtime vercel-php) : toutes les requêtes passent par Laravel.

// Mode démo : si DB_CONNECTION=sqlite, on copie la base de démonstration embarquée
// dans /tmp (seul dossier inscriptible sur Vercel). Pour la production, utiliser MySQL
// (TiDB Cloud…) en définissant DB_CONNECTION=mysql et les variables DB_* sur Vercel.
if (getenv('DB_CONNECTION') === 'sqlite') {
    $db = getenv('DB_DATABASE') ?: '/tmp/atl-stock.sqlite';
    if (! file_exists($db)) {
        copy(__DIR__.'/../database/demo.sqlite', $db);
    }
}

// Clé de chiffrement : générée aléatoirement à chaque build Vercel (api/app.key, jamais dans Git).
// Une variable d'environnement APP_KEY définie sur Vercel reste prioritaire.
if (! getenv('APP_KEY') && is_file(__DIR__.'/app.key')) {
    $key = 'base64:'.trim(file_get_contents(__DIR__.'/app.key'));
    putenv("APP_KEY={$key}");
    $_ENV['APP_KEY'] = $_SERVER['APP_KEY'] = $key;
}

require __DIR__.'/../public/index.php';
