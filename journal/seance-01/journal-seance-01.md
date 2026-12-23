# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002714 |
| **Nom et prénom** | RAKOTOHARILALAO Sandamitia Nullah Alain Patrick|
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/patrick-rakotoharilalao/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:41 | 1 | Remplissage des trous dans la page 'liste.html' | | |
| 11:12 | 2 | Remplissage des trous dans la page 'formulaire.html' | | |
| 11:18 | 3 | Responsive et habillage avec bootstrap des pages | Le repli sur mobile | Lire et apprendre des codes d'examples dans la documentation |
| 11:40 | 4 | Captures d'écrans | | |
| 12:05 | 5 | Construction de la page detail.html à partir de la maquette. | | |
| 12:40 | 6 | Redéfinir la couleur primaire de Bootstrap dans style.css (bleu 222E76, vert 76B729) via les variables CSS | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : - C'est le meta viewport qui fait adapter la page selon la taille de l'ecran de l'appareil utilisé. Sans cette adaptation, cela va creer un rétrécissement de la page dans les petits ecrans pour tout afficher comme dans les grands ecrans et tout deviendrait minuscule. 
            - On sépare 'thead' et 'tbody' pour l'organisation du code, et aussi pour faciliter ses codes css et js après, et pour la maintenabilité.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : 'id' est utilisé pour identifier la balise dans un code js ou javascript pour la personnaliser , alors que 'name' est la variable avec le code backend (serveur) . Ce que PHP va utiliser est le 'name' pour les données du formulaire

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie à 767px. Et la classe qui commande ce seuil est navbar-expand-md.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 
- **Prompt envoyé** : Dans HTML, expliquez moi l'attribut 'charset' dans la balise meta . A quoi ça sert et qu'est ce que ça apporte dans la page ?
- **Réponse retenue** (résumé) : <meta charset="UTF-8"> indique au navigateur comment décoder les caractères de ta page HTML afin de les afficher correctement.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page *MDN Web Docs*, test dans le navigateur sans la balise meta charset et ça n'encode pas les caractères spéciaux
- **Apprentissage** (une phrase, avec vos mots) : Il faut toujours mettre la balise dans chaque page HTML et doit être placée au de debut de la balise <head>. Et idéalement dans les 1024 premiers octets du document HTML .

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

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
