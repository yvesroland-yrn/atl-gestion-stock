# ATL Stock — Gestion de stock et caisse d'ATL Electronics

Application Laravel 13 / MySQL pour gérer le stock, les ventes au comptoir et les garanties d'ATL Electronics (climatisation, TV & audio, électroménager, informatique, énergie solaire, sécurité & réseau). Le site e-commerce est un projet séparé (`atl-ecommerce`) : la gestion de stock vit uniquement ici.

## Fonctionnalités

- **Tableau de bord** : ventes du jour, chiffre du mois, valeur du stock, alertes, graphique 7 jours, stock par catégorie, meilleures ventes.
- **Articles** : désignation, marque, modèle, référence, code-barres, catégorie, fournisseur, prix d'achat / de vente, garantie, caractéristiques (« Libellé : valeur »), photo (lien https), emplacement au dépôt.
- **Numéros de série** : pour les articles suivis (clims, TV, réfrigérateurs…), la caisse exige un n° par unité vendue, refuse les doublons et les n° déjà vendus.
- **Garanties & SAV** : recherche par n° de série, téléphone du client ou n° de vente ; date de fin de garantie calculée à la vente.
- **Caisse** : recherche ou code-barres, filtres par catégorie, panier, remise, espèces / Mobile Money / carte / virement, rendu monnaie, téléphone client, **ticket 80 mm** (vaut bon de garantie).
- **Entrées** (arrivages, conteneurs), **sorties** hors vente (casse, retour fournisseur, échange SAV…), **historique** complet, **inventaire**, **alertes de rupture**.
- **Rapports** par période, article, caissier et mode de paiement + **export CSV**.
- **Éditions & bilans** (A4, impression ou PDF, export Excel) : état du stock valorisé par catégorie, synthèse des mouvements (stock début → fin), bilan des sorties, des entrées et des inventaires.
- **Utilisateurs et rôles** : administrateur, gestionnaire de stock, caissier.
- **Points de vente** : table `stores` (siège pour l'instant). Ventes, mouvements et utilisateurs portent déjà un `store_id` pour préparer le réseau de boutiques ATL hors siège et de boutiques partenaires.
- Design : sidebar verticale, aucun dégradé, police Inter, boutons Voir / Modifier / Supprimer avec confirmation, affichage mobile soigné, favicons.

Règle clé : la quantité d'un article ne se modifie jamais à la main, uniquement par un mouvement (entrée, sortie, vente, annulation, inventaire), dans une transaction qui verrouille la ligne et refuse tout stock négatif.

## Rôles

| Rôle | Accès |
| --- | --- |
| Administrateur | Tout, y compris prix d'achat, marges et utilisateurs |
| Gestionnaire | Articles, catégories, fournisseurs, mouvements, inventaire, rapports, annulation de vente |
| Caissier | Caisse, ses ventes, consultation des articles et alertes |

## Installation locale

Prérequis : PHP 8.3+, Composer, MySQL 8 (ou MariaDB 10.6+), Node.js 20+ (seulement pour recompiler le CSS).

```bash
git clone https://github.com/yvesroland-yrn/atl-gestion-stock.git
cd atl-gestion-stock
composer install
cp .env.example .env
php artisan key:generate
```

Créez la base puis renseignez `DB_*` dans `.env` :

```sql
CREATE DATABASE atl_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed     # tables + données de démonstration
php artisan serve              # http://127.0.0.1:8000
```

Comptes de démonstration (mot de passe `password`) : `admin@atl.test`, `gestionnaire@atl.test`, `caissier@atl.test`.

Le CSS et le JS compilés sont déjà dans `public/build`. Pour les modifier : `npm install && npm run build`.

Tests : `php artisan test`.

## Démo sur Vercel

La démo utilise une base SQLite embarquée (`database/demo.sqlite`, copiée dans `/tmp` au démarrage : les modifications disparaissent au redémarrage à froid). La clé `APP_KEY` est générée à chaque build (`api/app.key`, jamais dans Git). Pour régénérer la base de démo :
`touch database/demo.sqlite && DB_CONNECTION=sqlite DB_DATABASE=$PWD/database/demo.sqlite php artisan migrate:fresh --seed`

## Déploiement en production sur Vercel (MySQL)

Vercel n'héberge pas MySQL : il faut une base MySQL externe ([TiDB Cloud Starter](https://www.pingcap.com/tidb-cloud-starter/), compatible MySQL, gratuit sans carte bancaire jusqu'à 5 Gio ; l'offre MySQL gratuite d'Aiven a été retirée).

1. Créez le serveur MySQL et une base `atl_stock`. Dans TiDB : bouton **Connect**, notez hôte, port (4000), utilisateur (de la forme `xxxx.root`) et mot de passe.
2. Depuis votre poste, lancez une fois les migrations vers cette base :
   ```bash
   DB_HOST=... DB_PORT=... DB_DATABASE=atl_stock DB_USERNAME=... DB_PASSWORD=... \
   MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt php artisan migrate --seed --force
   ```
3. Sur [vercel.com/new](https://vercel.com/new), importez le dépôt GitHub `atl-gestion-stock` (Framework : **Other**, laisser les commandes de build vides).
4. Dans **Settings → Environment Variables**, ajoutez `DB_CONNECTION=mysql` et :

   | Variable | Valeur |
   | --- | --- |
   | `APP_KEY` | résultat de `php artisan key:generate --show` |
   | `APP_URL` | l'URL Vercel du projet |
   | `APP_DEMO` | `true` (affiche les comptes de démo sur la page de connexion) |
   | `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | ceux de votre base |
   | `MYSQL_ATTR_SSL_CA` | `/etc/pki/tls/certs/ca-bundle.crt` |
   | `DB_SSL_VERIFY` | `true` (TiDB utilise un certificat public) |

5. Redéployez. Le fichier `vercel.json` utilise le runtime communautaire `vercel-php` ; sessions en cookie, cache en mémoire, vues compilées dans `/tmp`.

Pour l'exploitation réelle de la boutique, un hébergement PHP classique (VPS ou mutualisé avec MySQL) est recommandé : le code fonctionne tel quel.
