# Flight MVC

Squelette MVC minimal avec Flight PHP 3.

## Installation

```bash
composer install
composer dump-autoload
```

## Démarrage en développement

```bash
php -S localhost:8000 -t public public/router.php
```

Ouvrez ensuite <http://localhost:8000>.

## Structure

- `app/Controller/` : contrôleurs
- `app/Model/` : modèles
- `app/Views/` : vues
- `config/routes.php` : routes de l’application
- `public/` : point d’entrée et fichiers accessibles publiquement
