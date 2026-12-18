# BiblioToGo

Application web de gestion d'une bibliothèque de documents, avec demandes de lecture et espaces séparés pour les administrateurs et les utilisateurs.

## Fonctionnalités
- Authentification et gestion du profil
- **Rôles** : espace administrateur et espace utilisateur
- Gestion des **documents** (création, consultation, modification, suppression)
- **Demandes de lecture** : l'utilisateur en soumet une, l'administrateur l'accepte ou la refuse (actions en lot possibles)
- Gestion des **étudiants** et **import d'utilisateurs** en masse
- Tableaux de bord administrateur et utilisateur

## Stack
Laravel (PHP), Blade, Tailwind CSS, Vite, MySQL

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Configurer la base de données dans .env
php artisan migrate
npm run dev
php artisan serve
```
