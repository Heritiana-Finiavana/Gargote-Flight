# Note de recherche technique — Gargote-Flight

## 1. Architecture FlightPHP et routage MVC

FlightPHP est un micro-framework PHP léger reposant sur un **Front Controller** unique (`public/index.php`) qui charge l'amorçage (`app/config/bootstrap.php`), les services (`app/config/services.php`) et la table de routage (`app/config/routes.php`).

- **Groupement de routes et middlewares** : Les routes sont regroupées sous `SecurityHeadersMiddleware`, permettant d'appliquer de manière uniforme les en-têtes de sécurité HTTP (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`).
- **Gestion centralisée des erreurs 404** : `Flight::map('notFound', ...)` renvoie un code HTTP `404` et rend la vue dédiée `app/views/errors/404.php` dans le layout principal, y compris lorsqu'une ressource demandée en base (ex. `/orders/99999` ou `/plats/99999/edit`) n'existe pas.

## 2. Persistance SQLite avec PDO et requêtes préparées

Le service `Flight::db()` est configuré dans `app/config/services.php` avec `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` et l'activation explicite des clés étrangères (`PRAGMA foreign_keys = ON;`), qui sont désactivées par défaut sous SQLite.

- **Prévention des injections SQL** : Toutes les requêtes paramétrées utilisent des requêtes préparées (`prepare` + `execute` / `bindValue` typé pour `LIMIT`/`OFFSET`).
- **Tri dynamique sécurisé** : Dans le module Commandes (`Order::paginate`), le nom de colonne et le sens de tri (`ASC`/`DESC`) passent par une liste blanche explicite (`$sortMap`) avant d'être interpolés dans la clause `ORDER BY`.

## 3. Validation, protection CSRF et anti-double clic

- **Validation côté serveur (`app/utils/Validator.php`)** : Chaque formulaire est validé côté serveur (présence, longueur, nombres positifs, format email, appartenance à une liste) avant toute écriture en base. Les valeurs saisies sont conservées en cas d'erreur afin d'éviter la ressaisie.
- **Protection CSRF et anti-rejeu (`app/utils/Csrf.php`)** : Chaque formulaire `POST` embarque un jeton aléatoire généré via `random_bytes(32)`. La vérification utilise `hash_equals` et effectue une rotation du jeton après validation réussie, empêchant à la fois les attaques CSRF et la double soumission côté serveur.
- **Anti-double clic côté client (`public/js/form-guard.js`)** : Dès la soumission valide d'un formulaire, le bouton d'envoi est désactivé et affiche un indicateur SVG de chargement.

## 4. Suppression logique (`deleted_at`) et journal d'audit (`audit_logs`)

- **Suppression logique** : Les entités critiques (`plats`, `orders`, `customers`, `users`) disposent d'une colonne `deleted_at` afin de préserver l'intégrité historique des commandes passées (les lignes `orders_lines` restent consultables même si un plat est retiré de la carte).
- **Traçabilité (`AuditLogger`)** : Les opérations de création, modification, suppression, changement de statut de commande, mise à jour de profil et réinitialisation de mot de passe enregistrent un événement dans `audit_logs` (utilisateur, action, entité, identifiant, détails, adresse IP et horodatage).
