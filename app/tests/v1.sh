#!/bin/bash

BASE="${BASE:-http://localhost:8000/api/v1}"

echo "=== Tests API v1 ($BASE) ==="

# 1. Liste des commandes (200)
CODE=$(curl -s -o /tmp/v1_liste.json -w "%{http_code}" "$BASE/commandes")
echo "[GET /commandes] HTTP $CODE -> /tmp/v1_liste.json"

# 2. Détail d'une commande existante (200)
CODE=$(curl -s -o /tmp/v1_une.json -w "%{http_code}" "$BASE/commandes/1")
echo "[GET /commandes/1] HTTP $CODE -> /tmp/v1_une.json"

# 3. Détail d'une commande inexistante
CODE=$(curl -s -o /tmp/v1_introuvable.json -w "%{http_code}" "$BASE/commandes/999999")
echo "[GET /commandes/999999] HTTP $CODE -> /tmp/v1_introuvable.json"

# 4. Route inexistante (404)
CODE=$(curl -s -o /tmp/v1_404.json -w "%{http_code}" "$BASE/inexistant")
echo "[GET /inexistant] HTTP $CODE -> /tmp/v1_404.json"

# 5. Création invalide - erreur de validation (400)
CODE=$(curl -s -o /tmp/v1_validation.json -w "%{http_code}" \
  -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"table_number": "", "lines": []}')
echo "[POST /commandes (invalide)] HTTP $CODE -> /tmp/v1_validation.json"

# 6. Création valide d'une commande (201)
TODAY=$(date +%Y-%m-%d)
CODE=$(curl -s -o /tmp/v1_creation.json -w "%{http_code}" \
  -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d "{\"customer_id\": 1, \"table_number\": \"Test V1\", \"date_order\": \"$TODAY\", \"lines\": [{\"plat_id\": 1, \"quantity\": 1, \"unit_price\": 12000}]}")
echo "[POST /commandes (valide)] HTTP $CODE -> /tmp/v1_creation.json"

# Récupération de l'ID créé pour tester PUT et DELETE sans modifier les données de seed
CREATED_ID=$(php -r '
  $d = json_decode(file_get_contents("/tmp/v1_creation.json"), true);
  echo $d["id"] ?? $d["data"]["id"] ?? "";
' 2>/dev/null)

if [ -n "$CREATED_ID" ]; then
  # 7. Modification valide du statut (200)
  CODE=$(curl -s -o /tmp/v1_modification.json -w "%{http_code}" \
    -X PUT "$BASE/commandes/$CREATED_ID" \
    -H "Content-Type: application/json" \
    -d '{"status": "EN_PREPARATION", "table_number": "Test V1 Modifiée"}')
  echo "[PUT /commandes/$CREATED_ID (valide)] HTTP $CODE -> /tmp/v1_modification.json"

  # 8. Modification invalide - statut inconnu (400)
  CODE=$(curl -s -o /tmp/v1_modification_invalide.json -w "%{http_code}" \
    -X PUT "$BASE/commandes/$CREATED_ID" \
    -H "Content-Type: application/json" \
    -d '{"status": "STATUT_INVALIDE"}')
  echo "[PUT /commandes/$CREATED_ID (invalide)] HTTP $CODE -> /tmp/v1_modification_invalide.json"

  # 9. Suppression de la commande créée (204)
  CODE=$(curl -s -o /tmp/v1_suppression.json -w "%{http_code}" \
    -X DELETE "$BASE/commandes/$CREATED_ID")
  echo "[DELETE /commandes/$CREATED_ID] HTTP $CODE -> /tmp/v1_suppression.json"
else
  echo "[WARN] Impossible d'extraire l'ID créé, tests PUT/DELETE ignorés."
fi

# 10. Suppression d'une commande inexistante (404)
CODE=$(curl -s -o /tmp/v1_suppression_404.json -w "%{http_code}" \
  -X DELETE "$BASE/commandes/999999")
echo "[DELETE /commandes/999999] HTTP $CODE -> /tmp/v1_suppression_404.json"

echo "=== Fin des tests API v1 ==="
