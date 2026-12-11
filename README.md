# Gargote-Flight

Application web de gestion quotidienne d'une gargote / restaurant construite avec **FlightPHP 3**, **SQLite (PDO)** et **Tailwind CSS**.

## Prérequis

- PHP `>= 8.0` avec l'extension `pdo_sqlite` activée (`php -m | grep pdo_sqlite`)
- Composer
- `sqlite3` (CLI)

## Installation et lancement

1. **Installer les dépendances PHP :**

   ```bash
   composer install
   ```

2. **Configurer l'environnement :**
   Si `app/config/config.php` n'existe pas encore :

   ```bash
   cp app/config/config_sample.php app/config/config.php
   ```

   Vérifiez que `database.file_path` pointe vers `gargote.sqlite` à la racine du projet.

3. **Créer et peupler la base de données SQLite :**

   ```bash
   rm -f gargote.sqlite
   sqlite3 gargote.sqlite < database/schema.sql
   sqlite3 gargote.sqlite < database/seed.sql
   ```

4. **Lancer le serveur de développement :**
   ```bash
   php -S localhost:8000 -t public
   ```
   Ouvrez ensuite `http://localhost:8000` dans votre navigateur.

## Structure du projet

```text
app/
  config/         Configuration FlightPHP, services (PDO SQLite, session, Tracy) et routes
  controllers/    Contrôleurs MVC (Plats, Catégories, Commandes, Profil, Reset MDP, Audit)
  middlewares/    Middlewares HTTP (SecurityHeadersMiddleware)
  models/         Modèles PDO (requêtes préparées)
  utils/          Utilitaires (Validator, Csrf, AuditLogger)
  views/          Vues PHP (layouts, composants d'états, modules)
database/
  schema.sql      Schéma SQLite complet (contraintes, clés étrangères, soft-delete)
  seed.sql        Jeu de données de démonstration
docs/
  note-de-recherche.md  Note de recherche technique
public/
  index.php       Point d'entrée unique (Front Controller)
  js/form-guard.js Script anti-double clic sur les formulaires
```

## Fonctionnalités implémentées (Personne B)

- **Socle UI & Navigation** : Layout principal responsive, menu, page 404 personnalisée, composants d'états réutilisables (`loading`, `empty`, `error`, `confirm_modal`) sans emojis (icônes SVG uniquement).
- **Catalogue Plats & Catégories** : CRUD complet des catégories et des plats, gestion de la disponibilité (`is_available`), filtres par recherche/catégorie/stock et suppression logique (`deleted_at`).
- **Validation & Anti-double clic** : Validation serveur centralisée (`Validator`), jetons CSRF à rotation (`Csrf`) et verrouillage client des soumissions (`form-guard.js`).
- **Commandes avancées** : Liste paginée avec recherche, filtres (statut, dates), tri dynamique sécurisé, vue détail avec lignes et totaux, changement de statut et annulation.
- **Profil & Paramètres** : Consultation/mise à jour du profil, changement de mot de passe haché (`password_hash`) et préférences utilisateur.
- **Mot de passe oublié** : Génération de jetons à usage unique et expiration (1h), simulation locale du lien de réinitialisation.
- **Journal d'audit** : Traçabilité automatique des actions sensibles dans `audit_logs` avec vue filtrable et paginée.

## Comptes de démonstration (`seed.sql`)

| Rôle                     | Email                       | Mot de passe (démo) |
| :----------------------- | :-------------------------- | :------------------ |
| Administrateur (`ADMIN`) | `admin@gargote.local`       | `admin123`          |
| Gestionnaire (`MANAGER`) | `manager@gargote.local`     | `gestionnaire123`   |
| Utilisateur (`USER`)     | `soa.serveur@gargote.local` | `utilisateur123`    |

git commit -m "feat(ui): ajouter navigation sidebar responsive filtree par role"
