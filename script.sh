#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
DB_FILE="${ROOT_DIR}/gargote.sqlite"
SCHEMA_FILE="${ROOT_DIR}/database/schema.sql"
SEED_FILE="${ROOT_DIR}/database/seed.sql"

if ! command -v sqlite3 >/dev/null 2>&1; then
    echo "Erreur : sqlite3 n'est pas installé." >&2
    exit 1
fi

if [[ ! -f "${SCHEMA_FILE}" ]]; then
    echo "Erreur : fichier introuvable (${SCHEMA_FILE})." >&2
    exit 1
fi

if [[ ! -f "${SEED_FILE}" ]]; then
    echo "Erreur : fichier introuvable (${SEED_FILE})." >&2
    exit 1
fi

echo "Création de la base de données : ${DB_FILE}"
rm -f "${DB_FILE}"

echo "Création des tables depuis database/schema.sql..."
sqlite3 "${DB_FILE}" < "${SCHEMA_FILE}"

echo "Insertion des données de démonstration depuis database/seed.sql..."
sqlite3 "${DB_FILE}" < "${SEED_FILE}"

echo "Base de données prête. Tables créées :"
sqlite3 "${DB_FILE}" ".tables"
