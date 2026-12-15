# Documentation de l'API — Gargote-Flight

Base URL locale : `http://localhost:8000`

Deux versions cohabitent actuellement :

- **v1 (`/api/v1`)** : version historique, **dépréciée** (conservée pour compatibilité).
- **v2 (`/api/v2`)** : version courante avec enveloppe `data`/`meta`, pagination et filtres.

---

## 1. Tableau récapitulatif des URLs (v1 et v2)

### Version 1 (`/api/v1`) — Dépréciée

| Verbe    | URL                      | Description                                 | Codes de retour     | Statut                  |
| -------- | ------------------------ | ------------------------------------------- | ------------------- | ----------------------- |
| `GET`    | `/api/v1/commandes`      | Liste des commandes (sans enveloppe `meta`) | `200`               | Dépréciée (implémentée) |
| `GET`    | `/api/v1/commandes/{id}` | Détail d'une commande, lignes et historique | `200`               | Dépréciée (implémentée) |
| `POST`   | `/api/v1/commandes`      | Création d'une commande avec ses lignes     | `201`, `400`        | Dépréciée (implémentée) |
| `PUT`    | `/api/v1/commandes/{id}` | Mise à jour d'une commande et de son statut | `200`, `400`, `404` | Dépréciée (implémentée) |
| `DELETE` | `/api/v1/commandes/{id}` | Suppression logique d'une commande          | `204`, `400`, `404` | Dépréciée (implémentée) |

### Version 2 (`/api/v2`) — Courante

| Verbe    | URL                      | Description                                                              | Codes de retour     | Statut        |
| -------- | ------------------------ | ------------------------------------------------------------------------ | ------------------- | ------------- |
| `GET`    | `/api/v2/commandes`      | Liste paginée et filtrée des commandes (`data` + `meta`)                 | `200`               | Implémentée   |
| `GET`    | `/api/v2/commandes/{id}` | Détail d'une commande au format v2 (`data` + montant structuré)          | `200`, `404`        | À implémenter |
| `POST`   | `/api/v2/commandes`      | Création d'une commande avec erreurs détaillées champ par champ (`champs`) | `201`, `400`      | À implémenter |
| `PUT`    | `/api/v2/commandes/{id}` | Mise à jour d'une commande et de son statut avec validation v2           | `200`, `400`, `404` | À implémenter |
| `DELETE` | `/api/v2/commandes/{id}` | Suppression logique d'une commande                                       | `204`, `400`, `404` | À implémenter |

> Toute route ou version inconnue (ex. `GET /api/v9/commandes`) retourne un code HTTP `404` avec `{"erreur": "Route introuvable"}`.

---

## 2. Exemples `curl` et réponses

### `GET /api/v1/commandes`

```bash
curl -s http://localhost:8000/api/v1/commandes
```

Réponse (`200 OK`, avec en-têtes `Deprecation`, `Sunset`, `Link`) :

```json
[
  {
    "id": 7,
    "table_number": "Table 5",
    "status": "EN_ATTENTE",
    "date_order": "2026-12-15",
    "customer_name": "Rakoto Jean",
    "user_name": null,
    "total_amount": 40000,
    "lines_count": 2
  }
]
```

### `GET /api/v1/commandes/{id}`

```bash
curl -s http://localhost:8000/api/v1/commandes/1
```

Réponse (`200 OK`) :

```json
{
  "success": true,
  "message": "Commande récupérée avec succès.",
  "data": {
    "order": {
      "id": 1,
      "customer_id": 1,
      "table_number": "Table 1",
      "status": "PAYEE",
      "date_order": "2026-12-07",
      "lines": [
        {
          "id": 1,
          "plat_id": 1,
          "quantity": 2,
          "unit_price": 12000,
          "line_total": 24000,
          "plat_name": "Ravitoto sy Henakisoa"
        }
      ],
      "total_amount": 24000
    },
    "statuses": {
      "EN_ATTENTE": "En attente",
      "EN_PREPARATION": "En préparation",
      "SERVIE": "Servie",
      "PAYEE": "Payée",
      "ANNULEE": "Annulée"
    },
    "history": [],
    "allowed_next_statuses": []
  }
}
```

### `POST /api/v1/commandes`

```bash
curl -s -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "customer_id": 1,
    "table_number": "Table 5",
    "date_order": "2026-12-15",
    "lines": [
      { "plat_id": 1, "quantity": 1, "unit_price": 12000 }
    ]
  }'
```

Réponse (`201 Created`, en-tête `Location: /api/v1/commandes/8`) :

```json
{
  "id": 8,
  "customer_id": 1,
  "table_number": "Table 5",
  "status": "EN_ATTENTE",
  "date_order": "2026-12-15",
  "lines": [
    {
      "id": 19,
      "plat_id": 1,
      "quantity": 1,
      "unit_price": 12000,
      "line_total": 12000,
      "plat_name": "Ravitoto sy Henakisoa"
    }
  ],
  "total_amount": 12000
}
```

En cas d'erreur de validation (`400 Bad Request`) :

```json
{ "erreur": "Champs invalides ou manquants (table_number, lines)" }
```

### `PUT /api/v1/commandes/{id}`

```bash
curl -s -X PUT http://localhost:8000/api/v1/commandes/8 \
  -H "Content-Type: application/json" \
  -d '{ "status": "EN_PREPARATION", "table_number": "Table 5B" }'
```

Réponse (`200 OK`) : objet commande mis à jour. En cas de transition interdite ou statut invalide (`400`) : `{"erreur": "Statut invalide"}` ou `{"erreur": "Transition de statut non autorisée"}`. Si l'identifiant est inconnu (`404`) : `{"erreur": "Commande introuvable"}`.

### `DELETE /api/v1/commandes/{id}`

```bash
curl -i -X DELETE http://localhost:8000/api/v1/commandes/8
```

Réponse : `204 No Content` (ou `404 Not Found` avec `{"erreur": "Commande introuvable"}`).

### `GET /api/v2/commandes`

Paramètres de requête optionnels : `page` (défaut `1`), `limite` (`5`, `10`, `20`, `50` — défaut `10`), `status` (ex. `PAYEE`, `EN_ATTENTE`), `q` (recherche), `period`, `date_from`, `date_to`, `overdue=1`, `sort`, `dir` (`ASC`/`DESC`).

```bash
curl -s "http://localhost:8000/api/v2/commandes?page=1&limite=5&status=PAYEE"
```

Réponse (`200 OK`) :

```json
{
  "data": [
    {
      "id": 1,
      "table_number": "Table 1",
      "status": "PAYEE",
      "date_order": "2026-12-07",
      "customer_name": "Rakoto Jean",
      "user_name": "Administrateur",
      "total_amount": 24000,
      "lines_count": 1
    }
  ],
  "meta": {
    "page": 1,
    "limite": 5,
    "total": 1
  }
}
```

---

## 3. Tableau des différences entre v1 et v2

| #   | Élément               | v1 (`/api/v1`)                                       | v2 (`/api/v2`)                                                                  |
| --- | --------------------- | ---------------------------------------------------- | ------------------------------------------------------------------------------- |
| 1   | Enveloppe de la liste | Tableau direct `[ {...}, {...} ]`                    | Objet `{ "data": [...], "meta": { "page": ..., "limite": ..., "total": ... } }` |
| 2   | Pagination            | Paramètre `per_page`, pas de métadonnées `meta`      | Paramètres `?page=1&limite=10` avec objet `meta` (`page`, `limite`, `total`)    |
| 3   | Filtre par statut     | `?status=...` (sensible à la casse côté appelant)    | `?status=...` normalisé automatiquement en majuscules (`PAYEE`, `EN_ATTENTE`)   |
| 4   | En-têtes HTTP         | `Deprecation: true`, `Sunset`, `Link` vers `/api/v2` | Pas d'en-tête de dépréciation                                                   |
| 5   | Cycle de vie          | Version figée et dépréciée                           | Version active recommandée                                                      |

---

## 4. Calendrier de dépréciation et de retrait de la v1

- **Date de dépréciation de la v1 :** `2026-12-15` (signalée par l'en-tête HTTP `Deprecation: true` et `Link: </api/v2>; rel="successor-version"`).
- **Date de retrait prévue (`Sunset`) :** `Wed, 30 Jun 2027 23:59:59 GMT` (signalée par l'en-tête HTTP `Sunset: Wed, 30 Jun 2027 23:59:59 GMT`).

---

## 5. Conseil de migration d'un client v1 vers v2

1. Remplacez le préfixe d'URL `/api/v1` par `/api/v2` pour les appels de liste (`GET /api/v2/commandes`).
2. Adaptez la lecture de la réponse JSON : la liste des commandes se trouve désormais dans `reponse.data` et les informations de pagination dans `reponse.meta`.
3. Remplacez le paramètre de requête `per_page` par `limite` (valeurs autorisées : `5`, `10`, `20`, `50`).
4. Surveillez les en-têtes `Deprecation` et `Sunset` dans vos logs clients avant la date de retrait du `30 juin 2027`.
