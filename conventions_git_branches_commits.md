Types de branches principaux


| Préfixe                  | Usage                                                | Exemple                                  |
| :-------------------------- | :----------------------------------------------------- | :----------------------------------------- |
| **`main`** / **`master`** | Code en production (toujours stable).                | `main`                                   |
| **`develop`**             | Branche d'intégration pour la prochaine release.    | `develop`                                |
| **`feat/`**               | Développement d'une nouvelle fonctionnalité.       | `feat/104-ajout-authentification-oauth`  |
| **`fix/`**                | Correction d'un bug non critique (en cours de dev).  | `fix/205-erreur-calcul-tva`              |
| **`hotfix/`**             | Correction urgente d'un bug critique en production.  | `hotfix/correction-crash-paiement`       |
| **`chore/`**              | Tâches de maintenance, dépendances, configuration. | `chore/mise-a-jour-react-19`             |
| **`refactor/`**           | Refactorisation de code sans changement fonctionnel. | `refactor/nettoyage-service-utilisateur` |
| **`docs/`**               | Ajout ou mise à jour de la documentation.           | `docs/guide-installation-api`            |
| **`test/`**               | Ajout ou correction de tests.                        | `test/ajout-tests-unitaires-panier`      |
| **`release/`**            | Préparation d'une nouvelle version de production.   | `release/v1.4.0`                         |

### Bonnes pratiques pour les branches

* **Éviter** les caractères spéciaux, les accents et les majuscules (`feat/Ajout_Panier_Été`).
* **Éviter** les noms génériques (`fix/bug`, `feat/update`, `test`).
* **Préférer** des noms explicites (`fix/alignement-bouton-mobile`).

## 2. Convention des messages de commit (Conventional Commits)

### Structure d'un commit

```text
<type>(<scope>): <description courte>

[corps du message optionnel]

[pied de page optionnel (ex: BREAKING CHANGE, Closes #123)]
```

### Règles de formatage

1. **`<type>`** : Obligatoire, en minuscules (voir tableau ci-dessous).
2. **`(<scope>)`** : Optionnel, précise la partie du projet impactée (ex: `auth`, `api`, `ui`, `cart`).
3. **`<description>`** : Obligatoire, à l'impératif présent, sans majuscule au début, et **sans point final** (max 50-72 caractères).
4. **Corps** : Séparé du titre par une ligne vide. Explique *le pourquoi* et *le comment* de la modification.

### Types de commits


| Type           | Description                                                                                  | Impact SemVer*      |
| :--------------- | :--------------------------------------------------------------------------------------------- | :-------------------- |
| **`feat`**     | Ajout d'une nouvelle fonctionnalité.                                                        | `MINOR` (0.**X**.0) |
| **`fix`**      | Correction d'un bug.                                                                         | `PATCH` (0.0.**X**) |
| **`docs`**     | Modifications uniquement liées à la documentation.                                         | Aucun               |
| **`style`**    | Changements de formatage (espaces, indentation, virgules) sans impact sur le code.           | Aucun               |
| **`refactor`** | Modification du code qui ne corrige pas un bug et n'ajoute pas de fonctionnalité.           | Aucun               |
| **`perf`**     | Amélioration des performances.                                                              | `PATCH`             |
| **`test`**     | Ajout ou modification de tests existants.                                                    | Aucun               |
| **`build`**    | Changements affectant le système de build ou les dépendances externes (npm, docker, etc.). | Aucun               |
| **`ci`**       | Modifications des fichiers et scripts de configuration CI/CD (GitHub Actions, GitLab CI).    | Aucun               |
| **`chore`**    | Autres changements ne modifiant ni les fichiers sources ni les tests.                        | Aucun               |
| **`revert`**   | Annulation d'un commit précédent.                                                          | Variable            |

### Changements majeurs (Breaking Changes)

Si un commit introduit une incompatibilité avec les versions précédentes (impact **`MAJOR`**, **X**.0.0), ajoutez un **`!`** juste avant les deux-points `:` et/ou mentionnez `BREAKING CHANGE:` dans le pied de page.

### Exemples de commits

**Commit simple :**

```text
feat(auth): ajouter la connexion via Google
```

**Correction de bug avec référence de ticket :**

```text
fix(panier): empêcher la quantité d'être négative

Closes #42
```

**Commit complet avec corps :**

```text
refactor(api): migrer les appels réseau vers Axios

Remplacement de fetch par Axios afin de centraliser la gestion des erreurs
et l'ajout automatique des tokens JWT via les intercepteurs.
```

**Changement majeur (Breaking Change) :**

```text
feat(api)!: modifier le format de réponse de l'endpoint /users

BREAKING CHANGE: la propriété `userName` est désormais renommée en `username`.
```
