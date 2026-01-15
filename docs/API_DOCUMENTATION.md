# 📚 API SahelConnect - Documentation Rapide

## Base URL
```
http://localhost:8000/api
```

---

## 📋 Endpoints

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/listings` | Liste des annonces |
| POST | `/listings` | Créer une annonce |
| GET | `/listings/{id}` | Voir une annonce |
| PUT | `/listings/{id}` | Modifier une annonce |
| DELETE | `/listings/{id}` | Supprimer une annonce |
| POST | `/listings/import` | Import en masse |

---

## 1. Lister les annonces
```bash
GET /api/listings
```

### Filtres disponibles

- `status` - published, draft, sold
- `region` - Niamey, Maradi, etc.
- `min_price` / `max_price` - Fourchette de prix
- `q` - Recherche par mot-clé
- `per_page` - Nombre par page (max 100)

### Exemple
```bash
curl "http://localhost:8000/api/listings?status=published&region=Niamey"
```

---

## 2. Créer une annonce
```bash
POST /api/listings
```

### Champs obligatoires
```json
{
  "sellerId": "uuid",
  "title": "Toyota Corolla 2020",
  "price": 15000000,
  "location": {
    "lat": 13.5127,
    "lon": 2.1128,
    "region": "Niamey"
  }
}
```

### Champs optionnels

- `description` - Description détaillée
- `currency` - XOF (défaut), USD, EUR
- `specs` - Spécifications (brand, model, year, color, etc.)
- `km` - Kilométrage
- `vin` - Numéro VIN
- `images` - Tableau d'URLs
- `status` - draft (défaut), published, sold
- `nipa_score` - Score 0-100

---

## 3. Voir une annonce
```bash
GET /api/listings/{id}
```

Exemple :
```bash
curl http://localhost:8000/api/listings/uuid-de-l-annonce
```

---

## 4. Modifier une annonce
```bash
PUT /api/listings/{id}
```

Tous les champs sont optionnels :
```json
{
  "title": "Nouveau titre",
  "price": 14000000,
  "status": "published"
}
```

---

## 5. Supprimer une annonce
```bash
DELETE /api/listings/{id}
```

---

## 6. Import en masse
```bash
POST /api/listings/import
```

Maximum 100 annonces :
```json
{
  "listings": [
    {
      "sellerId": "uuid",
      "title": "Voiture 1",
      "price": 10000000,
      "location": {"lat": 13.5127, "lon": 2.1128, "region": "Niamey"}
    },
    {
      "sellerId": "uuid",
      "title": "Voiture 2",
      "price": 12000000,
      "location": {"lat": 13.5127, "lon": 2.1128, "region": "Niamey"}
    }
  ]
}
```

---

## 📊 Format de Réponse

### Succès (200/201)
```json
{
  "success": true,
  "message": "Opération réussie",
  "data": { ... }
}
```

### Erreur (422/404/500)
```json
{
  "success": false,
  "message": "Message d'erreur",
  "errors": { ... }
}
```

---

## 🎯 Tests Rapides

### Vérifier que l'API fonctionne
```bash
curl http://localhost:8000/api/health
```

### Voir toutes les annonces
```bash
curl http://localhost:8000/api/listings
```

### Chercher "Toyota"
```bash
curl "http://localhost:8000/api/listings/search?q=Toyota"
```

---

## 🔑 Codes HTTP

- `200` - OK
- `201` - Créé
- `404` - Non trouvé
- `422` - Erreur de validation
- `500` - Erreur serveur

---

**Documentation complète disponible sur demande**