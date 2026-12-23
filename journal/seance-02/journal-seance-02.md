# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002714 |
| **Nom et prénom** | RAKOTOHARILALAO Sandamitia Nullah Alain Patrick |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/patrick-rakotoharilalao/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows - PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:02 | 1 | Schéma sql et mise en place de connexion avec sqlite | | |
| 15:35 | 2 | Dynamiser la page liste | | |
| 15:50 | 3 | Dynamiser le formulaire de prêt | | |
| 16:25 | 4 | Dynamiser la page détail de l'équipement | | |
| 16:50 | 5 | Refactorisation des codes de header et footer | | |
| 17:20 | 6 | reproduction des failles | | |
| 17:45 | 7 | Etendre la recherche de la liste | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : - La différence c'est que la seconde fois, la base est réinitialisée et donc presque même comportement que la première fois. La différence c'est que la seconde fois quand les commandes "DROP TABLES ..." effacent bien les deux tables, puis les tables sont recréées. 
            - le PDO::ERRMODE_EXCEPTION fait que toute erreur (table inexistante, contrainte violée, ...) lève une exception PDOException.
            - Le fichier n'est pas versionné car SQLite stocke la base dans ce fichier binaire qui change à chaque requête, donc Git ne peut pas faire de fiff lisible ni de fusion utile.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : - Le <?= ... ?> est juste un raccourci de <?php echo ...; ?>
            - (int) force la valeur en entier (cast). SQLite/PDO renvoie id en chaine, et le cast garantit un nombre dans l'URL detail.php?id=3 .

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection, F5 recharge liste.php en GET sans doublon; sans elle, F5 rejouerait le POST, qui serait bloqué par la validation.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisatiion, il y avait environ 44 lignes. La différence entre include et require est que 'include' affiche un avertissement et continue alors que 'require' provoque une erreur fatale et s'arrête. Ce qui est fragile dans ce cas c'est que le lien entre les fichiers est invisible (faute de frappe, ordre, collision).

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, elle protège contre l'injection SQL avec des conditions, mais elle ne protège pas contre le XSS, les données invalides, le CSRF, les accès non autorisés. Non, ils n'agissent ni au même moment ni contre la même attaque.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Envoi refusé ; les erreurs sur le nom, l'e-mail, l'équipement et les dates sont listées. Aucun prêt enregistré | Oui |
| E-mail invalide | Message « L'adresse email est invalide. » Aucun prêt enregistré | Oui |
| Retour antérieur à la sortie | Message « La date de fin doit être postérieure ou égale à la date de début. » Aucun prêt enregistré | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt enregistré, équipement passé à « Prêté », redirection vers 'detail.php?id=1' | Oui |
| Actualisation (F5) après enregistrement | La page de détail se recharge, sans second prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message « Veuillez choisir un équipement disponible. » Aucun prêt enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
  `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Caméra` → un seul équipement, CA-007 Caméra.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 4 équipements s'affichent.
  - Explication : l'apostrophe ferme la chaîne SQL et la suite est interprétée comme du code. La condition `designation LIKE '%'` est vraie pour toutes les désignations, donc le filtre ne sert plus à rien.
- **Correction appliquée** (copiez la ligne de code) :
  ```php
  $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE :q ESCAPE '!' ORDER BY reference");
  $stmt->execute(['q' => '%' . strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%']);
  ```
- **Résultat après correction** : « Aucun équipement ». La valeur est traitée comme un simple texte.


### Expérience B : faille XSS

- **Ligne de code sans échappement** : dans `detail.php`, `<?= $pret['emprunteur'] ?> ·`
- **Valeur enregistrée** : `<script>alert('XSS')</script>` (saisie comme nom de l'emprunteur)
- **Comportement observé dans la page** : à l'ouverture de la page de l'équipement, une boîte d'alerte « XSS » apparaît et le nom est invisible dans l'historique.
- **Explication** : le nom est affiché sans échappement, donc le navigateur l'interprète comme du JavaScript et non comme du texte. Le script est enregistré dans la base et s'exécute chez chaque visiteur (XSS stockée). La requête préparée n'empêche pas cela.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?> ·`. Le texte `<script>alert('XSS')</script>` s'affiche tel quel et aucun script ne s'exécute.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / Niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes , rien à écrire dans le 2ème paramètre de la fonction setAttribute()
- **Prompt envoyé** : Expliquez la fonction setAttribute() de la classe PDO
- **Réponse retenue** (résumé) : Configure une option de la connexion PDO, prend la constante de l'attribut à modifier (premier paramètre) et sa valeur (2eme parametre) et renvoie true en cas de succès.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : https://www.php.net/ 
- **Apprentissage** (une phrase, avec vos mots) : C'est avec la fonction setAttribute qu'on definit les comportements des requettes sql en cas d'erreur ou juste les comportements en générale.

### Échange n° 2

- **Partie / niveau** : 
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : formulaire GET dans `liste.php` (désignation et état), filtres combinés avec `AND`, requête préparée.
- **Résultat** (captures dans `journal/seance-02/captures/`) : la recherche fonctionne avec un filtre ou les deux ; `' OR '1'='1` ne renvoie rien.
- **Limites constatées** : recherche sensible aux accents (`camera` ne trouve pas « Caméra ») et pas de pagination.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie les données dans l'URL pour lire (la recherche dans `liste.php`), alors que POST les envoie dans le corps de la requête pour modifier (l'enregistrement d'un prêt dans `formulaire.php`).

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec une requête préparée, la valeur saisie est envoyée séparément du SQL et reste un simple texte, alors qu'avec une concaténation elle peut modifier la requête (injection SQL).

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` transforme les caractères spéciaux HTML (`<`, `>`, `&`, `"`, `'`) en entités pour qu'ils s'affichent comme du texte, ce qui évite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Après la redirection, la dernière requête est un GET : actualiser la page (F5) ne renvoie donc pas le formulaire et n'enregistre pas le prêt une seconde fois.

**5. Différence entre `include` et `require`**

> Si le fichier est introuvable, `include` affiche un avertissement et continue l'exécution, alors que `require` provoque une erreur fatale et l'arrête.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> - Le SQL, la logique PHP et le HTML sont mélangés dans le même fichier, ce qui le rend difficile à lire et à modifier.
  - Le code d'accès aux données est lié à une page : on ne peut pas le réutiliser ailleurs sans le copier, ni le tester séparément.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre requête préparée (injection SQL) et `htmlspecialchars` (XSS).
- **Une notion encore floue** : l'échappement des caractères `%` et `_` avec `LIKE`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `liste.php`, ligne 14 (`strtr`).
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
