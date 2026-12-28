# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU002714 |
| **Nom et prénom** | RAKOTOHARILALAO Sandamitia Nullah Alain Patrick |
| **Date** | 28/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |  |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** | windows - PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☒ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
 > - Dans la séance 3: N'importe qui peut enregistrer un prêt ou un retour : il n'y a pas de connexion. Et dans cette nouvelle architecture, on peut controler qui peut faire quoi dans les controleurs. 
   - Dans la séance 3: Les formulaires n'ont pas de protection CSRF. 
   - Dans séance 3 : Le SQL est dans les actions, et certaines requêtes sont répétées. 

   Dans cette séance, on peut traiter la gestion d'accès avec les controleurs et les modèles. 
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:30 | 1 | Refactoriser les codes, Ecrire sans trous, Implémentations des methodes dans la classe Equipement | | |
| 11:15 | 2 | chargeur automatique et point d'entrée | | |
| 12:42 | 3 | implémentations des contrôleurs et routeur | | |
| 13:30 | 4 | tester les modèles sans navigateur | | |
| 14:00 | 5 | Mesurer la séparation | | |
| 14:35 | 6 | Ajouter la page "retard" | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une methode signifie que la methode peut être appelée directement à partir d'une classe sans créer un objet de cette classe. On conserve la connexion dans une propriété statique pour qu'on le stocke une fois pendant tout le script php, comme ça, plus besoin de le redeclarer au prochain besoin de la connexion. `self::` fait référence à la classe elle même alors que le `$this->` faire référence à l'objet appelant. 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP l'appelle automatiquement au moment où on utilise une classe qui n'a pas encore été chargée. Le chargeur calcule le chemin à partir du nom de la classe et vérifie avec `is_file()`, si le fichier n'existe pas au chemin attendu, riend n'est chargé.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() publique : pour être appelée aussi depuis l’extérieur du contrôleur (routeur, tests). vue() et rediriger() restent internes. Validation dans le modèle : une seule source de vérité, contrôleur plus court, validation testable sans HTTP, règle modifiée à un seul endroit.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les contrôleurs, les vues, le routeur et les redirections/sessions restent difficiles à tester avec tests/modeles.php seul, car ils dépendent du contexte HTTP : $_GET, $_POST, $_SERVER, session_start(), header() et exit. 

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : 2 fichiers : app/Models/Pret.php (règle dans Pret::valider()) et tests/modeles.php (tests 14 jours accepté / 15 jours refusé), plus le journal.
 - Séance 2 : la même règle aurait touché 1 seul fichier, seance-02/formulaire.php, mais la validation y est mêlée au HTML/HTTP, non testable sans navigateur et non réutilisable. 

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 24 écrites, 24 réussies | oui|
| `grep -rn "Database" app/Controllers app/Views` | Aucune sortie | oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucune sortie | oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucune sortie | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 200 sur /, /equipements, /equipements/1, /prets/nouveau, /prets/retards ; 404 sur /equipements/999 ; 405 sur POST /equipements ; 302 sur POST /prets/1/retour | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : app/Models/Pret.php (contrôle ajouté dans Pret::valider(), 14 jours inclus) et tests/modeles.php (tests 14 jours accepté / 15 jours refusé), soit 2 fichiers applicatifs, plus le journal.
- **Même modification dans la séance 2 : fichiers concernés** : seance-02/formulaire.php uniquement, car la validation y est directement intégrée à la page.
- **Conclusion sur la séparation des responsabilités** : la règle est centralisée dans le modèle, testable sans HTTP et réutilisable par tout contrôleur ; dans la séance 2, elle est mélangée au HTML/HTTP et dupliquée si un autre point d’entrée existe.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 1–2 (classes, static, autoload, Request, Router).
- **Essai seul avant le prompt (durée, résultat)** : autoload écrit, puis Router tenté en classe mais resté une fonction (namespace seul ajouté).
- **Prompt envoyé** : J’ai essayé de transformer Router en classe mais ça ne marche pas. C’est quoi la différence entre self:: et $this-> ? Et je mets quoi à la place des ___ dans l’autoload et le namespace ? 
- **Réponse retenue (résumé)** : Request (methode, chemin, get, post), Router (constructeur + repartir(Request)), Controller de base, routes [Controleur::class, 'methode'].
- **Réponse rejetée ou modifiée, avec la raison** : namespace App\Core\Router; remplacé par une vraie classe ; namespace App\___ d’Equipement corrigé en App\Models ; query() remplacé par prepare().
- **Vérification effectuée (documentation, test, relecture du code)** : php -l, essai.php avec print_r(Equipement::tous()).
- **Apprentissage (une phrase, avec vos mots)** : un autoloader associe un namespace à un fichier ; $this-> vise une méthode, vue() sans $this-> vise la fonction globale

### Échange n° 2

- **Partie / niveau** : Parties 3–5 et défi B (contrôleurs, Pret, tests, vues, 14 jours, audit, retards).
- **Essai seul avant le prompt (durée, résultat)** :  contrôleurs/modèle vides ; test d’état en échec (2 attendus au lieu de 1 dans le jeu de données).
- **Prompt envoyé** : Je ne comprends pas bien comment organiser les contrôleurs et le modèle Pret. Comment déplacer les vues ? Ensuite il faut ajouter la règle des 14 jours, vérifier qu’il n’y a plus de SQL dans les contrôleurs/vues, et faire la page des prêts en retard.
- **Réponse retenue (résumé)** : validation dans Pret::valider(), transactions enregistrer()/rendre(), tests sur SQLite temporaire (24/24), Pret::enRetard() et route /prets/retards.
- **Réponse rejetée ou modifiée, avec la raison** : grep indisponible sous PowerShell → git grep/Select-String ; test corrigé de 2 à 1 ; src/ supprimé car inutilisé.
- **Vérification effectuée (documentation, test, relecture du code)** : php tests/modeles.php (24/24), php -l, routes HTTP avec php -S et curl (200, 404, 405, 302).
- **Apprentissage (une phrase, avec vos mots)** : centraliser la validation dans le modèle la rend testable sans navigateur et modifiable à un seul endroit.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — Prêts en retard.
- **Démarche suivie** : ajout de Pret::enRetard() (SELECT avec JOIN sur equipements, date_retour_effective IS NULL et date_retour_prevue < aujourd'hui), route GET /prets/retards vers PretController::retards(), vue app/Views/retards.php, lien « Retards » dans la navigation, tests ajoutés dans tests/modeles.php.
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : comparaison basée sur la date du serveur, pas de tri/filtre avancé, bouton « Marquer rendu » sans protection CSRF, page vérifiée par curl mais pas par un test automatisé.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modèle : gère les données et les règles métier (requêtes SQL, validation) sans HTML ni HTTP.
> Vue : affiche le HTML à partir des données fournies par le contrôleur, sans SQL.
> Contrôleur : reçoit la requête, appelle le modèle puis choisit la vue à afficher ou la redirection à effectuer

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le modèle ne dépend ni de la vue ni du contrôleur : pas de HTML, pas de $_GET/$_POST, pas de redirection.
> La vue ne contient ni SQL ni logique metier : elle reçoit des données du contrôleur et ne fait qu’afficher ; le contrôleur orchestre modèle → vue/redirection.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique est appelé par PHP quand une classe inconnue est utilisée ; il transforme App\Core\Database en app/Core/Database.php et charge le fichier s’il existe. Une classe = un fichier dont le chemin suit le namespace.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Parceque les modèles ne dépendent ni du navigateur ni du HTML : on les appelle en ligne de commande, avec une base temporaire, pour tester rapidement et de façon reproductible les règles métier (validation, transactions) sans session ni requête HTTP.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode static s’appelle sur la classe sans créer d’objet et n’utilise pas $this : Equipement::tous(). Une méthode d’instance nécessite un objet créé avec new et utilise $this : EquipementController::liste() appelée par le routeur sur new EquipementController($request).

**6. Deux limites de ce MVC fait maison**

> Deux limites : le routeur/contrôleurs/vues restent difficiles à tester automatiquement (dépendance à $_SERVER, header(), exit), et il n’y a ni middlewares, ni gestion centralisée des erreurs/CSRF, ni autoloader conforme Composer (tout est fait maison et limité).

---

## 9. Bilan

- **Une notion maintenant claire** : le rôle du modèle et la validation centralisée dans Pret::valider(), testable sans navigateur.
- **Une notion encore floue** : l’injection des paramètres de route dans le contrôleur et la construction dynamique new $classe($request).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-04/app/Core/Router.php, ligne 28 : $controleur->$methode(...array_map('intval', $trouve));
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur et la résolution des routes (FastRoute / Symfony Routing).
  2. L’autoload et la gestion des dépendances avec Composer.
  3. La validation de formulaire (symfony/validator) et les tests (PHPUnit).
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [X] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-04/` du dépôt public
- [X] Captures dans `journal/seance-04/captures/`
- [X] Sources placées dans `seance-04/`, commits poussés
- [X] Tag `seance-04` créé et poussé
