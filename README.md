# 🎶 Music App 🎶

Application musicale réalisée en cours à l'IIM avec Laravel 13, Jetstream, Inertia et Vue 3.

Projet de base : [dépôt du prof](https://github.com/AntoineDrsl/cours-iim-07-12-2026), complété avec le TD Clé API.

## Installation

```bash
git clone https://github.com/Yasminemfth/music-app.git
cd music-app
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Dans le `.env`, configurer la base MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE=music-app`…) et mettre `FILESYSTEM_DISK=public`.

```bash
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

Compte admin de test : `test@example.com` / `password`

## TD Clé API

- Table et model `ApiKey` : `id`, `uuid`, `user_id`, `name`, `key`, `created_at`, `updated_at`
- CRUD des clés sur `/api-keys`, réservé aux utilisateurs connectés
- Route `GET /api/playlists` : playlists de l'utilisateur avec leurs musiques, en JSON
- Middleware `CheckApiKey` : vérifie le header `x-api-key` et récupère l'utilisateur
- Bonus : clé stockée hashée (SHA-256) et affichée une seule fois à sa création

## Utiliser l'API

```bash
curl -H "x-api-key: VOTRE_CLE" http://localhost:8000/api/playlists
```

Sans clé ou avec une clé invalide, l'API renvoie une erreur `401`.