# Yokaipedia

Yokaipedia est une application web de recensement des **yokai**, les créatures surnaturelles du folklore japonais. Elle permet de consulter un bestiaire, d'afficher la fiche détaillée d'une créature et de rechercher dans les archives.

## Fonctionnalités

- Consultation du bestiaire des yokai
- Affichage des informations détaillées : nom, origine, niveau de danger, description et faiblesse
- Recherche publique dans les archives
- Authentification des administrateurs
- Gestion des yokai depuis un back-office réservé aux administrateurs
- Interface inspirée des archives occultes et du folklore japonais

## Technologies utilisées

- **Laravel 13**
- **PHP 8.3 ou supérieur**
- **Laravel Sanctum** pour l'authentification
- **Blade** pour les vues
- **Tailwind CSS 4**
- **Vite** pour la compilation des assets
- **SQLite** ou autre base de données compatible avec Laravel

## Répartition du travail

- **Néhémie** : réalisation des vues Blade de la page d'accueil et de la page de détail d'un yokai (`resources/views/yokai.blade.php` et `resources/views/detail.blade.php`).
- **Kaori** : réalisation du reste du projet, principalement le backend.

## Installation

### Prérequis

- PHP 8.3 ou supérieur
- Composer
- Node.js et npm
- Une base de données compatible avec Laravel

### Mise en place

Cloner le projet puis installer les dépendances :

```bash
git clone https://github.com/esig-jura/Yokaipedia.git
cd Yokaipedia
composer install
npm install
```

Créer le fichier d'environnement et générer la clé de l'application :

```bash
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans le fichier `.env`, puis lancer les migrations :

```bash
php artisan migrate
```

Compiler les assets :

```bash
npm run build
```

## Lancer le projet en développement

```bash
composer run dev
```

L'application sera accessible à l'adresse indiquée par Laravel, généralement [http://localhost:8000](http://localhost:8000).

Pour lancer séparément le serveur Laravel et Vite :

```bash
php artisan serve
npm run dev
```

## Routes principales

| Route | Description |
| --- | --- |
| `/yokais` | Liste des yokai recensés |
| `/yokais/{id}` | Fiche détaillée d'un yokai |
| `/recherche` | Recherche dans les archives |
| `/login` | Connexion administrateur |
| `/admin/yokais` | Gestion des yokai par les administrateurs |

## Tests

Lancer la suite de tests avec :

```bash
composer test
```

## Licence

Ce projet est développé dans un cadre pédagogique. Sauf indication contraire, les éléments du projet sont distribués sous licence MIT.
