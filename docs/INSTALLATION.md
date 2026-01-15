# 🚀 Guide d'Installation - SahelConnect Listings API

Ce guide vous accompagne pas à pas pour installer et configurer l'API.

## 📋 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- PHP 8.2 ou supérieur
- Composer 2.6 ou supérieur
- MySQL 8.0
- Git

### Vérifier les versions
```bash
php -v
composer -v
mysql --version
```

## 📦 Installation

### Étape 1 : Installer les dépendances
```bash
composer install
```

### Étape 2 : Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### Étape 3 : Configurer la base de données

Ouvrez `.env` et modifiez :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sahelconnect_listings
DB_USERNAME=root
DB_PASSWORD=
```

### Étape 4 : Créer la base

Dans HeidiSQL ou via MySQL :
```sql
CREATE DATABASE sahelconnect_listings CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Étape 5 : Migrations et données
```bash
php artisan migrate:fresh --seed
```

### Étape 6 : Démarrer
```bash
php artisan serve
```

API accessible sur : `http://localhost:8000/api`

## ✅ Test rapide
```bash
curl http://localhost:8000/api/health
curl http://localhost:8000/api/listings
```

## 🐛 Dépannage

### Erreur connexion MySQL
- Vérifiez que MySQL est démarré dans Laragon
- Vérifiez les credentials dans `.env`

### Table not found
```bash
php artisan migrate:fresh --seed
```

### Class not found
```bash
composer dump-autoload
```

## 📊 Commandes utiles
```bash
# Routes disponibles
php artisan route:list --path=api

# Vider le cache
php artisan cache:clear

# Statistiques
php artisan tinker
>>> App\Models\Listing::count()
>>> App\Models\User::count()

# Réinitialiser
php artisan migrate:fresh --seed
```

## 📧 Support

Email: dev@sahelconnect.com