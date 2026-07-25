# Ivoire Transfer Players

Projet Laravel 13 — plateforme de suivi des transferts de joueurs ivoiriens.

Structure inspirée de [ivoireindustriemag](../ivoireindustriemag).

## Prérequis

- PHP 8.3+
- Composer
- Node.js (pour Vite)

## Installation

```bash
composer install
cp .env.example .env   # si besoin
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## Accès WAMP

URL locale typique : `http://localhost/ivoiretransferplayers/public`

- Site public : `/fr` ou `/en`
- Admin : `/admin/login`
- Dashboard : `/admin` (authentification requise)

## Template front (soccer)

Le thème HTML **Soccer** (RS Theme) est intégré comme sur `ivoireindustriemag` :

- Assets statiques dans `public/css/`, `public/js/`, `public/images/`
- Layout Blade : `resources/views/layouts/front.blade.php`
- Partials : `resources/views/front/partials/` (`head`, `header`, `footer`, `loader`, `scripts`, etc.)
- Pages : `front/home`, `about`, `contact`, `errors/404`

Archive source : `soccer.zip` (extrait dans `_soccer_template/`, ignoré par Git).

## Structure

```
app/
├── Http/Controllers/
│   ├── Admin/          # Back-office
│   ├── Auth/           # Authentification admin & client
│   └── Front/          # Site public
├── Http/Middleware/
├── Helpers/helpers.php
└── Services/           # Logique métier (à développer)
config/ivoiretransferplayers.php
lang/fr|en/
resources/views/
├── admin/
├── auth/
├── front/
├── layouts/
└── errors/
routes/
├── web.php             # Routes publiques + auth
├── admin.php           # Routes back-office
└── api.php
```

## Rôles utilisateur

- `super_admin`, `admin`, `editor` — accès back-office
- `subscriber` — compte client front

## Développement

```bash
composer dev
```

Ou séparément :

```bash
php artisan serve
npm run dev
```
