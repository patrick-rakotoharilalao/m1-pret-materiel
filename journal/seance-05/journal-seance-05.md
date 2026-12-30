# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002714 |
| **Nom et prénom** | RAKOTOHARILALAO Sandamitia Nullah Alain Patrick |
| **Date** | 29/12/2026 |
| **Durée réelle** | 03:00 |
| **Dépôt public** | https://github.com/patrick-rakotoharilalao/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | windows - PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

  1. Le routeur et la résolution des routes (FastRoute / Symfony Routing).
  2. L’autoload et la gestion des dépendances avec Composer.
  3. La validation de formulaire (symfony/validator) et les tests (PHPUnit).

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:00 | 1 | Configuration de autoload de composer | | |
| 15:25 | 2 | Première route Flight | | |
| 16:10 | 3 | Migrations des contrôleurs et vues| | |
| 16:51 | 4 | tableau de comparaison | | |
| 17:13 | 5 | Lecture de code d'une bibliothèque| | |
| 17:39 | 6 | API JSON (Défi A)| | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Ce que contient le `composer.lock` est les versions fixes de toutes les dépendances installés dans toute l'application. Et on le versionne pour que ces versions soient toutes pareilles dans les autres systèmes. Composer install installe les dépendances qui se trouvent dans le fichier composer.lock alors que composer update reinstalle celles qui ont été modifiés.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : - C'est Flight qui instancie lui-même le contrôleur, pas mon code. 
            - Si la méthode de contrôleur déclare ce paramètre `int $id`, le paramètre de route récupéré par Flight est une chaine. Comme Dispatcher.php est en declar(strict_types=1), l'appel lève une TypeError.   
            - Flight ne convertit pas automatiquement les segments d'URL en `int`, il faut déclarer string $id puis caster en int après.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` lisaient `$_SERVER` ; appelés par `Router::repartir()` | `Flight::request()->method` / `url` ; les contrôleurs utilisent `Flight::request()->query` et `data` | ≈ 13 |
| Correspondance des routes | Boucle `foreach` + `preg_match` sur les motifs regex de `config/routes.php` (`Router::repartir()`) | `Flight::route('GET /equipements/@id:[0-9]+', [...])` ; Flight compile les motifs et associe la route | ≈ 18 |
| Paramètres d'URL | Capturés par `preg_match`, décalés avec `array_shift`, castés avec `array_map('intval', ...)` | Flight extrait les paramètres et les passe en chaînes ; le contrôleur reçoit `string $id` et fait `(int) $id` | ≈ 4 |
| Lecture de GET et POST | `Request::get()`, `post()` et `nettoyer()` (`$_GET`/`$_POST`) | `Flight::request()->query->q` et `Flight::request()->data->nom` directement dans les contrôleurs | ≈ 20 |
| Rendu des vues | Helper `vue()` : `ob_start()`/`require`/`extract` du gabarit puis de `layout.php` | Helper `afficher()` : `Flight::render($gabarit, $donnees, 'contenu')` puis `Flight::render('layout', ['titre' => $titre])` | ≈ 10 |
| Réponses 404 et 405 | Test `$chemin_connu` dans `Router::repartir()` puis `erreur(405)` ou `erreur(404)` | Flight gère le 404 via `Flight::map('notFound', ...)` et le 405 via `methodNotFound()` ; `erreur()` reste pour les 404 métier | ≈ 5 |
| Redirection | Helper `rediriger()` : `header('Location: ...'); exit;` (code 302) | `Flight::redirect(...)` dans les contrôleurs (code 303 par défaut, `return` après dans `enregistrer()`) | ≈ 8 |
| Chargement des classes | `app/autoload.php` écrit à la main (`spl_autoload_register`) | Composer : `vendor/autoload.php` + PSR-4 `App\` → `app/` dans `composer.json` | 12 |
| **Total** | | | **≈ 90 lignes** (113 lignes supprimées dans `Router`, `Request`, `Controller`, `autoload`, compensées par ~20 lignes réécrites) |

> Réponse : - Conclusion: Flight prend en charge le routage (méthode, chemin, contraintes, paramètres), la lecture HTTP, le rendu des vues, les 404/405, les redirections et l'autoload via Composer. Reste à ma charge les modèles et l'accès SQLite, la validation et les règles de gestion, les HTML/CSS,, les messages flash en session et les helpers. 

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : - mon routeur castait les paramètres en int et redirigeait en 302, alors que Flight les passe en chaînes (cast dans le contrôleur) et redirige en 303 ; son 405 ajoute aussi un en-tête Allow et son propre message.
            - il donne le mécanisme exact et les détails absents de la doc (regex de Route.php:151-162, décision du 405 dans Router.php:283-289 et Engine.php:698-705, code 303 de Engine.php:928), donc on comprend le comportement observé et où intervenir.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 OK, page d'accueil affichée dans la mise en page | oui |
| `GET /equipements/2` | 200 OK, détail de PC-014 et son historique de prêts | oui |
| `GET /equipements/abc` | 404 Not Found, page d'erreur personnalisée « Page introuvable. » (notFound) | oui |
| `GET /equipements/999` | 404 Not Found, page « Équipement introuvable. » | oui |
| `POST /prets/nouveau` avec des données invalides | 200 OK, formulaire réaffiché avec les messages d'erreur | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 See Other, Location: /equipements/1 | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 Method Not Allowed, avec en-tête Allow: POST| oui |
| `php tests/modeles.php` | 24 / 24 vérifications réussies | oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php:151-162, dans Route::matchUrl() ; le callback remplace @id:[0-9]+ par le groupe nommé (?P<id>[0-9]+) (ligne 156).
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405 Method Not Allowed (en-tête Allow: POST, message Method Not Allowed. Allowed Methods are: POST). Router.php:283-289 mémorise la route dont l'URL correspond mais pas la méthode, puis Engine.php:698-705 appelle methodNotFound() (ligne 702), implémenté dans Engine.php:912-920 (halt(405, ...)).
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 See Other, défini dans Engine.php:928 (_redirect(string $url, int $code = 303)), contre 302 Found avec le header('Location: ...') de la séance 4.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 · Niveau 2 (migrer les contrôleurs et les vues vers Flight)
- **Essai seul avant le prompt (durée, résultat)** : ~10 min ; erreur car $this->requete->get('q') et $this->vue() dépendaient de App\Core\Controller et App\Core\Request.
- **Prompt envoyé** : « Quel est l'équivalent de $this->requete->get('q') avec Flight, et comment transformer les contrôleurs en classes simples sans héritage ? »
- **Réponse retenue (résumé)** : utiliser Flight::request()->query->q pour GET et Flight::request()->data->... pour POST, appeler les helpers afficher(), erreur() et Flight::redirect() sans héritage.
- **Réponse rejetée ou modifiée, avec la raison** : conserver extends Controller a été rejeté (consigne « sans héritage ») ; Flight::app() a été remplacé par Flight::start() après avoir constaté des réponses 200 vides.
- **Vérification effectuée (documentation, test, relecture du code)** : tests curl de toutes les routes (200, 404, 405, 303) et php tests/modeles.php → 24/24.
- **Apprentissage (une phrase, avec vos mots)** : avec Flight, le contrôleur est une classe simple qui lit la requête et appelle des helpers, sans recréer routeur ni objet Request maison.

### Échange n° 2

- **Partie / niveau** : Partie 5 · Niveau 2 (lire le code source de Flight)
- **Essai seul avant le prompt (durée, résultat)** : ~8 min ; trouvé la regex dans Route.php mais pas l'endroit exact qui décide du 405.
- **Prompt envoyé** : « Où Flight transforme @id:[0-9]+ en expression régulière, où décide-t-il du 405 pour GET /prets/3/retour, et quel est le code de redirection par défaut ? »
- **Réponse retenue (résumé)** : Route.php:151-162 produit (?P<id>[0-9]+) ; le 405 vient de Router.php:283-289 puis Engine.php:698-705 et 912-920 ; redirection par défaut 303 (Engine.php:928).
- **Réponse rejetée ou modifiée, avec la raison** : l'hypothèse d'un 404 pour mauvaise méthode a été écartée : curl -i renvoie bien 405 avec Allow: POST.
- **Vérification effectuée (documentation, test, relecture du code)** : curl -i /prets/3/retour → 405, POST /prets/nouveau valide → 303, relecture directe des fichiers Route.php, Router.php, Engine.php.
- **Apprentissage (une phrase, avec vos mots)** : lire le code source confirme et précise la doc : on voit exactement où et pourquoi le framework produit le comportement observé.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A — API JSON.
- **Démarche suivie** : ajout de apiListe() et apiDetail(string $id) dans EquipementController, utilisant Equipement::tous() / Equipement::trouver() et Flight::json() ; déclaration des routes GET /api/equipements et GET /api/equipements/@id:[0-9]+ dans config/routes.php ; pour un id inconnu, réponse Flight::json(['erreur' => 'Équipement introuvable.'], 404).
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** : pas de filtres (q, etat) ni de pagination sur l'API ; un id non numérique (/api/equipements/abc) ne correspond pas à la route et renvoie la page HTML 404 (notFound) plutôt que du JSON ; pas de gestion JSON des 405 ; les accents sont échappés en \uXXXX par json_encode par défaut.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Il installe et gère les dépendances (ici Flight) et fournit l'autoload PSR-4, ce qui évite d'écrire un autoloader maison ; le fichier composer.lock fige les versions.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Le lock garantit les mêmes versions exactes sur tous les postes ; vendor/ est recréé à l'identique par composer install et n'a pas à être versionné.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight::route('GET /chemin', [Classe::class, 'methode']) enregistre la route ; à la requête, Flight compile le motif en regex, trouve la route dont l'URL et la méthode correspondent, puis instancie la classe et appelle la méthode avec les parametres extraits.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight redirige en 303 par défaut (séance 4 : 302) et transmet les paramètres d'URL en chaînes, d'où le cast (int) $id dans les contrôleurs.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modèles et l'accès aux données (PDO/SQLite), et la validation avec les règles de gestion.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> On l'utilise pour ne pas réécrire routeur, lecture HTTP, rendu de vues et redirections ; on peut s'en passer pour une toute petite application ou si l'on veut maîtriser chaque ligne et éviter les dépendances.

---

## 9. Bilan

- **Une notion maintenant claire** : le rôle de Composer (dépendances + autoload PSR-4) et la façon dont Flight chaîne requête → route → contrôleur → réponse.
- **Une notion encore floue** : le détail du cycle interne de Flight (priorités de routage, middlewares, notFound/methodNotFound et buffering de réponse).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : vendor/flightphp/core/flight/core/Dispatcher.php:341 — $class = new $class($this->engine); (passage de l'Engine au constructeur du contrôleur).
- **Part du travail assistée par l'IA** (estimation en %) : ~45%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker Desktop déjà installé : docker --version → Docker version 29.8.0, build 88096ef.
  2. WSL 2 actif : wsl --status → distribution par défaut docker-desktop, version 2.
  3. Base prête pour la séance 6 ; le démarrage des conteneurs n'a pas encore été testé.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
