# 🛍️ API REST - Gestion de Produits

API CRUD simple avec Laravel 11 et SQLite.

## 🚀 Installation
```bash
# Cloner et installer
composer install
cp .env.example .env
php artisan key:generate

# Configurer SQLite dans .env
DB_CONNECTION=sqlite

# Créer la base de données
touch database/database.sqlite

# Migrer et démarrer
php artisan migrate
php artisan serve
```

## 📡 Endpoints

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/api/produits` | Liste tous les produits |
| POST | `/api/produits` | Crée un produit |
| GET | `/api/produits/{id}` | Affiche un produit |
| PUT | `/api/produits/{id}` | Modifie un produit |
| DELETE | `/api/produits/{id}` | Supprime un produit |

## 📝 Exemple

**Créer un produit :**
```bash
POST /api/produits
{
    "nom": "Ordinateur",
    "prix": 899.99
}
```

**PowerShell :**
```powershell
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/produits" `
  -Method POST `
  -Headers @{"Accept"="application/json"; "Content-Type"="application/json"} `
  -Body '{"nom":"Ordinateur","prix":899.99}'
```

## 📦 Structure
```
app/
├── Http/Controllers/ProductController.php
├── Models/Product.php
database/
├── migrations/XXXX_create_products_table.php
routes/
└── api.php
```

## ✅ Validation

- **nom** : requis, string, max 255
- **prix** : requis, numérique, >= 0

## 🛠️ Commandes utiles
```bash
php artisan route:list              # Voir les routes
php artisan migrate:fresh           # Reset DB
php artisan optimize:clear          # Clear cache
```