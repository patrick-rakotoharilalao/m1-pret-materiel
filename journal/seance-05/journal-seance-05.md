# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002714 |
| **Nom et prénom** | RAKOTOHARILALAO Sandamitia Nullah Alain Patrick |
| **Date** | 29/12/2026 |
| **Durée réelle** | |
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
| `GET /` | | |
| `GET /equipements/2` | | |
| `GET /equipements/abc` | | |
| `GET /equipements/999` | | |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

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

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
