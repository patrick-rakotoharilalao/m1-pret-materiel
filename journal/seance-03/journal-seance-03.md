# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU002714 |
| **Nom et prénom** | RAKOTOHARILALAO Sandamitia Nullah Alain Patrick |
| **Date** | 24/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/patrick-rakotoharilalao/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | windows - PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

- Le SQL, la logique PHP et le HTML sont mélangés dans le même fichier
- Le code d'accès aux données est lié à une page : on ne peut pas le réutiliser ailleurs sans le copier, ni le tester séparément.
- Certaines règles sont répétées dans plusieurs fichiers.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:53 | 1 | Définition d'une seule point d'entrée public | | |
| 10:30 | 2 | Configuration de router | | |
| 10:50 | 3 | Migration de l'application | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, /equipements et /equipements/ sont deux chemins différents : si la route est déclarée sans slash, /equipements/ ne correspond pas et renvoie 404 (et inversement). Après rtrim($chemin, '/'), le slash final est supprimé : les deux chemins deviennent /equipements et aboutissent à la même route.

public/ est la racine du serveur pour qu'un seul fichier soit exposé, public/index.php. Si la racine était seance-03/, le serveur pourrait livrer directement /src/db.php, /templates/layout.php, /data/pret.sqlite ou /schema.sql, ce qui exposerait le code, la configuration et la base de données.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : - ... déplie le tableau en arguments séparés : $action(...$args) appelle l'action avec chaque élément comme paramètre.
- Distinguer 404 et 405 permet de savoir si l'adresse n'existe pas (404) ou si elle existe mais n'accepte pas cette méthode (405).
- Convertir en entiers garantit que les paramètres d'URL arrivent bien typés en int dans les actions, sans risque d'injection ou de comparaison incorrecte.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier PHP est accessible directement : public/index.php (toutes les autres URL passent par lui via le routeur).
  Chaque ancienne page (liste.php, detail.php, formulaire.php, retour.php, index.php) mélangeait le SQL, la logique PHP et le HTML. Ces éléments sont maintenant écrits une seule fois : en-tête/navigation/pied de page dans templates/layout.php, fonctions communes dans src/helpers.php, SQL dans src/actions.php, routage dans src/router.php, et HTML seul dans les gabarits templates/*.php.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Pour les fichiers qui contiennent des configurations ou pourraient exposer des données sensibles ou confidentielles, il ne faut pas les mettre dans un des dossiers accéssibles aux utilisateur finaux. Mais les sécuriser côté serveur. 

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 — page d'accueil | oui |
| `GET /equipements/` | 200 — liste des équipements (slash final normalisé par rtrim) | oui |
| `GET /equipements/3?q=x` | 200 — fiche de l'équipement 3 (query ignorée par le routage) | oui |
| `GET /equipements/999` | 404 — « Équipement introuvable. » | oui |
| `GET /equipements/abc` | 404 — ne correspond pas au motif (\d+) | oui |
| `POST /equipements` | 405 — « Méthode non autorisée pour cette adresse. » | oui |
| `GET /prets/3/retour` | 405 — route existante mais en POST uniquement | oui|
| `POST /prets/3/retour` (prêt déjà rendu) | 302 — redirection vers /equipements/2, aucun changement en base | oui |
| `GET /index.php` | 404 — aucune route ne correspond | oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` → 200, le fichier de la base est téléchargé.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404, 404 et 404. Pourquoi : parce que le serveur est lancé avec public/ comme racine. Il cherche chaque URL à l'intérieur de ce dossier.
- **Explication du risque** : un fichier placé dans `public/` est accessible à tous , n'importe qui pourrait télécharger la base et lire les noms, les e-mails et les prêts.
- **Règle d'architecture retenue** : le dossier ne contient que les fichiers destinés au navigateur. Pas de configuration ni de données .

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15min: j'ai déplacé la basee dans public/ et adapté DB_FILE, mais je ne savais pas interpréter le résultat. J'ai lu l'énoncé sans tester.
- **Prompt envoyé** : Quelles sont les énoncés pour un fichier de base de données qui se trouve dans un dossier publique.
- **Réponse retenue (résumé)** : J'ai raccourci et reformulé l'explication avec mes mots.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai relu config.php et vérifié que DB_FILE pointe de nouveau vers data/
- **Apprentissage (une phrase, avec vos mots)** : Un fichier placé dans public/ peut être téléchargé par n'importe qui.

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B (Message de confirmation)
- **Démarche suivie** : `session_start()` dans `index.php`, message enregistré dans `$_SESSION` avant la redirection, puis affiché et supprimé dans `layout.php`.
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** : un seul message à la fois, et il peut s'afficher sur un autre onglet ouvert avant la page attendue.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> C'est un seul fichier, `public/index.php`, qui reçoit les requêtes et appelle la bonne action avec le routeur. En séance 2, chaque page était un fichier et répétait le même code au début (`require`, connexion).

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour que le navigateur ne puisse pas accéder aux autres fichiers.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient l'adresse demandée après le nom du serveur.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : la page n'existe pas. 405 : l'adresse existe mais la méthode n'est pas la bonne.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` met l'affichage en mémoire au lieu de l'envoyer, et `ob_get_clean()` le récupère dans une variable.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> - Le SQL est écrit dans les actions, donc on ne peut pas bien le réutiliser.
> - Toutes les fonctions sont globales : quand le projet grandit, c'est difficile à organiser et les noms peuvent se répéter.

---

## 9. Bilan

- **Une notion maintenant claire** : le point d'entrée unique et le rôle du dossier `public/`.
- **Une notion encore floue** : la mise en mémoire de l'affichage avec `ob_start()`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `src/router.php`, ligne 18 (`$action(...array_map('intval', $trouve));`).
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. N'importe qui peut enregistrer un prêt ou un retour : il n'y a pas de connexion.
  2. Les formulaires n'ont pas de protection CSRF.
  3. Le SQL est dans les actions, et certaines requêtes sont répétées.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
