# ATL Stock — Gestion de stock et caisse de la Librairie ATL

Application Laravel 13 / MySQL pour gérer le stock et les ventes au comptoir de la librairie ATL.

## Fonctionnalités

- **Tableau de bord** : ventes du jour, chiffre du mois, valeur du stock, articles en alerte, graphique 7 jours, meilleures ventes.
- **Articles** (livres, fournitures, papeterie) : référence, ISBN, auteur, éditeur, catégorie, fournisseur, prix d'achat / de vente, seuil d'alerte, emplacement.
- **Catégories** et **fournisseurs** (avec historique des livraisons).
- **Entrées de stock** (livraisons) et **sorties** hors vente (perte, casse, don, retour) avec motif.
- **Historique** complet des mouvements : qui, quand, combien, stock après mouvement.
- **Alertes de rupture** : badge dans le menu, liste avec quantité suggérée à commander.
- **Caisse** : recherche rapide, panier, remise, espèces / Mobile Money / carte, calcul du rendu, numéro de vente automatique, **ticket 80 mm** imprimable.
- **Annulation de vente** (remise en stock tracée).
- **Inventaire** : saisie du stock compté, ajustements automatiques.
- **Rapports** par période, par article, par caissier, par mode de paiement + **export CSV**.
- **Utilisateurs et rôles** : administrateur, gestionnaire de stock, caissier.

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

## Déploiement de la démo sur Vercel

Vercel n'héberge pas MySQL : il faut une base MySQL externe ([TiDB Cloud Starter](https://www.pingcap.com/tidb-cloud-starter/), compatible MySQL, gratuit sans carte bancaire jusqu'à 5 Gio ; l'offre MySQL gratuite d'Aiven a été retirée).

1. Créez le serveur MySQL et une base `atl_stock`. Dans TiDB : bouton **Connect**, notez hôte, port (4000), utilisateur (de la forme `xxxx.root`) et mot de passe.
2. Depuis votre poste, lancez une fois les migrations vers cette base :
   ```bash
   DB_HOST=... DB_PORT=... DB_DATABASE=atl_stock DB_USERNAME=... DB_PASSWORD=... \
   MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt php artisan migrate --seed --force
   ```
3. Sur [vercel.com/new](https://vercel.com/new), importez le dépôt GitHub `atl-gestion-stock` (Framework : **Other**, laisser les commandes de build vides).
4. Dans **Settings → Environment Variables**, ajoutez :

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
