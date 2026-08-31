# TaskFlow

Application web de gestion de tâches développée avec Laravel.

## Présentation

TaskFlow permet à chaque utilisateur de créer un compte, de se connecter et de gérer ses propres tâches : création, modification, classement par catégorie, suivi d'échéance et statut (terminée ou non). Chaque utilisateur ne voit et ne peut modifier que ses propres tâches.

## Fonctionnalités

- Authentification (inscription, connexion, réinitialisation de mot de passe, vérification d'e-mail)
- Gestion du profil utilisateur
- Création, modification et suppression de tâches
- Association des tâches à des catégories
- Date d'échéance et statut (terminée / à faire)
- Autorisations : un utilisateur ne peut agir que sur ses propres tâches

## Stack technique

- **Backend** : Laravel 13 (PHP 8.3+)
- **Base de données** : Eloquent ORM, migrations versionnées
- **Frontend** : Blade, Alpine.js, Tailwind CSS
- **Build** : Vite
- **Tests** : PHPUnit

## Prérequis

- PHP 8.3 ou supérieur
- Composer
- Node.js et npm

## Installation

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate

npm run build
```

## Lancer le projet en développement

```bash
php artisan serve
npm run dev
```

L'application est ensuite accessible sur `http://localhost:8000`.

## Structure du projet

```
app/
├── Http/
│   ├── Controllers/     Logique des requêtes (tâches, profil, authentification)
│   └── Requests/        Validation des données entrantes
├── Models/               Modèles Eloquent (Task, Category, User)
├── Policies/              Règles d'autorisation
└── Providers/            Configuration au démarrage de l'application

database/
├── migrations/           Structure des tables
├── factories/             Génération de données de test
└── seeders/                Peuplement de la base de données

resources/
├── views/                 Templates Blade
├── css/                    Styles (Tailwind)
└── js/                      Scripts

routes/
├── web.php                Routes principales
└── auth.php               Routes d'authentification
```

## Tests

```bash
php artisan test
```
