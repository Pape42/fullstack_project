# Fullstack Project

Application Laravel + Inertia (Vue) de gestion de morceaux et de playlists, avec une API protégée par clé.

## Prérequis

- PHP 8.4
- Composer
- Node 26
- MySQL

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configurer MySQL dans `.env` :
"RETIRER LES "#" DB_USERNAME ET DB_PASSWORD si il s'affiche.
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fullstack_project
DB_USERNAME=root
DB_PASSWORD=
```

Puis :

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

L'application est disponible sur http://127.0.0.1:8000.

## Compte administrateur

- Email : `test@example.com`
- Mot de passe : `password`

## Tester l'API

1. Se connecter, puis créer une clé API depuis le tableau de bord (`/dashboard`). La clé n'est affichée qu'une seule fois.
2. Appeler l'API avec le header `x-api-key` :

```bash
curl -H "Accept: application/json" \
     -H "x-api-key: VOTRE_CLE" \
     http://127.0.0.1:8000/api/playlists
```

Sans clé ou avec une clé invalide, l'API répond `401` avec `{"message": "Clé API invalide"}`.
