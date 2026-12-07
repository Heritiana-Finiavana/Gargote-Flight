# TODO — Tâches Personne B (Gargote-Flight)

Liste détaillée des fonctionnalités assignées à **Personne B** (issues de `taches.md`), organisées par phase et par branche Git.

---

## Phase 1 — Socle & Base de données (Niveau 1)

### Branche : `feat/db-sqlite-seed` (déjà mergée dans `dev`)
- [x] Créer `database/schema.sql` avec les tables initiales (`roles`, `categories`, `users`, `customers`, `plats`, `orders`, `orders_lines`)
- [x] Créer `database/seed.sql` avec le jeu de données de démonstration (rôles, catégories, utilisateurs, clients, plats, commandes)
- [x] Générer la base SQLite locale `gargote.sqlite`

### Branche : `feat/layout-navigation-states`
- [x] Créer le layout principal (`app/views/layouts/main.php`) avec barre de navigation responsive, messages flash et pied de page (sans aucun emoji, uniquement des icônes SVG)
- [x] Créer la page d'accueil (`app/views/home.php`) avec accès directs aux modules et icônes SVG uniquement
- [x] Créer la page d'erreur 404 (`app/views/errors/404.php`) et configurer `Flight::map('notFound', ...)`
- [x] Créer les composants d'états réutilisables dans `app/views/components/` :
  - [x] `loading.php` : composant d'état de chargement (spinner SVG)
  - [x] `empty.php` : composant d'état « liste vide » paramétrable
  - [x] `error.php` : composant d'état d'erreur paramétrable
  - [x] `confirm_modal.php` : modale de confirmation générique pour les suppressions/annulations
- [x] Configurer la connexion PDO SQLite (`PRAGMA foreign_keys = ON`) et le démarrage de session dans `app/config/config.php` et `app/config/services.php`

---

## Phase 2 — Catalogue & Validation (Niveau 2)

### Branche : `feat/plats-categories`
- [x] Mettre à jour `database/schema.sql` et `database/seed.sql` pour ajouter `is_available` sur la table `plats`
- [x] Créer le modèle `app/models/Category.php` (liste, détail, création, modification, suppression, comptage de plats associés)
- [x] Créer le contrôleur `app/controllers/CategoryController.php` et les routes `/categories` (CRUD complet)
- [x] Créer les vues `app/views/categories/index.php` et `app/views/categories/form.php` (avec icônes SVG et composants d'états)
- [x] Créer le modèle `app/models/Plat.php` (liste avec filtres catégorie/disponibilité, détail, création, modification, bascule de disponibilité `is_available`, suppression logique `deleted_at`)
- [x] Créer le contrôleur `app/controllers/PlatController.php` et les routes `/plats` (CRUD complet + toggle disponibilité)
- [x] Créer les vues `app/views/plats/index.php` et `app/views/plats/form.php` (badges de disponibilité SVG, modale de confirmation)

### Branche : `feat/form-validation-antidoubleclick`
- [x] Créer `app/utils/Validator.php` (validation côté serveur : requis, chaîne min/max, numérique positif, email, liste de valeurs autorisées, récupération des anciennes saisies `old` et erreurs par champ)
- [x] Créer `app/utils/Csrf.php` (jeton CSRF / anti-rejeu à usage unique pour empêcher les doubles soumissions côté serveur)
- [x] Ajouter le script client anti-double clic (`public/js/form-guard.js`) qui verrouille le bouton de soumission et affiche un spinner SVG lors de l'envoi
- [x] Intégrer la validation serveur, les jetons CSRF et l'anti-double clic dans les formulaires existants (Plats & Catégories) et le layout principal

---

## Phase 3 — Commandes avancées & Profil (Niveau 2)

### Branche : `feat/orders-advanced`
- [x] Mettre à jour `database/schema.sql` et `database/seed.sql` pour ajouter `status` sur la table `orders` (`EN_ATTENTE`, `EN_PREPARATION`, `SERVIE`, `PAYEE`, `ANNULEE`)
- [x] Créer le modèle `app/models/Order.php` :
  - [x] Liste paginée avec recherche (`q` sur table ou nom client), filtre par statut, filtre par plage de dates (`date_from`, `date_to`) et tri (`date_order`, `total_amount`, `table_number`, `ASC`/`DESC`)
  - [x] Détail d'une commande avec jointure client, serveur et lignes (`orders_lines` + `plats`) + calcul du total
  - [x] Mise à jour du statut et annulation (`ANNULEE`)
- [x] Créer le contrôleur `app/controllers/OrderController.php` et les routes (`/orders`, `/orders/@id`, `/orders/@id/status`, `/orders/@id/cancel`) avec gestion 404
- [x] Créer les vues `app/views/orders/index.php` et `app/views/orders/show.php` (filtres, tri, badges SVG, modale de confirmation d'annulation)

### Branche : `feat/user-profile-settings`
- [x] Créer le modèle `app/models/User.php` (lecture par ID/email, mise à jour profil, mise à jour mot de passe haché)
- [x] Créer le contrôleur `app/controllers/ProfileController.php` et les routes (`/profile`, `/settings`)
- [x] Créer la vue `app/views/profile/index.php` (édition nom/email et changement de mot de passe avec validation et anti-double clic)
- [x] Créer la vue `app/views/profile/settings.php` (paramètres utilisateur : éléments par page, affichage compact, confirmation avant action)

---

## Phase 4 — Fonctions avancées & Finition (Niveau 3)

### Branche : `feat/forgot-password`
- [x] Ajouter la table `password_resets` dans `database/schema.sql` (`id`, `email`, `token`, `expires_at`, `used_at`, `created_at`)
- [x] Créer le modèle `app/models/PasswordReset.php` (création de token sécurisé avec expiration, vérification, invalidation après usage)
- [x] Créer le contrôleur `app/controllers/PasswordResetController.php` et les routes (`GET/POST /forgot-password`, `GET/POST /reset-password/@token`)
- [x] Créer les vues `app/views/auth/forgot_password.php` et `app/views/auth/reset_password.php` (avec simulation d'envoi de lien en environnement local)

### Branche : `feat/audit-logs`
- [x] Ajouter la table `audit_logs` dans `database/schema.sql` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `ip_address`, `created_at`)
- [x] Créer l'utilitaire `app/utils/AuditLogger.php` et le modèle `app/models/AuditLog.php`
- [x] Brancher `AuditLogger::log(...)` sur les actions sensibles (CRUD plats/catégories, changement de statut/annulation commande, modification profil, réinitialisation mot de passe)
- [x] Créer le contrôleur `app/controllers/AuditLogController.php` et la route `GET /audit-logs` (filtres par action, entité, recherche, pagination)
- [x] Créer la vue `app/views/audit/index.php`

### Branche : `docs/readme-research-note`
- [x] Rédiger/compléter `README.md` (présentation, prérequis, installation SQLite, lancement du serveur, structure, routes, comptes de démo)
- [x] Rédiger la note de recherche technique dans `docs/note-de-recherche.md` (architecture FlightPHP, PDO & requêtes préparées, sécurité CSRF/validation, soft-delete, journal d'audit)
