# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004218 - ETU004174
**Classe / promotion** : S5/P18
**Dépôt Git** : [github.com/Heritiana-Finiavana/Gargote-Flight.git](https://github.com/Heritiana-Finiavana/Gargote-Flight.git)

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement


| Partie | Intitulé                        | Statut   | Temps passé (min) | Commit (hash court) |
| -------- | ---------------------------------- | ---------- | -------------------- | --------------------- |
| 0      | Préparation                     | Fait     | 5mn                | e2b83a4             |
| 1      | Isoler le modèle                | Fait     | 0mn                | e2b83a4             |
| 2      | Première route API v1           | Fait     | 10m                | 18bacc2             |
| 3      | Codes HTTP et erreurs JSON       | Fait     | 5mn                |                     |
| 4      | POST, PUT, DELETE                | Fait     | 20mn               | 974068c             |
| 5      | Validation et format d'erreur v1 | À faire | 20mn               | f6a9c83             |
| 6      | Pourquoi versionner (exercice)   | En cours |                    |                     |
| 7      | Version 2                        | À faire |                    |                     |
| 8      | Dépréciation de la v1          | À faire |                    |                     |
| 9      | Documentation                    | À faire |                    |                     |
| 10     | Facultatif                       | À faire |                    |                     |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
(commande + réponse)
curl -i http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 06:53:28 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=ff31c7957bf1523df5057c879feba3ca; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=36c2a5ae5b; expires=Wed, 15 Dec 2027 12:53:28 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Content-Type: application/json

{"data":{"orders":[{"id":7,"table_number":"Table 5","status":"EN_ATTENTE","date_order":"2026-12-15","customer_name":"Rakoto Jean","user_name":null,"total_amount":40000,"lines_count":2},{"id":6,"table_number":"Table 1","status":"EN_ATTENTE","date_order":"2026-12-15","customer_name":"Andry Nirina","user_name":"Administrateur","total_amount":14500,"lines_count":2}]}}
```

### Partie 3 — 404 JSON

```
(commande + réponse)

 curl -i http://localhost:8000/api/v1/commandes/99
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:00:34 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=dd3c611c43af179bca19f013d9193368; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=be68a405bd; expires=Wed, 15 Dec 2027 14:00:34 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

{"erreur":"Commande introuvable 99"}


curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:08:18 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=2b09aa1effe694fe26384c27a605e629; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=6bed34ce12; expires=Wed, 15 Dec 2027 14:08:18 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

{"erreur":"Route introuvable"}✔ curl -i http://localhost:8000/api/v1/inconnu    réussie après 157ms
sandih@sandih-UX303UA:~ ➜
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)

POST : 

curl -i -X POST http://localhost:8000/api/v1/commandes   -H "Content-Type: application/json"   -d '{
    "table_number": "T05",
    "date_order": "2026-12-15",
    "lines": [
      {
        "plat_id": 1,
        "quantity": 2,
        "unit_price": 7500
      }
    ]
  }'

  
HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 12:06:26 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=9471h2lvusf1j6hpiir8vdhide; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=3bf105f427; expires=Wed, 15 Dec 2027 18:06:26 GMT; Max-Age=31557600; path=/; HttpOnly
Location: /api/v1/commandes/11
Content-Type: application/json

{"id":11,"customer_id":null,"user_id":null,"table_number":"T05","status":"EN_ATTENTE",
"date_order":"2026-12-15","customer_name":null,"customer_phone":null,"customer_email":null,
"user_name":null,"lines":[{"id":20,"plat_id":1,"quantity":2,"unit_price":7500,"line_total":15000,"plat_name":"Ravitoto sy Henakisoa"}],"total_amount":15000}



PUT : 

PUT http://localhost:8000/api/v1/commandes/6   -H "Content-Type: application/json"   -d '{
    "table_number": "T08",
    "date_order": "2026-12-15",
    "status": "EN_PREPARATION"
  }'

  
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 12:46:59 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=71rmq4vu6l1oruqs3vq4ald3q9; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=abdd5e92cd; expires=Wed, 15 Dec 2027 18:46:59 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"id":6,"customer_id":null,"user_id":null,"table_number":"T08","status":"EN_PREPARATION",
"date_order":"2026-12-15","customer_name":null,"customer_phone":null,"customer_email":null,
"user_name":null,"lines":[{"id":15,"plat_id":1,"quantity":2,"unit_price":7500,"line_total":15000,"plat_name":"Ravitoto sy Henakisoa"}],"total_amount":15000}



DELETE : 

DELETE http://localhost:8000/api/v1/commandes/6

HTTP/1.1 204 No Content
Host: localhost:8000
Date: Tue, 15 Dec 2026 12:47:50 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=ua43449ae55cb2ulrr01tjab8i; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=2b15c9250a; expires=Wed, 15 Dec 2027 18:47:50 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json
```

### Partie 5 — Validation (400)

```
(commande + réponse)


Test POST :

POST http://localhost:8000/api/v1/commandes  
-H "Content-Type: application/json"  
-d '{"table_number":"","date_order":"2026-12-15","lines":[{"plat_id":1,"quantity":1,"unit_price":7500}]}'

HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 12:03:50 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=knkpho1hq9fi6ivajv2s5iicc0; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=6265baadc4; expires=Wed, 15 Dec 2027 18:03:50 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"table_number : obligatoire"}




Test PUT : 

curl -i -X PUT http://localhost:8000/api/v1/commandes/6   
-H "Content-Type: application/json"   -d '{"status":"INEXISTANT"}'


HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 12:02:58 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=mbl9crrvn5v04rbj447oglqq67; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=1a78132aa5; expires=Wed, 15 Dec 2027 18:02:58 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"status : statut invalide"}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements


| # | Changement                                       | Compatible ou cassant | Justification (1 phrase)                                                                                           |
| --- | -------------------------------------------------- | ----------------------- | -------------------------------------------------------------------------------------------------------------------- |
| 1 | Ajouter le champ `email`                         | Compatible            | L'ajout d'un champ ne perturbe pas les clients existants qui ignorent les champs supplémentaires.                 |
| 2 | Renommer `date_cmd` en `date_commande`           | Cassant               | Les clients qui utilisent date_cmd ne trouveront plus ce champ dans la réponse.                                   |
| 3 | Passer `montant` à un objet `{valeur, devise}`  | Cassant               | Le type de montant change et les clients qui attendent un nombre ne pourront plus le traiter correctement.         |
| 4 | Ajouter le paramètre facultatif `?statut=`      | Compatible            | Les anciens clients peuvent continuer à envoyer leurs requêtes sans utiliser ce nouveau paramètre.              |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant               | La structure JSON change et les clients qui attendent directement un tableau ne pourront plus le lire.             |
| 6 | Renvoyer 404 au lieu d'une liste vide            | Cassant               | Les clients qui attendent un statut HTTP 200 pour une liste vide risquent de traiter la réponse comme une erreur. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

Lorsque la table est vide l'api renvoie une reponse http 200 avec un tableau de json vide []
Oui un tableau vide est une json valide

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1


| Appel testé               | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
| ---------------------------- | --------------------------------------------------- | ------------------------------ |
| Liste                      |                                                   |                              |
| Un élément               |                                                   |                              |
| Élément inexistant (404) |                                                   |                              |
| Création                  |                                                   |                              |
| Validation (400)           |                                                   |                              |
| Suppression                |                                                   |                              |

---

## 6. Difficultés rencontrées


| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
| -------- | ------------- | ------------------------------------------------- |
|        |             |                                                 |
|        |             |                                                 |
|        |             |                                                 |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.


| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
| -------- | ---------------- | ------------------------------ | --------------------------------------------------------- | ------------------------------------------- |
|        |                |                              |                                                         |                                           |
|        |                |                              |                                                         |                                           |
|        |                |                              |                                                         |                                           |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme


| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
| -------- | ------------------------------------ | ----------------------------------------- |
|        |                                    |                                         |
|        |                                    |                                         |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…
