Requête du graphique d’évolution

# Suivi d'avancement du binôme : niveau 2

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme


| Champ                                       | Valeur                                                                                                         |
| --------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| Membre 1 (user git)                         | Heritiana-Finiavana (absent)                                                                                   |
| ETU 1 (numéro étudiant du membre 1)       | ETU004218 (absent)                                                                                             |
| Membre 2 (user git)                         | sandih77                                                                                                       |
| ETU 2 (numéro étudiant du membre 2)       | ETU004174                                                                                                      |
| Contexte choisi (gargote, papeterie, autre) | Gargote                                                                                                        |
| Nom du projet                               | Gargote-Flight                                                                                                 |
| Adresse du dépôt Git                      | [github.com/Heritiana-Finiavana/Gargote-Flight.git](https://github.com/Heritiana-Finiavana/Gargote-Flight.git) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [X]  Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [X]  Les rôles et la protection des routes fonctionnent
- [X]  Les clients : liste, détail, création, modification et suppression avec confirmation
- [X]  La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [X]  Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble


| #  | Étape                                         | Statut   | Date de fin |
| ---- | ------------------------------------------------ | ---------- | ------------- |
| 1  | Produits et catégories                        | Terminé | 2026-12-08  |
| 2  | Commandes et lignes de commande                | Terminé | 2026-12-08  |
| 3  | Tri, recherche et filtres                      | Terminé | 2026-12-08  |
| 4  | Formulaires complets                           | Terminé | 2026-12-08  |
| 5  | Suppression logique et suppression définitive | Terminé | 2026-12-08  |
| 6  | Tableau de bord                                | En cours | …          |
| 7  | Profil et paramètres                          | Terminé | 2026-12-08  |
| 8  | Navigation et retours à l'utilisateur         | Terminé | 2026-12-08  |
| 9  | Design finalisé                               | En cours | …          |
| 10 | Jalon final et démonstration                  | En cours | …          |

---

## Étape 1 : Produits et catégories


| Fonction                                                            | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Tables `Category` et `Product` ajoutées au schéma                 | [X]  | 2026-12-07 | ETU004174                                |
| Liste des produits avec leur catégorie                             | [X]  | 2026-12-07 | ETU004174                                |
| Détail d'un produit                                                | [X]  | 2026-12-07 | ETU004174                                |
| Création et modification d'un produit (prix, stock, catégorie)    | [X]  | 2026-12-08 | ETU004174                                |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [X]  | 2026-12-08 | ETU004174                                |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

- Clés étrangères et intégrité (PRAGMA foreign_keys = ON) :

  - plats.category_id référence categories(id) (ON DELETE CASCADE, NULL autorisé si sans catégorie) et categories.name est UNIQUE pour éviter les doublons.
  - stocks.plat_id référence plats(id) avec une contrainte UNIQUE (relation 1-1 entre un plat et son niveau de stock) et ON DELETE CASCADE.
  - stock_movements trace chaque mouvement (ENTREE / SORTIE) avec des clés étrangères vers plats(id) (ON DELETE CASCADE), orders(id) (ON DELETE SET NULL) et users(id) (ON DELETE SET NULL).
  - orders_lines.plat_id utilise ON DELETE RESTRICT associé à une suppression logique (plats.deleted_at) afin de préserver l'historique des commandes passées.
- Contraintes sur le prix et le stock :

  - plats.price est contraint par CHECK (price > 0) (et orders_lines.unit_price CHECK (unit_price > 0)).
  - stocks.quantity et stocks.min_threshold sont contraints par CHECK (quantity >= 0) et CHECK (min_threshold >= 0) pour empêcher tout stock négatif en base.
  - stock_movements.quantity impose CHECK (quantity > 0) et type est restreint à ('ENTREE', 'SORTIE'). La disponibilité plats.is_available est automatiquement synchronisée avec stocks.quantity > 0 lors des entrées et des sorties sur commande.

---

## Étape 2 : Commandes et lignes de commande


| Fonction                                                                  | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Tables `Order` et `OrderLine` ajoutées au schéma                        | [X]  | 2026-12-08 | ETU004218                                |
| Création d'une commande avec plusieurs lignes                            | [X]  | 2026-12-08 | ETU004218                                |
| Prix unitaire copié dans la ligne (`unit_price`)                         | [X]  | 2026-12-08 | ETU004218                                |
| Total de la commande recalculé à chaque modification des lignes         | [X]  | 2026-12-08 | ETU004218                                |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [X]  | 2026-12-08 | ETU004218                                |
| Liste et détail d'une commande avec le client et les lignes              | [X]  | 2026-12-08 | ETU004218                                |
| Un utilisateur ne modifie que ses propres commandes                       | [X]  | 2026-12-08 | ETU004218                                |
| Annulation d'une commande par le gestionnaire                             | [X]  | 2026-12-08 | ETU004218                                |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total d'une commande est calculé en additionnant le montant de chaque ligne, obtenu en multipliant la quantité par le prix unitaire.
Il est automatiquement recalculé à chaque ajout, modification ou suppression d'une ligne de commande.
Le prix unitaire est copié dans unit_price afin de conserver le prix du produit au moment de la commande, même si son prix change ultérieurement.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres


| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Tri par colonne sur l'ensemble des données (côté serveur)            | [X]  | 2026-12-08 | ETU004174                                |
| Recherche textuelle avec délai de déclenchement                       | [X]  | 2026-12-08 | ETU004174                                |
| Filtres (statut, date, catégorie)                                      | [X]  | 2026-12-08 | ETU004174                                |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [X]  | 2026-12-08 | ETU004174                                |
| Message clair quand aucun résultat ne correspond                       | [X]  | 2026-12-08 | ETU004174                                |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

- Clés étrangères et intégrité (PRAGMA foreign_keys = ON) :
  plats.category_id référence categories(id) (ON DELETE CASCADE, NULL autorisé si sans catégorie) et categories.name est UNIQUE pour éviter les doublons.
  stocks.plat_id référence plats(id) avec une contrainte UNIQUE (relation 1-1 entre un plat et son niveau de stock) et ON DELETE CASCADE.
  stock_movements trace chaque mouvement (ENTREE / SORTIE) avec des clés étrangères vers plats(id) (ON DELETE CASCADE), orders(id) (ON DELETE SET NULL) et users(id) (ON DELETE SET NULL).
  orders_lines.plat_id utilise ON DELETE RESTRICT associé à une suppression logique (plats.deleted_at) afin de préserver l'historique des commandes passées.
- Contraintes sur le prix et le stock :
  plats.price est contraint par CHECK (price > 0) (et orders_lines.unit_price CHECK (unit_price > 0)).
  stocks.quantity et stocks.min_threshold sont contraints par CHECK (quantity >= 0) et CHECK (min_threshold >= 0) pour empêcher tout stock négatif en base.
  stock_movements.quantity impose CHECK (quantity > 0) et type est restreint à ('ENTREE', 'SORTIE'). La disponibilité plats.is_available est automatiquement synchronisée avec stocks.quantity > 0 lors des entrées et des sorties sur commande.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [X]  Message d'erreur affiché près du champ concerné
- [X]  Saisie conservée après une erreur
- [X]  Protection contre le double envoi (bouton désactivé ou jeton)
- [X]  Validation côté serveur au moins aussi stricte que côté client
- [X]  Règles de validation de chaque formulaire listées dans le tableau ci-dessous


| Formulaire                                                                  | Règles de validation                                                                                                                               | Message d'erreur affiché                                                                                                                                     |
| ----------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Connexion (`/login`)                                                        | `email` requis et format email valide ; `password` requis                                                                                           | `Le champ « ... » est requis.` / `Adresse email ou mot de passe incorrect.`                                                                                 |
| Inscription (`/register`)                                                   | `name` requis (2–100 car.) ; `email` requis, format email et unique ; `password` requis (6–100 car.) ; `password_confirm` identique à `password` | `Le champ « ... » doit contenir entre 6 et 100 caractères.` / `Cette adresse email est déjà utilisée.` / `Les deux mots de passe ne correspondent pas.` |
| Catégorie (`/categories/create`, `/categories/@id/edit`)                   | `name` requis (2–80 car.) et unique                                                                                                                | `Le champ « Nom de la catégorie » doit contenir entre 2 et 80 caractères.` / `Cette catégorie existe déjà.`                                            |
| Plat (`/plats/create`, `/plats/@id/edit`)                                   | `name` requis (2–100 car.) ; `price` numérique strictement positif (`> 0`) ; `category_id` existant si renseigné                                 | `Le champ « Prix unitaire » doit être un nombre strictement positif.` / `La catégorie sélectionnée est invalide.`                                       |
| Entrée de stock (`/stocks/entry`)                                          | `plat_id` requis et existant ; `quantity` numérique strictement positif (`> 0`)                                                                    | `Le champ « Quantité » doit être un nombre strictement positif.` / `Le plat sélectionné est introuvable.`                                               |
| Client (`/customers/create`, `/customers/@id/edit`)                         | `name` requis (2–120 car.) ; `phone` (6–40 car. si renseigné) ; `email` format valide si renseigné ; `address` (3–255 car. si renseigné)      | `Le champ « Nom complet » est requis.` / `Le champ « Email » doit contenir une adresse email valide.`                                                     |
| Commande (`/orders/create`)                                                 | `table_number` requis (1–100 car.) ; `date_order` requis ; au moins une ligne `plat_id` avec `quantity > 0` et `stock >= quantity`                 | `Veuillez sélectionner au moins un plat avec une quantité positive.` / `Stock insuffisant pour « ... » (disponible : X, demandé : Y).`                   |
| Statut commande (`/orders/@id/status`)                                      | `status` requis et présent dans la liste autorisée (`EN_ATTENTE`, `EN_PREPARATION`, `SERVIE`, `PAYEE`, `ANNULEE`)                                 | `Statut de commande invalide.`                                                                                                                                |
| Profil (`/profile`, `/profile/password`)                                    | `name` (2–100 car.) ; `email` valide et unique ; `current_password` vérifié ; `new_password` (6–100 car.) identique à `confirm_password`       | `Le mot de passe actuel est incorrect.` / `Les deux mots de passe ne correspondent pas.`                                                                      |
| Mot de passe oublié / Reset (`/forgot-password`, `/reset-password/@token`) | `email` requis et format valide ; `password` (6–100 car.) identique à `confirm_password` ; jeton valide, non expiré et non utilisé              | `Le champ « Adresse email » doit contenir une adresse email valide.` / `Lien invalide ou expiré`                                                           |

---

## Étape 5 : Suppression logique et suppression définitive

- [X]  Champ `deleted_at` présent sur les entités concernées
- [X]  La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [X]  Les listes et les recherches ignorent les lignes supprimées
- [X]  Suppression définitive réservée à l'administrateur
- [X]  Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Nous avons choisi la suppression logique pour conserver l'historique
et éviter la perte accidentelle des données importantes. Lorsqu'un élément
est supprimé normalement, son champ deleted_at reçoit la date et l'heure
de suppression. Il n'est donc plus affiché dans les listes et les recherches.

Les relations entre les tables sont protégées par les clés étrangères.
Par exemple, une ligne de commande ne peut pas perdre la référence vers
un plat utilisé dans une ancienne commande grâce à ON DELETE RESTRICT.
Les mouvements de stock conservent également leur historique.

La suppression définitive est réservée à l'administrateur et doit respecter
les contraintes d'intégrité de la base de données.

---

## Étape 6 : Tableau de bord


| Fonction                                     | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Commandes du jour                            | [X]  | 2026-12-11 | ETU004218                                |
| Chiffre d'affaires                           | [X]  | 2026-12-11 | ETU004218                                |
| Commandes en attente                         | [X]  | 2026-12-11 | ETU004218                                |
| Choix de la période                         | [X]  | 2026-12-11 | ETU004218                                |
| Graphique d'évolution adapté à la donnée | [X]  | 2026-12-11 | ETU004218                                |
| Totaux identiques à ceux des listes         | [X]  | 2026-12-11 | ETU004218                                |

**Type de graphique choisi et justification :**

* Graphique choisi : courbe
* PQ: c'est facile de visualiser les changement dans le temps, d'identifier les periodes de hausse ou de baisse, et de conserver une interface simple

**Requête SQL principale du tableau de bord (à coller) :**

```sql
-- requete principale des KPI
SELECT
    COUNT(DISTINCT o.id) AS orders_count,

    COALESCE(SUM(
        CASE
            WHEN o.status <> 'ANNULEE'
            THEN ol.quantity * ol.unit_price
            ELSE 0
        END
    ), 0) AS revenue,

    COUNT(DISTINCT CASE
        WHEN o.status = 'EN_ATTENTE'
        THEN o.id
    END) AS pending_count

FROM orders o

LEFT JOIN orders_lines ol
    ON ol.order_id = o.id

WHERE o.deleted_at IS NULL
  AND o.date_order >= :date_from
  AND o.date_order <= :date_to;



--Requete du graphique d’evolution
SELECT
    o.date_order AS period_date,

    COUNT(DISTINCT o.id) AS orders_count,

    COALESCE(SUM(
        CASE
            WHEN o.status <> 'ANNULEE'
            THEN ol.quantity * ol.unit_price
            ELSE 0
        END
    ), 0) AS revenue

FROM orders o

LEFT JOIN orders_lines ol
    ON ol.order_id = o.id

WHERE o.deleted_at IS NULL
  AND o.date_order >= :date_from
  AND o.date_order <= :date_to

GROUP BY o.date_order
ORDER BY o.date_order ASC;
```

---

## Étape 7 : Profil et paramètres

- [X]  Modification du nom et de l'e-mail
- [X]  Changement de mot de passe avec saisie de l'ancien
- [X]  Aucun champ « rôle » accepté dans une requête de profil
- [X]  Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [X]  Fil d'Ariane sur les écrans de détail et de formulaire
- [X]  Retour arrière et rafraîchissement sans perte de contexte
- [X]  Message de succès et d'erreur après chaque action
- [X]  Indicateur de chargement ou retour visuel après une action
- [X]  État « liste vide » avec consigne
- [X]  Aucune trace technique affichée à l'utilisateur
- [X]  Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …
Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement : /plats, /categories, /orders, /orders/1, /customers, /customers/1, /stocks, /profile et /settings (paramètres GET conservés dans l'URL, patron PRG sur les POST et réactivation des boutons via pageshow dans form-guard.js).

---

## Étape 9 : Design finalisé

- [ ]  Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ]  Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ]  Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ]  Affichage correct sur téléphone
- [ ]  Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ]  Dépôt Git propre, avec un historique de commits lisible
- [ ]  `README` à jour (installation, lancement, comptes de démonstration)
- [ ]  `schema.sql` et `seed.sql` à jour
- [ ]  Maquettes et charte ajoutées au dépôt
- [ ]  Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [X]  S'inscrire, puis se connecter
- [X]  Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [X]  Créer une commande de deux lignes pour ce client
- [X]  Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [X]  Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [X]  Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [X]  Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [X]  Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**
Adresse du dernier commit `f5deedf8065d4699920cb6c2025a8d2a5a5661e8`

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).


| Étape                                                  | Outil utilisé       | Demande faite (résumée)                                                                                                          | Vérification effectuée                                                                                                        | Modifications apportées au résultat                                                                                                            |
| --------------------------------------------------------- | ---------------------- | ------------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| Socle UI, 401/403/404 & Pagination                      | Antigravity (Gemini) | Créer le layout sans emojis (SVG), les composants d'états, le fil d'Ariane, la pagination avec `per_page` et les pages d'erreurs | `php -l`, vérification regex sans emoji (`EMOJI_HITS=0`) et tests HTTP `curl` (`200`, `401`, `403`, `404`)                     | Déplacement du sélecteur `per_page` des paramètres vers les listes, séparation des pages 401/403 en deux branches                            |
| Étape 1 (Produits, Catégories & Stocks)               | Antigravity (Gemini) | Implémenter le CRUD `plats`/`categories`, la table `stocks`/`stock_movements` et les sorties automatiques à la commande          | `php -l`, régénération `sqlite3` et scénario complet `POST /stocks/entry` puis `POST /orders/create`                        | Correction du typage `int`                                                                                                                       |
| Prérequis Niveau 1 (Auth, Rôles & Clients)            | Antigravity (Gemini) | Finaliser `login`/`register`/`logout`, protéger les routes par rôle et créer le CRUD complet des clients                        | Tests `curl` multi-rôles (`Visiteur` -> `401`, `USER`/`MANAGER` -> `403`, `ADMIN` -> `200`)                                    | Restriction de `/customers` au rôle `ADMIN` uniquement, affichage direct de la page `401` au lieu d'une redirection                             |
| Étapes 3 & 4 (Tri, Filtres & Formulaires)              | Antigravity (Gemini) | Ajouter tri serveur, recherche debounce et filtres sur toutes les listes ; auditer tous les formulaires                            | Tests `curl` des paramètres GET (`sort`, `dir`, `q`, état vide) et soumission invalide sur `/register`                        | Mise à niveau des vues `login` et `register` (layout, erreurs par champ, conservation des saisies, CSRF)                                        |
| Étape 6 (Tableau de bord : KPI, période et graphique) | ChatGPT (Codex)      | Analyser le modèle du dashboard et structurer le calcul des KPI et de la série d’évolution selon la période choisie           | Relecture des requêtes SQL et de la logique de filtrage par dates ; tests manuels de cohérence à consigner après exécution | Adaptation à la structure existante de DashboardModel, calcul SQL des KPI et préparation des données du graphique                             |
| Étape 6 (Alertes du tableau de bord)                   | ChatGPT (Codex)      | Définir les règles des alertes de stock bas et de commandes en retard, puis préparer leur affichage et leurs liens filtrés     | Vérification des seuils et statuts dans le schéma et les modèles ; scénarios de test manuel proposés, à exécuter         | Seuil par produit via min_threshold (défaut 5), ruptures séparées, critère de retard défini et cartes d’alerte avec SVG et liens filtrés |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Lors de l'ajout de la protection par rôle dans app/config/routes.php, l'IA a passé le middleware en 4e argument de $router->get('/create', ..., false, [middleware]). En testant les routes avec le serveur PHP local et curl, toutes les pages ont renvoyé une erreur HTTP 500 (TypeError: Router::get(): Argument #4 ($alias) must be of type string, array given). Nous avons corrigé en imbriquant un sous-groupe $router->group('', ..., [middleware])

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.


| Date | Durée | Réalisé | Reste à faire | Blocages |
| ------ | -------- | ----------- | ---------------- | ---------- |
| …   | …     | …        | …             | …       |

---

## Répartition globale du travail


| Membre                        | Principales contributions                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| ------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Membre 1 (ETU 1 – ETU004218) | Phase 1 : Authentification, inscription, connexion, déconnexion, gestion des rôles et protection des routes, module Clients (CRUD complet). Phase 2 : Module Commandes, création des commandes avec plusieurs lignes, calcul automatique des montants et liste des commandes. Phase 3 : Tableau de bord, indicateurs KPI et graphiques statistiques. Phase 4 : Corbeille, restauration, suppression définitive et gestion des utilisateurs et des rôles.                                                                        |
| Membre 2 (ETU 2 – ETU004174) | Phase 1 : Layout, navigation, routes, page 404, composants d'états, modales de confirmation, base SQLite (schema.sql) et données de démonstration (seed.sql). Phase 2 : Module Plats et Catégories (CRUD complet), gestion de la disponibilité, validation des formulaires et protection contre le double envoi. Phase 3 : Détail des commandes, changements de statut, annulation, recherche, tri, filtres, profil et paramètres. Phase 4 : Mot de passe oublié, journal d'audit (audit_logs), note de recherche et README. |

---

## Bilan du binôme

**Points réussis :**
Application complète et cohérente avec séparation MVC claire, gestion transactionnelle des stocks liée à la disponibilité des plats, sécurité des formulaires (CSRF + validation serveur + anti-double clic) et contrôle d'accès par rôle (401/403).

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**
Routage et middlewares FlightPHP, patron PRG (Post-Redirect-Get), protection CSRF par rotation de jeton, requêtes préparées PDO, transactions SQLite et suppression logique (deleted_at).

**Points à reprendre avec l'enseignant :** …
