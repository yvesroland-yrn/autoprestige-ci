# AutoPrestige CI · Site de vente de voitures en 3D

Site e-commerce de voitures (Laravel 13 + MySQL) avec un showroom 3D interactif en Three.js :
voiture en 3D qui tourne, changement de couleur en direct, bouton « Démarrer le moteur » (roues qui tournent, sol qui défile),
cartes inclinables en 3D, animations au défilement, bouton WhatsApp flottant.

## Pages
| Page | Adresse |
|---|---|
| Accueil (showroom 3D, vedettes, configurateur) | `/` |
| Catalogue avec filtres (marque, énergie, budget, tri) | `/voitures` |
| Fiche véhicule (vue 3D + photo réelle, réservation) | `/voitures/{slug}` |
| Contact / demande d'essai | `/contact` |
| Espace vendeur : stock, ajout/modif/suppression, demandes clients | `/admin` |

## Installation locale
```bash
composer install
cp .env.example .env
php artisan key:generate
# créer la base MySQL "autoprestige" puis renseigner DB_* et ADMIN_PASSWORD dans .env
php artisan migrate --seed
php artisan serve
```
Ouvrir http://127.0.0.1:8000 et l'admin sur http://127.0.0.1:8000/admin (mot de passe = `ADMIN_PASSWORD`).

## Déploiement sur Vercel
Le projet contient déjà `vercel.json` et `api/index.php` (runtime `vercel-php`).

1. Sur vercel.com : **Add New → Project → Import** ce dépôt GitHub, puis **Deploy** (aucun réglage de build à changer).
2. Dans **Settings → Environment Variables**, ajouter :
   - `APP_KEY` : générer avec `php artisan key:generate --show`
   - `APP_URL` : l'adresse Vercel du site (ex. `https://autoprestige-ci.vercel.app`)
   - `ADMIN_PASSWORD` : mot de passe de l'espace vendeur
   - `SHOP_PHONE`, `SHOP_WHATSAPP`, `SHOP_ADDRESS` : vos coordonnées
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` : votre base MySQL en ligne
   - si la base exige SSL : `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`
3. Redéployer.

Vercel n'héberge pas MySQL lui-même : il faut une base MySQL en ligne (TiDB Cloud, Aiven, Railway, ou celle de votre hébergeur).
Créez les tables une fois depuis votre ordinateur en pointant `.env` vers cette base : `php artisan migrate --seed`.

Tant que la base n'est pas branchée, le site fonctionne quand même et affiche le catalogue de démonstration
(`database/data/cars.php`) ; les réservations et l'admin ont besoin de la base.

> Sur Vercel, les fichiers envoyés ne sont pas conservés : pour les photos ajoutées depuis l'admin, utilisez le champ
> « adresse de l'image » avec un lien (Cloudinary, Google Drive public, etc.). L'envoi de fichier marche en local.

## Personnaliser
- Voitures de départ : `database/data/cars.php` (photos dans `public/images/cars/`)
- Couleurs et style : `public/css/app.css`
- Scène 3D : `public/js/car3d.js`
